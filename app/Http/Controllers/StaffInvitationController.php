<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;

class StaffInvitationController extends Controller
{
    public function acceptInvitation(Request $request, Staff $staff)
    {
        // Verify the signed URL
        if (!URL::hasValidSignature($request)) {
            return redirect()->route('signIn', ['locale' => app()->getLocale()])
                ->with('error', trans('admin.invitation_link_invalid_expired'));
        }

        try {
            // Check if user already exists with this email
            $existingUser = User::where('email', $staff->email)->first();

            if ($existingUser) {
                // User exists - update staff record to link with user account
                $staff->update([
                    'user_id' => $existingUser->id,
                    'status' => 'active',
                    'invitation_accepted_at' => now(),
                ]);

                // Redirect to sign in with success message and pre-fill email
                return redirect()->route('signIn', ['locale' => app()->getLocale()])->with([
                    'success' => trans('admin.invitation_accepted_signin'),
                    'email' => $staff->email
                ]);
            } else {
                // No existing user - redirect to registration
                // Store staff data in session for registration process
                session([
                    'staff_invitation' => [
                        'staff_id' => $staff->id,
                        'name' => $staff->name,
                        'email' => $staff->email,
                        'role_id' => $staff->role_id,
                        'area_id' => $staff->area_id,
                    ]
                ]);

                return redirect()->route('signUp', ['locale' => app()->getLocale()])->with([
                    'success' => trans('admin.welcome_complete_registration'),
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Staff invitation acceptance error: ' . $e->getMessage());
            return redirect()->route('signIn', ['locale' => app()->getLocale()])
                ->with('error', trans('admin.invitation_error_contact_support'));
        }
    }

    public function showInvitationStatus(Request $request, Staff $staff)
    {
        // Verify the signed URL
        if (!URL::hasValidSignature($request)) {
            return view('staff.invitation-expired');
        }

        // Check if already accepted
        if ($staff->invitation_accepted_at) {
            return view('staff.invitation-already-accepted', compact('staff'));
        }

        // Show invitation details
        return view('staff.invitation-details', compact('staff'));
    }
}