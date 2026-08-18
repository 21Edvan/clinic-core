@props([
    'sidebar' => false,
])

@php
    $currentClinic = $clinic ?? null;

    $brandName =
        $currentClinic?->short_name
        ?: $currentClinic?->name
        ?: 'Clinic Core';

    $logoUrl = $currentClinic?->logo_url;

    $initials = mb_strtoupper(
        mb_substr($brandName, 0, 2)
    );
@endphp

@if ($sidebar)

    <flux:sidebar.brand
        :name="$brandName"
        {{ $attributes }}
    >
        <x-slot
            name="logo"
            class="flex aspect-square size-8 items-center justify-center overflow-hidden rounded-md bg-white dark:bg-zinc-800"
        >
            @if ($logoUrl)
                <img
                    src="{{ $logoUrl }}"
                    alt="{{ $brandName }}"
                    class="size-8 object-contain"
                >
            @else
                <span class="text-xs font-bold text-zinc-700 dark:text-zinc-200">
                    {{ $initials }}
                </span>
            @endif
        </x-slot>
    </flux:sidebar.brand>

@else

    <flux:brand
        :name="$brandName"
        {{ $attributes }}
    >
        <x-slot
            name="logo"
            class="flex aspect-square size-8 items-center justify-center overflow-hidden rounded-md bg-white dark:bg-zinc-800"
        >
            @if ($logoUrl)
                <img
                    src="{{ $logoUrl }}"
                    alt="{{ $brandName }}"
                    class="size-8 object-contain"
                >
            @else
                <span class="text-xs font-bold text-zinc-700 dark:text-zinc-200">
                    {{ $initials }}
                </span>
            @endif
        </x-slot>
    </flux:brand>

@endif