<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $pageTitle = trim($__env->yieldContent('title'));
        $pageDesc = trim($__env->yieldContent('description')) ?: 'منصة محلية في غزة للتصليح وإعادة الاستخدام وربط العائلات بالحرفيين والورش.';
    @endphp
    <title>{{ $pageTitle ? $pageTitle . ' | عمّار' : 'عمّار | صلّح، وأعطِ فرصة جديدة' }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <meta property="og:title" content="{{ $pageTitle ? $pageTitle . ' | عمّار' : 'عمّار | صلّح، وأعطِ فرصة جديدة' }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:type" content="website">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Readex+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/amar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/glass.css') }}">
    @stack('head')
</head>
<body>
    @includeWhen(session('amar_demo'), 'partials.demo-bar')
    @include('partials.header')

    <main id="main-content">
        @if (session('status'))
            <div class="container" style="padding-top:20px">
                <p class="form-message" role="status">{{ session('status') }}</p>
            </div>
        @endif
        @yield('content')
    </main>

    @include('partials.footer')
    <script src="{{ asset('js/amar.js') }}" defer></script>
    <script src="{{ asset('js/glass.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
