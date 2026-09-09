@extends('professionals.account.layout')
@section('account-title', 'My Account')
@section('account-content')
<div class="account-panel" style="margin-top:0">
    <p class="eyebrow">Overview</p>
    <h2>Welcome back, {{ $user->professionalProfile?->first_name ?: $user->name }}</h2>
    <p class="account-note">Keep track of your professional purchases, client carts, and rewards in one place.</p>
</div>
<div class="account-grid" style="margin-top:20px">
    <div class="account-stat"><small>Available points</small><strong>{{ number_format($points['balance']) }}</strong><span>{{ number_format($points['earned']) }} earned</span></div>
    <div class="account-stat"><small>My orders</small><strong>{{ $orderCount }}</strong><span>Professional purchases</span></div>
    <div class="account-stat"><small>Shared sales</small><strong>{{ $sharedSales->count() }}</strong><span>${{ number_format($sharedSales->sum('total'), 2) }} referred</span></div>
    <div class="account-stat"><small>Active carts</small><strong>{{ $cartStats['active'] }}</strong><span>{{ $cartStats['completed'] }} completed purchases</span></div>
</div>
<div class="account-columns">
    <section class="account-panel">
        <div class="account-panel__heading"><h2>Recent orders</h2><a class="account-link" href="{{ route('professional.account.orders') }}">View all</a></div>
        @forelse ($recentOrders as $order)
            <div class="account-list-item"><strong>#{{ $order->id }} · ${{ number_format($order->total, 2) }}</strong><small>{{ $order->created_at->format('M d, Y') }} · {{ ucfirst($order->status ?: 'paid') }}</small></div>
        @empty
            <div class="account-empty">Your orders will appear here once you make a purchase.</div>
        @endforelse
    </section>
    <section class="account-panel">
        <div class="account-panel__heading"><h2>Recent shared carts</h2><a class="account-link" href="{{ route('professional.account.carts') }}">View all</a></div>
        @forelse ($recentCarts as $cart)
            <div class="account-list-item"><strong>Cart #{{ $cart->id }} · {{ ucfirst($cart->status) }}</strong><small>{{ $cart->created_at->format('M d, Y') }} · {{ $cart->items_count }} products</small></div>
        @empty
            <div class="account-empty">You haven't created any shared carts yet.</div>
        @endforelse
    </section>
</div>
<section class="account-panel">
    <div class="account-panel__heading"><h2>Points summary</h2><a class="account-link" href="{{ route('professional.account.points') }}">View activity</a></div>
    <div class="account-grid">
        <div><small>Total earned</small><strong>{{ number_format($points['earned']) }}</strong></div>
        <div><small>Total redeemed</small><strong>{{ number_format($points['used']) }}</strong></div>
        <div><small>Adjustments</small><strong>{{ number_format($points['adjusted']) }}</strong></div>
        <div><small>Available now</small><strong>{{ number_format($points['balance']) }}</strong></div>
    </div>
</section>
<section class="account-panel">
    <div class="account-actions">
        <a class="account-button" href="{{ route('professional.cart') }}">Create new cart</a>
        <a class="account-button account-button--light" href="{{ route('professional.account.settings') }}">Account settings</a>
        <a class="account-button account-button--light" href="{{ route('professional.account.cards') }}">My cards</a>
    </div>
</section>
@endsection
