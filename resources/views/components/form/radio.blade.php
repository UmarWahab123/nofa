@php
    $decoded_options = json_decode(html_entity_decode($options));
    $current_locale = App::getLocale();
@endphp

<div>
    <label for="{{ $attributes->get('id', 'radio-group') }}"
        class="block mb-2 text-sm font-medium text-gray-900">{{ $label }}</label>
    <div class="space-y-2">
        @foreach ($decoded_options as $option)
            <div class="flex items-center gap-2">
                <input type="radio" id="option-{{ $option->value }}-{{ $attributes->get('name', 'radio-group') }}"
                    name="{{ $attributes->get('name', 'radio-group') }}" value="{{ $option->value }}"
                    class="w-4 h-4 border-gray-300 text-blue-600 focus:ring-blue-500 {{ $class ?? '' }}"
                    {{ $attributes }}>
                <label for="option-{{ $option->value }}-{{ $attributes->get('name', 'radio-group') }}"
                    class="pl-2 ml-2 text-sm text-gray-900">{{ $option->label ?? '' }}</label>
            </div>
        @endforeach
    </div>
    @error($attributes->get('wire:model') ?? $attributes->get('name'))
        <p class="pt-3 text-xs w-full" style="color: red; text-align: {{ $current_locale == 'ar' ? 'right' : 'left' }}">
            {{ $message }}
        </p>
    @enderror
</div>
