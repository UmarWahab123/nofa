<?php

namespace App\Livewire\Auth;

use App\Mail\VerificationMail;
use App\Models\User;
use App\Models\Staff;
use App\Services\TokenService;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class SignUp extends Component
{
    public $redirectTo;
    public $name, $email, $password, $confirm_password;
    public $staffInvitation = null;
    public $isStaffInvitation = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8',
        'confirm_password' => 'required|same:password',
    ];

    public function register_account()
    {
        $this->validate();

        $email = $this->email;
        
        // Create the user
        $user = User::create([
            'name' => $this->name,
            'email' => $email,
            'password' => $this->password,
            'email_verified_at' => $this->isStaffInvitation ? now() : null, // Auto-verify staff invitations
        ]);

        // Handle staff invitation if exists
        if ($this->isStaffInvitation && $this->staffInvitation && is_array($this->staffInvitation)) {
            $staff = Staff::find($this->staffInvitation['staff_id'] ?? null);
            if ($staff && $staff->email === $email) {
                $staff->update([
                    'user_id' => $user->id,
                    'status' => 'active',
                    'invitation_accepted_at' => now(),
                ]);

                // Clear the session data
                session()->forget('staff_invitation');
                
                // Redirect directly to staff dashboard for staff members
                session()->flash('success', 'Registration completed! Welcome to Nofs staff portal.');
                return redirect()->route('signIn', ["locale" => app()->getLocale()]); // Redirect to signIn to handle login
            }
        }

        // Regular user registration flow
        if (!$this->isStaffInvitation) {
            $token = TokenService::encode([
                "email" => $email
            ]);
            $verification_url = route('processEmailVerification', ['token' => $token, 'locale' => app()->getLocale()]);
            Mail::to($email)->send(new VerificationMail($verification_url));
        }

        $parameters = [
            "message" => $this->isStaffInvitation ? "staff_registration_success" : "registration_success",
            "messageType" => "success",
            "locale" => app()->getLocale()
        ];

        if (!empty($this->redirectTo)) {
            $parameters["redirectTo"] = $this->redirectTo;
        }

        return redirect(route('signIn', $parameters));
    }

    public function mount()
    {
        $this->redirectTo = request()->query('redirectTo');
        
        // Check for staff invitation in session
        $staffInvitation = session('staff_invitation');
        if ($staffInvitation && is_array($staffInvitation)) {
            $this->staffInvitation = $staffInvitation;
            $this->isStaffInvitation = true;
            
            // Pre-fill the form with invitation data
            $this->name = $staffInvitation['name'] ?? '';
            $this->email = $staffInvitation['email'] ?? '';
            
            // Update validation rules to allow the pre-filled email
            $this->rules['email'] = 'required|email|unique:users,email';
        }
        
        session()->flash('page_title', trans('meta.brand') . " | " . trans('generic.sign_up'));
    }

    public function render()
    {
        return view('livewire.auth.sign-up')->layout(
            'components.layouts.homepage',
            [
                "page_title" => "Nofa Resorts | Sign Up",
                "header_text_main_color" => "#FFFFFF",
                "header_text_sub_color" => "#FFFFFF",
                "header_main_logo" => "/images/logo-white-fit.png",
                "header_sub_logo" => "/images/logo-white-fit.png",
                "header_bg_color" => "bg-primary!",
            ]
        );
    }
}