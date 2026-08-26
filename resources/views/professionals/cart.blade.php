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

                    <button class="btn btn-primary" id="generate-link-btn">
                        Generate Share Link
                    </button>

                    <div class="points-box">

                        <p>
                            Available Points: <strong id="available-points">0</strong>
                        </p>

                        <input type="number" id="use-points" placeholder="Enter points">

                        <button class="apply-points-btn">Apply Points</button>
                        <button class="remove-points-btn">Remove</button>

                        <p>
                            Discount: <strong id="discount-percent">0%</strong>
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
    <script></script>
    <script>
$(document).on('click', '.remove-cart-item', function () {

    const button = $(this);

    const cartItem = button.closest('.cart-item');

    const variantId = parseInt(
        cartItem.attr('data-variant-id'),
        10
    );

    console.log('REMOVING VARIANT ID:', variantId);

    if (isNaN(variantId) || variantId <= 0) {

        Swal.fire({
            icon: 'error',
            title: 'Invalid Variant',
            text: 'The product variant ID is missing or invalid.'
        });

        return;
    }

    Swal.fire({
        title: 'Remove Item?',
        text: 'Are you sure you want to remove this item from your cart?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Remove',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then(function (result) {

        if (!result.isConfirmed) {
            return;
        }

        button.prop('disabled', true);

        $.ajax({

            url: "{{ url('professional/cart/remove') }}",

            type: "POST",

            data: {
                _token: "{{ csrf_token() }}",
                variant_id: variantId
            },

            success: function (response) {

                console.log('REMOVE RESPONSE:', response);

                if (response.status === 'removed') {

                    Swal.fire({
                        icon: 'success',
                        title: 'Removed!',
                        text: 'Item removed from your cart.',
                        timer: 1200,
                        showConfirmButton: false
                    });

                    // Reload cart from database
                    loadCartPage();

                } else {

                    button.prop('disabled', false);

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message ||
                            'Unable to remove item.'
                    });
                }
            },

            error: function (xhr) {

                console.log('REMOVE ERROR:', xhr.responseText);

                button.prop('disabled', false);

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: xhr.responseJSON?.message ||
                        'Unable to remove item.'
                });
            }

        });

    });

});
</script>
@endsection
