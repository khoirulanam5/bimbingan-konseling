<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {

            $request->session()->regenerate();

            if (Auth::user()->role === 'guru_bk') {
                return redirect()->route('guru_bk.dashboard');
            } elseif (Auth::user()->role === 'wali_kelas') {
                return redirect()->route('wali_kelas.dashboard');
            } elseif (Auth::user()->role === 'siswa') {
                return redirect()->route('siswa.dashboard');
            }
            return redirect('/');
        }
        return back()->with('error', 'username atau password salah');
    }
    
    public function logout(Request $request) 
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
