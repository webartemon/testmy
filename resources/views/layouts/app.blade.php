<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title'){{ pageSubTitle() }}</title>
    <meta name="description" content="@yield('description'){{ pageSubTitle() }}">
    <meta property="og:title" content="@yield('title'){{ pageSubTitle() }}">
    <meta property="og:description" content="@yield('description'){{ pageSubTitle() }}">
    <meta property="og:site_name" content="{{ config('app.domain') }}">
    <meta property="og:url" content="{{ Request::url() }}/">
    <meta property="og:type" content="website">
    <link type="image/x-icon" rel="shortcut icon" href="/images/favicon/favicon.ico">

    <link type="image/png" sizes="16x16" rel="icon" href="/images/favicon/favicon-16x16.png">
    <link type="image/png" sizes="32x32" rel="icon" href="/images/favicon/favicon-32x32.png">
    <link type="image/png" sizes="96x96" rel="icon" href="/images/favicon/favicon-96x96.png">
    <link type="image/png" sizes="120x120" rel="icon" href="/images/favicon/favicon-120x120.png">

    <link type="image/png" sizes="72x72" rel="icon" href="/images/favicon/android-icon-72x72.png">
    <link type="image/png" sizes="96x96" rel="icon" href="/images/favicon/android-icon-96x96.png">
    <link type="image/png" sizes="144x144" rel="icon" href="/images/favicon/android-icon-144x144.png">
    <link type="image/png" sizes="192x192" rel="icon" href="/images/favicon/android-icon-192x192.png">
    <link type="image/png" sizes="512x512" rel="icon" href="/images/favicon/android-icon-512x512.png">

    <link sizes="57x57" rel="apple-touch-icon" href="/images/favicon/apple-touch-icon-57x57.png">
    <link sizes="60x60" rel="apple-touch-icon" href="/images/favicon/apple-touch-icon-60x60.png">
    <link sizes="72x72" rel="apple-touch-icon" href="/images/favicon/apple-touch-icon-72x72.png">
    <link sizes="76x76" rel="apple-touch-icon" href="/images/favicon/apple-touch-icon-76x76.png">
    <link sizes="114x114" rel="apple-touch-icon" href="/images/favicon/apple-touch-icon-114x114.png">
    <link sizes="120x120" rel="apple-touch-icon" href="/images/favicon/apple-touch-icon-120x120.png">
    <link sizes="144x144" rel="apple-touch-icon" href="/images/favicon/apple-touch-icon-144x144.png">
    <link sizes="152x152" rel="apple-touch-icon" href="/images/favicon/apple-touch-icon-152x152.png">
    <link sizes="180x180" rel="apple-touch-icon" href="/images/favicon/apple-touch-icon-180x180.png">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preload" href="{{ mix('/css/app.css') }}" as="style">
    <link rel="stylesheet" href="{{ mix('/css/app.css') }}">
    @if (View::hasSection('og_image'))
        <meta property='og:image' content="@yield('og_image')">
        <meta name="twitter:image" content="@yield('og_image')">
    @else
        <meta property='og:image' content="{{ url('/images/default-big.webp') }}">
        <meta name="twitter:image" content="{{ url('/images/default-big.webp') }}">
    @endif
    @if(request()->route())
        @if (View::hasSection('canonical'))
            <link rel="canonical" href="@yield('canonical')">
        @else
            @if(request('pageQuery'))
                <link rel="canonical"
                      href="{{ preg_replace('/\/'.preg_quote(request('pageQuery'), '/').'$/', '', rtrim(Request::url(), '/')) }}/">
            @endif
        @endif
    @endif
    @if (View::hasSection('relLinks'))

        @yield('relLinks')
    @endif
    @if (View::hasSection('css'))

        @yield('css')
    @endif
    @if (View::hasSection('schema'))

        @yield('schema')
    @endif
    @if (View::hasSection('noindex'))

        <meta name="robots" content="noindex">
    @endif
    @if (View::hasSection('noindex_googlebot'))

        <meta name="googlebot" content="noindex">
    @endif

</head>
<body>
<div class="mob-search-panel" id="mobSearchPanel">
    <form id="mobileSearch" action="{{ route('web.searchSend') }}" method="POST">
        @csrf
        <input type="text" id="mobSi" name="query" placeholder="Исполнитель или трек…" autocomplete="off"/>

        <button class="sbtn">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="M21 21l-4.35-4.35"></path>
            </svg>
        </button>
    </form>
    <div class="mob-cancel" onclick="closeMobSearch()">Отмена</div>
</div>


@include('layouts.header')

<div class="layout" id="content-ajax">
    @include('layouts.sidebar')

    <main class="main">
        @yield('content')

        @include('layouts.footer')
    </main>
</div>

<div class="drawer-overlay" id="drawerOverlay" onclick="closeDrawer()"></div>

<div id="loading-indicator" style="display: none">
    <div class="equalizer">
        <div class="bar"></div>
        <div class="bar"></div>
        <div class="bar"></div>
        <div class="bar"></div>
        <div class="bar"></div>
    </div>
</div>

@include('layouts.player')


<div id="success"></div>
<div id="error"></div>

<script src="{{ mix('js/app.js') }}" defer></script>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8PGV0QBJTL"></script>

<script>
    function openDrawer() {
        document.getElementById('drawer').classList.add('open');
        document.getElementById('drawerOverlay').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {
        document.getElementById('drawer').classList.remove('open');
        document.getElementById('drawerOverlay').classList.remove('open');
        document.body.style.overflow = '';
    }

    function openMobSearch() {
        document.getElementById('mobSearchPanel').classList.add('open');
        document.getElementById('mobSi').focus();
    }

    function closeMobSearch() {
        document.getElementById('mobSearchPanel').classList.remove('open');
        document.getElementById('mobSi').value = '';
    }

    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }

    gtag('js', new Date());
    gtag('config', 'G-8PGV0QBJTL');

    var ahrefs_analytics_script = document.createElement('script');
    ahrefs_analytics_script.async = true;
    ahrefs_analytics_script.src = 'https://analytics.ahrefs.com/analytics.js';
    ahrefs_analytics_script.setAttribute('data-key', 'Pf3EKRHz/CGq9bZfSq8gBw');
    document.getElementsByTagName('head')[0].appendChild(ahrefs_analytics_script);

</script>
</body>
</html>
