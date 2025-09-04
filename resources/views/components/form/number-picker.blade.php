@php
    $count = $count ?? 0;
@endphp

<div class="flex gap-2">
    <div class="cursor-pointer {{ $count == 0 ? 'opacity-50' : '' }}"
        wire:click="{{ $attributes->get('wire:click') }}('minus', '{{ $ageGroup ?? 'adult' }}')">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            height="24" width="24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
    </div>
    <p class="font-bold">{{ $count }}</p>
    <div class="cursor-pointer" wire:click="{{ $attributes->get('wire:click') }}('plus', '{{ $ageGroup ?? 'adult' }}')">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" height="24" width="24">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
    </div>
</div>
