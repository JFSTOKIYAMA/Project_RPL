<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = Pengguna::paginate(10);
        return view('admin.pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        return view('admin.pengguna.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:pengguna,email',
            'alamat' => 'required',
            'nomer_telepon' => 'required',
            'telepon_lain' => 'required',
            'ktp' => 'required',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required',
            'image_ktp' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        $data['password'] = Hash::make($data['password']);
        unset($data['password_confirmation']);

        if ($request->hasFile('image_ktp')) {
            $file = $request->file('image_ktp');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('ktp', $filename, 'public');
            $data['image_ktp'] = $filename;
        }

        Pengguna::create($data);
        return redirect()->route('admin.dashboard')->with('success', 'Data pengguna berhasil didaftarkan');
    }

    public function show(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);
        return view('admin.pengguna.show', compact('pengguna'));
    }

    public function edit(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);
        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $rules = [
            'nama' => 'required',
            'email' => 'required|email|unique:pengguna,email,' . $id,
            'alamat' => 'required',
            'nomer_telepon' => 'required',
            'telepon_lain' => 'required',
            'ktp' => 'required',
            'image_ktp' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'min:6|confirmed';
            $rules['password_confirmation'] = 'required';
        }

        $request->validate($rules);

        $data = $request->all();

        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        unset($data['password_confirmation']);

        if ($request->hasFile('image_ktp')) {
            $file = $request->file('image_ktp');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('ktp', $filename, 'public');
            $data['image_ktp'] = $filename;
        }

        $pengguna->update($data);
        return redirect()->route('admin.dashboard')->with('success', 'Data pengguna berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);
        $pengguna->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Data pengguna berhasil dihapus');
    }
}

