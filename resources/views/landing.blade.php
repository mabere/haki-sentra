<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @php
        $appName = app_setting('app_name', 'Sentra KI');
        $institutionName = app_setting('institution_legal_name', 'Universitas Panca Sakti Bekasi');
        $pageTitle = "{$appName} - {$institutionName}";
        $metaDescription = app_setting(
            'app_description',
            "Pusat layanan resmi Hak Kekayaan Intelektual (HKI) {$institutionName} untuk pengajuan Hak Cipta, Paten, Merek, dan Desain Industri secara cepat dan transparan."
        );
        $logoUrl = app_setting_logo('logo');
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $logoUrl }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $logoUrl }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ app_setting_logo('favicon') }}">

    <!-- Non-blocking Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap"
            rel="stylesheet">
    </noscript>

    <!-- Vite Compiled Assets (Tailwind v4 + Local Lucide Icons) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
        }
    </style>

    <!-- Structured Data (Schema.org) -->
    @php
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => "{$appName} - {$institutionName}",
            'url' => route('home'),
            'logo' => $logoUrl,
            'email' => app_setting('institution_email', 'lppm@panca-sakti.ac.id'),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
</head>

<body class="bg-slate-50 text-slate-800 antialiased selection:bg-navy-900 selection:text-white">
    @include('landing.partials.navbar')

    <main>
        @include('landing.partials.hero')
        @include('landing.partials.sections')
    </main>

    @include('landing.partials.footer')
    @include('landing.partials.modals-and-scripts')
</body>

</html>
