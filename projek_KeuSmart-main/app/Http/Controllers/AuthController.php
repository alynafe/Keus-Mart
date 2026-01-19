<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = \App\Models\User::where('username', $request->username)->first();

        if (!$user || !\Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Username atau password salah.');
        }    
        session(['user' => $user]);

        if ($user->role === 'admin') {
            return redirect('/dashboard');
        } elseif ($user->role === 'pegawai') {
            return redirect('/pegawai/dashboard');
        }

        return back()->with('error', 'Role pengguna tidak dikenali.');
    }


    public function logout()
    {
        Session::forget('user');
        return redirect('/login');
    }
}
