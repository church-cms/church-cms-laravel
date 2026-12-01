@extends('layouts.empty')

@section('content')
<div class="login-wrap">
    <div class="w-full lg:w-1/3 md:w-1/2 p-8 mx-auto login-form">
        @include('partials.message')
        <div class="justify-content-center">
            <div class="card">
                <div class="card-header uppercase text-gray-200 text-center text-lg font-semibold tracking-widest">
                    {{ __('Login') }}
                </div>

                <div class="card-body">

                    @if (\Config::get('settings.login_status') == 0)

                    <div class="alert-box success">
                        Login page under maintenance
                    </div>

                    @elseif ($blocked ?? false)

                    <div class="px-2 py-6 text-center space-y-4">
                        <div class="w-14 h-14 rounded-full bg-amber-100 flex items-center justify-center text-2xl mx-auto">🔒</div>
                        <div>
                            <p class="text-gray-200 font-semibold text-sm">Member Web Login Unavailable</p>
                            <p class="text-gray-400 text-xs mt-1 leading-relaxed">
                                Web login for members is currently disabled.<br>
                                Please use the <strong class="text-gray-300">mobile app</strong> to access your account.
                            </p>
                        </div>
                        <p class="text-xs text-gray-500">Need help? Contact the church office.</p>
                    </div>

                    @else
                    <form method="POST" action="{{ route('login') }}" aria-label="{{ __('Login') }}">
                        @csrf
                        <div class="lg:px-5 md:px-5">
                            <div class="form-group my-8">
                                <!-- <label for="email" class="col-sm-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label> -->

                                <div class="input-group flex  w-full">
                                    <span class="input-group-addon w-12 flex items-center justify-center">
                                        <img src="{{ url('uploads/icons/envelope.svg') }}" class="w-4 h-4">
                                    </span>
                                    <input id="email" type="email"
                                        class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }} px-2 py-2 w-full text-sm"
                                        placeholder="E-Mail Address" name="email" value="{{ old('email') }}" required
                                        autofocus>
                                </div>
                                @if ($errors->has('email'))
                                <span class="invalid-feedback text-red-500 text-xs font-semibold" role="alert">
                                    {{ $errors->first('email') }}
                                </span>
                                @endif
                            </div>

                            <div class="form-group mt-8 mb-3">
                                <!-- <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label> -->

                                <div class="input-group flex  w-full">
                                    <span class="input-group-addon w-12 flex items-center justify-center">
                                        <img src="{{ url('uploads/icons/key.svg') }}" class="w-4 h-4">
                                    </span>
                                    <input id="password" placeholder="Password" type="password"
                                        class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }} px-2 py-2 w-full text-sm"
                                        name="password" required>
                                </div>
                                @if ($errors->has('password'))
                                <span class="invalid-feedback text-red-500 text-xs" role="alert">
                                    <strong>{{ $errors->first('password') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group">
                                <div class="flex justify-between">
                                    <div class="form-check flex items-center">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                            {{ old('remember') ? 'checked' : '' }}>

                                        <label class="form-check-label text-gray-200 text-sm mx-1" for="remember">
                                            {{ __('Remember Me') }}
                                        </label>
                                    </div>

                                </div>
                            </div>

                            <div class="form-group  my-8 flex justify-between">
                                <div class="">
                                    <button type="submit"
                                        class="btn btn-primary login-btn text-gray-200 uppercase px-8 py-1 tracking-wider"
                                        id="login">
                                        {{ __('Login') }}
                                    </button>
                                </div>
                                <div>
                                    <!-- <a class="text-gray-200 text-xs" href="{{ route('password.request') }}">
                                            {{ __('Forgot Your Password?') }}
                                        </a> -->
                                </div>
                            </div>
                        </div>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Quick links below the login card --}}
    <div class="login-quick-links">

        <button type="button" class="login-quick-btn" onclick="openModal('demo-modal')">Demo Passwords</button>

        <button type="button" class="login-quick-btn" id="btn-download-app"
            onclick="openModal('app-modal')">Download Mobile App</button>
        <button type="button" class="login-quick-btn" id="btn-how-to-use-app"
            onclick="openModal('howto-modal')">How To Use Mobile App</button>
        <button type="button" class="login-quick-btn login-quick-btn--support" id="btn-contact-support"
            onclick="openModal('support-modal')">Contact Support</button>
    </div>
</div>{{-- /.login-wrap --}}


@php
$demoAccounts = [
['role' => 'Site Admin', 'email' => 'sitechurch@mailinator.com', 'password' => 'admin@123'],
['role' => 'Sub Admin (Event Organizer)', 'email' => 'briansubadmin@mailinator.com', 'password' => 'password'],
['role' => 'Sub Admin (Prayer Organizer)', 'email' => 'prayersubadmin@mailinator.com', 'password' => 'password'],
['role' => 'Church Member', 'email' => 'peter@mailinator.com', 'password' => 'password'],
['role' => 'Church Member', 'email' => 'johnson@mailinator.com', 'password' => 'password'],
['role' => 'Church Member APP', 'email' => '3456234569', 'password' => 'password'],
];
@endphp


{{-- Demo credentials popup --}}
<div class="demo-modal" id="demo-modal" role="dialog" aria-modal="true" aria-labelledby="demo-modal-title"
    onclick="if (event.target === this) closeModals()">
    <div class="demo-modal__box">
        <div class="demo-modal__head">
            <button type="button" class="demo-modal__close" onclick="closeModals()" aria-label="Close">&times;</button>
            <h2 id="demo-modal-title">Demo Login Details</h2>
        </div>
        <div class="demo-modal__body">
            @foreach ($demoAccounts as $acc)
            <div class="demo-account">
                @if($acc['role']=='Church Member APP')
                <div class="demo-account__role">{{ $acc['role'] }}</div>
                <div>Phone: {{ $acc['email'] }}</div>
                <div>Password: {{ $acc['password'] }}</div>

                @else
                <div class="demo-account__role">{{ $acc['role'] }}</div>
                <div>Email: {{ $acc['email'] }}</div>
                <div>Password: {{ $acc['password'] }}</div>
                @endif
                
            </div>
            @endforeach
        </div>
    </div>
</div>


{{-- Download mobile app popup --}}
<div class="demo-modal" id="app-modal" role="dialog" aria-modal="true" aria-labelledby="app-modal-title"
    onclick="if (event.target === this) closeModals()">
    <div class="demo-modal__box">
        <div class="demo-modal__head">
            <button type="button" class="demo-modal__close" onclick="closeModals()" aria-label="Close">&times;</button>
            <h2 id="app-modal-title">Download Mobile App</h2>
        </div>
        <div class="demo-modal__body app-modal__body">
            <p class="app-modal__name">ChurchCMS App</p>
            <p class="app-modal__text">Stay connected with your church: events, sermons, prayer requests and more on your phone.</p>
            <a href="https://play.google.com/store/apps/details?id=app.churchcms.member&amp;hl=en_IN"
                class="playstore-btn" target="_blank" rel="noopener noreferrer">
                <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true">
                    <path fill="#34A853" d="M3.6 1.8 13.4 12 3.6 22.2c-.4-.2-.6-.6-.6-1.1V2.9c0-.5.2-.9.6-1.1z" />
                    <path fill="#FBBC04" d="m16.7 8.7-3.3 3.3 3.3 3.3 3.8-2.2c.9-.5.9-1.7 0-2.2z" />
                    <path fill="#4285F4" d="M3.6 22.2 13.4 12l3.3 3.3L5 22c-.5.3-1 .3-1.4.2z" />
                    <path fill="#EA4335" d="M3.6 1.8c.4-.1.9-.1 1.4.2l11.7 6.7-3.3 3.3z" />
                </svg>
                <span class="playstore-btn__text">
                    <small>GET IT ON</small>
                    <strong>Google Play</strong>
                </span>
            </a>
        </div>
    </div>
</div>

{{-- Contact support popup --}}
<div class="demo-modal" id="support-modal" role="dialog" aria-modal="true" aria-labelledby="support-modal-title"
    onclick="if (event.target === this) closeModals()">
    <div class="demo-modal__box">
        <div class="demo-modal__head">
            <button type="button" class="demo-modal__close" onclick="closeModals()" aria-label="Close">&times;</button>
            <h2 id="support-modal-title">Contact Support</h2>
        </div>
        <div class="demo-modal__body">
            <h3 class="support-modal__company">Gegosoft Technologies</h3>
            <p class="support-modal__tagline">{{ __('Software Development Company in Madurai') }}</p>
            <h4 class="support-modal__company">{{ __('ChurchCMS') }}</h3>

                <a href="mailto:info@churchcms.app" class="support-item">
                    <span class="support-item__icon">📧</span>
                    <span class="support-item__text">
                        <small>Email</small>
                        <strong>info@churchcms.app</strong>
                    </span>
                </a>
                <a href="tel:+919150518408" class="support-item">
                    <span class="support-item__icon">📞</span>
                    <span class="support-item__text">
                        <small>Phone</small>
                        <strong>+91 9150518408</strong>
                    </span>
                </a>
                <a href="https://wa.me/919150518408" class="support-item" target="_blank" rel="noopener noreferrer">
                    <span class="support-item__icon">💬</span>
                    <span class="support-item__text">
                        <small>WhatsApp</small>
                        <strong>Chat with us on WhatsApp</strong>
                    </span>
                </a>

                <a href="https://churchcms.app/contact-us/" class="support-modal__cta" target="_blank"
                    rel="noopener noreferrer">Contact Us</a>
        </div>
    </div>
</div>

{{-- How to use the mobile app popup --}}
@php $url = url('/'); @endphp
<div class="demo-modal" id="howto-modal" role="dialog" aria-modal="true" aria-labelledby="howto-modal-title"
    onclick="if (event.target === this) closeModals()">
    <div class="demo-modal__box">
        <div class="demo-modal__head">
            <button type="button" class="demo-modal__close" onclick="closeModals()" aria-label="Close">&times;</button>
            <h2 id="howto-modal-title">{{ __('How to Use the Mobile App') }}</h2>
        </div>
        <div class="demo-modal__body">
            <div class="howto-qr">
                <div class="howto-qr__box">
                    {!! QrCode::size(150)->generate($url) !!}
                </div>
                <p class="howto-qr__caption">
                    <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="currentColor" d="M7 2C5.9 2 5 2.9 5 4v16c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2H7zm5 18c-.83 0-1.5-.67-1.5-1.5S11.17 17 12 17s1.5.67 1.5 1.5S12.83 20 12 20zM17 16H7V5h10v11z" />
                    </svg>
                    {{ __('Scan with the ChurchCMS Mobile App') }}
                </p>
                <p class="howto-qr__url">{{ $url }}</p>
            </div>

            <p class="howto-steps__title">{{ __('How to scan your Church QR Code') }}</p>

            <ol class="howto-steps">
                <li><span class="howto-steps__num">1)</span>Open the ChurchCMS mobile app on your phone</li>
                <li><span class="howto-steps__num">2)</span>Tap the <strong>QR Scanner</strong> icon on the home screen</li>
                <li><span class="howto-steps__num">3)</span>Point your camera at the Church QR Code above, or the one shown on your dashboard once you've logged in on the web</li>
                <li>
                    <span class="howto-steps__num howto-steps__num--done">
                        <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="currentColor" d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z" />
                        </svg>
                    </span>
                    You're all set! You'll be connected to your church instantly
                </li>
            </ol>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<style>
    /* Stack the login card and the quick-link buttons vertically */
    .login-wrap {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .login-wrap .login-form {
        padding-bottom: 0;
    }

    .login-quick-links {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        width: 100%;
        max-width: 780px;
        padding: 24px 16px 0;
    }

    .login-quick-btn {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 186px;
        padding: 12px 16px;
        background: #9b1c1c;
        color: #fff !important;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        text-transform: uppercase;
        text-align: center;
        text-decoration: none !important;
        letter-spacing: .02em;
        border: 1px solid rgba(255, 255, 255, .25);
        cursor: pointer;
        transition: filter .15s;
    }

    .login-quick-btn:hover {
        filter: brightness(1.12);
    }

    .login-quick-btn--support {
        background: #16a34a;
    }

    @media (max-width: 640px) {
        .login-quick-btn {
            flex: 1 1 calc(50% - 6px);
            min-width: 0;
        }
    }

    /* Demo credentials popup */
    .demo-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(0, 0, 0, .5);
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .demo-modal.is-open {
        display: flex;
    }

    .demo-modal__box {
        position: relative;
        width: 100%;
        max-width: 400px;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        background: #fff;
        color: #111827;
        border-radius: 4px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .3);
        font-family: Arial, Helvetica, sans-serif;
    }

    .demo-modal__head {
        position: relative;
        padding: 22px 22px 10px;
        text-align: center;
    }

    .demo-modal__head h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #111827;
    }

    .demo-modal__close {
        position: absolute;
        left: 18px;
        top: 16px;
        background: none;
        border: 0;
        font-size: 24px;
        line-height: 1;
        color: #6b7280;
        cursor: pointer;
    }

    .demo-modal__close:hover {
        color: #111827;
    }

    .demo-modal__body {
        padding: 0 22px 18px;
        overflow-y: auto;
    }

    .demo-account {
        padding: 12px 0;
        border-bottom: 1px solid #e5e7eb;
        font-size: 13px;
        line-height: 1.5;
        word-break: break-all;
    }

    .demo-account:last-child {
        border-bottom: 0;
    }

    /* How to use the mobile app popup */
    .howto-qr {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        margin: 6px 0 18px;
    }

    .howto-qr__box {
        padding: 12px;
        background: #fff;
        border: 2px dashed #c7d2fe;
        border-radius: 12px;
        line-height: 0;
    }

    .howto-qr__box svg {
        display: block;
    }

    .howto-qr__caption {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        margin: 8px 0 0;
        font-size: 12px;
        color: #9ca3af;
    }

    .howto-qr__url {
        margin: 2px 0 0;
        font-size: 11px;
        color: #9ca3af;
        word-break: break-all;
    }

    .howto-steps__title {
        margin: 0 0 10px;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
    }

    .howto-steps {
        position: relative;
        list-style: none;
        margin: 0;
        padding: 0 0 0 36px;
    }

    .howto-steps::before {
        content: '';
        position: absolute;
        left: 14px;
        top: 4px;
        bottom: 4px;
        border-left: 2px dashed #e0e7ff;
    }

    .howto-steps li {
        position: relative;
        padding-bottom: 14px;
        font-size: 13px;
        line-height: 1.5;
        color: #4b5563;
    }

    .howto-steps li:last-child {
        padding-bottom: 0;
    }

    .howto-steps li strong {
        color: #1f2937;
    }

    .howto-steps__num {
        position: absolute;
        left: -36px;
        top: 0;
        width: 28px;
        text-align: center;
        font-weight: 700;
        color: #000;
        background: #fff;
    }

    .howto-steps__num--done {
        left: -32px;
        top: 1px;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #22c55e;
        color: #fff;
    }

    /* Contact support popup */
    .support-modal__company {
        margin: 4px 0 2px;
        font-size: 18px;
        font-weight: 700;
        text-align: center;
        color: #111827;
    }

    .support-modal__tagline {
        margin: 0 0 16px;
        font-size: 12px;
        text-align: center;
        color: #6b7280;
    }

    .support-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        margin-bottom: 8px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        background: #f9fafb;
        color: #111827 !important;
        text-decoration: none !important;
        transition: background .15s, border-color .15s;
    }

    .support-item:hover {
        background: #f0fdf4;
        border-color: #16a34a;
    }

    .support-item__icon {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #fff;
        border: 1px solid #e5e7eb;
        font-size: 18px;
    }

    .support-item__text {
        display: flex;
        flex-direction: column;
        line-height: 1.3;
        word-break: break-all;
    }

    .support-item__text small {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #6b7280;
    }

    .support-item__text strong {
        font-size: 14px;
        font-weight: 600;
    }

    .support-modal__cta {
        display: block;
        margin-top: 14px;
        padding: 11px 16px;
        background: #16a34a;
        color: #fff !important;
        font-size: 13px;
        font-weight: 700;
        text-align: center;
        text-transform: uppercase;
        text-decoration: none !important;
        border-radius: 4px;
        transition: filter .15s;
    }

    .support-modal__cta:hover {
        filter: brightness(1.1);
    }

    /* Download app popup */
    .app-modal__body {
        text-align: center;
        padding-bottom: 26px;
    }

    .app-modal__name {
        margin: 4px 0 6px;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
    }

    .app-modal__text {
        margin: 0 0 18px;
        font-size: 13px;
        line-height: 1.5;
        color: #4b5563;
    }

    .playstore-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 18px 8px 14px;
        background: #000;
        color: #fff !important;
        text-decoration: none !important;
        border-radius: 8px;
        border: 1px solid #a6a6a6;
        transition: filter .15s;
    }

    .playstore-btn:hover {
        filter: brightness(1.25);
    }

    .playstore-btn__text {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        line-height: 1.1;
    }

    .playstore-btn__text small {
        font-size: 10px;
        letter-spacing: .04em;
    }

    .playstore-btn__text strong {
        font-size: 18px;
        font-weight: 600;
    }

    .demo-account__role {
        margin-bottom: 2px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #c81e1e;
    }
</style>

<script>
    function openModal(id) {
        closeModals();
        var m = document.getElementById(id);
        if (m) m.classList.add('is-open');
    }

    function closeModals() {
        document.querySelectorAll('.demo-modal.is-open').forEach(function(m) {
            m.classList.remove('is-open');
        });
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModals();
    });
</script>
@endpush