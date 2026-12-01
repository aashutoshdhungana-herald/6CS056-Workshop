<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                "email" => "Email and password combination did not match"
            ])->onlyInput("email");
        }

        $request->session()->regenerate();
        return redirect()->intended(route('courses.index'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $form_data = $request->validate([
            "name" => "required|string|max:100",
            "email" => "required|email|unique:users",
            "password" => "required|min:8|confirmed"
        ]);

        $user = User::create($form_data);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('courses.index'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect()->route('login');
    }
}
