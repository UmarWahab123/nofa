<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class MainController extends Controller
{
    public function sign_out()
    {
        Auth::logout();
        Session::invalidate();
        Session::regenerateToken();

        return redirect(route('signIn', [
            "message" => "log_out_success",
            "messageType" => "success",
            "locale" => app()->getLocale()
        ]));
    }
}
