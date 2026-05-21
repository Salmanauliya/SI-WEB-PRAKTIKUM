<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Session::has('username')) {
            return redirect('/home');
        }
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->username;
        $password = $request->password;

        if ($username === 'admin' && $password === 'admin123') {
            Session::put('username', $username);

            if ($request->has('remember')) {
                // Set cookie for 7 days
                cookie('remember_username', $username, 60*24*7);
            } else {
                // Remove cookie if exists
                cookie()->forget('remember_username');
            }

            return redirect('/home');
        } else {
            return redirect('/login')->with('error', 'Username atau password salah!');
        }
    }

    public function logout()
    {
        Session::forget('username');
        cookie()->forget('remember_username');
        return redirect('/login');
    }
}