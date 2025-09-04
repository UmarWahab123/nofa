<?php

namespace App\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class StaffDashboard extends Component
{
    public $title = 'Staff Dashboard';
    public $searchGuest = '';
    public $selectedStatus = 'all';
    
    // Staff properties
    public $currentStaff;
    public $staffArea;

    public function mount()
    {
        $this->loadStaffInfo();
    }

    private function loadStaffInfo()
    {
        if (!Auth::check()) {
            return;
        }

        $this->currentStaff = Staff::where('user_id', Auth::id())
            ->where('status', 'active')
            ->with(['area', 'role'])
            ->first();

        $this->staffArea = $this->currentStaff?->area;
    }

    public function getStatsData()
    {
        if (!$this->currentStaff || !$this->staffArea) {
            return [
                'todayCheckins' => 0,
                'todayCheckouts' => 0, 
                'totalGuests' => 0,
                'availableRooms' => 0
            ];
        }

        $today = Carbon::today();
        
        // Get bookings for staff's area
        $baseQuery = Booking::whereHas('ordered_items', function ($query) {
            $query->where('area_id', $this->staffArea->id);
        });

        return [
            'todayCheckins' => (clone $baseQuery)->where('attendance_status', 'present')
                ->whereDate('booked_on', $today)
                ->count(),
            
            'todayCheckouts' => (clone $baseQuery)->where('attendance_status', 'absent')
                ->whereDate('booked_on', $today)
                ->count(),
            
            'totalGuests' => (clone $baseQuery)->where('status', 'active')
                ->sum(function ($booking) {
                    return $booking->ordered_items()
                        ->where('area_id', $this->staffArea->id)
                        ->count();
                }),
            
            'availableRooms' => $this->getAvailableCapacity()
        ];
    }

    private function getAvailableCapacity()
    {
        // This would depend on your specific business logic
        // For now, returning a placeholder
        return 15;
    }

    public function getUpcomingGuests()
    {
        if (!$this->currentStaff || !$this->staffArea) {
            return collect();
        }

        $query = Booking::with([
            'booked_by:id,name,email',
            'ordered_items' => function ($q) {
                $q->where('area_id', $this->staffArea->id)
                  ->with('offer:id,name,description,price');
            },
            'payment'
        ])
        ->whereHas('ordered_items', function ($q) {
            $q->where('area_id', $this->staffArea->id);
        })
        ->where('status', 'active');

        // Apply status filter
        if ($this->selectedStatus !== 'all') {
            if ($this->selectedStatus === 'confirmed') {
                $query->where('attendance_status', 'waiting');
            } elseif ($this->selectedStatus === 'checked-in') {
                $query->where('attendance_status', 'present');
            } elseif ($this->selectedStatus === 'pending') {
                $query->where('attendance_status', 'waiting')
                      ->whereDate('booked_on', '>=', Carbon::today());
            }
        }

        // Apply search filter
        if (!empty($this->searchGuest)) {
            $query->where(function ($q) {
                $q->whereHas('booked_by', function ($userQuery) {
                    $userQuery->where('name', 'LIKE', '%' . $this->searchGuest . '%')
                              ->orWhere('email', 'LIKE', '%' . $this->searchGuest . '%');
                })
                ->orWhere('payment_reference', 'LIKE', '%' . $this->searchGuest . '%')
                ->orWhereHas('ordered_items', function ($itemQuery) {
                    $itemQuery->where('area_id', $this->staffArea->id)
                              ->where('full_name', 'LIKE', '%' . $this->searchGuest . '%');
                });
            });
        }

        $bookings = $query->orderBy('booked_on', 'asc')
                         ->orderBy('created_at', 'desc')
                         ->limit(20)
                         ->get();

        return $bookings->map(function ($booking) {
            return $this->formatBookingForDisplay($booking);
        });
    }

    private function formatBookingForDisplay($booking)
    {
        $relevantItems = $booking->ordered_items->where('area_id', $this->staffArea->id);
        $totalAmount = $booking->payment ? $booking->payment->amount : $relevantItems->sum('price_atm');
        
        // Determine room/location info based on your business logic
        $roomInfo = $this->getRoomInfo($booking);
        
        return [
            'id' => $booking->id,
            'booking_id' => $booking->payment_reference,
            'name' => $booking->booked_by->name ?? 'Unknown Guest',
            'email' => $booking->booked_by->email ?? '',
            'mobile' => $this->getContactInfo($booking),
            'status' => $this->mapAttendanceToStatus($booking->attendance_status),
            'location' => $this->staffArea->official_name,
            'room' => $roomInfo['room'],
            'time' => $roomInfo['time'],
            'guests_count' => $relevantItems->count(),
            'check_in' => $booking->booked_on,
            'check_out' => $booking->end_date,
            'total_amount' => number_format($totalAmount, 2),
            'currency' => 'SAR',
            'can_checkin' => $this->canCheckIn($booking),
            'can_checkout' => $this->canCheckOut($booking),
            'items_summary' => $this->getItemsSummary($relevantItems),
            'original_booking' => $booking
        ];
    }

    private function mapAttendanceToStatus($attendanceStatus)
    {
        return match($attendanceStatus) {
            'present' => 'checked-in',
            'absent' => 'absent',
            'waiting' => 'confirmed',
            default => 'pending'
        };
    }

    private function getRoomInfo($booking)
    {
        // This depends on your business logic
        // For guest lodge bookings, you might have room info
        // For activities, you might show time slots
        
        $firstItem = $booking->ordered_items->first();
        $offer = $firstItem?->offer;
        
        if ($this->staffArea->official_name === 'Guest Lodge') {
            return [
                'room' => $offer?->name ?? 'Standard Room',
                'time' => $offer?->check_times ?? '14:00'
            ];
        } else {
            // For activities, show the offer name and time
            return [
                'room' => $offer?->name ?? 'Activity',
                'time' => $this->getBookingTime($booking)
            ];
        }
    }

    private function getBookingTime($booking)
    {
        // If booking has time_id, get the time from time_options
        if ($booking->time_id) {
            $timeOption = \App\Models\TimeOptions::find($booking->time_id);
            if ($timeOption) {
                return Carbon::parse($timeOption->start_time)->format('H:i');
            }
        }
        
        // Default time based on offer
        $firstItem = $booking->ordered_items->first();
        return $firstItem?->offer?->check_times ?? '09:00';
    }

    private function getContactInfo($booking)
    {
        // Try to get contact info from contact_information table first
        $contact = \App\Models\ContactInformation::where('booking_id', $booking->id)->first();
        if ($contact) {
            return $contact->phone_number;
        }
        
        return '+966 XXX XXX XXX'; // Placeholder
    }

    private function getItemsSummary($items)
    {
        return $items->map(function ($item) {
            return $item->full_name . ' - ' . ($item->offer->name ?? 'Service');
        })->join(', ');
    }

    private function canCheckIn($booking)
    {
        $bookingDate = Carbon::parse($booking->booked_on);
        $today = Carbon::today();
        
        return $booking->attendance_status === 'waiting' 
               && $bookingDate->lte($today->addDay()) // Can check in today or tomorrow
               && $booking->status === 'active';
    }

    private function canCheckOut($booking)
    {
        return $booking->attendance_status === 'present' 
               && $booking->status === 'active';
    }

    public function checkInGuest($guestId)
    {
        try {
            $booking = Booking::findOrFail($guestId);
            
            // Verify this booking belongs to staff's area
            if (!$booking->ordered_items()->where('area_id', $this->staffArea->id)->exists()) {
                $this->dispatch('toast', [
                    'title' => 'Error',
                    'text' => 'You cannot manage this booking',
                    'icon' => 'error'
                ]);
                return;
            }

            $booking->update([
                'attendance_status' => 'present'
            ]);

            $this->dispatch('toast', [
                'title' => 'Success',
                'text' => 'Guest checked in successfully',
                'icon' => 'success'
            ]);

        } catch (\Exception $e) {
            $this->dispatch('toast', [
                'title' => 'Error',
                'text' => 'Failed to check in guest: ' . $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }

    public function checkOutGuest($guestId)
    {
        try {
            $booking = Booking::findOrFail($guestId);
            
            // Verify this booking belongs to staff's area
            if (!$booking->ordered_items()->where('area_id', $this->staffArea->id)->exists()) {
                $this->dispatch('toast', [
                    'title' => 'Error', 
                    'text' => 'You cannot manage this booking',
                    'icon' => 'error'
                ]);
                return;
            }

            $booking->update([
                'attendance_status' => 'absent'  // or 'completed' if you have that status
            ]);

            $this->dispatch('toast', [
                'title' => 'Success',
                'text' => 'Guest checked out successfully',
                'icon' => 'success'
            ]);

        } catch (\Exception $e) {
            $this->dispatch('toast', [
                'title' => 'Error',
                'text' => 'Failed to check out guest: ' . $e->getMessage(),
                'icon' => 'error'
            ]);
        }
    }

    public function viewBookingDetails($guestId)
    {
        try {
            $guests = $this->getUpcomingGuests();
            $guest = $guests->firstWhere('id', $guestId);
            
            if ($guest) {
                $bookingData = [
                    'booking_id' => $guest['booking_id'],
                    'name' => $guest['name'],
                    'email' => $guest['email'],
                    'mobile' => $guest['mobile'],
                    'location' => $guest['location'],
                    'room' => $guest['room'],
                    'check_in' => $guest['check_in'],
                    'check_out' => $guest['check_out'],
                    'time' => $guest['time'],
                    'guests_count' => $guest['guests_count'],
                    'status' => $guest['status'],
                    'total_amount' => $guest['total_amount'],
                    'currency' => $guest['currency'],
                    'items_summary' => $guest['items_summary'],
                    'cancellation_policy' => 'Bookings can be cancelled up to 24 hours before the scheduled time for a full refund.'
                ];
                
                $this->dispatch('showBookingDetails', $bookingData);
            }
        } catch (\Exception $e) {
            $this->dispatch('toast', [
                'title' => 'Error',
                'text' => 'Failed to load booking details',
                'icon' => 'error'
            ]);
        }
    }

    // Keep existing methods
    public function newCheckIn()
    {
        $this->dispatch('toast', [
            'title' => 'Info',
            'text' => 'New check-in functionality will be implemented',
            'icon' => 'info'
        ]);
    }

    public function roomStatus()
    {
        $this->dispatch('toast', [
            'title' => 'Info',
            'text' => 'Room status functionality will be implemented',
            'icon' => 'info'
        ]);
    }

    public function guestSearch()
    {
        $this->dispatch('toast', [
            'title' => 'Info',
            'text' => 'Guest search functionality will be implemented',
            'icon' => 'info'
        ]);
    }

    public function reports()
    {
        $this->dispatch('toast', [
            'title' => 'Info',
            'text' => 'Reports functionality will be implemented',
            'icon' => 'info'
        ]);
    }

    public function render()
    {
        return view('livewire.staff-dashboard')
            ->title($this->title);
    }
}