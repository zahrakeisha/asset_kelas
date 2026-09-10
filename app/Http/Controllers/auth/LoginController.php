<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // Redirect berdasarkan role user
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.users.index');
            }

            if (Auth::user()->role == 'petugas') {
                return redirect()->route('petugas.dashboard'); 
                // Catatan: Jika belum ada route petugas.dashboard, ubah jadi:
                // return redirect()->route('petugas.pengajuan_barang.index');
            }

            if (Auth::user()->role == 'siswa') {
                return redirect()->route('siswa.pengajuan_barang.index');
            }

            return redirect('/');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}