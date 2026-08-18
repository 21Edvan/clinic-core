@php
    $currentClinic = $clinic ?? null;

    $brandName =
        $currentClinic?->short_name
        ?: $currentClinic?->name
        ?: 'Clinic Core';
@endphp

@if ($currentClinic?->logo_url)

    <img
        src="{{ $currentClinic->logo_url }}"
        alt="{{ $brandName }}"
        class="mb-2 h-16 max-w-52 object-contain"
    >

@else

    <div class="mb-2 flex size-14 items-center justify-center rounded-xl bg-zinc-900 text-lg font-bold text-white dark:bg-white dark:text-zinc-900">
        {{ mb_strtoupper(mb_substr($brandName, 0, 2)) }}
    </div>

@endif

<p class="text-center font-semibold">
    {{ $brandName }}
</p>