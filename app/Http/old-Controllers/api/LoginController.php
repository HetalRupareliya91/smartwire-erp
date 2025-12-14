<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            
            $token = $user->createToken('LaravelPassportToken')->accessToken;

            return response()->json(['status' => true,'token' => $token], 200);
        } else {
            return response()->json(['status' => false,'error' => 'Login Credential Wrong'], 401);
        }
    }

    // Logout User
    public function logout(Request $request)
    {
       Auth::guard('web')->logout(); // Logout user
        $request->session()->invalidate(); // Invalidate the session
        $request->session()->regenerateToken(); // Regenerate CSRF token

        return redirect('/');
     
    }

    public function logoutapi(Request $request)
    {
        $request->user()->token()->revoke(); // Revoke access token
        return response()->json(['status' => true, 'message' => 'Logout Successfully'], 200);
    }

}