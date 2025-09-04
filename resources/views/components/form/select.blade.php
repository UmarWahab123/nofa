@php
    $decoded_options = json_decode(html_entity_decode($options));
    $current_locale = App::getLocale();
@endphp


<div>
    <label for="{{ $attributes->get('id', 'select-field') }}"
        class="block mb-2 text-sm text-gray-900">{{ $label }}</label>
    <select id="{{ $attributes->get('id', 'select-field') }}"
        class="border border-gray-300 text-gray-900 text-sm pr-2 rounded-md focus:ring-blue-600 focus:border-blue-600 block w-full px-5 py-4 dark:focus:ring-blue-500 dark:focus:border-blue-500 {{ $class ?? '' }}"
        {{ $attributes }}>
        <option value="">{{ trans('generic.select') }}</option>
        @foreach ($decoded_options as $option)
            <option value="{{ $option->value }}">{{ $option->label ?? '' }}</option>
        @endforeach
    </select>
    @error($attributes->get('wire:model'))
        <p
            style="padding-top: 0.75rem; font-size: 0.75rem; width: 100%; color: red; text-align: {{ $current_locale == 'ar' ? 'right' : 'left' }};">
            {{ $message }}
        </p>
    @enderror
</div>
