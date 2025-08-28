<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        return view('login'); // your Blade view
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'public_id' => ['required', 'string'], // add 'size:6' if always 6 chars
            'password'  => ['required', 'string'],
        ]);

        // No "remember me" since your table has no remember_token column
        $credentials = [
            'public_id' => $data['public_id'],
            'password'  => $data['password'],
            'status'    => 'active',
        ];

        if (Auth::attempt($credentials, false)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard')); 
        }

        return back()
            ->withErrors(['public_id' => 'User ID or password is incorrect.'])
            ->onlyInput('public_id');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
