@php
    $locale = app()->getLocale();
    $locale_names = config('app.locale_names');

    $currentRouteName = Route::currentRouteName();
    $currentParams = Route::current()->parameters();
    $queryParams = Request::query();
@endphp
<div x-data="{ menu: '' }">
    <p @click="dropdown = 'locale_selector'"
        class="!flex !items-center gap-2 hover:bg-gray-300 px-4 py-2 rounded-md cursor-pointer text-white">
        {{ $locale_names[$locale] }}
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            width="16" height="16">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
        </svg>
    </p>
    <x-dropdown dropdownId="locale_selector">
        <ul class="py-1" role="none">
            @foreach ($locale_names as $code => $locale_name)
                <a
                    href="{{ route($currentRouteName, array_merge($currentParams, $queryParams, ['locale' => $code])) }}">
                    <li class="cursor-pointer block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                        {{ $locale_name }}
                    </li>
                </a>
            @endforeach
        </ul>
    </x-dropdown>
</div>
