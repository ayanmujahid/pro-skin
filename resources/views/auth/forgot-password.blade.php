@extends('layouts.main')
@section('content')
<section class="account account-page"><div class="account-heading"><p class="eyebrow">Secure access</p><h1>Forgot your password?</h1><p>Enter your email and we will send you a secure reset link.</p></div><form action="{{ route('password.email') }}" method="POST">@csrf @if(isset($errors) && $errors->any())<p class="text-danger">{{ $errors->first() }}</p>@endif<input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required><button type="submit">Send reset link</button><div class="account-links"><a href="{{ route('login') }}">Back to sign in</a></div></form></section>
@endsection
@section('css')<style>.account-page{flex-direction:column;gap:1rem;padding:4rem 1.5rem}.account-page .account-heading,.account-page form{width:min(100%,834px)}.account-page p{color:#70675e}.eyebrow{text-transform:uppercase;letter-spacing:.12em;font-size:11px}</style>@endsection
