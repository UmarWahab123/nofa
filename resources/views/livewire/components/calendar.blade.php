<x-card loadingTarget="selectDate, previousMonth, nextMonth" class="border-0! p-[0px] overflow-visible">
    <div class="w-full">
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
                    $is_blocked = false;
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
                    if (in_array($day['fullDate'], $blockedDates)) {
                        $class = 'bg-red-500 text-white';
                    }

                    if (count($dateRange) == 1 && $day['fullDate'] == $dateRange[0]) {
                        $class = 'bg-primary text-white';
                        $day['isDisabled'] = true;
                    } elseif (!empty($dateRange) && $dateRange != '[]') {
                        $position = $dateRange[$day['fullDate']]['position'] ?? '';
                        if (!empty($position)) {
                            if ($position == 'start') {
                                $class = 'bg-blue-500 text-white';
                                $day['isDisabled'] = true;
                            }
                            if ($position == 'middle') {
                                $class = 'bg-blue-200';
                            }
                            if ($position == 'end') {
                                $class = 'bg-blue-500 text-white';
                                $day['isDisabled'] = true;
                            }
                        }
                    }
                @endphp

                @if ($day['isDisabled'] === true)
                    <div class="p-2 text-center rounded-lg font-bold {{ $class ?? '' }}">
                        {{ $day['date'] }}
                    </div>
                @else
                    <div class="cursor-pointer p-2 text-center rounded-lg font-bold {{ $class ?? '' }}"
                        wire:click="selectDate('{{ $day['fullDate'] }}')">
                        {{ $day['date'] }}
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</x-card>
