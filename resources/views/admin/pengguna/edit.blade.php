@extends('layouts.admin')

@section('content')
<div class="container" style="max-width: 800px; margin: 2rem auto; padding: 2rem; background: #fdf2f8; border-radius: 0.75rem; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
        <h1 style="font-size: 1.75rem; font-weight: 800; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin: 0;">✏️ Edit Pengguna</h1>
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

    <form method="POST" action="{{ route('pengguna.update', $pengguna) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Nama dan Email -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <label for="nama" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">👤 Nama</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $pengguna->nama) }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;">
            </div>

            <div>
                <label for="email" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">📧 Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $pengguna->email) }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;">
            </div>
        </div>

        <!-- Password dan Konfirmasi Password -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <label for="password" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">🔐 Password</label>
                <p style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">(Kosongkan jika tidak ingin mengubah)</p>
                <input type="password" id="password" name="password"
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;">
            </div>

            <div>
                <label for="password_confirmation" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">🔐 Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;">
            </div>
        </div>

        <!-- Alamat -->
        <div style="margin-bottom: 1.5rem;">
            <label for="alamat" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">📍 Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" required
                      style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; resize: vertical; transition: all 0.2s;">{{ old('alamat', $pengguna->alamat) }}</textarea>
        </div>

        <!-- No. Telepon dan Telepon Lain -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <label for="nomer_telepon" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">📱 No. Telepon</label>
                <input type="text" id="nomer_telepon" name="nomer_telepon" value="{{ old('nomer_telepon', $pengguna->nomer_telepon) }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;">
            </div>

            <div>
                <label for="telepon_lain" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">☎️ Telepon Lain</label>
                <input type="text" id="telepon_lain" name="telepon_lain" value="{{ old('telepon_lain', $pengguna->telepon_lain) }}"
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;">
            </div>
        </div>

        <!-- Nomor KTP -->
        <div style="margin-bottom: 1.5rem;">
            <label for="ktp" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">🆔 Nomor KTP</label>
            <input type="text" id="ktp" name="ktp" value="{{ old('ktp', $pengguna->ktp) }}" required
                   style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;">
        </div>

        <!-- Foto KTP -->
        <div style="margin-bottom: 1.5rem;">
            <label for="image_ktp" style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">📸 Foto KTP</label>
            @if($pengguna->image_ktp)
                <div style="margin-bottom: 1rem; padding: 1rem; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-radius: 0.5rem; border: 2px solid #86efac;">
                    <p style="font-size: 0.875rem; font-weight: 600; color: #166534; margin-bottom: 0.75rem;">✅ Foto KTP Saat Ini:</p>
                    <img src="{{ asset('storage/ktp/' . $pengguna->image_ktp) }}" alt="Foto KTP" style="max-width: 100%; height: auto; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); max-height: 300px;">
                </div>
            @endif
            <input type="file" id="image_ktp" name="image_ktp" accept="image/*"
                   style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 0.5rem; font-size: 1rem; transition: all 0.2s;">
            <p style="margin-top: 0.5rem; font-size: 0.875rem; color: #64748b;">💡 Kosongkan jika tidak ingin mengubah foto</p>
        </div>

        <button type="submit" style="width: 100%; padding: 0.8rem; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; border-radius: 0.5rem; font-size: 1.05rem; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 12px -2px rgba(245, 87, 108, 0.4);">
            ✅ Update Pengguna
        </button>
    </form>
</div>
@endsection