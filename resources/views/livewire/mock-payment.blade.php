<div class="flex flex-col gap-8 h-[100vh] w-full items-center justify-center text-white font-bold">
    <p>This is a mock payment page to simulate payment processs
        {{ $order_reference }}
    </p>
    <button type="button" wire:click="pay_booking"
        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
        Pay Now
    </button>
</div>
