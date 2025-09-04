<div class="space-y-6 p-4">
    <div class="flex gap-3">
        <div class="flex-1">
            <x-form.text-field name="search_key" placeholder="{{ trans('admin.search_by') }}" wire:model="search_key"
                wire:keydown.enter="search_booking" />
        </div>
        <x-form.button class="relative h-[52px] overflow-hidden" wire:click="search_booking">
            <div class="absolute inset-0 top-0 bottom-0 left-0 right-0 bg-black bg-opacity-50 z-[100]" wire:loading
                wire:target="search_booking" id="loading-overlay">
                <div class="flex items-center justify-center h-full">
                    <div class="w-8 h-8 border-2 border-t-transparent border-blue-500 rounded-full animate-spin">
                    </div>
                </div>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                <path fill-rule="evenodd"
                    d="M10.5 3.75a6.75 6.75 0 1 0 0 13.5 6.75 6.75 0 0 0 0-13.5ZM2.25 10.5a8.25 8.25 0 1 1 14.59 5.28l4.69 4.69a.75.75 0 1 1-1.06 1.06l-4.69-4.69A8.25 8.25 0 0 1 2.25 10.5Z"
                    clip-rule="evenodd" />
            </svg>
        </x-form.button>
    </div>
    <div>
        <span wire:click='toggle_filter("today")'
            class="{{ $today_only == 1 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' }} cursor-pointer text-sm font-medium me-2 px-2.5 py-0.5 rounded-md">
            {{ trans('admin.coming_today') }}
        </span>
    </div>
    <div class="relative mt-4 space-y-4">

        <div wire:loading wire:target="toggle_filter"
            class="absolute inset-0 top-0 bottom-0 left-0 right-0 bg-black bg-opacity-50 rounded-lg z-[100]"
            id="loading-overlay">
            <div class="flex items-center justify-center h-full">
                <div class="w-16 h-16 border-4 border-t-transparent border-blue-500 rounded-full animate-spin"></div>
            </div>
        </div>

        @foreach ($bookings as $index => $booking)
            <x-cards.booking index="{{ $index }}" booking="{{ json_encode($booking) }}" />
        @endforeach

        <div class="my-4">
            {{ $bookings->links() }}
        </div>
    </div>
</div>
