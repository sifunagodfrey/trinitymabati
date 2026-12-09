{{-- -------------------
     Frontend App Layout - Trinity Mabati Factory
------------------- --}}
<!DOCTYPE html>
<html lang="en">

<head>
    {{-- Meta --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('frontend.partials.seo-head')

    <link rel="icon" href="{{ $branding['site_icon'] }}">
    <link rel="apple-touch-icon" href="{{ $branding['apple_touch_icon'] }}">

    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Shared WhatsApp order formatter used by product, cart and checkout actions. --}}
    @include('frontend.partials.whatsapp-order-message')

    {{-- Font Awesome CDN - Load AFTER Vite --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        referrerpolicy="no-referrer"
    >

    @include('partials.branding')
    @include('frontend.partners.styles')

    {{-- Existing inline styles remain here --}}
</head>

<body class="bg-background text-gray-800 flex flex-col min-h-screen">

    {{-- Topbar --}}
    @include('frontend.partials.topbar')

    {{-- Header --}}
    @include('frontend.partials.header')

    {{-- Page Content --}}
    <main class="storefront-main flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('frontend.partials.footer')

    {{-- Page scripts pushed by child views --}}
    @stack('scripts')

    {{-- @include('frontend.partials.bottom-nav') --}}
    @include('frontend.partials.whatsapp-chat')
    @include('frontend.partials.cart-runtime')

    {{-- Shared visitor exit prompt and first-party cookie consent controls. --}}
    @include('frontend.partials.exit-intent-popup')
    @include('frontend.partials.cookie-consent')
</body>

</html>
