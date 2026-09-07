@extends('layouts.main')
@section('content')
    <section class="collection-banner text-center"><h2>REGISTRATION RECEIVED</h2><p>Home / Professionals / Confirmation</p></section>
    <section class="account py-5 text-center"><h1>Thank You for Registering!</h1><p>Thank you for registering as a professional. Your account has been successfully submitted and is now pending review.</p><p>Your information will be reviewed by our team. You will receive an email notification once your professional account has been reviewed.</p><p>Reviews are expected to take approximately <strong>48–72 hours</strong>.</p><a href="{{ route('index') }}">Return to Store</a></section>
@endsection