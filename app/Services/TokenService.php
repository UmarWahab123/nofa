<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;

class TokenService
{
    public static function encode(array $data): string
    {
        return Crypt::encrypt($data);
    }

    public static function decode(string $token)
    {
        return Crypt::decrypt($token);
    }
}
