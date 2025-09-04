<div class="pt-[64px]!">

    {{-- STEPPER FORM --}}
    <div class="bg-gray-100 fixed z-[2] w-[100vw]">
        <div class="flex justify-between items-center lg:px-12 px-4 py-3 gap-12">
            @php
                $steps = json_encode([
                    [
                        'id' => 'date_time',
                        'label' => trans('landing.date_and_time'),
                        'description' => 'Select your preferred date',
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none">
                                        <path d="M16 2V6M8 2V6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M21 12C21 8.22876 21 6.34315 19.8284 5.17157C18.6569 4 16.7712 4 13 4H11C7.22876 4 5.34315 4 4.17157 5.17157C3 6.34315 3 8.22876 3 12V14C3 17.7712 3 19.6569 4.17157 20.8284C5.34315 22 7.22876 22 11 22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M3 10H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M18.2671 18.7011L17 18V16.2668M21 18C21 20.2091 19.2091 22 17 22C14.7909 22 13 20.2091 13 18C13 15.7909 14.7909 14 17 14C19.2091 14 21 15.7909 21 18Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>',
                    ],
                    [
                        'id' => 'ticket',
                        'label' => trans('landing.tickets'),
                        'description' => 'Attendees and contact information',
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none">
                                        <path d="M22 8.87895C21.9331 7.33687 21.7456 6.33298 21.2203 5.53884C20.9181 5.08196 20.5428 4.68459 20.1112 4.36468C18.9447 3.5 17.299 3.5 14.0078 3.5H9.99305C6.70178 3.5 5.05614 3.5 3.88962 4.36468C3.45805 4.68459 3.08267 5.08196 2.78047 5.53884C2.25526 6.33289 2.06776 7.33665 2.00083 8.87843C1.98938 9.14208 2.21648 9.34375 2.46531 9.34375C3.85109 9.34375 4.97449 10.533 4.97449 12C4.97449 13.467 3.85109 14.6562 2.46531 14.6562C2.21648 14.6562 1.98938 14.8579 2.00083 15.1216C2.06776 16.6634 2.25526 17.6671 2.78047 18.4612C3.08267 18.918 3.45805 19.3154 3.88962 19.6353C5.05614 20.5 6.70178 20.5 9.99306 20.5H14.0078C17.299 20.5 18.9447 20.5 20.1112 19.6353C20.5428 19.3154 20.9181 18.918 21.2203 18.4612C21.7456 17.667 21.9331 16.6631 22 15.1211V8.87895Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"></path>
                                        <path d="M13 12L17 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M9 16L17 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>',
                    ],
                    [
                        'id' => 'checkout',
                        'label' => trans('landing.check_out'),
                        'description' => 'Mada, Visa, Apple Pay accepted',
                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none">
                                        <path d="M13.5 15H6C4.11438 15 3.17157 15 2.58579 14.4142C2 13.8284 2 12.8856 2 11V7C2 5.11438 2 4.17157 2.58579 3.58579C3.17157 3 4.11438 3 6 3H18C19.8856 3 20.8284 3 21.4142 3.58579C22 4.17157 22 5.11438 22 7V12C22 12.9319 22 13.3978 21.8478 13.7654C21.6448 14.2554 21.2554 14.6448 20.7654 14.8478C20.3978 15 19.9319 15 19 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M14 9C14 10.1045 13.1046 11 12 11C10.8954 11 10 10.1045 10 9C10 7.89543 10.8954 7 12 7C13.1046 7 14 7.89543 14 9Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M13 17C13 15.3431 14.3431 14 16 14V12C16 10.3431 17.3431 9 19 9V14.5C19 16.8346 19 18.0019 18.5277 18.8856C18.1548 19.5833 17.5833 20.1548 16.8856 20.5277C16.0019 21 14.8346 21 12.5 21H12C10.1362 21 9.20435 21 8.46927 20.6955C7.48915 20.2895 6.71046 19.5108 6.30448 18.5307C6 17.7956 6 16.8638 6 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>',
                    ],
                ]);
            @endphp

            <div class="flex-1">
                <x-stepper-form steps="{{ $steps }}" active="{{ $current_step }}" />
            </div>

            <div class="flex gap-4">
                @if ($current_step != 'date_time')
                    <x-form.button label="{{ trans('landing.go_back') }}" variant="outlined" buttonClass="!border-gray-300"
                        wire:click='go_back' />
                @endif
                <x-form.button
                    label="{{ $current_step == 'checkout' ? trans('landing.pay_now') : trans('landing.next_step') }}"
                    wire:click='next_step' />
            </div>
        </div>
    </div>

    <div class="flex flex-col items-center justify-center py-6 px-4 gap-6 pt-24">

        @php
            $class_width = 'lg:w-[600px] w-[400px]';
        @endphp

        <div class="flex border rounded-md overflow-hidden {{ $class_width }}">
            <div class="bg-secondary w-[5px]"></div>
            <div class="flex flex-1 p-4 gap-4 items-center">
                <img src="https://c02.purpledshub.com/uploads/sites/62/2018/06/GettyImages-563249211-1-8081d9b.jpg?webp=1&w=1200"
                    class="w-[100px]! h-[100px]! object-cover rounded-md" />
                <div class="flex-1">
                    <h2>{{ $offer->name }}</h2>
                    <p class="line-clamp-2">{{ $offer->description }}</p>
                </div>
                <div class="text-right">
                    <h2 class="text-xl text-primary">{{ $offer->price }} {{ trans('generic.SAR') }}</h2>
                    <p>
                        {{ trans("generic.{$offer->pricing_mode}") }}
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-4 {{ $class_width }}">
            @if ($errors->any())
                <x-status-card status="error" message="{{ trans('generic.form_error') }}" />
                @if ($errors->any())
                    <ul>
                        @foreach ($errors->all() as $error)
                            <p class="text-xs w-full" style="color: red; text-align:left">
                                {{ $error }}
                            </p>
                        @endforeach
                    </ul>
                @endif
            @endif

            @if ($current_step == 'date_time')
                <x-card class="space-y-4 {{ $class_width }}">
                    @livewire(
                        'components.calendar',
                        [
                            'blockedDates' => [],
                            'start_date' => $start_date,
                            'end_date' => $end_date,
                            'minDate' => \Carbon\Carbon::now(),
                            'booking_config' => $offer->booking_config,
                            'blocked_week_days' => $offer->blocked_week_days ?? '',
                            'available_count' => $offer->available_count ?? '',
                            'date_status_params' => [
                                'offer_id' => $offer->id,
                                'status' => ['booked', 'blocked'],
                            ],
                        ],
                        key($calendar_key)
                    )
                    <x-form-error name="start_date" />
                    <x-form-error name="end_date" />
                    @if (!empty($offer->time_options->toArray()) && !empty($start_date))
                        <p>{{ trans('landing.select_time') }}</p>
                        <div class="flex flex-wrap gap-4">
                            @foreach ($offer->time_options as $time_option)
                                @php
                                    $css = '';

                                    if ($time_option->id == $time_selected) {
                                        $css = 'bg-primary hover:bg-black text-white hover:bg-tertiary!';
                                    }

                                    $is_disabled = in_array($time_option->id, $blocked_times);
                                    if ($is_disabled) {
                                        $css = 'opacity-25';
                                    }
                                @endphp
                                <x-card wire:click="select_time({{ $time_option->id }})"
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
                    @endif
                </x-card>
            @endif

            @if ($current_step == 'ticket')
                <div x-data="{ modal: false }" class="space-y-4">
                    @if (!empty($offer->price_kids))
                        <x-card class="space-y-2">

                            @php
                                $attende_type_count = array_count_values(array_column($attendants, 'age_group'));
                            @endphp

                            <div class="flex justify-between">
                                <h2>{{ $offer->price }} {{ trans('generic.SAR') }} /
                                    {{ trans("generic.{$offer->pricing_mode}") }} (Adults)</h2>
                                <x-form.number-picker count="{{ $attende_type_count['adult'] ?? 0 }}"
                                    wire:click='update_ticket_count' ageGroup="adult" />
                            </div>
                            <div class="flex justify-between">
                                <h2>{{ $offer->price_kids }} {{ trans('generic.SAR') }} /
                                    {{ trans("generic.{$offer->pricing_mode}") }} (Kids)</h2>
                                <x-form.number-picker count="{{ $attende_type_count['kid'] ?? 0 }}"
                                    wire:click='update_ticket_count' ageGroup="kid" />
                            </div>
                        </x-card>
                    @endif
                    <x-card class="space-y-4" loadingTarget="update_ticket_count">
                        <div class="flex justify-between items-center gap-8">
                            <div>
                                <p class="font-bold flex-1">Tickets</p>
                                <p class="text-xs opacity-50">You may update the names.</p>
                                @if (!empty($offer->minimum_ticket_count))
                                    <p class="text-gray-400 text-sm">
                                        {{ str_replace(':count', $offer->minimum_ticket_count, trans('landing.minimum_ticket_count')) }}
                                    </p>
                                @endif
                            </div>
                            @if (empty($offer->price_kids))
                                <x-form.number-picker count="{{ count($attendants) }}"
                                    wire:click='update_ticket_count' />
                            @endif
                        </div>
                        <div class="grid grid-cols-1 gap-4">
                            @foreach ($attendants as $index => $attendant)
                                <x-card class="space-y-4">
                                    <div class="flex justify-between gap-4 items-center">
                                        <div>
                                            <input wire:model='attendants.{{ $index }}.full_name'
                                                class="w-full border border-dashed border-gray-400 p-2 rounded" />
                                        </div>
                                        <p class="text-xs text-color-500 flex items-center gap-2">
                                            ({{ ucwords($attendant['age_group']) }})
                                            {{ str_replace(':number', $index + 1, trans('landing.ticket_no')) }}
                                            <svg wire:click='remove_attendant({{ $index }})'
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="currentColor" class="text-red-500 cursor-pointer" width="16"
                                                height="16">
                                                <path fill-rule="evenodd"
                                                    d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm3 10.5a.75.75 0 0 0 0-1.5H9a.75.75 0 0 0 0 1.5h6Z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </p>
                                    </div>
                                    <div class="flex gap-2">
                                        <div @click="modal = true"
                                            wire:click="set_active_attendant_index({{ $index }})"
                                            class="cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="currentColor" width="18" height="18"
                                                class="text-green-500">
                                                <path fill-rule="evenodd"
                                                    d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 9a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V15a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25V9Z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        @php
                                            $add_on_names = '';
                                            $selected_add_ons = $attendant['add_ons'] ?? [];
                                            foreach ($selected_add_ons as $index => $add_on_id) {
                                                $info = $this->get_add_on_info($add_on_id);
                                                if ($index > 0) {
                                                    $add_on_names = $add_on_names . ', ';
                                                }
                                                $add_on_names = $add_on_names . $info->title;
                                            }
                                        @endphp
                                        <p class="text-xs text-gray-500">
                                            @if (!empty($add_on_names))
                                                {{ $add_on_names }}
                                            @else
                                                {{ trans('landing.no_addons_selected') }}
                                            @endif
                                        </p>
                                    </div>
                                </x-card>
                            @endforeach
                        </div>
                        <x-form-error name="attendants" />
                    </x-card>
                    <x-modal
                        title="{{ str_replace(':name', $attendants[$active_attendant_index]['full_name'] ?? '', trans('landing.add_ons_for')) }}"
                        loadingTarget="select_add_on">
                        <div class="space-y-8">
                            @foreach ($per_person_add_ons as $add_on)
                                @php
                                    $selected_add_ons = $attendants[$active_attendant_index]['add_ons'] ?? [];
                                    $add_on_id = $add_on->add_on->id;
                                    $is_selected = in_array($add_on_id, $selected_add_ons);
                                @endphp
                                <x-cards.add-on addOn="{{ json_encode($add_on->add_on) }}"
                                    isSelected="{{ $is_selected }}" />
                            @endforeach
                        </div>
                    </x-modal>
                </div>

                @if (!empty($per_booking_add_ons))
                    <x-card class="space-y-4">
                        <div>
                            <p class="font-bold flex-1">Flat rate add-ons</p>
                        </div>
                        <x-divider />
                        @foreach ($per_booking_add_ons as $add_on)
                            @php
                                $add_on_id = $add_on->add_on->id;
                                $is_selected = in_array($add_on_id, $flat_rate_addons);
                            @endphp
                            <x-cards.add-on addOn="{{ json_encode($add_on->add_on) }}"
                                isSelected="{{ $is_selected }}" />
                        @endforeach
                    </x-card>
                @endif

                @if (!empty($invoice_items['items']))
                    <x-card class="space-y-4">
                        <x-receipt invoice_items="{{ json_encode($invoice_items) }}" />
                    </x-card>
                @endif

            @endif


            @if ($current_step == 'checkout')
                <x-form.text-field buttonLabel="{{ trans('landing.apply') }}"
                    placeholder="{{ trans('landing.enter_promo_code') }}" wire:model='promo_code'
                    btn:wire:click="apply_promo_code" />
                <x-card class="space-y-4">
                    @if (!empty($invoice_items['items']))
                        <x-receipt invoice_items="{{ json_encode($invoice_items) }}" />
                    @endif
                </x-card>
                <x-card class="space-y-6">
                    <x-form.text-field placeholder="{{ trans('generic.type_here') }}" isRequired="true"
                        label="{{ trans('generic.full_name') }}" wire:model='full_name' type="text" />
                    <x-form.text-field placeholder="{{ trans('generic.type_here') }}" isRequired="true"
                        label="{{ trans('generic.email') }}" type="email" wire:model='email_address' />
                    <x-form.text-field placeholder="Phone number" label="Phone number" isRequired="true"
                        type="text" wire:model='phone_number' />
                    <x-form.text-field placeholder="ID Number" label="ID Number" type="text"
                        wire:model='id_number' />
                    @php
                        $nationalities = \App\Services\StringUtils::getNationalities();
                        $nationalities_options = [];

                        foreach ($nationalities as $key => $value) {
                            $nationalities_options[] = [
                                'label' => $value,
                                'value' => $key,
                            ];
                        }
                    @endphp
                    <x-form.select label="Nationality" options="{{ json_encode($nationalities_options) }}"
                        wire:model='nationality' />
                </x-card>
            @endif
        </div>
    </div>
</div>
