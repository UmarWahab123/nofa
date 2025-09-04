<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Booking; // Add your booking model import

class BookingDetailsModal extends Component
{
    public $showModal = false;
    public $bookingData = [];

    protected $listeners = ['showBookingDetails'];

    public function showBookingDetails($bookingData)
    {
        $this->bookingData = $bookingData;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->bookingData = [];
    }

    public function editBooking()
    {
        // Implement edit booking logic
        $this->dispatch('toast', [
            'title' => 'Edit Booking',
            'text' => 'Edit booking functionality will be implemented',
            'icon' => 'info'
        ]);
    }

    public function sendEmailConfirmation()
    {
        // Implement email confirmation logic
        $this->dispatch('toast', [
            'title' => 'Email Sent',
            'text' => 'Confirmation email sent successfully',
            'icon' => 'success'
        ]);
    }

    public function downloadReceipt()
    {
        // Implement download receipt logic
        $this->dispatch('toast', [
            'title' => 'Download Started',
            'text' => 'Receipt download started',
            'icon' => 'success'
        ]);
    }

    public function rescheduleBooking()
    {
        // Implement reschedule booking logic
        $this->dispatch('toast', [
            'title' => 'Reschedule',
            'text' => 'Reschedule booking functionality will be implemented',
            'icon' => 'info'
        ]);
    }

    public function render()
    {
        return view('livewire.booking-details-modal');
    }
}