<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title inertia>{{ config('app.name', 'FurniSync') }}</title>
        <meta name="description" content="FurniSync brings furniture shopping and furniture business operations together, connecting customers with trusted local stores and giving retailers tools for inventory, sales, procurement, and delivery.">
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:site_name" content="FurniSync">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="FurniSync | Furniture Shopping and Retail Operations">
        <meta property="og:description" content="Shop furniture from local stores or run your furniture business with FurniSync's connected retail platform.">
        <meta property="og:image" content="{{ asset('Logo Landscape.png') }}">
        <meta name="twitter:card" content="summary_large_image">
        <script type="application/ld+json">
            {
                "@@context": "https://schema.org",
                "@type": "Organization",
                "name": "FurniSync",
                "url": @json(url('/')),
                "logo": @json(asset('Logo Landscape.png')),
                "description": "Furniture retail management and online shopping platform connecting local furniture stores with customers."
            }
        </script>
        @if (config('services.google_site_verification'))
            <meta name="google-site-verification" content="{{ config('services.google_site_verification') }}">
        @endif
        <link rel="icon" type="image/svg+xml" href="/F.svg">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
