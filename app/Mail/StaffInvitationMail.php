<?php

namespace App\Mail;

use App\Models\Staff;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

class StaffInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $staff;
    public $invitationUrl;
    public $expiresAt;

    public function __construct(Staff $staff)
    {
        $this->staff = $staff;
        $this->expiresAt = Carbon::now()->addMinutes(30);
        
        // Generate signed URL with locale parameter
        $this->invitationUrl = URL::temporarySignedRoute(
            'staff.invitation.accept',
            $this->expiresAt,
            [
                'staff' => $staff->id,
                'locale' => app()->getLocale() // Add locale parameter
            ]
        );
    }

    public function build()
    {
        return $this->subject('Moderator Invitation - Nofa')
                    ->view('mail.staff-invitation')
                    ->with([
                        'staffName' => $this->staff->name,
                        'invitationUrl' => $this->invitationUrl,
                        'expiresAt' => $this->expiresAt,
                    ]);
    }
}