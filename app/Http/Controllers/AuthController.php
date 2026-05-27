<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        if($email == 'admin@gmail.com' && $password == 'admin123'){
            session(['admin' => true]);
            return redirect('/admin');
        }

        return back()->with('error', 'Email atau password salah!');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}