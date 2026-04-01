<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login() : View{
        return view('auth.login');
    }
    public function authenticate(Request $request) : RedirectResponse{
        $validatedData = $request->validate([
            'email'=>'required|string|email|max:100',
            'password'=>'required|string'
        ]);
        if(Auth::attempt($validatedData)){
            $request->session()->regenerate();
            return redirect()->intended(route('home'))->with('success', 'Logged in successfully!');
        }
        return back()->withErrors([
            'email'=>'the provided information is incorrect!'
        ])->onlyInput('email');
    }
    public function logout(Request $request) : RedirectResponse{
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
