<?php

namespace App\Http\Controllers;


use App\Models\Hr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HrAuthController extends Controller
{
    public function register(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'email'    => 'required|string|email|max:255|unique:hr',
            'mobile'   => 'required|string|max:15',
            'password' => 'required|string|min:8', 
        ]);
// dd($request->all());
        $hr = Hr::create([
            'name'     => $request->name, 
            'email'    => $request->email,
            'mobile'   => $request->mobile,
            'password' => Hash::make($request->password), 
        ]);

        Auth::guard('hr')->login($hr); 

        return redirect()->route('hr.dashboard')->with('success', 'Account created successfully!');
    }

    /**
     * Handle HR Login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        if (Auth::guard('hr')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('hr.dashboard')->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials, please try again.',
        ])->onlyInput('email');
    }

    /**
     * Handle HR Logout
     */
    public function logout(Request $request)
    {
        Auth::guard('hr')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(url('/'))->with('success', 'You have been logged out.');
    }
}
