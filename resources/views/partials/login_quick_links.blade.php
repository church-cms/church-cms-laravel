{{--
    Login quick links: Demo Passwords / Download Mobile App / How To Use Mobile App / Contact Support,
    each opening a popup. Shared by the admin login (auth/login) and the website guest login.

    Usage:  @include('partials.login_quick_links', ['qlTheme' => 'teal'])    // admin login page
            @include('partials.login_quick_links', ['qlTheme' => 'indigo'])  // website guest login page

    "Demo Passwords" only appears when DEMO_MODE=true (config app.demo_mode).
--}}
@php
$qlThemes = [
// Matches auth/login: .login-btn #157e91, input icon #58daef
'teal' => [
'primary' => '#157e91',
'primary2' => '#157e91',
'accent' => '#58daef',
'accentText' => '#0f172a',
'soft' => '#e0f7fb',
],
// Matches the website theme: indigo-600 → purple-600
'indigo' => [
'primary' => '#4f46e5',
'primary2' => '#9333ea',
'accent' => '#9333ea',
'accentText' => '#ffffff',
'soft' => '#eef2ff',
],
];
$qlc = $qlThemes[$qlTheme ?? 'teal'] ?? $qlThemes['teal'];
$qlUrl = url('/');
$qlPlayStore = 'https://play.google.com/store/apps/details?id=app.churchcms.member&hl=en_IN';
@endphp

<div class="ql"
    style="--ql-primary: {{ $qlc['primary'] }}; --ql-primary2: {{ $qlc['primary2'] }}; --ql-accent: {{ $qlc['accent'] }}; --ql-accent-text: {{ $qlc['accentText'] }}; --ql-soft: {{ $qlc['soft'] }};">

    {{-- Buttons --}}
    <div class="ql-links">

        <button type="button" class="ql-btn" onclick="qlOpen('ql-demo')">Demo Passwords</button>

        <button type="button" class="ql-btn" onclick="qlOpen('ql-app')">Download Mobile App</button>
        <button type="button" class="ql-btn" onclick="qlOpen('ql-howto')">How To Use Mobile App</button>
        <button type="button" class="ql-btn ql-btn--accent" onclick="qlOpen('ql-support')">Contact Support</button>
    </div>

    {{-- Demo credentials popup --}}

    @php
    $demoAccounts = [
    ['role' => 'Site Admin', 'email' => 'sitechurch@mailinator.com', 'password' => 'admin@123'],
    ['role' => 'Sub Admin (Event Organizer)', 'email' => 'briansubadmin@mailinator.com', 'password' => 'password'],
    ['role' => 'Sub Admin (Prayer Organizer)', 'email' => 'prayersubadmin@mailinator.com', 'password' => 'password'],
    ['role' => 'Church Member', 'email' => 'peter@mailinator.com', 'password' => 'password'],
    ['role' => 'Church Member', 'email' => 'johnson@mailinator.com', 'password' => 'password'],
    ['role' => 'Church Guest', 'email' => 'trudie22@mailinator.com', 'password' => 'password'],
    ['role' => 'Church Member APP', 'email' => '3456234569', 'password' => 'password'],

    ];
    $qlCopyIcon = '<svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
        <path fill="currentColor" d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z" />
    </svg>';
    @endphp
    <div class="ql-modal" id="ql-demo" role="dialog" aria-modal="true" aria-labelledby="ql-demo-title"
        onclick="if (event.target === this) qlClose()">
        <div class="ql-modal__box">
            <div class="ql-modal__head">
                <button type="button" class="ql-modal__close" onclick="qlClose()" aria-label="Close">&times;</button>
                <h2 id="ql-demo-title">Demo Login Details</h2>
            </div>
            <div class="ql-modal__body">
                @foreach ($demoAccounts as $acc)
                <div class="ql-account">

                    @if($acc['role']=='Church Member APP')
                    <div class="ql-account__role">{{ $acc['role'] }}</div>

                    <div class="ql-copy-row">Phone: <span>{{ $acc['email'] }}</span>
                        <button type="button" class="ql-copy" data-copy="{{ $acc['email'] }}" onclick="qlCopy(this)" title="Copy phone" aria-label="Copy phone">{!! $qlCopyIcon !!}</button>
                    </div>
                    <div class="ql-copy-row">Password: <span>{{ $acc['password'] }}</span>
                        <button type="button" class="ql-copy" data-copy="{{ $acc['password'] }}" onclick="qlCopy(this)" title="Copy password" aria-label="Copy password">{!! $qlCopyIcon !!}</button>
                    </div>
                    @else

                    @php

                    if($acc['role']=='Church Guest'){
                    $url=url('/guest/login');
                    }else{
                    $url=url('/login');
                    }
                    @endphp
                    <div class=" ql-account__role"><a href="{{$url}}" target="_blank">{{ $acc['role'] }}</a></div>
                    <div class="ql-copy-row">Email: <span>{{ $acc['email'] }}</span>
                        <button type="button" class="ql-copy" data-copy="{{ $acc['email'] }}" onclick="qlCopy(this)" title="Copy email" aria-label="Copy email">{!! $qlCopyIcon !!}</button>
                    </div>
                    <div class="ql-copy-row">Password: <span>{{ $acc['password'] }}</span>
                        <button type="button" class="ql-copy" data-copy="{{ $acc['password'] }}" onclick="qlCopy(this)" title="Copy password" aria-label="Copy password">{!! $qlCopyIcon !!}</button>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>


    {{-- Download mobile app popup --}}
    <div class="ql-modal" id="ql-app" role="dialog" aria-modal="true" aria-labelledby="ql-app-title"
        onclick="if (event.target === this) qlClose()">
        <div class="ql-modal__box">
            <div class="ql-modal__head">
                <button type="button" class="ql-modal__close" onclick="qlClose()" aria-label="Close">&times;</button>
                <h2 id="ql-app-title">Download Mobile App</h2>
            </div>
            <div class="ql-modal__body ql-center">
                <p class="ql-app__name">ChurchCMS App</p>
                <p class="ql-app__text">Stay connected with your church: events, sermons, prayer requests and more on your phone.</p>
                <a href="{{ $qlPlayStore }}" class="ql-playstore" target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true">
                        <path fill="#34A853" d="M3.6 1.8 13.4 12 3.6 22.2c-.4-.2-.6-.6-.6-1.1V2.9c0-.5.2-.9.6-1.1z" />
                        <path fill="#FBBC04" d="m16.7 8.7-3.3 3.3 3.3 3.3 3.8-2.2c.9-.5.9-1.7 0-2.2z" />
                        <path fill="#4285F4" d="M3.6 22.2 13.4 12l3.3 3.3L5 22c-.5.3-1 .3-1.4.2z" />
                        <path fill="#EA4335" d="M3.6 1.8c.4-.1.9-.1 1.4.2l11.7 6.7-3.3 3.3z" />
                    </svg>
                    <span class="ql-playstore__text">
                        <small>GET IT ON</small>
                        <strong>Google Play</strong>
                    </span>
                </a>
            </div>
        </div>
    </div>

    {{-- How to use the mobile app popup --}}
    <div class="ql-modal" id="ql-howto" role="dialog" aria-modal="true" aria-labelledby="ql-howto-title"
        onclick="if (event.target === this) qlClose()">
        <div class="ql-modal__box">
            <div class="ql-modal__head">
                <button type="button" class="ql-modal__close" onclick="qlClose()" aria-label="Close">&times;</button>
                <h2 id="ql-howto-title">{{ __('How to Use the Mobile App') }}</h2>
            </div>
            <div class="ql-modal__body">
                <div class="ql-qr">
                    <div class="ql-qr__box">
                        {!! QrCode::size(150)->generate($qlUrl) !!}
                    </div>
                    <p class="ql-qr__caption">
                        <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="currentColor" d="M7 2C5.9 2 5 2.9 5 4v16c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2H7zm5 18c-.83 0-1.5-.67-1.5-1.5S11.17 17 12 17s1.5.67 1.5 1.5S12.83 20 12 20zM17 16H7V5h10v11z" />
                        </svg>
                        {{ __('Scan with the ChurchCMS Mobile App') }}
                    </p>
                    <p class="ql-qr__url">{{ $qlUrl }}</p>
                </div>

                <p class="ql-steps__title">{{ __('How to scan your Church QR Code') }}</p>

                <ol class="ql-steps">
                    <li><span class="ql-steps__num">1)</span>Open the ChurchCMS mobile app on your phone</li>
                    <li><span class="ql-steps__num">2)</span>Tap the <strong>QR Scanner</strong> icon on the home screen</li>
                    <li><span class="ql-steps__num">3)</span>Point your camera at the Church QR Code above, or the one shown on your dashboard once you've logged in on the web</li>
                    <li>
                        <span class="ql-steps__num ql-steps__num--done">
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

    {{-- Contact support popup --}}
    <div class="ql-modal" id="ql-support" role="dialog" aria-modal="true" aria-labelledby="ql-support-title"
        onclick="if (event.target === this) qlClose()">
        <div class="ql-modal__box">
            <div class="ql-modal__head">
                <button type="button" class="ql-modal__close" onclick="qlClose()" aria-label="Close">&times;</button>
                <h2 id="ql-support-title">Contact Support</h2>
            </div>
            <div class="ql-modal__body">
                <h3 class="ql-support__company">{{ __('ChurchCMS') }}</h3>
                <p class="ql-support__tagline">{{ __('Software Development Company in Madurai') }}</p>

                <a href="mailto:info@churchcms.app" class="ql-support__item">
                    <span class="ql-support__icon">📧</span>
                    <span class="ql-support__text"><small>Email</small><strong>info@churchcms.app</strong></span>
                </a>
                <a href="tel:+919150518408" class="ql-support__item">
                    <span class="ql-support__icon">📞</span>
                    <span class="ql-support__text"><small>Phone</small><strong>+91 9150518408</strong></span>
                </a>
                <a href="https://wa.me/919150518408" class="ql-support__item" target="_blank" rel="noopener noreferrer">
                    <span class="ql-support__icon">💬</span>
                    <span class="ql-support__text"><small>WhatsApp</small><strong>Chat with us on WhatsApp</strong></span>
                </a>

                <a href="https://churchcms.app/contact-us/" class="ql-support__cta" target="_blank" rel="noopener noreferrer">Contact Us</a>
            </div>
        </div>
    </div>
</div>

{{-- Pushed to the layout stack: Vue (mounted on #app in layouts.empty) strips <style>/<script> tags inside its root --}}
@push('scripts')
<style>
    /* ── Buttons ───────────────────────────────────────── */
    .ql-links {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        width: 100%;
        max-width: 780px;
        margin: 0 auto;
        padding: 24px 16px 0;
    }

    .ql-btn {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 186px;
        padding: 12px 16px;
        background: linear-gradient(90deg, var(--ql-primary), var(--ql-primary2));
        color: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        text-transform: uppercase;
        text-align: center;
        letter-spacing: .03em;
        border: 0;
        border-radius: 4px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, .15);
        cursor: pointer;
        transition: filter .15s, transform .15s;
    }

    .ql-btn:hover {
        filter: brightness(1.12);
        transform: translateY(-1px);
    }

    .ql-btn--accent {
        background: var(--ql-accent);
        color: var(--ql-accent-text);
    }

    @media (max-width: 640px) {
        .ql-btn {
            flex: 1 1 calc(50% - 8px);
            min-width: 0;
        }
    }

    /* ── Popup shell ───────────────────────────────────── */
    .ql-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(0, 0, 0, .5);
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .ql-modal.is-open {
        display: flex;
    }

    .ql-modal__box {
        position: relative;
        width: 100%;
        max-width: 400px;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        background: #fff;
        color: #111827;
        border-radius: 6px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .3);
        font-family: Arial, Helvetica, sans-serif;
        text-align: left;
    }

    .ql-modal__head {
        position: relative;
        padding: 22px 22px 10px;
        text-align: center;
    }

    .ql-modal__head h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #111827;
    }

    .ql-modal__close {
        position: absolute;
        left: 18px;
        top: 16px;
        background: none;
        border: 0;
        padding: 0;
        font-size: 24px;
        line-height: 1;
        color: #6b7280;
        cursor: pointer;
    }

    .ql-modal__close:hover {
        color: #111827;
    }

    .ql-modal__body {
        padding: 0 22px 22px;
        overflow-y: auto;
    }

    .ql-center {
        text-align: center;
    }

    /* ── Demo credentials ──────────────────────────────── */
    .ql-account {
        padding: 12px 0;
        border-bottom: 1px solid #e5e7eb;
        font-size: 13px;
        line-height: 1.5;
        word-break: break-all;
    }

    .ql-account:last-child {
        border-bottom: 0;
    }

    /* Copy-to-clipboard icon next to email / password */
    .ql-copy-row {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .ql-copy-row>span {
        font-weight: 600;
    }

    .ql-copy {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        padding: 0;
        margin-left: 2px;
        border: 0;
        border-radius: 4px;
        background: transparent;
        color: #9ca3af;
        cursor: pointer;
        transition: color .15s, background .15s;
    }

    .ql-copy:hover {
        color: var(--ql-primary);
        background: var(--ql-soft);
    }

    .ql-copy.is-copied {
        color: #16a34a;
    }

    .ql-account__role {
        margin-bottom: 2px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--ql-primary);
    }

    /* ── Download app ──────────────────────────────────── */
    .ql-app__name {
        margin: 4px 0 6px;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
    }

    .ql-app__text {
        margin: 0 0 18px;
        font-size: 13px;
        line-height: 1.5;
        color: #4b5563;
    }

    .ql-playstore {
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

    .ql-playstore:hover {
        filter: brightness(1.25);
    }

    .ql-playstore__text {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        line-height: 1.1;
    }

    .ql-playstore__text small {
        font-size: 10px;
        letter-spacing: .04em;
    }

    .ql-playstore__text strong {
        font-size: 18px;
        font-weight: 600;
    }

    /* ── How to use ────────────────────────────────────── */
    .ql-qr {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        margin: 6px 0 18px;
    }

    .ql-qr__box {
        padding: 12px;
        background: #fff;
        border: 2px dashed var(--ql-accent);
        border-radius: 12px;
        line-height: 0;
    }

    .ql-qr__box svg {
        display: block;
    }

    .ql-qr__caption {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        margin: 8px 0 0;
        font-size: 12px;
        color: #9ca3af;
    }

    .ql-qr__url {
        margin: 2px 0 0;
        font-size: 11px;
        color: #9ca3af;
        word-break: break-all;
    }

    .ql-steps__title {
        margin: 0 0 10px;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
    }

    .ql-steps {
        position: relative;
        list-style: none;
        margin: 0;
        padding: 0 0 0 36px;
    }

    .ql-steps::before {
        content: '';
        position: absolute;
        left: 14px;
        top: 4px;
        bottom: 4px;
        border-left: 2px dashed var(--ql-soft);
    }

    .ql-steps li {
        position: relative;
        padding-bottom: 14px;
        font-size: 13px;
        line-height: 1.5;
        color: #4b5563;
    }

    .ql-steps li:last-child {
        padding-bottom: 0;
    }

    .ql-steps li strong {
        color: #1f2937;
    }

    .ql-steps__num {
        position: absolute;
        left: -36px;
        top: 0;
        width: 28px;
        text-align: center;
        font-weight: 700;
        color: #000;
        background: #fff;
    }

    .ql-steps__num--done {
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

    /* ── Contact support ───────────────────────────────── */
    .ql-support__company {
        margin: 4px 0 2px;
        font-size: 18px;
        font-weight: 700;
        text-align: center;
        color: #111827;
    }

    .ql-support__tagline {
        margin: 0 0 16px;
        font-size: 12px;
        text-align: center;
        color: #6b7280;
    }

    .ql-support__item {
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

    .ql-support__item:hover {
        background: var(--ql-soft);
        border-color: var(--ql-primary);
    }

    .ql-support__icon {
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

    .ql-support__text {
        display: flex;
        flex-direction: column;
        line-height: 1.3;
        word-break: break-all;
    }

    .ql-support__text small {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #6b7280;
    }

    .ql-support__text strong {
        font-size: 14px;
        font-weight: 600;
    }

    .ql-support__cta {
        display: block;
        margin-top: 14px;
        padding: 11px 16px;
        background: linear-gradient(90deg, var(--ql-primary), var(--ql-primary2));
        color: #fff !important;
        font-size: 13px;
        font-weight: 700;
        text-align: center;
        text-transform: uppercase;
        text-decoration: none !important;
        border-radius: 4px;
        transition: filter .15s;
    }

    .ql-support__cta:hover {
        filter: brightness(1.1);
    }
</style>

<script>
    function qlOpen(id) {
        qlClose();
        var m = document.getElementById(id);
        if (m) m.classList.add('is-open');
    }

    // Copy a demo email / password. navigator.clipboard needs HTTPS, so fall back to execCommand on HTTP.
    function qlCopy(btn) {
        var text = btn.getAttribute('data-copy') || '';
        var done = function() {
            var original = btn.innerHTML;
            btn.classList.add('is-copied');
            btn.title = 'Copied!';
            btn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg>';
            setTimeout(function() {
                btn.classList.remove('is-copied');
                btn.title = 'Copy';
                btn.innerHTML = original;
            }, 1500);
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done, function() {
                qlCopyFallback(text) && done();
            });
        } else if (qlCopyFallback(text)) {
            done();
        }
    }

    function qlCopyFallback(text) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        var ok = false;
        try {
            ok = document.execCommand('copy');
        } catch (e) {}
        document.body.removeChild(ta);
        return ok;
    }

    function qlClose() {
        document.querySelectorAll('.ql-modal.is-open').forEach(function(m) {
            m.classList.remove('is-open');
        });
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') qlClose();
    });
</script>
@endpush