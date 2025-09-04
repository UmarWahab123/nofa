<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\TokenService;
use Livewire\Component;

class ProcessEmailVerification extends Component
{
    public function mount($token)
    {
        $data = TokenService::decode($token);
        $user = User::where('email', $data['email'] ?? "");

        if ($user->exists()) {
            $user->update([
                'email_verified_at' => now()
            ]);
            return redirect()->route('signIn', [
                'message' => 'email_verified_successfully',
                'messageType' => 'success',
                "locale" => app()->getLocale()
            ]);
        }

        return redirect()->route('signIn', [
            'message' => 'email_verify_fail_user_not_exist',
            'messageType' => 'error',
            "locale" => app()->getLocale()
        ]);
    }

    public function render()
    {
        return view('livewire.process-email-verification');
    }
}
