<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Адријан Живков">

    @php
        $title = ($meta['title'] ?? 'Во вечен спомен на Адријан Живков') . ' | adrijanzivkov.org';
        $description = $meta['description'] ?? 'Пријатели и семејство на Адријан Живков, во негова чест: помош за луѓе и семејства во потреба и натпревар за идеи на младите.';
        $url = url()->full();
        if (!isset($meta['image'])) {
            $image = url()->to('/') . '/images/meta/default.jpg';
        } else {
            $image = $meta['image'];
        }
        $imageFile = public_path(parse_url($image, PHP_URL_PATH) ?? '');
        $imageSize = str_starts_with($image, url('/')) && is_file($imageFile) ? getimagesize($imageFile) : false;
        if ($imageSize) {
            $image .= (str_contains($image, '?') ? '&' : '?') . 'v=' . substr(md5_file($imageFile), 0, 8);
        }
    @endphp

    <title inertia>{{ config('app.name', 'Zdruzhenie Adrijan Zhivkov') }}</title>

    <meta name="description" content="{{ $description }}">
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ $url }}" />
    <meta property="og:title" content="{{ $title }}" />
    <meta property="og:description" content="{{ $description }}" />
    <meta property="og:image" content="{{ $image }}" />
    <meta property="og:image:secure_url" content="{{ $image }}" />
    @if ($imageSize)
    <meta property="og:image:width" content="{{ $imageSize[0] }}" />
    <meta property="og:image:height" content="{{ $imageSize[1] }}" />
    <meta property="og:image:type" content="{{ $imageSize['mime'] }}" />
    @endif
    <meta property="og:image:alt" content="{{ $title }}" />
    <meta property="og:site_name" content="adrijanzivkov.org" />
    <meta name="twitter:url" content="{{ $url }}" />
    <meta name="twitter:title" content="{{ $title }}" />
    <meta name="twitter:description" content="{{ $description }}" />
    <meta name="twitter:image" content="{{ $image }}" />
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/manifest.webmanifest">


    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=lora:400,500,600,400i,500i&display=swap" rel="stylesheet" />

    @routes
    @vite(['resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
    @inertiaHead
</head>
<body class="font-sans antialiased">
@inertia
</body>
</html>
