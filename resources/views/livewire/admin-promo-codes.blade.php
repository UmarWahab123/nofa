<div class="p-4" x-data="{ modal: @entangle('modal') }">

    @php
        $content = [];
        foreach ($promo_codes as $promo_code) {
            $content[] = [
                [
                    'value' => $promo_code->code_name,
                ],
                [
                    'value' => $promo_code->value . '%',
                ],
                [
                    'value' => \Carbon\Carbon::parse($promo_code->valid_until)->format('F j, Y'),
                ],
                [
                    'value' => trans('admin.' . $promo_code->applicable_to),
                ],
                [
                    'action' => [
                        [
                            'label' => trans('generic.edit'),
                            'wire:click' => 'update_promo_code(' . $promo_code->id . ')',
                        ],
                    ],
                ],
            ];
        }
    @endphp

    <div class="flex justify-end mb-8">
        <x-form.button label="{{ trans('admin.add_promo_code') }}" wire:click="update_modal_state(true)"
            class="px-4 py-2 text-white bg-blue-500 rounded-md" />
    </div>

    <x-card loadingTarget="save_promo_code">
        <x-table
            headers="{{ json_encode([
                [
                    'label' => trans('admin.promo_code'),
                ],
                [
                    'label' => trans('admin.value'),
                ],
                [
                    'label' => trans('admin.valid_until'),
                ],
                [
                    'label' => trans('admin.applicable_to'),
                ],
                [
                    'label' => trans('admin.action'),
                ],
            ]) }}"
            content="{{ json_encode($content) }}" />
    </x-card>

    <div class="my-4">
        {{ $promo_codes->links() }}
    </div>


    @php
        $tomorrow = \Carbon\Carbon::tomorrow()->format('m/d/Y');
    @endphp

    <x-modal title="{{ $mode == 'add' ? trans('admin.add_promo_code') : trans('admin.edit_promo_code') }}"
        loadingTarget="select_add_on" btn:wire:confirm="save_promo_code">
        <div class="space-y-8">
            <x-form.text-field placeholder="{{ trans('admin.promo_code') }}" label="{{ trans('admin.promo_code') }}"
                wire:model='code_name' />

            <x-form.text-field label="{{ trans('admin.value') }}" label="{{ trans('admin.value') }}" type="number"
                oninput="this.value = this.value.replace(/[^0-9]/g, '')" wire:model='value' name="value" />

            <x-form.text-field name="date" type="date" label="{{ trans('admin.valid_until') }}"
                placeholder="{{ trans('admin.valid_until') }}" wire:model='valid_until' datepicker-autohide
                @change-date.camel="$wire.call('update_valid_until', $event.target.value)" />

            <x-form.radio label="{{ trans('admin.pc_applicable_desc') }}"
                options="{{ json_encode([
                    [
                        'value' => 'all',
                        'label' => trans('admin.all'),
                        'description' => '',
                    ],
                    [
                        'value' => 'selected',
                        'label' => trans('admin.selected'),
                        'description' => '',
                    ],
                ]) }}"
                wire:model='applicable_to' wire:change="update_applicable_to($event.target.value)" />

            @if ($applicable_to == 'selected')
                <div>
                    @php
                        $offer_list = [];

                        foreach ($offers as $offer) {
                            $offer_list[] = [
                                'value' => $offer->id,
                                'label' => $offer->name,
                                'is_selected' => in_array($offer->id, $selected_offers),
                            ];
                        }
                    @endphp
                    <x-form.checkbox label="{{ trans('admin.pc_offers_applicable_desc') }}"
                        options="{{ json_encode($offer_list) }}"
                        wire:change="update_selected_offers($event.target.value)" />
                </div>
            @endif
        </div>
    </x-modal>
</div>
