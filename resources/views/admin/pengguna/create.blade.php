@extends('layouts.admin')

@section('content')
<div class="container" style="max-width: 800px; margin: 2rem auto; padding: 2rem; background: #f3e5f5; border-radius: 0.75rem; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
        <h1 style="font-size: 1.75rem; font-weight: 800; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin: 0;">➕ Tambah Pengguna</h1>
        <a href="{{ route('admin.dashboard') }}" style="color: #3b82f6; text-decoration: none; font-weight: 600; transition: color 0.2s;">← Kembali</a>
    </div>

    @if ($errors->any())
        <div style="background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%); color: #7f1d1d; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; border-left: 4px solid #dc2626;">
            <strong style="display: flex; align-items: center;"><span style="margin-right: 0.5rem;">⚠️</span>Validasi Gagal:</strong>
            <ul style="margin: 0.5rem 0 0 1.8rem; padding-left: 1rem;">
                @foreach ($errors->all() as $error)
                    <li style="margin-bottom: 0.25rem;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pengguna.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Nama dan Email -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <label for="nama" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">👤 Nama</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;" placeholder="Masukkan nama">
            </div>

            <div>
                <label for="email" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">📧 Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;" placeholder="email@example.com">
            </div>
        </div>

        <!-- Password dan Konfirmasi Password -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <label for="password" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">🔐 Password</label>
                <input type="password" id="password" name="password" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;" placeholder="Masukkan password">
            </div>

            <div>
                <label for="password_confirmation" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">🔐 Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;" placeholder="Ulangi password">
            </div>
        </div>

        <!-- Alamat -->
        <div style="margin-bottom: 1.5rem;">
            <label for="alamat" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">📍 Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" required
                      style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; resize: vertical; transition: all 0.2s;" placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
        </div>

        <!-- No. Telepon dan Telepon Lain -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <label for="nomer_telepon" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">📱 No. Telepon</label>
                <input type="text" id="nomer_telepon" name="nomer_telepon" value="{{ old('nomer_telepon') }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;" placeholder="Nomor telepon utama">
            </div>

            <div>
                <label for="telepon_lain" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">☎️ Telepon Lain</label>
                <input type="text" id="telepon_lain" name="telepon_lain" value="{{ old('telepon_lain') }}"
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;" placeholder="Nomor telepon alternatif">
            </div>
        </div>

        <!-- Nomor KTP -->
        <div style="margin-bottom: 1.5rem;">
            <label for="ktp" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">🆔 Nomor KTP</label>
            <input type="text" id="ktp" name="ktp" value="{{ old('ktp') }}" required
                   style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;" placeholder="Masukkan 16 digit KTP">
        </div>

        <!-- Foto KTP -->
        <div style="margin-bottom: 1.5rem;">
            <label for="image_ktp" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">📸 Foto KTP</label>
            <input type="file" id="image_ktp" name="image_ktp" accept="image/*"
                   style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;">
        </div>

        <button type="submit" style="width: 100%; padding: 0.8rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 0.5rem; font-size: 1.05rem; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 12px -2px rgba(102, 126, 234, 0.4);">
            ✅ Simpan Pengguna
        </button>
    </form>
</div>
@endsection