<?php

namespace App\Http\Controllers\Professionals;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\SharedCart;
use App\Models\SharedCartItem;
use Illuminate\Support\Facades\DB;
use App\Models\PointsTransaction;
use App\Helpers\PointsHelper;
use App\Helpers\PointsDiscountHelper;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Brand;


class ProfessionalCartController extends Controller
{
    public function __construct()
    {
        $categories = ProductCategory::with('subcategories')->get();


        $product = Product::latest()->first(); // ✅ single product
        view()->share('product', $product);
        View()->share('categories', $categories);
        $brands = Brand::all();
        view()->share('brands', $brands);
    }
    //
    public function index()
    {
        $points = PointsHelper::balance(auth()->id());
        $carts = SharedCart::where('professional_id', auth()->id())
            ->where('status', '!=', 'archived')
            ->withCount(['items as active_items_count' => function ($query) {
                $query->where('is_paid', false);
            }])
            ->latest('id')
            ->get();
        $cart = $carts->firstWhere('status', 'active') ?: $carts->first();

        return view('professionals.cart', [
            'cartMode' => 'professional',
            'cartStatus' => $cart?->status,
            'shareLink' => $cart?->share_link,
            'carts' => $carts,
        ], compact('points'));
    }

    public function createCart()
    {
        $cart = SharedCart::create([
            'professional_id' => auth()->id(),
            'token' => (string) Str::uuid(),
            'status' => 'active',
            'points_used' => 0,
            'discount_percent' => 0,
        ]);

        return redirect()
            ->route('professional.cart')
            ->with('notify_success', 'New cart created.');
    }

    public function archiveCart(SharedCart $cart)
    {
        abort_unless($cart->professional_id === auth()->id(), 403);

        if ($cart->status === 'active') {
            return back()->with('notify_error', 'An active cart cannot be archived.');
        }

        $cart->update(['status' => 'archived']);

        return redirect()
            ->route('professional.cart')
            ->with('notify_success', 'Cart archived.');
    }

    public function checkout()
    {
        $cart = SharedCart::with('items.variant.product.mainImage')
            ->where('professional_id', auth()->id())
            ->where('status', 'active')
            ->firstOrFail();

        $subtotal = 0;
        $items = [];

        foreach ($cart->items as $item) {
            $variant = $item->variant;

            if (!$variant || !$variant->product) {
                continue;
            }

            $price = $variant->getProfessionalPrice();
            $subtotal += $price * $item->quantity;

            $items[] = [
                'name' => $variant->product->name,
                'image' => $variant->product->mainImage
                    ? asset('storage/' . $variant->product->mainImage->url)
                    : null,
                'price' => $price,
                'quantity' => $item->quantity,
                'color' => $variant->color ?? null,
                'size' => $variant->size ?? null,
            ];
        }

        $discount = PointsDiscountHelper::calculateDiscountAmount($subtotal, $cart->points_used);

        return view('checkout', [
            'cart' => $items,
            'subtotal' => $subtotal,
            'cartTotal' => PointsDiscountHelper::calculateFinalTotal($subtotal, $cart->points_used),
            'discount' => $discount,
            'isShared' => false,
            'isProfessionalPurchase' => true,
            'checkoutAction' => route('professional.checkout.store'),
            'availablePoints' => PointsHelper::balance(auth()->id()),
            'pointsUsed' => (int) $cart->points_used,
        ]);
    }

    public function applyCheckoutPoints(Request $request)
    {
        $request->validate([
            'points' => 'required|integer|min:1',
        ]);

        $cart = SharedCart::where('professional_id', auth()->id())
            ->where('status', 'active')
            ->latest('id')
            ->firstOrFail();

        $available = PointsHelper::balance(auth()->id());

        if ($request->integer('points') > $available) {
            return response()->json([
                'message' => 'Not enough points.',
            ], 422);
        }

        $points = $request->integer('points');
        $cart->update([
            'points_used' => $points,
            'discount_percent' => PointsDiscountHelper::calculateDiscountPercent($points),
        ]);

        return response()->json([
            'status' => 'success',
            'points' => $points,
            'discount_percent' => PointsDiscountHelper::calculateDiscountPercent($points),
        ]);
    }

    public function removeCheckoutPoints()
    {
        $cart = SharedCart::where('professional_id', auth()->id())
            ->where('status', 'active')
            ->firstOrFail();

        $cart->update([
            'points_used' => 0,
            'discount_percent' => 0,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function pointsBalance()
    {
        return response()->json([
            'points' => PointsHelper::balance(auth()->id())
        ]);
    }

    // âœ… Generate Link
    public function generateLink(Request $request)
    {
        $cart = SharedCart::with('items.variant')
            ->where('professional_id', auth()->id())
            ->where('status', 'active')
            ->latest('id')
            ->first();

        if (!$cart || $cart->items->count() == 0) {

            return response()->json([
                'status' => 'error',
                'message' => 'Cart is empty'
            ]);
        }

        $pointsUsed = $cart->points_used;

        $total = 0;

        foreach ($cart->items as $item) {

            $price = $item->variant->price;

            $total += $price * $item->quantity;
        }

        $cart->update([
            'discount_percent' => 0,
            'points_used' => 0,
            'status' => 'locked',
            'locked_at' => now()
        ]);

        $link = url('/shared-cart/' . $cart->token);

        $cart->update([
            'share_link' => $link
        ]);

        return response()->json([
            'status' => 'success',
            'link' => $link,
            'cart_id' => $cart->id,
            'discount_amount' => 0,
            'final_total' => $total
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ]);

        $user = auth()->user();

        $cart = SharedCart::where('professional_id', $user->id)
            ->where('status', 'active')
            ->latest('id')
            ->first();

        if (!$cart) {
            $cart = SharedCart::create([
                'professional_id' => $user->id,
                'token' => (string) Str::uuid(),
                'status' => 'active',
                'points_used' => 0,
                'discount_percent' => 0,
            ]);
        }

        $item = SharedCartItem::where('shared_cart_id', $cart->id)
            ->where('variant_id', $request->variant_id)
            ->first();

        if ($item) {
            $item->increment('quantity', $request->quantity);
        } else {
            SharedCartItem::create([
                'shared_cart_id' => $cart->id,
                'variant_id' => $request->variant_id,
                'quantity' => $request->quantity
            ]);
        }

        return response()->json([
            'status' => 'success'
        ]);
    }
    public function show($token)
    {
        $cart = SharedCart::with('items.product')
            ->where('token', $token)
            ->firstOrFail();

        return response()->json($cart);
    }



    public function current()
    {
        $cart = SharedCart::with([
            'items' => function ($query) {
                $query->where('is_paid', false)
                    ->with('variant.product.mainImage');
            }
        ])
            ->where('professional_id', auth()->id())
            ->whereIn('status', ['active', 'locked'])
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->latest('id')
            ->first();

        if (!$cart) {

            return response()->json([
                'items' => [],
                'cart_total' => 0,
                'subtotal' => 0,
                'discount_percent' => 0,
                'discount_amount' => 0,
                'final_total' => 0,
                'status' => 'active'
            ]);
        }

        $items = $cart->items->map(function ($item) {

            $variant = $item->variant;

            if (!$variant) {
                return null;
            }

            $product = $variant->product;

            $price = $variant->getProfessionalPrice();

            return [
                'variant_id' => $variant->id,

                'quantity' => $item->quantity,

                'price' => $price,

                'product' => [
                    'name' => $product->name,

                    'price' => $price,

                    'main_image' => $product->mainImage
                        ? $product->mainImage->url
                        : null
                ]
            ];
        })->filter()->values();

        /*
    |--------------------------------------------------------------------------
    | TOTALS
    |--------------------------------------------------------------------------
    */

        $subtotal = $items->sum(function ($i) {
            return $i['price'] * $i['quantity'];
        });

        $discountPercent = $cart->discount_percent ?? 0;

        $discountAmount =
            ($subtotal * $discountPercent) / 100;

        $finalTotal =
            max($subtotal - $discountAmount, 0);

        return response()->json([

            'items' => $items,

            'subtotal' => round($subtotal, 2),

            'discount_percent' => round($discountPercent, 2),

            'discount_amount' => round($discountAmount, 2),

            'final_total' => round($finalTotal, 2),

            'cart_total' => round($finalTotal, 2),

            'points_used' => $cart->points_used,
            'share_link' => $cart->share_link,

            'status' => $cart->status,
        ]);
    }

    public function data()
    {
        $cart = SharedCart::where('professional_id', auth()->id())
            ->where('status', 'active')
            ->latest('id')
            ->with([
                'items' => function ($query) {
                    $query->where('is_paid', false)
                        ->with('variant.product.mainImage');
                }
            ])
            ->first();

        if (!$cart) {
            return response()->json([
                'cart' => [],
                'cart_count' => 0,
                'cart_total' => 0
            ]);
        }

        $items = $cart->items->map(function ($item) {
            $variant = $item->variant;
            $product = $variant->product;

            return [
                'variant_id' => $variant->id,
                'name' => $product->name,
                'price' => $variant->getProfessionalPrice(),
                'quantity' => $item->quantity,
                'image' => $product->mainImage
                    ? asset('storage/' . $product->mainImage->url)
                    : ''
            ];
        });

        return response()->json([
            'cart' => $items,
            'cart_count' => $items->sum('quantity'),
            'cart_total' => $items->sum(fn($i) => $i['price'] * $i['quantity'])
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = SharedCart::where('professional_id', auth()->id())
            ->where('status', 'active')
            ->firstOrFail();

        $item = SharedCartItem::where('shared_cart_id', $cart->id)
            ->where('variant_id', $request->variant_id)
            ->firstOrFail();

        $item->quantity = $request->quantity;
        $item->save();

        return response()->json(['status' => 'updated']);
    }

    public function remove(Request $request)
{
    $request->validate([
        'variant_id' => 'required|integer',
    ]);

    $cart = SharedCart::where('professional_id', auth()->id())
        ->whereIn('status', ['active', 'locked'])
        ->first();

    if (!$cart) {
        return response()->json([
            'status' => 'error',
            'message' => 'Active cart not found.'
        ], 404);
    }

    if ($cart->status !== 'active') {
        return response()->json([
            'status' => 'error',
            'message' => 'This cart is locked and cannot be changed.'
        ], 409);
    }

    $deleted = SharedCartItem::where('shared_cart_id', $cart->id)
        ->where('variant_id', $request->variant_id)
        ->delete();

    if ($deleted === 0) {
        return response()->json([
            'status' => 'error',
            'message' => 'Cart item not found.'
        ], 404);
    }

    return response()->json([
        'status' => 'removed',
        'message' => 'Item removed successfully.'
    ]);
}

    public function shared_checkout($token)
    {
        // Load cart safely (no unexpected 404 crash)
        $cart = SharedCart::with('items.variant.product.mainImage')
            ->where('token', $token)
            ->where('status', 'locked')
            ->first();

        // If cart not found
        if (!$cart) {
            return abort(404, 'Shared cart not found or expired.');
        }

        $subtotal = 0;
        $items = [];

        foreach ($cart->items as $item) {

            $variant = $item->variant;

            // Safety check (prevents crash if relation missing)
            if (!$variant || !$variant->product) {
                continue;
            }

            $product = $variant->product;

            $price = $variant->price;

            $subtotal += $price * $item->quantity;

            $items[] = [
                'name' => $product->name,
                'image' => $product->mainImage
                    ? asset('storage/' . $product->mainImage->url)
                    : null,
                'price' => $price,
                'quantity' => $item->quantity,
                'color' => $variant->color ?? null,
                'size' => $variant->size ?? null,
            ];
        }

        // Discount calculation (safe float handling)
        $discount = 0;
        $total = $subtotal;

        return view('cart.share-checkout', [
            'cart' => $items,
            'cartTotal' => $total,
            'discount' => $discount,
            'subtotal' => $subtotal,
            'isShared' => true,
            'token' => $token,
        ]);
    }

    public function shareCart($token)
    {



        $cart = SharedCart::with('items.variant.product.mainImage')
            ->where('token', $token)
            ->where('status', 'locked')
            ->firstOrFail();

        $subtotal = 0;

        $items = $cart->items->map(function ($item) use (&$subtotal) {

            $price = $item->variant->price;
            $line = $price * $item->quantity;

            $subtotal += $line;

            return [
                'name' => $item->variant->product->name,
                'image' => $item->variant->product->mainImage
                    ? asset('storage/' . $item->variant->product->mainImage->url)
                    : '',
                'price' => $price,
                'quantity' => $item->quantity,
                'color' => $item->variant->color ?? null,
                'size' => $item->variant->size ?? null,
            ];
        });

        $discount = 0;
        $total = $subtotal;

        return view('cart.share-cart', [
            'cart' => $items,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'cartModel' => $cart
        ]);
    }
}
