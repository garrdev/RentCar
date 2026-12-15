<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function daftar(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $user = new User($data);
        $user->role = 'customer';
        $user->save();
        Auth::login($user);
        $request->session()->regenerate();
        return redirect('/pelanggan');
    }
    public function masuk(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        if (!Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Login gagal.']);
        }
        $request->session()->regenerate();
        return redirect($request->user()->role === 'admin'
            ? '/admin' : '/pelanggan');
    }
    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
