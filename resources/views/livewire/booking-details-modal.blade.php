<div>
    @if($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0" wire:click="closeModal"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden transform transition-all">
                <div class="bg-blue-600 px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <h3 class="text-lg font-semibold text-white">Booking Details</h3>
                        @if(!empty($bookingData['status']))
                        <span class="px-3 py-1 bg-green-500 text-white text-xs font-semibold rounded-full">
                            {{ ucfirst($bookingData['status'] ?? 'Confirmed') }}
                        </span>
                        @endif
                    </div>
                    <div class="flex items-center space-x-2">
                        <button wire:click="editBooking" class="flex items-center space-x-1 px-3 py-1 bg-white/20 text-white text-sm rounded hover:bg-white/30 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            <span>Edit Booking</span>
                        </button>
                        <button wire:click="closeModal" class="text-white/80 hover:text-white p-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="px-6 py-6 overflow-y-auto max-h-[calc(90vh-200px)]">
                    <div class="mb-6">
                        <p class="text-gray-600 text-sm">
                            <span class="font-medium">Booking ID:</span> 
                            <span class="font-mono">{{ $bookingData['booking_id'] ?? 'BK1001' }}</span>
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Offer Booked:</h4>
                            <div class="mb-4">
                                <p class="font-semibold text-gray-900 text-lg">
                                    {{ $bookingData['location'] ?? 'Guest Lodge' }} - {{ $bookingData['room'] ?? 'Deluxe Suite 01' }}
                                </p>
                            </div>
                            <div class="mb-4">
                                <h5 class="font-medium text-gray-900 mb-2">Date</h5>
                                <div class="flex items-center space-x-2 text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span>{{ isset($bookingData['check_in']) ? \Carbon\Carbon::parse($bookingData['check_in'])->format('n/j/Y') : '7/25/2025' }}</span>
                                </div>
                            </div>
                            <div class="mb-4">
                                <h5 class="font-medium text-gray-900 mb-2">Time</h5>
                                <div class="flex items-center space-x-2 text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>{{ $bookingData['time'] ?? '14:00' }}</span>
                                </div>
                            </div>
                            <div class="mb-4">
                                <h5 class="font-medium text-gray-900 mb-2">Number of Guests</h5>
                                <div class="flex items-center space-x-2 text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <span>{{ $bookingData['guests_count'] ?? '2' }} Guests</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Guest Information:</h4>
                            <div class="mb-4">
                                <h5 class="font-medium text-gray-900 mb-2">Full Name</h5>
                                <p class="text-gray-700">{{ $bookingData['name'] ?? 'John Smith' }}</p>
                            </div>
                            <div class="mb-4">
                                <h5 class="font-medium text-gray-900 mb-2">Email</h5>
                                <div class="flex items-center space-x-2 text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 7.89a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    <span>{{ $bookingData['email'] ?? 'jsmith@gmail.com' }}</span>
                                </div>
                            </div>
                            <div class="mb-4">
                                <h5 class="font-medium text-gray-900 mb-2">Mobile Number</h5>
                                <div class="flex items-center space-x-2 text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    <span>{{ $bookingData['mobile'] ?? '+54 234 234 234' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-100 rounded-lg p-4 mb-6">
                        <p class="text-lg font-semibold text-gray-900">
                            Total Amount: <span class="font-bold">{{ $bookingData['currency'] ?? 'SAR' }} {{ $bookingData['total_amount'] ?? '250.00' }}</span>
                        </p>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <div>
                                <h5 class="font-semibold text-yellow-800 mb-1">Cancellation Policy</h5>
                                <p class="text-sm text-yellow-700">
                                    {{ $bookingData['cancellation_policy'] ?? 'Bookings can be cancelled up to 24 hours before the scheduled time for a full refund. Cancellations within 24 hours will incur a 25% processing fee. No-shows are non-refundable.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 flex flex-wrap gap-3 justify-center border-t">
                    <button wire:click="sendEmailConfirmation" class="flex items-center space-x-2 px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 7.89a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span>Send Email Confirmation</span>
                    </button>
                    
                    <button wire:click="downloadReceipt" class="flex items-center space-x-2 px-4 py-2 bg-green-600 text-white text-sm rounded-md hover:bg-green-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Download Receipt</span>
                    </button>
                    
                    <button wire:click="rescheduleBooking" class="flex items-center space-x-2 px-4 py-2 bg-orange-600 text-white text-sm rounded-md hover:bg-orange-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>Reschedule Booking</span>
                    </button>
                    
                    <button wire:click="closeModal" class="px-4 py-2 bg-gray-600 text-white text-sm rounded-md hover:bg-gray-700 transition-colors">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>