@extends('layouts.main')

@section('content')
<section class="professional-account">
    <div class="professional-account__inner">
        <div class="professional-account__heading">
            <div>
                <p class="eyebrow">Professional account</p>
                <h1>@yield('account-title', 'My Account')</h1>
            </div>
            <a class="account-shop-link" href="{{ route('professional.shop') }}">Continue shopping</a>
        </div>

        <div class="professional-account__layout">
            <aside class="account-sidebar">
                <div class="account-profile-mini">
                    <span class="account-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>Professional</small>
                    </div>
                </div>
                <nav class="account-nav" aria-label="Professional account navigation">
                    <a class="{{ request()->routeIs('professional.account') ? 'is-active' : '' }}" href="{{ route('professional.account') }}">Dashboard</a>
                    <a class="{{ request()->routeIs('professional.account.orders*') ? 'is-active' : '' }}" href="{{ route('professional.account.orders') }}">My Orders</a>
                    <a class="{{ request()->routeIs('professional.account.carts') ? 'is-active' : '' }}" href="{{ route('professional.account.carts') }}">My Shared Carts</a>
                    <a class="{{ request()->routeIs('professional.account.cards') ? 'is-active' : '' }}" href="{{ route('professional.account.cards') }}">My Cards</a>
                    <a class="{{ request()->routeIs('professional.account.points') ? 'is-active' : '' }}" href="{{ route('professional.account.points') }}">My Points</a>
                    <a class="{{ request()->routeIs('professional.account.settings') ? 'is-active' : '' }}" href="{{ route('professional.account.settings') }}">Account Settings</a>
                    <a href="{{ route('logout') }}">Log out</a>
                </nav>
            </aside>
            <main class="account-content">
                @if (isset($errors) && $errors->any())
                    <div class="account-alert account-alert--error">{{ $errors->first() }}</div>
                @endif
                @yield('account-content')
            </main>
        </div>
    </div>
</section>
@endsection

@section('css')
<style>
.professional-account{background:#f7f3ed;padding:48px 20px 80px;min-height:68vh;color:#28251f}.professional-account__inner{max-width:1180px;margin:auto}.professional-account__heading{display:flex;justify-content:space-between;align-items:end;gap:20px;margin-bottom:28px}.eyebrow{text-transform:uppercase;letter-spacing:.12em;font-size:11px;color:#9a765b;margin:0 0 8px}.professional-account h1{font-family:Georgia,serif;font-size:clamp(30px,4vw,48px);margin:0}.account-shop-link{color:#28251f;border-bottom:1px solid #28251f;text-decoration:none;padding-bottom:4px}.professional-account__layout{display:grid;grid-template-columns:240px 1fr;gap:28px}.account-sidebar,.account-panel,.account-stat{background:#fff;border:1px solid #e7ded3;border-radius:8px}.account-sidebar{align-self:start;padding:20px}.account-profile-mini{display:flex;align-items:center;gap:12px;padding-bottom:20px;border-bottom:1px solid #eee5dc}.account-profile-mini strong,.account-profile-mini small{display:block}.account-profile-mini small{color:#8b8177;margin-top:3px}.account-avatar{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:#2d4b43;color:#fff;font-weight:700}.account-nav{display:grid;gap:5px;padding-top:15px}.account-nav a{padding:11px 12px;color:#554d45;text-decoration:none;border-radius:5px}.account-nav a:hover,.account-nav a.is-active{background:#f0e6da;color:#2d4b43;font-weight:600}.account-content{min-width:0}.account-alert{padding:13px 16px;border-radius:6px;margin-bottom:18px;background:#e7f3ed}.account-alert--error{background:#fae8e5;color:#8d352f}.account-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}.account-stat{padding:20px}.account-stat small{display:block;color:#8b8177;margin-bottom:12px}.account-stat strong{font-size:28px;color:#2d4b43}.account-stat span{display:block;color:#8b8177;font-size:12px;margin-top:7px}.account-panel{padding:22px;margin-top:20px}.account-panel__heading{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px}.account-panel h2{font-family:Georgia,serif;font-size:24px;margin:0}.account-link{color:#2d4b43;text-decoration:none;font-weight:600}.account-table{width:100%;border-collapse:collapse}.account-table th,.account-table td{text-align:left;padding:13px 8px;border-bottom:1px solid #eee5dc;font-size:14px;vertical-align:top}.account-table th{color:#8b8177;font-size:11px;text-transform:uppercase;letter-spacing:.08em}.account-badge{display:inline-block;padding:5px 9px;border-radius:99px;background:#f0e6da;color:#625343;font-size:12px}.account-badge--success{background:#e4f1e9;color:#246146}.account-empty{text-align:center;padding:28px;color:#8b8177}.account-actions{display:flex;flex-wrap:wrap;gap:10px}.account-button{display:inline-block;background:#2d4b43;color:#fff;border:0;border-radius:5px;padding:11px 16px;text-decoration:none;cursor:pointer}.account-button--light{background:#f0e6da;color:#2d4b43}.account-filter{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px}.account-filter a{padding:8px 12px;border:1px solid #ddd0c2;border-radius:99px;text-decoration:none;color:#625343;font-size:13px}.account-filter a.is-active{background:#2d4b43;border-color:#2d4b43;color:white}.account-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.account-form .full{grid-column:1/-1}.account-form label{display:grid;gap:7px;color:#625b53;font-size:13px}.account-form input,.account-form textarea{width:100%;border:1px solid #ddd0c2;border-radius:5px;padding:12px;background:#fff;box-sizing:border-box}.account-form textarea{min-height:100px;resize:vertical}.account-form__footer{grid-column:1/-1}.account-pagination{margin-top:20px}.account-pagination nav{display:flex;justify-content:center}.account-products{color:#625b53;font-size:13px;line-height:1.5}.account-products strong{color:#28251f;display:block}.account-note{color:#8b8177;font-size:13px}.account-columns{display:grid;grid-template-columns:1fr 1fr;gap:20px}.account-list{display:grid;gap:10px}.account-list-item{padding:13px 0;border-bottom:1px solid #eee5dc}.account-list-item:last-child{border-bottom:0}.account-list-item strong{display:block}.account-list-item small{color:#8b8177}@media(max-width:900px){.professional-account__layout{grid-template-columns:1fr}.account-nav{display:flex;overflow:auto;gap:5px}.account-nav a{white-space:nowrap}.account-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:600px){.professional-account{padding:30px 14px 55px}.professional-account__heading{align-items:start;flex-direction:column}.account-grid,.account-columns,.account-form{grid-template-columns:1fr}.account-table{min-width:650px}.account-panel{overflow-x:auto}.account-panel__heading{align-items:start;flex-direction:column}.account-form .full,.account-form__footer{grid-column:auto}.account-sidebar{padding:14px}}
</style>
@endsection
