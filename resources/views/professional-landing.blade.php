@extends('layouts.main')
@section('content')
    <section class="collection-banner text-center">
        <h2>PROFESSIONALS</h2>
        <p>Home / Professionals</p>
    </section>

    <section class="professional-landing py-5">
        <div class="container">
            <div class="professional-intro text-center mx-auto">
                <h1>Built for skincare professionals</h1>
                <p>Apply for a professional account to access the professional shopping experience, professional products, and account tools available through Skincare Factory.</p>
            </div>

            <div class="professional-benefits row g-4 justify-content-center mt-3">
                <div class="col-md-6 col-lg-3">
                    <article class="professional-benefit h-100">
                        <h3>Professional Access</h3>
                        <p>Shop professional offerings designed for treatment rooms and working estheticians.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-3">
                    <article class="professional-benefit h-100">
                        <h3>Account Benefits</h3>
                        <p>Access professional-only benefits and pricing when your application is approved.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-3">
                    <article class="professional-benefit h-100">
                        <h3>Simple Application</h3>
                        <p>Submit your professional details once and track the review process from your account.</p>
                    </article>
                </div>
            </div>

            <div class="account-links text-center mt-4">
                <a class="btn" href="{{ route('professionalRegistration.form') }}">Create Professional Account</a>
                <a href="{{ route('professionalLogin') }}">Already Have An Account?</a>
            </div>
        </div>
    </section>
@endsection

@section('css')
    <style>
        .professional-intro {
            max-width: 760px;
        }

        .professional-benefit {
            padding: 1.5rem;
            background: #fbf5ec;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        .professional-benefit h3 {
            font-size: 1.1rem;
            margin-bottom: 0.75rem;
        }

        .professional-benefit p {
            margin-bottom: 0;
            font-weight: 500 !important;
        }
    </style>
@endsection