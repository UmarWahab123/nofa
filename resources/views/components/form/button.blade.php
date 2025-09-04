@php
    $click = html_entity_decode($attributes->get('btn:wire:click') ?? $attributes->get('wire:click'));
    $target = html_entity_decode(
        $attributes->get('btn:wire:click') ?? ($attributes->get('wire:click') ?? $attributes->get('wire:target')),
    );
    $attributes = $attributes->filter(fn($value, $key) => $key !== 'wire:click');

    $variants = [
        'outlined' => '!border !border-primary !text-primary hover:!bg-primary hover:!text-white py-3',
        'filled' => '!border !border-primary !bg-primary text-white text-xs py-3',
    ];
@endphp

<button type="{{ $type ?? 'button' }}" {{ $attributes }} wire:click='{{ $click }}'
    class="rounded-md px-4 py-2 {{ $variants[$variant ?? 'filled'] }} {{ $buttonClass ?? '' }}"
    wire:loading.attr="disabled" wire:target="{{ $target }}" id="{{ $buttonId ?? Str::random(8) }}">
    @if (!empty($label))
        <span wire:loading.remove wire:target="{{ $target }}">
            {{ $label ?? '' }}
        </span>
        <span wire:loading wire:target="{{ $target }}">
            {{ trans('generic.loading') }}...</span>
    @else
        <span wire:loading.remove wire:target="{{ $target }}">
            {{ $slot }}
        </span>
        <span wire:loading wire:target="{{ $target }}">
            {{ trans('generic.loading') }}...</span>
    @endif
</button>
