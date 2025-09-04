@php
    $loadingTarget =
        $attributes->get('wire:click') ?? ($attributes->get('wire:target') ?? $attributes->get('loadingTarget'));
    $click = $attributes->get('wire:click');
@endphp

{{--  --}}
{{-- class="relative" --}}

<div class="relative">
    <div wire:loading wire:target="{{ $loadingTarget }}"
        class="absolute inset-0 top-0 bottom-0 left-0 right-0 bg-white bg-opacity-50 rounded-lg z-[100]"
        id="loading-overlay">
        <div class="flex items-center justify-center h-full">
            <div class="w-16 h-16 border-4 border-t-transparent border-blue-500 rounded-full animate-spin"></div>
        </div>
    </div>
    <div class="border p-4 rounded-md {{ $class ?? '' }}" {{ !empty($click) ? 'wire:click=' . $click : '' }}>
        {{ $slot }}
    </div>
</div>
