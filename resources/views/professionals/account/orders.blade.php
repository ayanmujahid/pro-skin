@extends('professionals.account.layout')
@section('account-title', 'My Orders')
@section('account-content')
<section class="account-panel" style="margin-top:0">
    <div class="account-panel__heading"><h2>Professional purchases</h2><span class="account-note">{{ $orders->total() }} total</span></div>
    @if ($orders->count())
        <div style="overflow:auto"><table class="account-table"><thead><tr><th>Order</th><th>Date</th><th>Products</th><th>Amount</th><th>Payment</th><th></th></tr></thead><tbody>
        @foreach ($orders as $order)
            <tr><td>#{{ $order->id }}</td><td>{{ $order->created_at->format('M d, Y') }}</td><td class="account-products">@foreach ($order->items as $item)<strong>{{ $item->variant?->product?->name ?: 'Product' }}</strong>{{ $item->quantity }} × ${{ number_format($item->price, 2) }}<br>@endforeach</td><td>${{ number_format($order->total, 2) }}</td><td><span class="account-badge account-badge--success">{{ ucfirst($order->status ?: 'paid') }}</span><br><small>{{ $order->payment_intent_id ?: 'Stripe' }}</small></td><td><a class="account-link" href="{{ route('professional.account.orders.show', $order) }}">View</a></td></tr>
        @endforeach
        </tbody></table></div>
        <div class="account-pagination">{{ $orders->links() }}</div>
    @else
        <div class="account-empty">Your orders will appear here once you make a purchase.</div>
    @endif
</section>
@endsection
