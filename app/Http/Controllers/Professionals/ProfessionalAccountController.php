<?php

namespace App\Http\Controllers\Professionals;

use App\Helpers\PointsHelper;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PointsTransaction;
use App\Models\ProfessionalProfile;
use App\Models\SharedCart;
use App\Models\User;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfessionalAccountController extends Controller
{
    public function __construct()
    {
        view()->share('categories', ProductCategory::with('subcategories')->get());
        view()->share('brands', Brand::all());
        view()->share('product', Product::latest()->first());
    }

    public function dashboard()
    {
        $user = auth()->user();
        $orders = $this->ownOrders($user);
        $sharedSales = $this->referredOrders($user);
        $points = $this->pointSummary($user);
        $orderCount = (clone $orders)->count();
        $cartStats = [
            'active' => (clone $this->cartQuery($user))->where('status', 'active')->count(),
            'completed' => (clone $this->cartQuery($user))->where('status', 'used')->count(),
        ];
        $recentOrders = $orders->with('items.variant.product')->latest()->take(5)->get();
        $recentCarts = $this->cartQuery($user)->latest()->take(5)->get();

        return view('professionals.account.dashboard', compact(
            'user', 'orders', 'orderCount', 'sharedSales', 'points', 'recentOrders', 'recentCarts', 'cartStats'
        ));
    }

    public function orders()
    {
        $orders = $this->ownOrders(auth()->user())
            ->with('items.variant.product')
            ->latest()
            ->paginate(12);

        return view('professionals.account.orders', compact('orders'));
    }

    public function order(Order $order)
    {
        abort_unless((int) $order->user_id === (int) auth()->id()
            && (int) $order->is_shared_cart === 0, 404);

        $order->load('items.variant.product', 'sharedCart');

        return view('professionals.account.order', compact('order'));
    }

    public function carts(Request $request)
    {
        $status = $request->string('status')->toString();
        $allowed = ['active', 'locked', 'used', 'archived'];
        $query = $this->cartQuery(auth()->user());

        if (in_array($status, $allowed, true)) {
            $query->where('status', $status);
        }

        $carts = $query->latest()->paginate(12)->withQueryString();

        return view('professionals.account.carts', compact('carts', 'status'));
    }

    public function cards(Request $request)
    {
        $status = $request->string('status')->toString();
        $carts = $this->cartQuery(auth()->user())
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('professionals.account.cards', compact('carts', 'status'));
    }

    public function points()
    {
        $user = auth()->user();
        $transactions = $user->pointsTransactions()->latest()->paginate(20);
        $points = $this->pointSummary($user);

        return view('professionals.account.points', compact('transactions', 'points'));
    }

    public function settings()
    {
        $user = auth()->user()->load('professionalProfile');

        return view('professionals.account.settings', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $profile = $user->professionalProfile ?: new ProfessionalProfile(['user_id' => $user->id]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'first_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'business_name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'state' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $profile->fill(collect($validated)->except(['name', 'email'])->all());
        $profile->user_id = $user->id;
        $profile->save();

        return back()->with('notify_success', 'Account details updated.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        auth()->user()->update(['password' => Hash::make($validated['password'])]);

        return back()->with('notify_success', 'Password changed successfully.');
    }

    private function ownOrders(User $user)
    {
        return Order::query()
            ->where('user_id', $user->id)
            ->where('is_shared_cart', false);
    }

    private function referredOrders(User $user)
    {
        return Order::query()
            ->where('professional_id', $user->id)
            ->where('is_shared_cart', true);
    }

    private function cartQuery(User $user)
    {
        return SharedCart::query()
            ->where('professional_id', $user->id)
            ->with(['items.variant.product', 'orders'])
            ->withCount('items');
    }

    private function pointSummary(User $user): array
    {
        $transactions = $user->pointsTransactions();

        return [
            'balance' => PointsHelper::balance($user->id),
            'earned' => (int) (clone $transactions)->where('type', 'earn')->sum('points'),
            'used' => (int) (clone $transactions)->where('type', 'spend')->sum('points'),
            'adjusted' => (int) (clone $transactions)->where('type', 'adjust')->sum('points'),
        ];
    }
}
