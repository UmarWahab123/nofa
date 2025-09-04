@php
    $active_class = 'bg-gray-100 group';
@endphp

<a href="{{ route($route) }}"
    class="flex items-center p-2 gap-2 text-base text-gray-700 rounded-lg hover:bg-gray-100 group {{ request()->routeIs($route) ? $active_class : '' }}">
    {!! $icon !!}
    <span sidebar-toggle-item>{{ $label }}</span>
</a>
