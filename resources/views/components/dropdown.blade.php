{{-- <div x-show="dropdown" @click.away="dropdown = false" x-transition x-cloak
    class="fixed z-10 mt-2 w-48 bg-white rounded-md shadow-lg {{ $class ?? '' }}">
    {{ $slot }}
</div> --}}


{{-- <div x-show="dropdown" @click.away="dropdown = false" x-transition x-cloak
    class="fixed z-10 mb-2 w-48 bg-white rounded-md shadow-lg {{ $class ?? '' }}">
    {{ $slot }}
</div> --}}

{{-- <div x-description="Dropdown menu, show/hide based on menu state." x-show="menu == '{{ $dropdownId }}'" x-cloak
    @keydown.escape.stop="menu = ''" @click.away="menu = ''" x-transition:enter="transition ease-out duration-100"
    x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100"
    x-transition:leave-end="transform opacity-0 scale-95"
    class="absolute z-10 border border-gray-200 w-48 origin-top-right bg-white rounded-md shadow-md p-4 {{ $class ?? '' }}"
    role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
    {{ $slot }}
</div> --}}


<div x-description="Dropdown menu, show/hide based on menu state." x-show="menu == '{{ $dropdownId }}'" x-cloak
    @keydown.escape.stop="menu = ''" @click.away="menu = ''" x-transition:enter="transition ease-out duration-100"
    x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100"
    x-transition:leave-end="transform opacity-0 scale-95"
    class="{{ ($overrideClass ?? 0) == 1 ? $class : 'absolute z-10 border border-gray-200 w-48 origin-top-right bg-white rounded-md shadow-md p-4 ' . $class ?? '' }}"
    role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
    {{ $slot }}
</div>
