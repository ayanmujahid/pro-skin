@extends('layouts.main')
@section('content')
    <section class="collection-banner text-center">
        <h2>YOUR SHOPPING CART</h2>
        <p>Home / Shampoo</p>
    </section>

    <section class="cart-section">
        <div class="cart-container">

            <!-- LEFT SIDE - PRODUCTS -->


            <!-- Product 1 -->
            <div class="cart-products">

                <h2>Products</h2>

                <form action="{{ route('professional.cart.create') }}" method="POST" class="mb-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary">+ Add New Cart</button>
                </form>

                <div id="cart-page-items" data-variant-id="${item.variant_id}"></div>
                

            </div>

            <!-- Product 2 -->




            <!-- RIGHT SIDE - ORDER SUMMARY -->
            <div class="order-summary">

                <h2>Order Summary</h2>

                <p class="subtotal">Subtotal : $<span id="summary-subtotal">0</span></p>
                <p class="saving">You're saving : $<span id="summary-saving">0</span></p>

                {{-- <button class="note-btn">Add a note to your order</button> --}}

                {{-- <p class="shipping-text">
                    Shipping, taxes, and discounts will be calculated at checkout.
                </p>

                <button class="checkout-btn">Checkout</button>

                <button class="shipping-btn">
                    Get shipping estimates ▼
                </button>

                <input type="text" placeholder="Enter Discount Code" class="discount-input">
                <button class="apply-btn">Apply</button> --}}


                <div class="professional-actions">

                    @if (isset($carts) && $carts->isNotEmpty())
                        <div class="cart-list mb-3">
                            @foreach ($carts as $availableCart)
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <span>
                                        Cart #{{ $availableCart->id }}
                                        <small class="text-muted">{{ ucfirst($availableCart->status) }}</small>
                                    </span>
                                    @if ($availableCart->status !== 'active')
                                        <form action="{{ route('professional.cart.archive', $availableCart) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">Archive</button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <button class="btn btn-primary" id="generate-link-btn" @disabled(($cartStatus ?? null) !== 'active')>
                        Generate Share Link
                    </button>

                    <a href="{{ route('professional.checkout') }}" id="self-checkout-link"
                        class="btn btn-outline-primary {{ ($cartStatus ?? null) !== 'active' ? 'd-none' : '' }}">
                        Buy for myself
                    </a>

                    <div id="shared-link-container" class="mt-2 {{ ($cartStatus ?? null) === 'locked' ? '' : 'd-none' }}">
                        @if ($shareLink)
                            <a href="{{ $shareLink }}" target="_blank" rel="noopener">Open client share link</a>
                        @endif
                    </div>

                    <div class="points-box">

                        <p>
                            Available Points: <strong id="available-points">0</strong>
                        </p>

                    </div>

                </div>

            </div>




        </div>
    </section>
@endsection
@section('css')
    <style type="text/css">
        /*in page css here*/
    </style>
@endsection
@section('js')
    <script>
        window.professionalCartRemoveUrl = @json(route('professional.cart.remove'));
        window.professionalGenerateLinkUrl = @json(route('professional.generate-link'));
    </script>
@endsection
