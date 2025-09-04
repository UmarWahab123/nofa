<div class="p-4" x-data="{ modal: @entangle('modal') }">

    @php
        $content = [];
        foreach ($add_ons as $add_on) {
            $offer_names = [];

            foreach ($add_on->applicable_offers as $applicable_offer) {
                $offer_names[] = $applicable_offer->offer->name;
            }

            $content[] = [
                [
                    'value' => $add_on->title,
                    'class' => 'w-1/4',
                ],
                [
                    'value' => $add_on->description,
                    'class' => 'w-1/4',
                ],
                [
                    'value' =>
                        $add_on->price . ' ' . trans('generic.SAR') . ' / ' . trans('admin.' . $add_on->charged_per),
                    'class' => 'w-1/4',
                ],
                [
                    'value' => implode(', ', $offer_names),
                    'class' => 'w-1/4',
                ],
                [
                    'action' => [
                        [
                            'label' => trans('generic.edit'),
                            'wire:click' => 'update_add_on(' . $add_on->id . ')',
                        ],
                    ],
                ],
            ];
        }
    @endphp

    <div class="flex justify-end mb-8 mt-8">
        <x-form.button label="{{ trans('admin.add_add_on') }}" wire:click="add_add_on(true)"
            class="px-4 py-2 text-white bg-blue-500 rounded-md" />
    </div>

    <x-card loadingTarget="save_promo_code" class="!p-0">
        <x-table
            headers="{{ json_encode([
                [
                    'label' => trans('admin.title'),
                ],
                [
                    'label' => trans('admin.description'),
                ],
                [
                    'label' => trans('admin.price'),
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
        {{ $add_ons->links() }}
    </div>


    <x-modal title="{{ $mode == 'add' ? trans('admin.add_add_on') : trans('admin.update_add_on') }}"
        loadingTarget="save_add_on" btn:wire:confirm="save_add_on">
        <div class="space-y-8">
            <x-form.text-field placeholder="{{ trans('admin.title') }}" label="{{ trans('admin.title') }}"
                wire:model='title' />

            <x-form.text-field label="{{ trans('admin.price') }}" label="{{ trans('admin.price') }}" type="number"
                oninput="this.value = this.value.replace(/[^0-9]/g, '')" wire:model='price' name="value" />

            <x-form.text-area placeholder="{{ trans('admin.description') }}" label="{{ trans('admin.description') }}"
                rows="5" wire:model='description' />

            <x-form.radio label="{{ trans('admin.charged_per') }}"
                options="{{ json_encode([
                    [
                        'value' => 'per_person',
                        'label' => trans('admin.per_person'),
                        'description' => '',
                    ],
                    [
                        'value' => 'per_booking',
                        'label' => 'Per booking',
                        'description' => trans('admin.per_booking'),
                    ],
                ]) }}"
                wire:model='charged_per' />


            <x-divider />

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
                <x-form.checkbox key="{{ $add_on_id }}" label="{{ trans('admin.offer_applicable_desc') }}"
                    options="{{ json_encode($offer_list) }}" wire:change="update_selected_offers($event.target.value)"
                    name="selected_offers" />
            </div>

            <x-divider />

            @if ($mode == 'edit')
                <x-form.button label="{{ trans('admin.delete_this_addon') }}" variant="outlined"
                    buttonClass="!text-red-500 !border-red-500 hover:!bg-red-500 uppercase font-bold w-full"
                    wire:click="delete_add_on({{ $add_on_id }})" />
                <x-divider />
            @endif


        </div>
    </x-modal>
</div>
