<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Pengguna;

class PenggunaAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('pengguna.auth.login');
    }

    public function showRegisterForm()
    {
        return view('pengguna.auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('pengguna')->attempt($credentials)) {
            $request->session()->regenerate();

            // Cek jika ada pesanan pending
            $user = Auth::guard('pengguna')->user();
            if ($user->rentals->where('status', 'pending')->count() > 0) {
                $request->session()->flash('info', 'Anda memiliki pesanan HP yang sedang diproses.');
            }

            return redirect()->intended('/pengguna/pilih-hp');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function register(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:pengguna',
        'password' => 'required|string|min:8|confirmed',
        'alamat' => 'required|string',
        'nomer_telepon' => 'required|string',
        'telepon_lain' => 'nullable|string',
        'ktp' => 'required|string',
        'foto_ktp' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // ⬅️ SIMPAN FOTO KTP
    $file = $request->file('foto_ktp');
    $filename = time() . '_' . $file->getClientOriginalName();
    $file->storeAs('ktp', $filename, 'public');

    $pengguna = Pengguna::create([
        'nama' => $request->nama,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'alamat' => $request->alamat,
        'nomer_telepon' => $request->nomer_telepon,
        'telepon_lain' => $request->telepon_lain,
        'ktp' => $request->ktp,
        'image_ktp' => $filename,
    ]);

    Auth::guard('pengguna')->login($pengguna);

    return redirect('/pengguna/pilih-hp');
}


    public function logout(Request $request)
    {
        Auth::guard('pengguna')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}