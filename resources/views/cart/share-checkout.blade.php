@extends('layouts.main')
@section('content')
    <section class="collection-banner text-center">
        <h2>CHECKOUT</h2>
        <p>Home / Shampoo</p>
    </section>


    <div class="amiy-checkout-wrapper">

        <div class="amiy-checkout-container">

            <!-- LEFT -->
            <div class="amiy-checkout-left">

                <form action="{{ route('place.order', $token) }}" method="POST">
                    @csrf
                    <input type="hidden" name="shared_token" value="{{ $token }}">

                    <h2 class="amiy-section-title">Contact</h2>

                    <input class="amiy-checkout-input" id="email" type="email" name="email" placeholder="Email"
                        required>

                    <label class="amiy-checkout-checkbox">
                        <input type="checkbox"> Email me with news and offers
                    </label>

                    <h2 class="amiy-section-title amiy-mt-30">Delivery</h2>

                    <select class="amiy-checkout-select" name="country">
                        <option>United States</option>
                        <option>Canada</option>
                        <option>UK</option>
                    </select>

                    <div class="amiy-checkout-row">
                        <input class="amiy-checkout-input" type="text" name="name" placeholder="Full Name">
                        <input class="amiy-checkout-input" type="text" name="phone" id="phone" placeholder="Phone">
                    </div>

                    <input class="amiy-checkout-input" type="text" name="address" placeholder="Address">

                    <input class="amiy-checkout-input" type="text" name="apartment" placeholder="Apartment, suite, etc">

                    <div class="amiy-checkout-row">
                        <input class="amiy-checkout-input" type="text" name="city" placeholder="City">
                        <input class="amiy-checkout-input" type="text" name="state" placeholder="State">
                        <input class="amiy-checkout-input" type="text" name="zip" placeholder="ZIP code">
                    </div>

                    <label class="amiy-checkout-checkbox">
                        <input type="checkbox"> Save this information for next time
                    </label>

                    <h2 class="amiy-section-title amiy-mt-30">Shipping Method</h2>

                    <div class="amiy-shipping-box">
                        Enter your shipping address to view available shipping methods.
                    </div>

                    <h2 class="amiy-section-title amiy-mt-30">Payment</h2>

                    <div class="amiy-payment-box">

                        <label class="amiy-payment-option">
                            <input type="radio" name="payment_method" value="card" checked>
                            Credit Card
                        </label>

                        {{-- <div class="amiy-card-fields">
                            <input class="amiy-checkout-input" type="text" placeholder="Card number">

                            <div class="amiy-checkout-row">
                                <input class="amiy-checkout-input" type="text" placeholder="Expiration date (MM/YY)">
                                <input class="amiy-checkout-input" type="text" placeholder="Security code">
                            </div>

                            <input class="amiy-checkout-input" type="text" placeholder="Name on card">
                        </div> --}}

                        <h2 class="amiy-section-title amiy-mt-30">Payment</h2>

                        <div id="payment-element" style="padding:15px;border:1px solid #ddd;border-radius:8px;"></div>

                        <div id="payment-message" style="color:red;margin-top:10px;"></div>
                        <input type="hidden" id="cart_total" value="{{ $cartTotal }}">

                        {{-- <label class="amiy-payment-option">
                            <input type="radio" name="payment_method" value="cod">
                            Cash on Delivery
                        </label> --}}

                    </div>

                    <button type="button" id="payBtn" class="amiy-pay-btn">
                        Pay now
                    </button>

                </form>

            </div>


            <!-- RIGHT -->
            <div class="amiy-checkout-right">

                <div class="amiy-order-products">

                    @foreach ($cart as $item)
                        <div class="amiy-product-row">

                            <img src="{{ $item['image'] }}">

                            <div class="amiy-product-info">
                                <h4>{{ $item['name'] }}</h4>
                                <small>{{ $item['color'] }} / {{ $item['size'] }}</small>
                                <br>
                                <span>Qty: {{ $item['quantity'] }}</span>
                            </div>

                            <div class="amiy-product-price">
                                ${{ number_format($item['price'] * $item['quantity'], 2) }}
                            </div>

                        </div>
                    @endforeach

                </div>

                <div class="amiy-discount-box">
                    <input class="amiy-checkout-input" id="coupon_code" type="text" placeholder="Discount code">
                    <button id="applyCoupon" class="amiy-pay-btn" style="width:auto;padding:10px 20px;">Apply</button>
                </div>

                <div class="amiy-summary">

                    <div class="amiy-summary-row">
                        <span>Subtotal</span>
                        <span>${{ number_format($cartTotal, 2) }}</span>
                    </div>

                    <div class="amiy-summary-row">
                        <span>Shipping</span>
                        <span>Calculated at next step</span>
                    </div>

                    @if ($isShared)
                        <div class="amiy-summary-row">
                            <span>Discount</span>
                            <span>- $<span id="discount_amount">{{ number_format($discount, 2) }}</span></span>
                        </div>
                    @endif

                    <div class="amiy-summary-total">
                        <span>Total</span>
                        <span>$<span id="final_total">{{ number_format($cartTotal, 2) }}</span></span>
                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection
@section('css')
    <style type="text/css">
        /*in page css here*/
        
    </style>
@endsection
@section('js')
<script src="https://js.stripe.com/v3/"></script>
{{-- <script>
    console.log("STRIPE KEY:", "{{ config('services.stripe.key') }}");
</script>
<script>
    const stripe = Stripe("{{ config('services.stripe.key') }}");
</script> --}}
{{-- <script>
    console.log("STRIPE KEY:", "{{ config('services.stripe.key') }}");
</script> --}}

    <script type="text/javascript">
        (() => {
            /*in page js here*/
        })()
    </script>
    <script>
        $('#applyCoupon').click(function() {

            $.ajax({

                url: '/apply-coupon',

                type: 'POST',

                data: {

                    coupon_code: $('#coupon_code').val(),

                    email: $('#email').val(),

                    phone: $('#phone').val(),

                    _token: $('meta[name="csrf-token"]').attr('content')
                },

                success: function(response) {

                    if (response.status) {

                        $('#discount_amount').text(response.discount);

                        $('#final_total').text(response.final_total);

                        alert(response.message);

                    } else {

                        alert(response.message);
                    }
                }
            });

        });
    </script>
    {{-- <script src="https://js.stripe.com/v3/"></script> --}}

<script>
    const stripe = Stripe("{{ config('services.stripe.key') }}");

    let elements = null;
    let clientSecret = null;

    async function initializeStripe() {

        try {

            const total = document.getElementById('cart_total').value;

            const response = await fetch("/create-payment-intent", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content
                },
                body: JSON.stringify({
                    total: total
                })
            });

            const data = await response.json();

            if (!response.ok || !data.clientSecret) {
                throw new Error(
                    data.message || "Unable to initialize payment."
                );
            }

            clientSecret = data.clientSecret;

            elements = stripe.elements({
                clientSecret: clientSecret
            });

            const paymentElement = elements.create("payment");

            paymentElement.mount("#payment-element");

        } catch (error) {

            console.error("Stripe initialization error:", error);

            document.getElementById('payment-message').innerText =
                error.message || "Unable to initialize payment.";
        }
    }


    document.getElementById('payBtn').addEventListener('click', async function () {

        const button = this;
        const message = document.getElementById('payment-message');
        const form = document.querySelector('form');

        message.innerText = "";

        if (!elements) {
            message.innerText = "Payment form is still loading. Please wait.";
            return;
        }

        // Prevent double payment
        button.disabled = true;
        button.innerText = "Processing...";

        try {

            /*
            |--------------------------------------------------------------------------
            | CONFIRM STRIPE PAYMENT
            |--------------------------------------------------------------------------
            */

            const result = await stripe.confirmPayment({
                elements: elements,
                redirect: "if_required"
            });

            if (result.error) {

                message.innerText = result.error.message;

                button.disabled = false;
                button.innerText = "Pay now";

                return;
            }

            const paymentIntent = result.paymentIntent;

            /*
            |--------------------------------------------------------------------------
            | VERIFY PAYMENT INTENT
            |--------------------------------------------------------------------------
            */

            if (!paymentIntent) {

                message.innerText =
                    "Payment was not completed. Please try again.";

                button.disabled = false;
                button.innerText = "Pay now";

                return;
            }

            if (paymentIntent.status !== "succeeded") {

                message.innerText =
                    "Payment was not completed. Status: " +
                    paymentIntent.status;

                button.disabled = false;
                button.innerText = "Pay now";

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | ADD STRIPE PAYMENT INTENT TO LARAVEL FORM
            |--------------------------------------------------------------------------
            */

            let paymentInput = form.querySelector(
                'input[name="payment_intent_id"]'
            );

            if (!paymentInput) {

                paymentInput = document.createElement("input");

                paymentInput.type = "hidden";
                paymentInput.name = "payment_intent_id";

                form.appendChild(paymentInput);
            }

            paymentInput.value = paymentIntent.id;

            /*
            |--------------------------------------------------------------------------
            | NOW SUBMIT TO placeOrder()
            |--------------------------------------------------------------------------
            */

            form.submit();

        } catch (error) {

            console.error("Payment error:", error);

            message.innerText =
                error.message || "Something went wrong during payment.";

            button.disabled = false;
            button.innerText = "Pay now";
        }

    });


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE STRIPE
    |--------------------------------------------------------------------------
    */

    initializeStripe();
</script>
@endsection


