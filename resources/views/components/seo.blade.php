@props([
    'title' => config('app.name'),
    'description' => '',
    'canonical' => url()->current(),
    'image' => asset('images/brand/alenkosa-mark.png'),
    'imageWidth' => null,
    'imageHeight' => null,
    'robots' => 'index,follow,max-image-preview:large',
    'type' => 'website',
    'schema' => null,
    'alternates' => [],
])

@php
    $imagePath = (string) parse_url($image, PHP_URL_PATH);
    $imageExtension = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
    $imageType = match ($imageExtension) {
        'jpg', 'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        default => 'image/png',
    };

    if ($imageWidth === null || $imageHeight === null) {
        $localImage = public_path(ltrim($imagePath, '/'));
        $size = is_file($localImage) ? @getimagesize($localImage) : false;

        if ($size !== false) {
            $imageWidth = $size[0];
            $imageHeight = $size[1];
        }
    }
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $canonical }}">
<meta name="robots" content="{{ $robots }}">

@if (! empty($alternates))
    @foreach ($alternates as $locale => $href)
        <link rel="alternate" hreflang="{{ $locale }}" href="{{ $href }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $alternates['id'] ?? $canonical }}">
@endif

<meta property="og:type" content="{{ $type }}">
<meta property="og:site_name" content="Alenkosa">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $image }}">
@if (str_starts_with($image, 'https://'))
    <meta property="og:image:secure_url" content="{{ $image }}">
@endif
<meta property="og:image:type" content="{{ $imageType }}">
@if ($imageWidth && $imageHeight)
    <meta property="og:image:width" content="{{ $imageWidth }}">
    <meta property="og:image:height" content="{{ $imageHeight }}">
@endif
<meta property="og:image:alt" content="{{ __('site.meta.og_alt') }}">
<meta property="og:locale" content="{{ current_locale_is_en() ? 'en_US' : 'id_ID' }}">
<meta property="og:locale:alternate" content="{{ current_locale_is_en() ? 'id_ID' : 'en_US' }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
<meta name="twitter:image:alt" content="{{ __('site.meta.og_alt') }}">

@if ($schema)
    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endif
