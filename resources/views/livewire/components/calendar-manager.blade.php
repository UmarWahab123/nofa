<x-card loadingTarget="selectDate, previousMonth, nextMonth" class="!border-0 !p-[0px] {{ $this->card_style ?? '' }}">
    <div>
        <div class="flex justify-between items-center mb-4 rtl:flex-row-reverse">
            <button wire:click="previousMonth({{ $currentYear }}, {{ $currentMonth - 1 }})"
                class="px-2 py-1 bg-gray-200 rounded">◀</button>
            <h2 class="text-lg font-semibold">
                @php
                    $date = \Carbon\Carbon::create($currentYear, $currentMonth);
                    $month = 'generic.' . strtolower($date->format('F'));
                @endphp
                {{ trans($month) }} {{ $date->format('Y') }}
            </h2>
            <button wire:click="nextMonth({{ $currentYear }}, {{ $currentMonth + 1 }})"
                class="px-2 py-1 bg-gray-200 rounded">▶</button>
        </div>

        <div class="grid grid-cols-7 gap-2 text-center text-xs">
            <div>{{ trans('generic.SUN') }}</div>
            <div>{{ trans('generic.MON') }}</div>
            <div>{{ trans('generic.TUE') }}</div>
            <div>{{ trans('generic.WED') }}</div>
            <div>{{ trans('generic.THU') }}</div>
            <div>{{ trans('generic.FRI') }}</div>
            <div>{{ trans('generic.SAT') }}</div>
        </div>

        <div class="grid grid-cols-7 gap-2 mt-2">
            @foreach ($dates as $day)
                @php
                    $is_blocked = in_array($day['fullDate'], $blockedDates);
                    $class = 'bg-transparent';

                    if ($day['month'] === 'prev') {
                        $class = 'text-gray-400';
                    } elseif ($day['month'] === 'next') {
                        $class = 'cursor-pointer text-gray-400';
                    } elseif ($day['isDisabled'] === true) {
                        $class = 'text-gray-400';
                    } elseif ($day['month'] === 'current') {
                        $class = 'cursor-pointer text-gray-500';
                    }

                    if ($is_blocked) {
                        $class = 'bg-red-500 text-white';
                    } elseif ($selected_date == $day['fullDate']) {
                        $class = 'bg-blue-500 text-white';
                    }
                    $dropdownId = 'date_menu_' . $day['fullDate'];
                @endphp

                <div x-data="{ menu: '' }">
                    <div @click="menu = 'date_menu'"
                        class="p-2 text-center rounded-lg font-bold cursor-pointer {{ $class ?? '' }} {{ $day['isDisabled'] ? 'pointer-events-none select-none' : '' }}">
                        {{ $day['date'] }}
                    </div>

                    <x-dropdown dropdownId="date_menu">
                        <p class="px-4 mt-4 font-bold">
                            {{ \Carbon\Carbon::parse($day['fullDate'])->format('F j, Y') }}
                        </p>
                        <x-divider />
                        <ul class="py-1" role="none">
                            <li wire:click="selectDate('{{ $day['fullDate'] }}', '{{ $is_blocked ? 'unblock' : 'block' }}')"
                                class="cursor-pointer block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                role="menuitem">
                                {{ $is_blocked ? trans('admin.unblock_this_date') : trans('admin.block_this_date') }}
                            </li>
                            @if ($has_time_slots)
                                <li wire:click="selectDate('{{ $day['fullDate'] }}', 'manage_timeslots')"
                                    class="cursor-pointer block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                    role="menuitem">
                                    {{ trans('admin.manage_timeslots') }}
                                </li>
                            @endif
                        </ul>
                    </x-dropdown>
                </div>
            @endforeach
        </div>
    </div>
</x-card>
