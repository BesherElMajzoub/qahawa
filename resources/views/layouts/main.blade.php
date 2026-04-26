<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'قهوجيين وصبابين قهوة بالرياض | ضيافة مناسبات احترافية')</title>
    <meta name="description" content="@yield('meta_description', 'نوفر قهوجيين وصبابين قهوة ومباشرات ضيافة بالرياض للمناسبات والزواجات والمجالس والمعارض. طاقم مدرب، أزياء موحدة، والتزام بالمواعيد.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <meta property="og:site_name" content="{{ config('business.name') }}">
    <meta property="og:title" content="@yield('title', 'قهوجيين وصبابين قهوة بالرياض')">
    <meta property="og:description" content="@yield('meta_description', 'خدمات ضيافة احترافية بالرياض للمناسبات والقهوة العربية.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="ar_SA">
    <meta property="og:image" content="@yield('og_image', asset(config('business.og_image')))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#3D2B1F">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    @stack('schema')

    <style>
        :root {
            --primary: #7A4E21;
            --primary-hover: #5B3718;
            --accent: #C8963E;
            --accent-soft: #F1DFC0;
            --bg: #FAF7F1;
            --surface: #FFFFFF;
            --text: #241B14;
            --muted: #6F6258;
            --border: rgba(36, 27, 20, .11);
            --shadow: 0 12px 28px rgba(36, 27, 20, .08);
            --radius: 8px;
            --radius-pill: 999px;
            --font: 'Tajawal', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text);
            line-height: 1.8;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; }
        .container { max-width: 1140px; margin: 0 auto; padding: 0 1.25rem; }
        .section { padding: 4.5rem 0; }
        .section-sm { padding: 2.75rem 0; }
        .text-center { text-align: center; }
        .text-muted { color: var(--muted); }
        .section-badge {
            display: inline-block;
            background: var(--accent-soft);
            color: var(--primary);
            font-size: .82rem;
            font-weight: 800;
            padding: .35rem .8rem;
            border-radius: var(--radius-pill);
            margin-bottom: .8rem;
        }
        .section-title {
            font-size: clamp(1.55rem, 3.4vw, 2.35rem);
            font-weight: 900;
            line-height: 1.3;
            margin-bottom: .75rem;
        }
        .section-desc {
            color: var(--muted);
            max-width: 680px;
            margin: 0 auto 2rem;
            font-size: 1.05rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            min-height: 44px;
            padding: .7rem 1.25rem;
            border-radius: var(--radius);
            border: 1px solid transparent;
            font-family: var(--font);
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
            white-space: nowrap;
        }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-whatsapp { background: #25D366; color: #fff; }
        .btn-call { background: var(--accent); color: #241B14; }
        .btn-light { background: rgba(255,255,255,.16); color: #fff; border-color: rgba(255,255,255,.3); }
        .btn-outline { background: transparent; color: var(--primary); border-color: var(--border); }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 200;
            background: rgba(255,255,255,.95);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(12px);
        }
        .header-inner { display: flex; align-items: center; justify-content: space-between; gap: 1rem; min-height: 72px; }
        .site-logo { display: flex; align-items: center; gap: .65rem; text-decoration: none; color: var(--primary); flex-shrink: 0; }
        .logo-icon {
            width: 42px;
            height: 42px;
            border-radius: var(--radius);
            display: grid;
            place-items: center;
            background: var(--primary);
            color: #fff;
            font-size: 1.25rem;
        }
        .logo-text { font-weight: 900; line-height: 1.1; }
        .logo-sub { display: block; color: var(--muted); font-size: .72rem; font-weight: 600; margin-top: .12rem; }
        .site-nav { display: flex; align-items: center; gap: .15rem; }
        .site-nav a {
            text-decoration: none;
            color: var(--muted);
            font-weight: 700;
            font-size: .9rem;
            padding: .45rem .7rem;
            border-radius: var(--radius);
        }
        .site-nav a:hover, .site-nav a.active { color: var(--primary); background: var(--accent-soft); }
        .nav-cta { background: var(--primary) !important; color: #fff !important; padding-inline: 1rem !important; }
        .nav-toggle { display: none; border: 0; background: transparent; font-size: 1.45rem; color: var(--text); cursor: pointer; }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            box-shadow: var(--shadow);
        }
        .grid { display: grid; gap: 1.25rem; }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }
        .grid-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-2 { grid-template-columns: repeat(2, 1fr); }

        .hero {
            background:
                linear-gradient(135deg, rgba(250,247,241,.98), rgba(241,223,192,.62)),
                radial-gradient(circle at 15% 15%, rgba(200,150,62,.18), transparent 32%);
            color: var(--text);
            min-height: 620px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid var(--border);
        }
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(45deg, rgba(122,78,33,.035) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(122,78,33,.035) 25%, transparent 25%);
            background-size: 28px 28px;
            pointer-events: none;
        }
        .hero-shell {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(360px, .95fr);
            align-items: center;
            gap: 3rem;
            position: relative;
            z-index: 1;
            padding: 4rem 0;
        }
        .hero-inner { max-width: 720px; padding: 0; }
        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            color: var(--primary);
            background: rgba(200,150,62,.18);
            border: 1px solid rgba(200,150,62,.28);
            border-radius: var(--radius-pill);
            padding: .42rem .85rem;
            font-size: .88rem;
            font-weight: 900;
            margin-bottom: 1rem;
        }
        .hero h1 { font-size: clamp(2.15rem, 5vw, 4.15rem); line-height: 1.08; font-weight: 900; margin-bottom: 1rem; max-width: 760px; }
        .hero h1 .hero-highlight { color: var(--primary); }
        .hero-subhead { font-size: clamp(1.08rem, 2vw, 1.42rem); font-weight: 900; color: #3D2B1F; margin-bottom: .75rem; line-height: 1.5; }
        .hero p { max-width: 680px; font-size: 1.08rem; color: var(--muted); margin-bottom: 1.35rem; }
        .hero-btns { display: flex; flex-wrap: wrap; gap: .75rem; }
        .hero .btn { min-height: 52px; padding-inline: 1.35rem; }
        .hero .btn-whatsapp { box-shadow: 0 12px 28px rgba(37,211,102,.22); }
        .hero-cta-note { margin-top: .75rem; color: var(--muted); font-size: .93rem; font-weight: 800; }
        .trust-row { display: flex; flex-wrap: wrap; gap: .65rem; margin-top: 1.3rem; }
        .trust-pill { background: rgba(255,255,255,.76); border: 1px solid rgba(122,78,33,.14); border-radius: var(--radius); padding: .48rem .72rem; font-weight: 900; color: var(--primary); box-shadow: 0 8px 22px rgba(61,43,31,.06); }
        .hero-visual {
            position: relative;
            min-height: 465px;
        }
        .hero-photo-card {
            position: relative;
            height: 465px;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(122,78,33,.16);
            box-shadow: 0 22px 55px rgba(61,43,31,.16);
            background: #fff;
        }
        .hero-photo-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }
        .hero-photo-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 42%, rgba(36,27,20,.72));
        }
        .hero-photo-caption {
            position: absolute;
            right: 1rem;
            left: 1rem;
            bottom: 1rem;
            z-index: 2;
            color: #fff;
        }
        .hero-photo-caption strong { display: block; font-size: 1.18rem; margin-bottom: .15rem; }
        .hero-photo-caption span { color: rgba(255,255,255,.82); font-weight: 700; }
        .hero-floating-card {
            position: absolute;
            top: 1.25rem;
            right: -1.25rem;
            background: rgba(255,255,255,.94);
            border: 1px solid rgba(122,78,33,.14);
            border-radius: 12px;
            padding: .95rem 1rem;
            box-shadow: 0 16px 40px rgba(61,43,31,.12);
            max-width: 210px;
        }
        .hero-floating-card b { display: block; color: var(--primary); font-size: 1.05rem; }
        .hero-floating-card span { color: var(--muted); font-weight: 700; font-size: .88rem; }

        .service-card, .area-card { display: block; text-decoration: none; color: inherit; min-height: 100%; }
        .card-icon { width: 48px; height: 48px; border-radius: var(--radius); display: grid; place-items: center; background: var(--accent-soft); color: var(--primary); font-size: 1.35rem; margin-bottom: .9rem; }
        .card h3 { font-size: 1.08rem; margin-bottom: .4rem; }
        .card p { color: var(--muted); font-size: .95rem; }
        .card-link { display: inline-block; margin-top: .8rem; color: var(--primary); font-weight: 900; }

        .breadcrumb { display: flex; flex-wrap: wrap; gap: .45rem; font-size: .9rem; color: var(--muted); margin-bottom: 1rem; }
        .breadcrumb a { color: var(--primary); text-decoration: none; font-weight: 800; }
        .page-hero { background: #fff; border-bottom: 1px solid var(--border); padding: 2.5rem 0; }
        .page-title { font-size: clamp(1.7rem, 4vw, 2.6rem); line-height: 1.25; font-weight: 900; }
        .page-desc { color: var(--muted); max-width: 760px; margin-top: .65rem; }
        .content-wrap { max-width: 880px; margin: 0 auto; padding: 2.5rem 1.25rem; }
        .rich-content { background: #fff; border: 1px solid var(--border); border-radius: var(--radius); padding: 2rem; box-shadow: var(--shadow); }
        .rich-content h2 { font-size: 1.45rem; margin: 1.8rem 0 .7rem; border-bottom: 2px solid var(--accent-soft); padding-bottom: .4rem; }
        .rich-content h2:first-child { margin-top: 0; }
        .rich-content h3 { font-size: 1.15rem; margin: 1.2rem 0 .45rem; }
        .rich-content p, .rich-content ul, .rich-content ol { margin-bottom: 1rem; }
        .rich-content ul, .rich-content ol { padding-right: 1.4rem; }
        .links-bar { display: flex; flex-wrap: wrap; gap: .55rem; }
        .links-bar a { text-decoration: none; color: var(--primary); background: #fff; border: 1px solid var(--border); border-radius: var(--radius); padding: .45rem .7rem; font-weight: 800; }
        .faq-card details { border-bottom: 1px solid var(--border); }
        .faq-card details:last-child { border-bottom: 0; }
        .faq-card summary { list-style: none; cursor: pointer; padding: 1rem; font-weight: 900; }
        .faq-card summary::-webkit-details-marker { display: none; }
        .faq-answer { padding: 0 1rem 1rem; color: var(--muted); }
        .cta-banner {
            background: linear-gradient(135deg, var(--primary), var(--primary-hover));
            color: #fff;
            border-radius: var(--radius);
            padding: 2rem;
            text-align: center;
            margin: 2rem 0;
        }
        .cta-banner p { color: rgba(255,255,255,.86); margin: .35rem 0 1rem; }

        .site-footer { background: #241B14; color: rgba(255,255,255,.82); padding: 3rem 0 1rem; }
        .footer-inner { display: grid; grid-template-columns: 1.35fr 1fr 1fr 1fr; gap: 1.5rem; }
        .footer-brand { color: #fff; font-weight: 900; font-size: 1.1rem; margin-bottom: .65rem; }
        .footer-col h4 { color: #fff; margin-bottom: .7rem; }
        .footer-col a { display: block; color: rgba(255,255,255,.78); text-decoration: none; margin-bottom: .45rem; font-size: .92rem; }
        .footer-contact-btn { border: 1px solid rgba(255,255,255,.14); border-radius: var(--radius); padding: .55rem .65rem; }
        .footer-map-wrap iframe { width: 100%; height: 130px; border: 0; border-radius: var(--radius); background: #fff; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,.12); margin-top: 1.6rem; padding-top: 1rem; font-size: .86rem; color: rgba(255,255,255,.62); }

        .floating-cta { position: fixed; left: 1rem; bottom: 1rem; z-index: 300; display: flex; flex-direction: column; gap: .5rem; }
        .float-btn {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            text-decoration: none;
            color: #fff;
            padding: .65rem .85rem;
            border-radius: var(--radius);
            font-weight: 900;
            box-shadow: var(--shadow);
        }
        .float-wa { background: #25D366; }
        .float-call { background: var(--primary); }

        @media (max-width: 900px) {
            .nav-toggle { display: block; }
            .site-nav {
                display: none;
                position: absolute;
                top: 72px;
                right: 0;
                left: 0;
                background: #fff;
                border-bottom: 1px solid var(--border);
                padding: .75rem 1rem 1rem;
                box-shadow: var(--shadow);
                flex-direction: column;
                align-items: stretch;
            }
            .site-nav.open { display: flex; }
            .site-nav a { padding: .7rem .9rem; }
            .grid-4, .grid-3 { grid-template-columns: repeat(2, 1fr); }
            .footer-inner { grid-template-columns: 1fr 1fr; }
            .hero-shell { grid-template-columns: 1fr; gap: 2rem; padding: 2.4rem 0 3rem; }
            .hero-visual { min-height: 340px; }
            .hero-photo-card { height: 340px; }
            .hero-floating-card { right: 1rem; }
        }
        @media (max-width: 620px) {
            .section { padding: 3rem 0; }
            .grid-4, .grid-3, .grid-2 { grid-template-columns: 1fr; }
            .hero { min-height: auto; }
            .hero h1 { font-size: clamp(2rem, 11vw, 2.8rem); }
            .hero-subhead { font-size: 1.02rem; }
            .hero p { font-size: .98rem; }
            .hero-btns .btn, .floating-cta .float-btn { width: 100%; }
            .trust-row { display: grid; grid-template-columns: 1fr 1fr; }
            .trust-pill { text-align: center; font-size: .86rem; }
            .hero-visual { min-height: 280px; }
            .hero-photo-card { height: 280px; border-radius: 12px; }
            .hero-floating-card { display: none; }
            .floating-cta { right: 1rem; left: 1rem; }
            .footer-inner { grid-template-columns: 1fr; }
            .rich-content { padding: 1.35rem; }
        }
    </style>
    @stack('head')
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="site-logo" aria-label="{{ config('business.name') }}">
                <span class="logo-icon" aria-hidden="true">☕</span>
                <span class="logo-text">
                    {{ config('business.name') }}
                    <span class="logo-sub">قهوجيين وصبابين بالرياض</span>
                </span>
            </a>
            <button class="nav-toggle" onclick="const n=document.querySelector('.site-nav');n.classList.toggle('open');this.setAttribute('aria-expanded',n.classList.contains('open'));" aria-label="القائمة" aria-expanded="false">☰</button>
            <nav class="site-nav" aria-label="التنقل الرئيسي">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) class="active" @endif>الرئيسية</a>
                <a href="{{ route('services.index') }}" @if(request()->routeIs('services.*')) class="active" @endif>الخدمات</a>
                <a href="{{ route('districts.index') }}" @if(request()->routeIs('districts.*')) class="active" @endif>مناطق الرياض</a>
                <a href="{{ route('about') }}" @if(request()->routeIs('about')) class="active" @endif>من نحن</a>
                <a href="{{ url('/blog') }}" @if(request()->is('blog*')) class="active" @endif>المدونة</a>
                <a href="{{ route('faq') }}" @if(request()->routeIs('faq')) class="active" @endif>الأسئلة</a>
                <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) class="active" @endif>اتصل بنا</a>
                <a href="https://wa.me/{{ config('business.whatsapp') }}" class="nav-cta" rel="nofollow noopener noreferrer" target="_blank" data-track="cta_whatsapp_click" data-placement="navbar" data-target="https://wa.me/{{ config('business.whatsapp') }}">واتساب</a>
            </nav>
        </div>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-inner">
                <div>
                    <div class="footer-brand">{{ config('business.name') }}</div>
                    <p>نوفر طواقم ضيافة سعودية وعربية مدربة للمناسبات في الرياض: قهوجيين، صبابين قهوة، مباشرات، وتجهيز استقبال مرتب يليق بضيوفكم.</p>
                </div>
                <div class="footer-col">
                    <h4>خدماتنا</h4>
                    <a href="{{ url('/services/قهوجيين-بالرياض') }}">قهوجيين بالرياض</a>
                    <a href="{{ url('/services/صبابين-قهوة-بالرياض') }}">صبابين قهوة بالرياض</a>
                    <a href="{{ url('/services/قهوجيات-وصبابات-بالرياض') }}">قهوجيات وصبابات</a>
                    <a href="{{ url('/services/ضيافة-زواجات-بالرياض') }}">ضيافة زواجات</a>
                    <a href="{{ url('/services/ضيافة-مناسبات-بالرياض') }}">ضيافة مناسبات</a>
                </div>
                <div class="footer-col">
                    <h4>روابط سريعة</h4>
                    <a href="{{ route('home') }}">الرئيسية</a>
                    <a href="{{ route('services.index') }}">جميع الخدمات</a>
                    <a href="{{ route('districts.index') }}">مناطق التغطية</a>
                    <a href="{{ route('faq') }}">الأسئلة الشائعة</a>
                    <a href="{{ route('contact') }}">تواصل معنا</a>
                </div>
                <div class="footer-col">
                    <h4>تواصل وحجز</h4>
                    <a href="https://wa.me/{{ config('business.whatsapp') }}" class="footer-contact-btn" rel="nofollow noopener noreferrer" target="_blank" data-track="cta_whatsapp_click" data-placement="footer" data-target="https://wa.me/{{ config('business.whatsapp') }}">واتساب {{ config('business.whatsapp') }}</a>
                    <a href="tel:{{ config('business.phone') }}" class="footer-contact-btn" data-track="cta_call_click" data-placement="footer" data-target="tel:{{ config('business.phone') }}">{{ config('business.phone') }}</a>
                    <a href="mailto:{{ config('business.email') }}" class="footer-contact-btn">{{ config('business.email') }}</a>
                    <div class="footer-map-wrap" style="margin-top:.8rem;">
                        <iframe src="{{ config('business.google_maps_embed') }}" title="موقعنا على الخريطة - الرياض" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© {{ date('Y') }} {{ config('business.name') }}. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <div class="floating-cta" aria-label="أزرار التواصل السريع">
        <a href="https://wa.me/{{ config('business.whatsapp') }}" class="float-btn float-wa" rel="nofollow noopener noreferrer" target="_blank" data-track="cta_whatsapp_click" data-placement="float" data-target="https://wa.me/{{ config('business.whatsapp') }}">واتساب</a>
        <a href="tel:{{ config('business.phone') }}" class="float-btn float-call" data-track="cta_call_click" data-placement="float" data-target="tel:{{ config('business.phone') }}">اتصال</a>
    </div>

    <script>
        (function() {
            var ENDPOINT = '/api/track/click';
            function sendClick(el) {
                var evt = el.getAttribute('data-track');
                if (!evt) return;
                var payload = JSON.stringify({
                    event_type: evt,
                    page_url: window.location.href,
                    placement: el.getAttribute('data-placement') || '',
                    target_url: el.getAttribute('data-target') || el.href || '',
                    meta_data: { device_hint: /Mobi|Android|iPhone|iPad/i.test(navigator.userAgent) ? 'mobile' : 'desktop' }
                });
                if (navigator.sendBeacon) {
                    if (navigator.sendBeacon(ENDPOINT, new Blob([payload], { type: 'application/json' }))) return;
                }
                if (window.fetch) {
                    fetch(ENDPOINT, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: payload, keepalive: true }).catch(function() {});
                }
            }
            function attachTracking() {
                document.querySelectorAll('[data-track]').forEach(function(el) {
                    if (el.__tracking_attached) return;
                    el.addEventListener('click', function() { sendClick(this); });
                    el.__tracking_attached = true;
                });
            }
            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', attachTracking);
            else attachTracking();
        })();
    </script>
    @stack('scripts')
</body>
</html>
