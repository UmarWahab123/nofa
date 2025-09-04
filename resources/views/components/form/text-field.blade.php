<div x-data="{ isFocused: false }">
    @if (!empty($label))
        <label for="{{ $attributes->get('wire:model') ?? 'text-field' }}"
            class="mb-2 text-gray-800 block text-heading text-sm">{{ $label }}
            @if ($isRequired ?? '' == 'true')
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <div :class="isFocused ? 'border-primary' : 'border-gray-300'"
        class="flex items-center gap-4 border hover:!border-primary focus-within:!border-primary p-1 rounded-md transition-all {{ $containerClass ?? '' }}">
        <div class="flex-1">
            <input @focus="isFocused = true" @blur="isFocused = false" placeholder="{{ $placeholder ?? '' }}"
                class="w-full border-0 focus:outline-none h-full focus:ring-0 focus:border-transparent px-2 {{ $class ?? '' }}"
                {{ $attributes }} />
        </div>

        @if (!empty($buttonLabel))
            <div>
                <x-form.button label='{{ $buttonLabel }}' type="button"
                    buttonClass="{{ $buttonClass ?? 'fill' }} py-2!"
                    btn:wire:click="{{ $attributes->get('btn:wire:click') }}" />
            </div>
        @endif
    </div>

    <x-form-error name="{{ $attributes->get('wire:model') }}" class="{{ $errorClass ?? '' }}" />
</div>
