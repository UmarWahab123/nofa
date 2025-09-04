<div class="p-4 space-y-4">
    <x-form.select label="{{ trans('admin.select_area_manage') }}" options="{{ json_encode($options) }}"
        wire:model='payload.region' wire:change="select_area($event.target.value)" />

    <x-card loadingTarget="select_area"
        class="bg-gray-200 {{ empty($selected_area) ? 'pointer-events-none select-none opacity-25' : '' }}">
        @livewire(
            'components.calendar-manager',
            [
                'selected_date' => $selected_date,
                'blocked_dates' => $blocked_dates,
                'min_date' => \Carbon\Carbon::now(),
                'has_time_slots' => !empty($time_slots),
                'status_filter' => $status_filter,
                'loading' => 'select_area',
            ],
            key($calendar_key)
        )
    </x-card>


    @if (!empty($time_slots) && !empty($selected_date) && $selected_mode == 'manage_timeslots')
        <div>
            <p>{{ trans('landing.select_time') }}</p>
            <div class="flex flex-wrap gap-4">
                @foreach ($time_slots as $time_option)
                    @php
                        $css = '';
                        $is_blocked = in_array($time_option->id, $blocked_time_slots);

                        if ($time_option->id == $time_selected) {
                            $css = 'bg-primary hover:bg-black text-white';
                        }

                        if ($is_blocked) {
                            $css = 'bg-red-500 hover:bg-black text-white';
                        }

                    @endphp
                    <x-card wire:click="block_time({{ $time_option->id }})"
                        class="cursor-pointer hover:bg-gray-100 {{ $css }}">
                        <p>
                            {{ date('g:i A', strtotime($time_option->start_time)) }}
                            -
                            {{ date('g:i A', strtotime($time_option->end_time)) }}
                        </p>
                    </x-card>
                @endforeach
            </div>
            <x-form-error name="time_selected" />
        </div>
    @endif
</div>
