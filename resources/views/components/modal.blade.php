<div @click.stop x-show="{{ !empty($modalId) ? 'modal == \'' . $modalId . '\'' : 'modal' }}"
    class="absolute z-[90] inset-0" x-transition.opacity x-cloak>
    <div x-show="{{ !empty($modalId) ? 'modal == \'' . $modalId . '\'' : 'modal' }}"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90"
        class="fixed w-full h-full flex items-center justify-center" style="background-color: rgb(0,0,0,.5)">

        <div class="relative bg-white p-6 rounded-lg shadow-lg w-[500px] space-y-4 max-h-[90vh] overflow-y-scroll">

            <div wire:loading wire:target="{{ $loadingTarget }}"
                class="absolute inset-0 top-0 bottom-0 left-0 right-0 bg-white bg-opacity-50 rounded-lg z-[100]"
                id="loading-overlay">
                <div class="flex items-center justify-center h-full">
                    <div class="w-16 h-16 border-4 border-t-transparent border-blue-500 rounded-full animate-spin">
                    </div>
                </div>
            </div>

            @if (!empty($title))
                <p>{{ $title }} </p>
            @endif
            <x-divider />
            {{ $slot }}
            <div class="mt-4 flex justify-end gap-4">
                <x-form.button @click="modal = false"
                    class="px-4 py-2 text-white bg-red-600 rounded-lg hover:bg-red-700">
                    {{ trans('generic.close') }}
                </x-form.button>

                @php
                    $btnWireConfirm = $attributes->get('btn:wire:confirm');
                    $btnWireConfirmLabel = $attributes->get('btn:wire:confirm:label');
                @endphp
                @if (!empty($btnWireConfirm))
                    <x-form.button wire:click="{{ $btnWireConfirm }}"
                        class="px-4 py-2 text-white bg-green-600 rounded-lg hover:bg-green-700">
                        {{ $btnWireConfirmLabel ?? trans('generic.confirm') }}
                    </x-form.button>
                @endif
            </div>
        </div>

    </div>
</div>
