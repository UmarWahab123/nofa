@php
    $name = $attributes->get('name');
    $locale = app()->getLocale();
@endphp

@error($name)
    <p class="text-red-500 dark:text-red-500 {{ $class ?? '' }}"
        style="padding-top: 2px; font-size: 0.75rem; width: 100%; text-align: {{ $locale == 'ar' ? 'right' : 'left' }};">
        {!! $message !!}
    </p>
@enderror
