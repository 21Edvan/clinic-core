<meta charset="utf-8" />

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
/>

@php
    $currentClinic = $clinic ?? null;

    $brandName =
        $currentClinic?->short_name
        ?: $currentClinic?->name
        ?: 'Clinic Core';
@endphp

<title>
    {{ filled($title ?? null)
        ? $title . ' - ' . $brandName
        : $brandName
    }}
</title>

@if ($currentClinic?->favicon_url)
    <link
        rel="icon"
        href="{{ $currentClinic->favicon_url }}"
    >
@else
    <link rel="icon" href="/favicon.ico" sizes="any">
@endif

@vite([
    'resources/css/app.css',
    'resources/js/app.js'
])

@fluxAppearance