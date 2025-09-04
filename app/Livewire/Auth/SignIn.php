<?php

namespace App\Livewire\Auth;

use App\Mail\VerificationMail;
use App\Models\User;
use App\Models\Staff;
use App\Services\TokenService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class SignIn extends Component
{
    public $email;
    public $password;
    public $redirectTo;
    public $email_unverified = false;
    public $staffLoginMessage = '';

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    public function login_account()
    {
        $this->email_unverified = false;
        $this->staffLoginMessage = '';
        $this->validate();

        $user = User::where('email', $this->email);

        if (!$user->exists()) {
            $this->addError('email', trans('auth.email_not_exist'));
            return;
        }

        $userRecord = $user->first();

        if (!$userRecord->email_verified_at) {
            $this->email_unverified = true;
            $this->addError('email', trans('auth.email_not_verified'));
            return;
        }

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            // Check if this user is a staff member
            $staff = Staff::where('user_id', $userRecord->id)->first();

            if ($staff) {
                // Redirect to staff dashboard for staff members
                session()->flash('success', 'Welcome back to Nofa staff portal!');
                return redirect()->route('userDashboard', ["locale" => app()->getLocale()]);
            }

            // Regular user redirect
            return redirect($this->redirectTo ?? route('userDashboard', [
                "locale" => app()->getLocale(),
                "tab" => "bookings"
            ]));
        } else {
            $this->addError('password', trans('auth.password_incorrect'));
        }
    }

    public function verify_email($email)
    {
        $user = User::where('email', $email);

        $last_request = $user->first()->email_verification_last_request;

        if (!empty($last_request) && Carbon::parse($last_request)->gt(Carbon::now()->subMinutes(5))) {
            $this->resetValidation();
            $this->addError('email', trans('auth.verification_email_limit'));
            return;
        }

        $token = TokenService::encode([
            "email" => $email
        ]);

        $verification_url = route('processEmailVerification', ['token' => $token, 'locale' => app()->getLocale()]);
        Mail::to($email)->send(new VerificationMail($verification_url));

        $user->update([
            'email_verification_last_request' => now()
        ]);

        return redirect()->route('signIn', [
            'message' => 'verification_email_sent',
            'messageType' => 'success',
            'locale' => app()->getLocale()
        ]);
    }

    public function mount()
    {
        $this->redirectTo = request()->query('redirectTo');

        // Check if there's a staff invitation success message
        if (session('success') && str_contains(session('success'), 'Invitation accepted')) {
            $this->staffLoginMessage = session('success');
        }

        // Pre-fill email if coming from staff invitation
        if (session('email')) {
            $this->email = session('email');
            session()->forget('email'); // Clear it after using
        }

        session()->flash('page_title', trans('meta.brand') . " | " . trans('generic.sign_in'));
    }

    public function render()
    {
        return view('livewire.auth.sign-in')->layout(
            'components.layouts.homepage',
            [
                "page_title" => "Nofa Resorts | Sign In",
                "header_text_main_color" => "#FFFFFF",
                "header_text_sub_color" => "#FFFFFF",
                "header_main_logo" => "/images/logo-white-fit.png",
                "header_sub_logo" => "/images/logo-white-fit.png",
                "header_bg_color" => "bg-primary!",
            ]
        );
    }
}
