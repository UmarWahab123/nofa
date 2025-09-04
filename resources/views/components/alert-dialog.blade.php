<x-modal title="{{ $title ?? trans('generic.please_confirm') }}" modalId="{{ $modalId ?? '' }}"
    loadingTarget="{{ $loadingTarget ?? '' }}" btn:wire:confirm="{{ $attributes->get('btn:wire:confirm') }}">
    <div class="space-y-8">
        {{ $slot }}
    </div>
</x-modal>
