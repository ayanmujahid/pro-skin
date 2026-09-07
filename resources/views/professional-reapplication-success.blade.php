@extends('layouts.main')
@section('content')
    <section class="collection-banner text-center">
        <h2>APPLICATION RESUBMITTED</h2>
        <p>Home / Professionals / Confirmation</p>
    </section>

    <section class="account account-page py-5 text-center">
        <div class="account-heading">
            <h1>Application Resubmitted Successfully</h1>
            <p>Your updated professional application has been successfully submitted and is now pending review.</p>
            <p>Our team will review your updated information and you will receive an email notification with the outcome within approximately <strong>48–72 hours</strong>.</p>
            <a class="btn btn-dark" href="{{ route('professional.application') }}">View Application Status</a>
        </div>
    </section>
@endsection