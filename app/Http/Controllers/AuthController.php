<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController
{
    public function login(Request $request)
    {
        return response()->json(["message" => "Login successful"]);
    }
}
