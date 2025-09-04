<div class="p-4" x-data="{ modal: @entangle('modal') }">

    @php
        $content = [];
        foreach ($offers as $offer) {
            $content[] = [
                [
                    'value' => $offer->name,
                ],
                [
                    'value' => $offer->price . ' ' . trans('generic.SAR'),
                ],
                [
                    'value' => trans('generic.' . $offer->pricing_mode),
                ],
                [
                    'value' => $offer->capacity,
                ],
                [
                    'action' => [
                        [
                            'label' => trans('admin.update_details'),
                            'wire:click' => 'update_modal_state(\'details\', ' . $offer->id . ')',
                        ],
                        [
                            'label' => trans('admin.timeslots_availability'),
                            'wire:click' => 'update_modal_state(\'availability\', ' . $offer->id . ')',
                        ],
                    ],
                ],
            ];
        }
    @endphp

    <x-card loadingTarget="save_promo_code" class="!p-0">
        <x-table
            headers="{{ json_encode([
                [
                    'label' => trans('admin.promo_name'),
                ],
                [
                    'label' => trans('admin.price'),
                ],
                [
                    'label' => trans('admin.pricing'),
                ],
                [
                    'label' => trans('admin.good_for'),
                ],
                [
                    'label' => trans('admin.actions'),
                ],
            ]) }}"
            content="{{ json_encode($content) }}" />
    </x-card>

    <x-modal modalId="details" title="{{ trans('admin.offer_details') }}  | {{ $offer_details->name ?? '' }}"
        loadingTarget="update_modal_state" btn:wire:confirm="update_offer_details">
        <div class="space-y-6">
            <x-form.text-field wire:model='name' label="{{ trans('admin.offer_name') }}" />
            <x-form.text-area wire:model='description' label="{{ trans('admin.description') }}" />
            @if (!empty($offer_details->pricing_mode))
                <x-form.text-field wire:model='price'
                    label="{{ trans('admin.price') }} ({{ trans('generic.' . $offer_details->pricing_mode ?? '') }})"
                    class="w-full" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
            @endif
            <x-form.text-field wire:model='minimum_ticket_count' type="number"
                label="{{ trans('admin.minimum_ticket_count') }}"
                oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
            <x-form.text-field wire:model='capacity' label="{{ trans('admin.good_for') }}" type="number"
                oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
        </div>
    </x-modal>

    <x-modal modalId="availability" title="{{ trans('admin.availability') }} | {{ $offer_details->name ?? '' }}"
        loadingTarget="update_modal_state">
        <div class="space-y-8">
            <div>
                @php
                    $days_in_week = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'];
                @endphp
                <p class="text-lg font-bold mb-4">{{ trans('admin.availability_in_week') }}</p>
                <div class="flex flex-wrap gap-4">
                    @foreach ($days_in_week as $day)
                        <x-form.button label="{{ trans('generic.' . $day . '_full') }}"
                            variant="{{ in_array($day, $blocked_week_days) ? 'outlined' : 'filled' }}"
                            wire:click="update_week_days('{{ $day }}')" buttonClass="hover:!bg-teal-500" />
                    @endforeach
                </div>
            </div>
            <x-divider />
            <div class="space-y-8">
                {{-- <x-status-card status="success" message="A new time slot has been added!" /> --}}
                <div>
                    <p class="text-lg font-bold mb-4">{{ trans('admin.new_timeslot') }}</p>
                    <div class="flex items-center gap-4">
                        <div class="flex-1">
                            <x-form.text-field wire:model='start_time' type="time"
                                label="{{ trans('generic.start_time') }}" />
                        </div>
                        <div class="flex-1">
                            <x-form.text-field wire:model='end_time' type="time"
                                label="{{ trans('generic.end_time') }}" />
                        </div>
                    </div>
                    <x-form.button label="{{ trans('admin.save_timeslot') }}" buttonClass="w-full mt-4"
                        wire:click='add_new_timeslot' />
                </div>

                <x-divider />

                <div>
                    <p class="text-lg font-bold mb-4">{{ trans('admin.edit_timeslots') }}</p>
                </div>

                @if (!empty($timeslots))
                    @foreach ($timeslots as $index => $timeslot)
                        <div>
                            <div class="flex items-center gap-4">
                                <div class="flex-1">
                                    <x-form.text-field wire:model="timeslots.{{ $index }}.start_time"
                                        type="time" label="{{ trans('generic.start_time') }}" />
                                </div>
                                <div class="flex-1">
                                    <x-form.text-field wire:model="timeslots.{{ $index }}.end_time"
                                        type="time" label="{{ trans('generic.end_time') }}" />
                                </div>
                            </div>
                            <div class="mt-4 flex gap-4">
                                <x-form.button label="{{ trans('admin.save_timeslot') }}" buttonClass="w-full"
                                    variant="outlined" wire:click='update_timeslot({{ $index }})' />
                                <x-form.button label="{{ trans('generic.delete') }}"
                                    buttonClass="!border-red-500 !text-red-500" variant="outlined"
                                    wire:click="delete_timeslot({{ $timeslot['id'] }})" />
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </x-modal>

</div>
