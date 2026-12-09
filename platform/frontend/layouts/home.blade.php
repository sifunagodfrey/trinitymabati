{{-- -------------------
     Home Layout
     Used only by the landing page. The header is fixed and transparent
     so the hero can sit behind it, so this layout does not reserve top
     space; the hero handles its own top padding.
------------------- --}}
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('frontend.partials.seo-head')

    <link rel="icon" href="{{ $branding['site_icon'] }}">
    <link rel="apple-touch-icon" href="{{ $branding['apple_touch_icon'] }}">
<!-- Font Awesome CDN Fallback -->
<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.branding')
    @include('frontend.partners.styles')

</head>

<body class="bg-background text-text flex flex-col min-h-screen">

    {{-- Header (fixed, transparent over hero) --}}
    @include('frontend.partials.topbar')
    @include('frontend.partials.header')

    {{-- Page Content --}}
    <main class="storefront-main flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('frontend.partials.footer')

    {{-- Page scripts --}}
    @stack('scripts')

    @include('frontend.partials.whatsapp-chat')
    {{-- @include('frontend.partials.bottom-nav') --}}
    @include('frontend.partials.cart-runtime')

    {{-- Shared visitor exit prompt and first-party cookie consent controls. --}}
    @include('frontend.partials.exit-intent-popup')
    @include('frontend.partials.cookie-consent')
</body>

</html>
