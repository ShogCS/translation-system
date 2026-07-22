<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'employee_id' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return match (Auth::user()->role_id) {
                1 => redirect()->route('requester.index'),
                2 => redirect()->route('manager.index'),
                3 => redirect()->route('translator.index'),
                4 => redirect()->route('admin.index'),
                default => redirect('/login'),
            };
        }

        return back()->withErrors(['employee_id' => 'Invalid employee ID or password.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}