<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlacedMail;
use App\Models\SharedCart;
use App\Models\PointsTransaction;
use App\Models\User;
use App\Helpers\PointsDiscountHelper;
use App\Helpers\PointsHelper;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class CheckoutController extends Controller
{
    //
    public function placeOrder(Request $request, $token = null)
    {
        /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

        $request->validate([
            'name'    => 'required',
            'email'   => 'required|email',
            'phone'   => 'required',
            'address' => 'required',
            'city'    => 'required',
            'state'   => 'required',
            'zip'     => 'required',
        ]);

        $cartItems = [];
        $total = 0;
        $sharedCart = null;
        $isShared = false;
        $finalTotal = 0;

        /*
    |--------------------------------------------------------------------------
    | SHARED CART
    |--------------------------------------------------------------------------
    */

        if ($token) {

            $sharedCart = SharedCart::with('items.variant.product.mainImage')
                ->where('token', $token)
                ->where('status', 'locked')
                ->firstOrFail();

            $isShared = true;

            foreach ($sharedCart->items as $item) {

                $variant = $item->variant;

                if (!$variant) {
                    continue;
                }

                $price = $variant->price;

                $qty = $item->quantity;

                $total += ($price * $qty);

                $cartItems[] = [
                    'variant_id' => $variant->id,
                    'quantity'   => $qty,
                    'price'      => $price,
                ];
            }

            /*
        |--------------------------------------------------------------------------
        | APPLY DISCOUNT
        |--------------------------------------------------------------------------
        */

            $finalTotal = $total;
        }

        /*
    |--------------------------------------------------------------------------
    | NORMAL CART
    |--------------------------------------------------------------------------
    */ else {
            $cart = session('cart');

            if (!$cart || count($cart) == 0) {

                return redirect()
                    ->route('cart')
                    ->with('error', 'Cart is empty');
            }

            foreach ($cart as $item) {

                $total += $item['price'] * $item['quantity'];

                $cartItems[] = [
                    'variant_id' => $item['variant_id'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                ];
            }

            $finalTotal = $total;
        }

        /*
    |--------------------------------------------------------------------------
    | CREATE ORDER
    |--------------------------------------------------------------------------
    */
        $paymentIntentId = $request->payment_intent_id;

        if (!$paymentIntentId) {
            return back()->with('error', 'Payment not completed.');
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $paymentIntent = PaymentIntent::retrieve($paymentIntentId);

        if ($paymentIntent->status !== 'succeeded') {
            return back()->with('error', 'Payment not successful.');
        }

        if ((int) $paymentIntent->amount !== (int) round($finalTotal * 100)) {
            return back()->with('error', 'Payment amount is invalid.');
        }

        $existingOrder = Order::where('payment_intent_id', $paymentIntentId)->first();
        if ($existingOrder) {
            return redirect()
                ->route('index')
                ->with('notify_success', 'Order has already been processed.');
        }

        // $userId = auth()->check() ? auth()->id() : null;

        $order = DB::transaction(function () use ($cartItems, $finalTotal, $request, $paymentIntentId, $isShared, $sharedCart) {
            $order = Order::create([
            // 'user_id' => $userId,

            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
            'apartment' => $request->apartment,
            'city'    => $request->city,
            'state'   => $request->state,
            'zip'     => $request->zip,
            'notes'   => $request->notes,

            'total'   => $finalTotal,
            'status'  => 'paid',

            // 🔥 Stripe fields
            'payment_method' => 'stripe',
            'payment_intent_id' => $paymentIntentId,
            'transaction_id' => $paymentIntentId,
            'paid_at' => now(),

            'professional_id' => $isShared ? $sharedCart->professional_id : null,
            'shared_cart_id'  => $isShared ? $sharedCart->id : null,
            'is_shared_cart'  => $isShared ? 1 : 0,
            ]);

        /*
    |--------------------------------------------------------------------------
    | CREATE ORDER ITEMS + UPDATE STOCK
    |--------------------------------------------------------------------------
    */

            foreach ($cartItems as $item) {

            OrderItem::create([
                'order_id'           => $order->id,
                'product_variant_id' => $item['variant_id'],
                'quantity'           => $item['quantity'],
                'price'              => $item['price'],
            ]);

                ProductVariant::where('id', $item['variant_id'])
                    ->decrement('stock', $item['quantity']);
            }

        /*
    |--------------------------------------------------------------------------
    | PROFESSIONAL POINTS SYSTEM
    |--------------------------------------------------------------------------
    */

            if ($isShared) {

            /*
        |--------------------------------------------------------------------------
        | EARN POINTS
        |--------------------------------------------------------------------------
        */

            $earnRate = config('points.earn_rate', 0.5);

            $earnPoints = floor($finalTotal * $earnRate);

                if ($earnPoints > 0) {

                    PointsTransaction::create([
                        'professional_id' => $sharedCart->professional_id,
                        'points'          => $earnPoints,
                        'type'            => 'earn',
                        'reference'       => 'order_' . $order->id,
                    ]);
                }

            /*
        |--------------------------------------------------------------------------
        | SPEND POINTS
        |--------------------------------------------------------------------------
        */

            /*
        |--------------------------------------------------------------------------
        | MARK CART AS USED
        |--------------------------------------------------------------------------
        */

                $sharedCart->update([
                'status'            => 'used',
                'points_used'       => 0,
                'discount_percent'  => 0,
                'is_paid'           => 1,
                'is_locked'         => 1,
                'paid_at'           => now(),
                ]);

                $sharedCart->items()->update([
                    'status' => 'paid',
                    'is_paid' => true,
                    'order_id' => $order->id,
                    'payment_intent_id' => $paymentIntentId,
                    'paid_at' => now(),
                ]);
            }

            return $order;
        });

        /*
    |--------------------------------------------------------------------------
    | CLEAR SESSION CART
    |--------------------------------------------------------------------------
    */

        session()->forget('cart');

        return redirect()
            ->route('index')
            ->with('notify_success', 'Order placed successfully!');
    }

    public function placeProfessionalOrder(Request $request)
    {
        abort_unless(auth()->check()
            && auth()->user()->role_id === User::ROLE_PROFESSIONAL
            && (int) auth()->user()->verified_status === 1, 403);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'zip' => 'required',
        ]);

        $sharedCart = SharedCart::with('items.variant')
            ->where('professional_id', auth()->id())
            ->where('status', 'active')
            ->firstOrFail();

        $cartItems = [];
        $subtotal = 0;

        foreach ($sharedCart->items as $item) {
            $variant = $item->variant;

            if (!$variant) {
                continue;
            }

            $price = $variant->getProfessionalPrice();
            $subtotal += $price * $item->quantity;
            $cartItems[] = [
                'variant_id' => $variant->id,
                'quantity' => $item->quantity,
                'price' => $price,
            ];
        }

        $pointsUsed = (int) $sharedCart->points_used;
        abort_if($pointsUsed > PointsHelper::balance(auth()->id()), 422, 'Not enough points.');
        $finalTotal = PointsDiscountHelper::calculateFinalTotal($subtotal, $pointsUsed);

        $paymentIntentId = $request->payment_intent_id;
        if (!$paymentIntentId) {
            return back()->with('error', 'Payment not completed.');
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));
        $paymentIntent = PaymentIntent::retrieve($paymentIntentId);

        if ($paymentIntent->status !== 'succeeded'
            || (int) $paymentIntent->amount !== (int) round($finalTotal * 100)) {
            return back()->with('error', 'Payment amount or status is invalid.');
        }

        $existingOrder = Order::where('payment_intent_id', $paymentIntentId)->first();
        if ($existingOrder) {
            return redirect()
                ->route('index')
                ->with('notify_success', 'Order has already been processed.');
        }

        $order = DB::transaction(function () use ($cartItems, $finalTotal, $request, $paymentIntentId, $sharedCart, $pointsUsed) {
            $order = Order::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'apartment' => $request->apartment,
            'city' => $request->city,
            'state' => $request->state,
            'zip' => $request->zip,
            'notes' => $request->notes,
            'total' => $finalTotal,
            'status' => 'paid',
            'payment_method' => 'stripe',
            'payment_intent_id' => $paymentIntentId,
            'transaction_id' => $paymentIntentId,
            'paid_at' => now(),
            'professional_id' => auth()->id(),
            'shared_cart_id' => $sharedCart->id,
            'is_shared_cart' => false,
            ]);

            foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_variant_id' => $item['variant_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);

                ProductVariant::whereKey($item['variant_id'])
                    ->decrement('stock', $item['quantity']);
            }

            if ($pointsUsed > 0) {
                PointsTransaction::create([
                    'professional_id' => auth()->id(),
                    'points' => $pointsUsed,
                    'type' => 'spend',
                    'reference' => 'order_' . $order->id,
                ]);
            }

            $sharedCart->update([
                'status' => 'used',
                'points_used' => 0,
                'discount_percent' => 0,
                'is_paid' => 1,
                'is_locked' => 1,
                'paid_at' => now(),
            ]);

            $sharedCart->items()->update([
                'status' => 'paid',
                'is_paid' => true,
                'order_id' => $order->id,
                'payment_intent_id' => $paymentIntentId,
                'paid_at' => now(),
            ]);

            return $order;
        });

        return redirect()
            ->route('index')
            ->with('notify_success', 'Order placed successfully!');
    }

   public function createPaymentIntent(Request $request)

    {

        // Set Stripe Secret Key
        Stripe::setApiKey(config('services.stripe.secret'));

        // Validate amount

        $amount = floatval($request->total);

        if (!$amount || $amount <= 0) {

            return response()->json([

                'error' => 'Invalid amount'

            ], 400);

        }

        try {

            // Create Payment Intent

            $intent = PaymentIntent::create([

                'amount' => intval($amount * 100), // cents

                'currency' => 'usd',

                'automatic_payment_methods' => [

                    'enabled' => true,

                ],

            ]);

            return response()->json([

                'clientSecret' => $intent->client_secret

            ]);

        } catch (\Exception $e) {

            return response()->json([

                'error' => $e->getMessage()

            ], 500);

        }

    }


}
