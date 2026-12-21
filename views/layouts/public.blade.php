@php
    $profile = $profile ?? data_get($application ?? null, 'organizationProfile');
    $themeTokens = (array) ($themeConfig ?? data_get($application ?? null, 'activeTheme.configuration', []));

    // Validasi warna dari pengaturan tema; nilai tidak valid kembali ke default tema.
    $normalizeHex = static function ($value, string $fallback): string {
        $value = is_string($value) ? trim($value) : '';
        if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $value, $match) === 1) {
            $hex = strtolower($match[1]);
            if (strlen($hex) === 3) {
                $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
            }

            return '#'.$hex;
        }

        return $fallback;
    };

    $primaryColor = $normalizeHex($themeTokens['primary_color'] ?? null, '#15803d');
    $secondaryColor = $normalizeHex($themeTokens['secondary_color'] ?? null, '#071f13');
    $accentColor = $normalizeHex($themeTokens['accent_color'] ?? null, '#a3e635');

    // Kontras WCAG: pilih teks putih atau ink dan gelapkan primary untuk teks di atas latar terang.
    $hexToRgb = static function (string $hex): array {
        $hex = ltrim($hex, '#');

        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    };
    $luminance = static function (array $rgb): float {
        $channels = array_map(static function ($value): float {
            $channel = $value / 255;

            return $channel <= 0.03928 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4;
        }, $rgb);

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    };
    $contrast = static function (string $a, string $b) use ($hexToRgb, $luminance): float {
        $light = $luminance($hexToRgb($a));
        $dark = $luminance($hexToRgb($b));

        return (max($light, $dark) + 0.05) / (min($light, $dark) + 0.05);
    };
    $inkColor = '#0f172a';
    $onColor = static function (string $background) use ($contrast, $inkColor): string {
        return $contrast($background, '#ffffff') >= $contrast($background, $inkColor) ? '#ffffff' : $inkColor;
    };
    $mixWithBlack = static function (string $hex, float $ratio) use ($hexToRgb): string {
        [$r, $g, $b] = $hexToRgb($hex);
        $factor = 1 - $ratio;

        return sprintf('#%02x%02x%02x', (int) round($r * $factor), (int) round($g * $factor), (int) round($b * $factor));
    };
    $primaryInk = $primaryColor;
    for ($step = 0; $step <= 100; $step++) {
        $candidate = $step === 0 ? $primaryColor : $mixWithBlack($primaryColor, $step / 100);
        if ($contrast($candidate, '#ffffff') >= 4.5 && $contrast($candidate, '#f8fafc') >= 4.5) {
            $primaryInk = $candidate;

            break;
        }
    }

    $onPrimary = $onColor($primaryColor);
    $onSecondary = $onColor($secondaryColor);
    $onAccent = $onColor($accentColor);

    $siteDisplayName = data_get($profile, 'website_name') ?? data_get($application ?? null, 'name') ?? config('app.name', 'Webuild');
    $seoTitle = $seo['title'] ?? $siteDisplayName;
    $seoDescription = $seo['description'] ?? 'Portal resmi layanan informasi publik.';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    @if(! empty($seo['keywords']))
        <meta name="keywords" content="{{ $seo['keywords'] }}">
    @endif
    <link rel="canonical" href="{{ $seo['url'] ?? url()->current() }}">

    <meta property="og:site_name" content="{{ $siteDisplayName }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
    <meta property="og:url" content="{{ $seo['url'] ?? url()->current() }}">
    <meta name="twitter:card" content="{{ ! empty($seo['image']) ? 'summary_large_image' : 'summary' }}">
    @if(! empty($seo['image']))
        <meta property="og:image" content="{{ $seo['image'] }}">
        <meta name="twitter:image" content="{{ $seo['image'] }}">
    @endif
    @if(! empty($seo['schema']))
        <script type="application/ld+json">{!! json_encode($seo['schema'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    @if(data_get($profile, 'favicon_url'))
        <link rel="icon" href="{{ data_get($profile, 'favicon_url') }}">
    @else
        <link rel="icon" href="/favicon.ico" sizes="any">
    @endif

    {{-- CSS & JS hasil build (dist/) didaftarkan di theme.json → assets --}}
    @themeAssets('dlhk')

    {{-- Warna dari pengaturan tema menjadi token Tailwind: bg-primary, text-secondary, dll. --}}
    <style>
        :root {
            --theme-primary: {{ $primaryColor }};
            --theme-primary-ink: {{ $primaryInk }};
            --theme-secondary: {{ $secondaryColor }};
            --theme-accent: {{ $accentColor }};
            --theme-on-primary: {{ $onPrimary }};
            --theme-on-secondary: {{ $onSecondary }};
            --theme-on-accent: {{ $onAccent }};
        }
    </style>

    @if(! empty($headScript ?? null))
        {!! $headScript !!}
    @elseif(! empty($rybbitSiteId ?? null) && ! empty($rybbitInstanceUrl ?? null))
        <script defer src="{{ rtrim($rybbitInstanceUrl, '/') }}/api/script.js" data-site-id="{{ $rybbitSiteId }}"></script>
    @endif
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-white font-sans text-slate-800 antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:shadow">Lewati ke konten utama</a>

    <div class="page-progress" data-page-progress aria-hidden="true"></div>

    @include('themes.dlhk.layouts.header')

    <main id="konten-utama" class="site-main flex-1">
        @yield('content')
    </main>

    @include('themes.dlhk.layouts.footer')

    @stack('scripts')
</body>
</html>
