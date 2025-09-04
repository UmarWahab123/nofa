<div class="min-h-screen bg-gray-50 p-6">
    <!-- Header Section -->
    <div class="flex justify-between items-center mb-8">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h1a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Nofa Staff Portal</h1>
                <p class="text-gray-600 text-sm">
                    Welcome, {{ auth()->user()->name ?? 'Staff Member' }}
                </p>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            @if($currentStaff && $staffArea)
                <div class="flex items-center space-x-2 bg-white px-3 py-2 rounded-lg border border-gray-200">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <span class="text-sm font-medium text-gray-700">{{ $staffArea->official_name }}</span>
                </div>
            @else
                <div class="flex items-center space-x-2 bg-yellow-50 px-3 py-2 rounded-lg border border-yellow-200">
                    <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                    <span class="text-sm font-medium text-yellow-700">No Area Assigned</span>
                </div>
            @endif
            <div class="w-10 h-10 rounded-lg overflow-hidden border-2 border-white shadow-sm">
                <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    @if(!$currentStaff)
        <!-- Staff Not Found Message -->
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 mb-8">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-red-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-red-800">Access Denied</h3>
                    <p class="text-sm text-red-700 mt-1">You are not registered as an active staff member. Please contact your administrator.</p>
                </div>
            </div>
        </div>
    @elseif(!$staffArea)
        <!-- No Area Assigned Message -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-yellow-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-yellow-800">No Area Assigned</h3>
                    <p class="text-sm text-yellow-700 mt-1">You haven't been assigned to any area yet. Please contact your administrator.</p>
                </div>
            </div>
        </div>
    @else
        <!-- Simple Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Today's Check-ins -->
            <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-2">Today's Check-ins</p>
                        <p class="text-3xl font-semibold text-gray-900">{{ $this->getStatsData()['todayCheckins'] }}</p>
                    </div>
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Today's Check-outs -->
            <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-2">Today's Check-outs</p>
                        <p class="text-3xl font-semibold text-gray-900">{{ $this->getStatsData()['todayCheckouts'] }}</p>
                    </div>
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Guests -->
            <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-2">Total Guests</p>
                        <p class="text-3xl font-semibold text-gray-900">{{ $this->getStatsData()['totalGuests'] }}</p>
                    </div>
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Available Capacity -->
            <div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-2">Available Capacity</p>
                        <p class="text-3xl font-semibold text-gray-900">{{ $this->getStatsData()['availableRooms'] }}</p>
                    </div>
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2V7m0 0V5a2 2 0 012-2h6l2 2h6a2 2 0 012 2v2M7 13h10"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Today's Schedule -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">{{ $staffArea->official_name }} Bookings</h2>
                                <p class="text-sm text-gray-600 mt-1">Manage your area's reservations</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="relative">
                                    <input wire:model.live="searchGuest" 
                                           type="text" 
                                           placeholder="Search bookings..."
                                           class="w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    @if($searchGuest)
                                        <button wire:click="$set('searchGuest', '')" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" 
                                            class="flex items-center justify-between w-32 px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <span>{{ ucfirst($selectedStatus === 'all' ? 'All Status' : str_replace('-', ' ', $selectedStatus)) }}</span>
                                        <svg class="w-4 h-4 ml-1" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div x-show="open" 
                                         x-transition 
                                         @click.away="open = false"
                                         class="absolute right-0 mt-1 w-36 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                                        <div class="py-1">
                                            <button wire:click="$set('selectedStatus', 'all')" @click="open = false"
                                                    class="w-full text-left px-3 py-2 text-sm hover:bg-gray-50 {{ $selectedStatus === 'all' ? 'bg-blue-50 text-blue-700' : 'text-gray-900' }}">
                                                All Status
                                            </button>
                                            <button wire:click="$set('selectedStatus', 'confirmed')" @click="open = false"
                                                    class="w-full text-left px-3 py-2 text-sm hover:bg-gray-50 {{ $selectedStatus === 'confirmed' ? 'bg-blue-50 text-blue-700' : 'text-gray-900' }}">
                                                Confirmed
                                            </button>
                                            <button wire:click="$set('selectedStatus', 'checked-in')" @click="open = false"
                                                    class="w-full text-left px-3 py-2 text-sm hover:bg-gray-50 {{ $selectedStatus === 'checked-in' ? 'bg-blue-50 text-blue-700' : 'text-gray-900' }}">
                                                Checked In
                                            </button>
                                            <button wire:click="$set('selectedStatus', 'pending')" @click="open = false"
                                                    class="w-full text-left px-3 py-2 text-sm hover:bg-gray-50 {{ $selectedStatus === 'pending' ? 'bg-blue-50 text-blue-700' : 'text-gray-900' }}">
                                                Pending
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Guest List -->
                    <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                        @php $guests = $this->getUpcomingGuests(); @endphp
                        @if($guests->count() > 0)
                            @foreach($guests as $guest)
                                <div class="p-6 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <!-- Guest Info -->
                                        <div class="flex items-start space-x-4">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-3 mb-2">
                                                    <h3 class="font-semibold text-gray-900">{{ $guest['name'] }}</h3>
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                        @if($guest['status'] === 'confirmed') bg-green-100 text-green-800
                                                        @elseif($guest['status'] === 'checked-in') bg-blue-100 text-blue-800  
                                                        @elseif($guest['status'] === 'absent') bg-red-100 text-red-800
                                                        @else bg-yellow-100 text-yellow-800
                                                        @endif">
                                                        {{ ucfirst(str_replace('-', ' ', $guest['status'])) }}
                                                    </span>
                                                    @if($guest['booking_id'])
                                                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                                            #{{ $guest['booking_id'] }}
                                                        </span>
                                                    @endif
                                                </div>
                                                
                                                <!-- Guest Details -->
                                                <div class="space-y-1 text-sm text-gray-600">
                                                    <div class="flex items-center space-x-4">
                                                        <div class="flex items-center space-x-1">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                            </svg>
                                                            <span>{{ $guest['location'] }}</span>
                                                        </div>
                                                        @if($guest['email'])
                                                            <div class="flex items-center space-x-1">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                                </svg>
                                                                <span class="truncate max-w-48">{{ $guest['email'] }}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="flex items-center space-x-4">
                                                        <div class="flex items-center space-x-1">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h1a1 1 0 011 1v5m-4 0h4"></path>
                                                            </svg>
                                                            <span>{{ Str::limit($guest['room'], 30) }}</span>
                                                        </div>
                                                        <div class="flex items-center space-x-1">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                            </svg>
                                                            <span>{{ $guest['time'] }}</span>
                                                        </div>
                                                        <div class="flex items-center space-x-1">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                            </svg>
                                                            <span>{{ $guest['guests_count'] }} Guest{{ $guest['guests_count'] > 1 ? 's' : '' }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center space-x-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                        <span>
                                                            {{ \Carbon\Carbon::parse($guest['check_in'])->format('M d, Y') }}
                                                            @if($guest['check_out'])
                                                                to {{ \Carbon\Carbon::parse($guest['check_out'])->format('M d, Y') }}
                                                            @endif
                                                        </span>
                                                        @if($guest['total_amount'])
                                                            <span class="ml-2 text-green-600 font-medium">
                                                                {{ $guest['total_amount'] }} {{ $guest['currency'] }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    @if(isset($guest['items_summary']) && $guest['items_summary'])
                                                        <div class="text-xs text-gray-500 bg-gray-50 px-2 py-1 rounded">
                                                            {{ Str::limit($guest['items_summary'], 80) }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="flex items-center space-x-2">
                                            <button wire:click="viewBookingDetails({{ $guest['id'] }})"
                                                    class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                                                Details
                                            </button>
                                            
                                            @if($guest['can_checkin'])
                                            <button wire:click="checkInGuest({{ $guest['id'] }})"
                                                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 transition-colors">
                                                Check-in
                                            </button>
                                            @endif

                                            @if($guest['can_checkout'])
                                            <button wire:click="checkOutGuest({{ $guest['id'] }})"
                                                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700 transition-colors">
                                                Check-out
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <!-- Empty State -->
                            <div class="p-12 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No bookings found</h3>
                                <p class="text-gray-600">
                                    @if($searchGuest)
                                        No bookings match your search "{{ $searchGuest }}"
                                    @elseif($selectedStatus !== 'all')
                                        No {{ $selectedStatus }} bookings found
                                    @else
                                        No bookings scheduled for {{ $staffArea->official_name }}
                                    @endif
                                </p>
                                @if($searchGuest || $selectedStatus !== 'all')
                                    <button wire:click="$set('searchGuest', ''); $set('selectedStatus', 'all')" 
                                            class="mt-3 text-sm text-blue-600 hover:text-blue-500">
                                        Clear filters
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 gap-3">
                            <button wire:click="newCheckIn"
                                    class="p-4 text-center bg-slate-800 hover:bg-slate-900 rounded-lg transition-colors group">
                                <div class="w-8 h-8 mx-auto mb-2 bg-white/20 rounded-lg flex items-center justify-center group-hover:bg-white/30 transition-colors">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-white">New Check-in</span>
                            </button>

                            <button wire:click="roomStatus"
                                    class="p-4 text-center border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors group">
                                <div class="w-8 h-8 mx-auto mb-2 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-gray-200 transition-colors">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h1a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-900">Area Status</span>
                            </button>

                            <button wire:click="guestSearch"
                                    class="p-4 text-center border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors group">
                                <div class="w-8 h-8 mx-auto mb-2 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-gray-200 transition-colors">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-900">Guest Search</span>
                            </button>

                            <button wire:click="reports"
                                    class="p-4 text-center border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors group">
                                <div class="w-8 h-8 mx-auto mb-2 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-gray-200 transition-colors">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-900">Reports</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Include Booking Details Modal -->
    <livewire:booking-details-modal />
</div>