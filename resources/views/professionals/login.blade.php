@extends('layouts.main')
@section('content')
 <section class="collection-banner text-center">
    <h2>ACCOUNT</h2>
    <p>Home / Professionals / Professional Login</p>
</section>


<section>
    <div class="account account-page">
    <div class="account-heading">
        <h1>Professional Login</h1>
        <p>Already registered as a professional? Sign in to your professional account.</p>
    </div>
    <form action="{{ route('loginSubmit') }}" method="POST">
        @csrf
        <input type="hidden" name="login_context" value="professional">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Sign In</button>

        <div class="account-links">
            <a href="{{ route('password.request') }}">Forgot your password?</a>
            <a href="{{ route('professionalRegistration.form') }}">Create Professional Account</a>
            <a href="{{ route('index') }}">Return to Store</a>
        </div>
    </form>
</div>
</section>


@endsection
@section('css')
    <style type="text/css">
        .account-page {
            flex-direction: column;
            gap: 2rem;
            padding: 4rem 1.5rem;
        }

        .account-page .account-heading,
        .account-page form {
            width: min(100%, 834px);
        }

        .account-page form {
            box-sizing: border-box;
        }

        @media (max-width: 600px) {
            .account-page {
                padding: 2.5rem 1rem;
            }

            .account-page form {
                padding: 1.5rem;
            }

            .account-page .account-links {
                gap: 1rem;
                flex-wrap: wrap;
            }
        }
    </style>
@endsection
@section('js')
    <script type="text/javascript">
        (() => {
            /*in page js here*/
        })()
    </script>
@endsection