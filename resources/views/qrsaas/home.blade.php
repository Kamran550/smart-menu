<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('global.site_name','Menyuu.az') }}</title>
    <meta property="og:image" content="{{ config('global.site_logo') }}">

    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('argonfront') }}/img/apple-icon.png">
    <link rel="icon" type="image/png" href="{{ asset('argonfront') }}/img/favicon.png">

    <link type="text/css" href="{{ asset('impactfront') }}/vendor/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('impactfront') }}/vendor/nucleo/css/nucleo.css" type="text/css">
    <link type="text/css" href="{{ asset('impactfront') }}/css/front.min.css" rel="stylesheet">
    <link type="text/css" href="{{ asset('custom') }}/css/custom_qr.css" rel="stylesheet">
    <link type="text/css" href="{{ asset('byadmin') }}/front.css" rel="stylesheet">

    {{-- Fonts: Inter body + Plus Jakarta Sans headings --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @if (config('settings.google_analytics'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('settings.google_analytics') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ config('settings.google_analytics') }}');
        </script>
    @endif

    @yield('head')
    @laravelPWA
    @include('layouts.rtl')

    <style>
        /* ════════════════════════════════════
           CSS TOKENS
        ════════════════════════════════════ */
        :root,
        [data-theme="dark"] {
            --bg:          #05080f;
            --bg2:         #090d1a;
            --surface:     #0f1628;
            --surface2:    #141d36;
            --border:      rgba(255,255,255,.08);
            --green:       #16c464;
            --green-d:     #0fa050;
            --green-glow:  rgba(22,196,100,.22);
            --txt:         #edf2ff;
            --txt2:        #8b96b8;
            --card:        #0d1426;
            --nav-bg:      rgba(5,8,15,.88);
            --pre-bg:      #05080f;
            --feat-card:   #0d1426;
            --feat-border: rgba(255,255,255,.07);
            --feat-h:      #edf2ff;
            --feat-p:      #8b96b8;
            --feat-btn-bg: rgba(255,255,255,.07);
            --feat-btn-c:  #edf2ff;
            --shadow:      rgba(0,0,0,.55);
            --r:    16px;
            --r-sm: 10px;
        }

        [data-theme="light"] {
            --bg:          #f3f6ff;
            --bg2:         #eaedfa;
            --surface:     #ffffff;
            --surface2:    #eef1fc;
            --border:      rgba(0,0,0,.09);
            --txt:         #0c1424;
            --txt2:        #4e5a78;
            --card:        #ffffff;
            --nav-bg:      rgba(243,246,255,.92);
            --pre-bg:      #f3f6ff;
            --feat-card:   #ffffff;
            --feat-border: rgba(0,0,0,.08);
            --feat-h:      #0c1424;
            --feat-p:      #4e5a78;
            --feat-btn-bg: #0c1424;
            --feat-btn-c:  #ffffff;
            --shadow:      rgba(0,0,0,.10);
        }

        /* ════════════════════════════════════
           RESET
        ════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 15px; line-height: 1.6;
            background: var(--bg); color: var(--txt);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            transition: background .35s, color .35s;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-weight: 800; line-height: 1.1; letter-spacing: -.02em;
            color: var(--txt);
        }

        /* ════════════════════════════════════
           PRELOADER
        ════════════════════════════════════ */
        #preloader {
            position: fixed; inset: 0; z-index: 99999;
            background: var(--pre-bg);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: 20px;
            transition: opacity .5s, visibility .5s;
        }
        #preloader.hidden { opacity: 0; visibility: hidden; pointer-events: none; }
        #preloader img { height: 44px; }
        .pl-track { width: 130px; height: 3px; background: var(--border); border-radius: 99px; overflow: hidden; }
        .pl-fill   { height: 100%; background: var(--green); border-radius: 99px; animation: plRun 2.8s ease forwards; }
        @keyframes plRun { from{width:0} to{width:100%} }

        /* ════════════════════════════════════
           NAVBAR
        ════════════════════════════════════ */
        .qr-nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 900;
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 60px;
            background: var(--nav-bg);
            backdrop-filter: blur(22px) saturate(180%);
            -webkit-backdrop-filter: blur(22px) saturate(180%);
            border-bottom: 1px solid var(--border);
            transition: padding .3s, background .35s;
        }
        .qr-nav.scrolled { padding: 11px 60px; }

        .nav-logo img { height: 42px; display: block; }

        .nav-links {
            display: flex; align-items: center; gap: 4px;
        }
        .nav-links a {
            padding: 7px 13px; border-radius: 8px;
            font-size: 14px; font-weight: 500; color: var(--txt2);
            text-decoration: none; transition: color .2s, background .2s;
        }
        .nav-links a:hover { color: var(--txt); background: var(--surface2); }

        .nav-right { display: flex; align-items: center; gap: 8px; }

        .lang-row { display: flex; align-items: center; gap: 4px; }
        .lang-a {
            display: flex; align-items: center; gap: 5px;
            padding: 6px 9px; border-radius: 8px;
            font-size: 12px; font-weight: 600; color: var(--txt2);
            text-decoration: none; transition: .2s;
        }
        .lang-a:hover { background: var(--surface2); color: var(--txt); }
        .lang-a img { width: 16px; border-radius: 3px; }

        .nav-sep { width: 1px; height: 18px; background: var(--border); margin: 0 2px; }

        /* ── Theme toggle ── */
        .theme-btn {
            width: 36px; height: 36px; border-radius: 9px;
            background: var(--surface2); border: 1px solid var(--border);
            color: var(--txt2); font-size: 14px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: .2s; flex-shrink: 0;
        }
        .theme-btn:hover { color: var(--green); border-color: var(--green); }

        [data-theme="dark"]  .i-sun  { display: block; }
        [data-theme="dark"]  .i-moon { display: none;  }
        [data-theme="light"] .i-sun  { display: none;  }
        [data-theme="light"] .i-moon { display: block; }

        .btn-ghost {
            padding: 8px 16px; border-radius: 9px;
            border: 1px solid var(--border); color: var(--txt);
            font-size: 13px; font-weight: 600; text-decoration: none;
            transition: .2s; white-space: nowrap;
        }
        .btn-ghost:hover { background: var(--surface2); color: var(--txt); }

        .btn-green {
            padding: 8px 16px; border-radius: 9px;
            background: var(--green); color: #fff;
            font-size: 13px; font-weight: 700; text-decoration: none;
            transition: .25s; white-space: nowrap;
        }
        .btn-green:hover { background: var(--green-d); color: #fff; transform: translateY(-1px); }

        .nav-burger {
            display: none; width: 36px; height: 36px; border-radius: 9px;
            background: var(--surface2); border: 1px solid var(--border);
            color: var(--txt); font-size: 16px;
            align-items: center; justify-content: center; cursor: pointer;
        }

        /* ════════════════════════════════════
           HERO
        ════════════════════════════════════ */
        .hero {
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            text-align: center; padding: 156px 24px 88px;
            position: relative; overflow: hidden;
        }
        .hero-glow {
            position: absolute; inset: 0; z-index: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 60% 48% at 50% -8%, rgba(22,196,100,.18) 0%, transparent 65%),
                radial-gradient(ellipse 38% 32% at 88% 88%, rgba(22,196,100,.07) 0%, transparent 60%);
            transition: background .35s;
        }
        [data-theme="light"] .hero-glow {
            background:
                radial-gradient(ellipse 60% 48% at 50% -8%, rgba(22,196,100,.13) 0%, transparent 65%),
                radial-gradient(ellipse 38% 32% at 88% 88%, rgba(22,196,100,.05) 0%, transparent 60%);
        }
        .hero-dots {
            position: absolute; inset: 0; z-index: 0; pointer-events: none;
            background-image: radial-gradient(var(--border) 1px, transparent 1px);
            background-size: 28px 28px;
            mask-image: radial-gradient(ellipse 65% 52% at 50% 50%, black 15%, transparent 72%);
            -webkit-mask-image: radial-gradient(ellipse 65% 52% at 50% 50%, black 15%, transparent 72%);
        }
        .hero-inner { position: relative; z-index: 1; max-width: 800px; }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(22,196,100,.09); border: 1px solid rgba(22,196,100,.22);
            color: var(--green); font-size: 12px; font-weight: 600; letter-spacing: .02em;
            padding: 6px 14px; border-radius: 999px; margin-bottom: 26px;
        }
        .badge-dot { width: 6px; height: 6px; background: var(--green); border-radius: 50%; animation: blink 2s infinite; }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.2} }

        .hero h1 { font-size: clamp(38px, 6.5vw, 74px); margin-bottom: 20px; }
        .hero h1 .grad {
            background: linear-gradient(130deg, #16c464 0%, #6ee7b7 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-p {
            font-size: 17px; line-height: 1.78; color: var(--txt2);
            max-width: 560px; margin: 0 auto 38px;
        }
        .hero-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }

        .btn-lg-green {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px; border-radius: var(--r);
            background: var(--green); color: #fff;
            font-weight: 700; font-size: 15px; text-decoration: none;
            box-shadow: 0 0 28px var(--green-glow); transition: .3s;
        }
        .btn-lg-green:hover { transform: translateY(-3px); color: #fff; background: var(--green-d); box-shadow: 0 10px 36px var(--green-glow); }

        .btn-lg-outline {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px; border-radius: var(--r);
            border: 1px solid var(--border); color: var(--txt);
            font-weight: 600; font-size: 15px; text-decoration: none; transition: .3s;
        }
        .btn-lg-outline:hover { background: var(--surface2); color: var(--txt); }

        /* Stats bar */
        .stats-bar {
            display: flex; justify-content: center; flex-wrap: wrap;
            margin-top: 62px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--r); overflow: hidden;
        }
        .stat-cell {
            flex: 1; min-width: 150px;
            padding: 22px 32px; text-align: center;
            border-right: 1px solid var(--border);
        }
        .stat-cell:last-child { border-right: none; }
        .stat-n {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 32px; font-weight: 800; line-height: 1; color: var(--txt);
        }
        .stat-n em { color: var(--green); font-style: normal; }
        .stat-l { font-size: 12px; color: var(--txt2); margin-top: 4px; font-weight: 500; }

        /* ════════════════════════════════════
           SHARED
        ════════════════════════════════════ */
        .sec { padding: 92px 24px; }
        .sec-alt { background: var(--bg2); }
        .ctr { max-width: 1160px; margin: 0 auto; }
        .tc  { text-align: center; }
        .tc .sec-eye  { justify-content: center; }
        .tc .sec-sub  { margin: 0 auto; }

        .sec-eye {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 10px; font-weight: 700; letter-spacing: .14em;
            text-transform: uppercase; color: var(--green); margin-bottom: 12px;
        }
        .sec-eye::before { content:''; width:16px; height:2px; background:var(--green); display:block; }

        .sec-h   { font-size: clamp(26px, 3.8vw, 44px); margin-bottom: 12px; }
        .sec-sub { font-size: 15px; line-height: 1.78; color: var(--txt2); max-width: 500px; }

        /* ════════════════════════════════════
           DEMO
        ════════════════════════════════════ */
        .demo-grid {
            display: grid; grid-template-columns: 1fr 1fr;
            align-items: center; gap: 60px;
        }
        .demo-frame {
            position: relative; border-radius: 18px; overflow: hidden;
            box-shadow: 0 24px 72px var(--shadow);
        }
        .demo-frame img { width: 100%; display: block; }
        .demo-frame-ring {
            position: absolute; inset: -1px; border-radius: 19px; z-index: -1;
            background: linear-gradient(135deg, var(--green) 0%, transparent 55%); opacity: .45;
        }
        .demo-body h2  { font-size: clamp(24px, 3vw, 38px); margin-bottom: 14px; }
        .demo-body p   { font-size: 15px; line-height: 1.78; color: var(--txt2); margin-bottom: 28px; }
        .btn-demo {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 24px; border-radius: var(--r);
            background: var(--green); color: #fff;
            font-weight: 700; font-size: 14px; text-decoration: none; transition: .3s;
        }
        .btn-demo:hover { background: var(--green-d); color: #fff; transform: translateY(-2px); box-shadow: 0 8px 28px var(--green-glow); }

        /* ════════════════════════════════════
           FEATURES
        ════════════════════════════════════ */
        .feat-grid {
            display: grid; grid-template-columns: repeat(3,1fr); gap: 18px;
            margin-top: 48px;
        }
        .feat-card {
            background: var(--feat-card); border: 1px solid var(--feat-border);
            border-radius: var(--r); overflow: hidden; transition: .3s;
        }
        .feat-card:hover { transform: translateY(-5px); box-shadow: 0 18px 48px var(--shadow); border-color: rgba(22,196,100,.18); }
        .feat-card img { width: 100%; height: 162px; object-fit: cover; display: block; background: var(--surface2); }
        .feat-body { padding: 22px 20px 24px; }
        .feat-body h3 { font-size: 16px; color: var(--feat-h); margin-bottom: 7px; }
        .feat-body p  { font-size: 13px; line-height: 1.65; color: var(--feat-p); margin-bottom: 14px; }
        .feat-ul { list-style: none; margin-bottom: 20px; }
        .feat-ul li {
            display: flex; align-items: flex-start; gap: 7px;
            font-size: 12px; color: var(--feat-p); padding: 3px 0;
        }
        .feat-ul li i { color: var(--green); font-size: 10px; margin-top: 3px; flex-shrink: 0; }
        .feat-cta {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px; border-radius: var(--r-sm);
            background: var(--feat-btn-bg); color: var(--feat-btn-c);
            font-size: 12px; font-weight: 700; text-decoration: none; transition: .25s;
        }
        .feat-cta:hover { background: var(--green); color: #fff; }

        /* ════════════════════════════════════
           PRICING
        ════════════════════════════════════ */
        .price-wrap {
            display: flex; justify-content: center; gap: 18px;
            flex-wrap: wrap; margin-top: 48px;
        }
        .price-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: var(--r); padding: 32px 28px;
            min-width: 250px; flex: 1; max-width: 300px;
            position: relative; transition: .3s;
        }
        .price-card:hover { transform: translateY(-5px); border-color: rgba(22,196,100,.22); }
        .price-card.hot {
            border-color: var(--green);
            box-shadow: 0 0 0 1px var(--green), 0 20px 56px var(--green-glow);
        }
        .price-hot-tag {
            position: absolute; top: -12px; left: 50%; transform: translateX(-50%);
            background: var(--green); color: #fff;
            font-size: 10px; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; padding: 3px 13px; border-radius: 999px;
        }
        .price-cur { font-size: 15px; font-weight: 600; color: var(--green); }
        .price-num {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 48px; font-weight: 800; color: var(--txt);
            line-height: 1; display: inline;
        }
        .price-per { font-size: 12px; color: var(--txt2); }
        .price-name { font-size: 17px; font-weight: 700; color: var(--txt); margin: 12px 0 5px; }
        .price-desc { font-size: 12px; color: var(--txt2); margin-bottom: 18px; }
        .price-hr   { border: none; border-top: 1px solid var(--border); margin: 16px 0; }
        .price-feats { list-style: none; margin-bottom: 24px; }
        .price-feats li {
            display: flex; align-items: flex-start; gap: 8px;
            font-size: 12px; color: var(--txt2); padding: 4px 0;
        }
        .price-feats li i { color: var(--green); font-size: 10px; margin-top: 2px; flex-shrink: 0; }
        .price-btn {
            display: block; width: 100%; padding: 12px; border-radius: var(--r-sm);
            text-align: center; font-weight: 700; font-size: 13px;
            text-decoration: none; transition: .25s;
        }
        .price-btn-out  { border: 1px solid var(--border); color: var(--txt); }
        .price-btn-out:hover  { background: var(--surface2); color: var(--txt); }
        .price-btn-fill { background: var(--green); color: #fff; }
        .price-btn-fill:hover { background: var(--green-d); color: #fff; }

        /* ════════════════════════════════════
           TESTIMONIALS
        ════════════════════════════════════ */
        .testi-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 18px;
            margin-top: 48px;
        }
        .testi-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: var(--r); padding: 26px; transition: .3s;
        }
        .testi-card:hover { border-color: rgba(22,196,100,.16); }
        .testi-stars { display: flex; gap: 3px; margin-bottom: 12px; }
        .testi-stars i { color: #f59e0b; font-size: 11px; }
        .testi-q { font-size: 13px; line-height: 1.75; color: var(--txt2); font-style: italic; margin-bottom: 16px; }
        .testi-author { display: flex; align-items: center; gap: 10px; }
        .testi-av { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; }
        .testi-nm { font-size: 13px; font-weight: 700; color: var(--txt); }
        .testi-rs { font-size: 11px; color: var(--txt2); }

        /* ════════════════════════════════════
           FOOTER
        ════════════════════════════════════ */
        .qr-footer {
            background: var(--bg);
            border-top: 1px solid var(--border);
            padding: 64px 24px 32px;
            transition: background .35s;
        }
        .footer-grid {
            max-width: 1160px; margin: 0 auto;
            display: grid; grid-template-columns: 2fr 1fr 1fr 1.6fr; gap: 44px;
        }
        .footer-brand img { height: 36px; display: block; margin-bottom: 14px; }
        .footer-brand p { font-size: 13px; color: var(--txt2); line-height: 1.75; }
        .footer-col h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 10px; font-weight: 700; letter-spacing: .12em;
            text-transform: uppercase; color: var(--txt); margin-bottom: 12px;
        }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 8px; }
        .footer-col ul li a { font-size: 13px; color: var(--txt2); text-decoration: none; transition: color .2s; }
        .footer-col ul li a:hover { color: var(--green); }
        .footer-form input {
            width: 100%; padding: 9px 12px; margin-bottom: 8px;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--r-sm); color: var(--txt);
            font-family: inherit; font-size: 13px; outline: none;
            transition: border-color .2s;
        }
        .footer-form input:focus { border-color: var(--green); }
        .footer-form input::placeholder { color: var(--txt2); }
        .footer-form button {
            width: 100%; padding: 9px; border: none;
            background: var(--green); color: #fff; border-radius: var(--r-sm);
            font-family: inherit; font-size: 13px; font-weight: 700;
            cursor: pointer; transition: .25s;
        }
        .footer-form button:hover { background: var(--green-d); }
        .footer-bottom {
            max-width: 1160px; margin: 40px auto 0;
            padding-top: 22px; border-top: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 10px;
        }
        .footer-bottom p { font-size: 12px; color: var(--txt2); }
        .footer-bottom a { color: var(--green); text-decoration: none; }
        .footer-socials { display: flex; gap: 12px; }
        .footer-socials a { font-size: 16px; color: var(--txt2); transition: color .2s; }
        .footer-socials a:hover { color: var(--green); }

        /* ════════════════════════════════════
           RESPONSIVE
        ════════════════════════════════════ */
        @media (max-width: 1100px) {
            .qr-nav, .qr-nav.scrolled { padding-left: 28px; padding-right: 28px; }
        }
        @media (max-width: 991px) {
            .qr-nav { padding: 13px 18px; }
            .qr-nav.scrolled { padding: 9px 18px; }
            .nav-links {
                display: none; flex-direction: column; align-items: flex-start; gap: 2px;
                position: fixed; top: 65px; left: 0; right: 0;
                background: var(--surface); border-bottom: 1px solid var(--border);
                padding: 16px 20px;
            }
            .nav-links.open { display: flex; }
            .nav-links a { padding: 10px 12px; font-size: 15px; width: 100%; }
            .nav-burger { display: flex; }
            .demo-grid   { grid-template-columns: 1fr; gap: 36px; }
            .feat-grid   { grid-template-columns: 1fr; }
            .testi-grid  { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 600px) {
            .hero { padding: 125px 18px 70px; }
            .price-wrap { flex-direction: column; align-items: center; }
            .price-card { max-width: 100%; }
            .footer-grid { grid-template-columns: 1fr; }
            .stats-bar   { flex-direction: column; }
            .stat-cell   { border-right: none; border-bottom: 1px solid var(--border); }
            .stat-cell:last-child { border-bottom: none; }
            .footer-bottom { flex-direction: column; text-align: center; }
        }
    </style>
</head>

<body>

    {{-- PRELOADER --}}
    <div id="preloader">
        <img src="{{ config('global.site_logo') }}" alt="{{ config('global.site_name') }}">
        <div class="pl-track"><div class="pl-fill"></div></div>
    </div>

    {{-- NAVBAR --}}
    <nav class="qr-nav" id="qrNav">
        <div class="nav-logo">
            <a href="/"><img src="{{ config('global.site_logo') }}" alt="{{ config('global.site_name') }}"></a>
        </div>

        <div class="nav-links" id="navLinks">
            <a href="#demo">Demo</a>
            <a href="#product">İmkanlar</a>
            <a href="#pricing">Qiymətlər</a>
            <a href="#testimonials">Rəylər</a>
        </div>

        <div class="nav-right">
            @if(isset($availableLanguages) && count($availableLanguages) > 1)
                <div class="lang-row">
                    @foreach ($availableLanguages as $short => $lang)
                        <a href="/{{ strtolower($short) }}" class="lang-a">
                            <img src="{{ asset('images/icons/flags/' . strtoupper($short) . '.png') }}" alt="{{ __($lang) }}">
                            {{ strtoupper($short) }}
                        </a>
                    @endforeach
                </div>
                <div class="nav-sep"></div>
            @endif

            <button class="theme-btn" id="themeBtn" aria-label="Tema dəyiş">
                <i class="fas fa-sun i-sun"></i>
                <i class="fas fa-moon i-moon"></i>
            </button>

            <div class="nav-sep"></div>

            @guest
                <a href="{{ route('login') }}" class="btn-ghost">Daxil ol</a>
                <a href="{{ route('newrestaurant.register') }}" class="btn-green">Pulsuz Başla</a>
            @else
                <a href="/home" class="btn-green">Panelə keç</a>
            @endguest

            <button class="nav-burger" id="navBurger" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="hero">
        <div class="hero-glow"></div>
        <div class="hero-dots"></div>
        <div class="hero-inner">
            <div class="hero-badge">
                <div class="badge-dot"></div>
                Azərbaycanın #1 QR Menyu Platforması
            </div>
            <h1>Restoranınızı<br><span class="grad">Rəqəmsallaşdırın</span></h1>
            <p class="hero-p">
                Menyuu.az ilə müştəriləriniz QR kodu oxudaraq menyunuzu saniyələr içində açır.
                Sürətli, müasir, tam rəqəmsal.
            </p>
            <div class="hero-btns">
                @guest
                    <a href="{{ route('newrestaurant.register') }}" class="btn-lg-green">
                        <i class="fas fa-rocket"></i> İndi Başla — Pulsuzdur
                    </a>
                @else
                    <a href="/home" class="btn-lg-green">
                        <i class="fas fa-th-large"></i> Panelə keç
                    </a>
                @endguest
                <a href="#demo" class="btn-lg-outline">
                    <i class="fas fa-play-circle"></i> Demo Bax
                </a>
            </div>

            <div class="stats-bar">
                <div class="stat-cell">
                    <div class="stat-n">1<em>Milyon</em></div>
                    <div class="stat-l">{{ __('qrlanding.totalscancount') }}</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-n">250<em>+</em></div>
                    <div class="stat-l">{{ __('qrlanding.happycustomer') }}</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-n">24<em>+</em></div>
                    <div class="stat-l">{{ __('qrlanding.newregistrants') }}</div>
                </div>
            </div>
        </div>
    </section>

    @include('qrsaas.partials.demo')
    @include('qrsaas.partials.product')
    @include('qrsaas.partials.pricing')

    @if(in_array("feautureclients", config('global.modules',[])))
        @include('feautureclients::qrsaas')
    @endif

    @include('qrsaas.partials.testimonials')
    @include('qrsaas.partials.footer')

    {{-- VENDOR JS --}}
    <script src="{{ asset('impactfront') }}/vendor/jquery/dist/jquery.min.js"></script>
    <script src="{{ asset('impactfront') }}/vendor/popper.js/dist/umd/popper.min.js"></script>
    <script src="{{ asset('impactfront') }}/vendor/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="{{ asset('impactfront') }}/vendor/headroom.js/dist/headroom.min.js"></script>
    <script src="{{ asset('impactfront') }}/vendor/onscreen/dist/on-screen.umd.min.js"></script>
    <script src="{{ asset('impactfront') }}/vendor/waypoints/lib/jquery.waypoints.min.js"></script>
    <script src="{{ asset('impactfront') }}/vendor/smooth-scroll/dist/smooth-scroll.polyfills.min.js"></script>
    <script src="{{ asset('custom') }}/js/js.js?id={{ config('version.version')}}"></script>
    <script src="{{ asset('impactfront') }}/js/front.js"></script>
    <?php echo file_get_contents(base_path('public/byadmin/front.js')) ?>
    <script src="{{ asset('custom') }}/js/notify.min.js"></script>
    <script src="{{ asset('ckeditor') }}/ckeditor.js"></script>
    <script>var USER_ID = '{{ auth()->user() && auth()->user() ? auth()->user()->id : "" }}';</script>

    <script>
    (function () {
        var html  = document.documentElement;
        var saved = localStorage.getItem('qr_theme');
        var pref  = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
        html.setAttribute('data-theme', saved || pref);

        /* Theme toggle */
        document.getElementById('themeBtn').addEventListener('click', function () {
            var next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('qr_theme', next);
        });

        /* Preloader */
        function hidePl() {
            var pl = document.getElementById('preloader');
            if (!pl) return;
            pl.classList.add('hidden');
            setTimeout(function () { pl && pl.parentNode && pl.parentNode.removeChild(pl); }, 600);
        }
        window.addEventListener('load', hidePl);
        setTimeout(hidePl, 4500);

        /* Navbar shrink */
        var nav = document.getElementById('qrNav');
        window.addEventListener('scroll', function () {
            nav.classList.toggle('scrolled', window.scrollY > 48);
        }, { passive: true });

        /* Burger */
        var burger = document.getElementById('navBurger');
        var links  = document.getElementById('navLinks');
        burger.addEventListener('click', function () {
            var o = links.classList.toggle('open');
            burger.querySelector('i').className = o ? 'fas fa-times' : 'fas fa-bars';
        });
    })();

    window.onload = function () {
        var ifUser = {!! json_encode(auth()->user() && auth()->user()->hasRole('admin') ? true : false) !!};
        if (ifUser) { initCK(); changeEditable(true); showBtns(); }
        else          { changeEditable(false); }

        CKEDITOR.on('instanceReady', function (ev) {
            ev.editor.on('blur', function () {
                var dom = document.createElement('DIV');
                dom.innerHTML = ev.editor.getSnapshot();
                saveContent(
                    {!! json_encode(url('/')) !!},
                    {!! json_encode(Config::get('app.locale')) !!},
                    ev.editor.name,
                    dom.textContent || dom.innerText
                );
            });
        });

        function showBtns()          { $('.ckedit_btn').show(); }
        function changeEditable(v)   { $('.ckedit').attr('contenteditable', v); }
        function initCK() {
            var els = CKEDITOR.document.find('.ckedit'), i = 0, el;
            while ((el = els.getItem(i++))) {
                CKEDITOR.inline(el, {
                    removePlugins: 'link,image',
                    removeButtons: 'Bold,Italic,Underline,Strike,Subscript,Superscript,RemoveFormat,Scayt,SpecialChar,About,Styles,Cut,Copy,Undo,Redo,Outdent,Indent,Table,HorizontalRule,NumberedList,BulletedList,Blockquote,Format'
                });
            }
        }
        $('.ckedit_btn').on('click', function () {
            CKEDITOR.instances[$(this).next().attr('key')].focus();
        });
        function saveContent(app, locale, key, value) {
            if ({!! config('settings.is_demo')|config('settings.is_demo') !!}) {
                js.notify('Changing strings not allowed in demo mode.', 'warning'); return;
            }
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
            $.ajax({
                type:'POST', url: app+'/admin/languages/'+locale, dataType:'json',
                data: { group:'qrlanding', key:key, language:locale, value:value },
                success: function(r){ if(r) js.notify({!! json_encode(__('qrlanding.success')) !!},'success'); }
            });
        }
    };
    </script>
</body>
</html>
