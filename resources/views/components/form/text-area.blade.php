@php
    $id = $attributes->get('id');
@endphp

<div>
    @if (!empty($label))
        <label for="{{ $id }}" class="mr-2 text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif
    <textarea rows="{{ $rows ?? 15 }}"
        class="p-4 block w-full mt-1 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
        placeholder="{{ $placeholder ?? '' }}" {{ $attributes }} id="{{ $id }}"></textarea>
    @error($attributes->get('wire:model'))
        <span class="text-xs text-red-600">{{ $message }}</span>
    @enderror
</div>
