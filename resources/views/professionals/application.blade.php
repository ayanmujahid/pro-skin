@extends('layouts.main')
@section('content')
    <section class="collection-banner text-center">
        <h2>PROFESSIONAL APPLICATION</h2>
        <p>Home / Professionals / Application Status</p>
    </section>

    <section class="account account-page py-5">
        <div class="account-heading">
            @if ($user->verified_status === 2)
                <h1>Professional Application Rejected</h1>
                <p>Your application needs corrections before it can be approved.</p>
                <div class="application-notice application-notice-rejected">
                    <strong>Reason for rejection</strong>
                    <p>{{ $user->latestProfessionalRejection?->reason ?? 'Please review and update your professional information.' }}</p>
                </div>
                <a class="btn btn-dark" href="{{ route('professional.reapply') }}">Edit &amp; Reapply</a>
            @elseif ($user->verified_status === 1)
                <h1>Professional Account: Approved</h1>
                <p>Your professional account is approved.</p>
                <a class="btn btn-dark" href="{{ route('professional.shop') }}">Continue to Professional Shop</a>
            @else
                <h1>Professional Application: Pending Review</h1>
                <p>Your application is currently being reviewed. You will receive an email notification after the review.</p>
            @endif
        </div>
    </section>
@endsection
@section('css')
    <style>
        .application-notice { margin: 1.5rem 0; padding: 1.25rem; background: #f2ddc3; text-align: left; }
        .application-notice p { margin: .5rem 0 0; }
    </style>
@endsection