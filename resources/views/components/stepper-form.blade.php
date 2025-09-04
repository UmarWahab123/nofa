@php
    $decoded_steps = json_decode(html_entity_decode($steps));
    $active_index = null;
    foreach ($decoded_steps as $index => $step) {
        if ($step->id === $active) {
            $active_index = $index;
            break;
        }
    }
@endphp

<div x-data="{ open: window.innerWidth >= 1024 }" class="w-full">
    <!-- Toggle button for mobile -->
    <button @click="open = !open"
        class="lg:hidden flex items-center justify-between space-x-2 py-2 rounded-md w-full text-center">
        <p class="flex items-center gap-2"> <span
                class="flex items-center justify-center text-xs px-2 py-1 font-bold border bg-primary text-white border-blue-600 dark:border-blue-500 rounded-full shrink-0">
                {{ $active_index + 1 }} / {{ count($decoded_steps) }}
            </span><span class="font-bold">{{ $decoded_steps[$active_index]->label }}</span>
        </p>
        <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transform transition-transform"
            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    <!-- Steps -->
    <div x-show="open" @resize.window="open = window.innerWidth >= 1024" class="mt-4 lg:mt-0">
        <ol class="flex flex-col lg:flex-row justify-between items-start lg:items-center! gap-4">
            @foreach ($decoded_steps as $index => $step)
                @php
                    $is_active = $index <= $active_index || $active == $step->id;
                @endphp
                @if ($index > 0)
                    <div style="height: 1.5px; width: 100%;"
                        class="flex-1 {{ $is_active ? 'bg-primary' : 'bg-gray-200' }}">
                    </div>
                @endif
                <li class="flex items-center space-x-2.5 rtl:space-x-reverse">
                    <span
                        class="flex items-center justify-center w-[42px] h-[42px] border {{ $is_active ? 'bg-primary text-white! border-blue-600 dark:border-blue-500' : '' }} rounded-full shrink-0">
                        @if (!empty($step->icon))
                            {!! $step->icon !!}
                        @else
                            {{ $index + 1 }}
                        @endif
                    </span>
                    <span>
                        <h3 class="text-sm font-medium leading-tight">{{ $step->label ?? '' }}</h3>
                        <p class="text-xs text-gray-500">{{ $step->description ?? '' }}</p>
                    </span>
                </li>
            @endforeach
        </ol>
    </div>
</div>
