@extends('layouts.auth')

@section('content')
<div class="container" style="max-width: 600px; margin: 2rem auto; padding: 2rem; background: var(--card); border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
    <h2 style="text-align: center; margin-bottom: 1.5rem; color: #0f172a;">Registrasi Pengguna</h2>

    @if ($errors->any())
        <div style="background: #fee2e2; color: #dc2626; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
            <ul style="margin: 0; padding-left: 1rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pengguna.register') }}" enctype="multipart/form-data">
        @csrf

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div style="margin-bottom: 1rem;">
                <label for="nama" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Nama</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="email" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div style="margin-bottom: 1rem;">
                <label for="password" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Password</label>
                <input type="password" id="password" name="password" required
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="password_confirmation" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
            </div>
        </div>

        <div style="margin-bottom: 1rem;">
            <label for="alamat" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" required
                      style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem; resize: vertical;">{{ old('alamat') }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div style="margin-bottom: 1rem;">
                <label for="nomer_telepon" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">No. Telepon</label>
                <input type="text" id="nomer_telepon" name="nomer_telepon" value="{{ old('nomer_telepon') }}" required
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="telepon_lain" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Telepon Lain</label>
                <input type="text" id="telepon_lain" name="telepon_lain" value="{{ old('telepon_lain') }}"
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
            </div>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="ktp" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Nomor KTP</label>
            <input type="text" id="ktp" name="ktp" value="{{ old('ktp') }}" required
                   style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="foto_ktp" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Foto KTP</label>
            <input type="file" id="foto_ktp" name="foto_ktp" accept="image/*" required
                   style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
        </div>

        <button type="submit" style="width: 100%; padding: 0.75rem; background: var(--accent); color: white; border: none; border-radius: 0.5rem; font-size: 1rem; font-weight: 600; cursor: pointer;">
            Registrasi
        </button>
    </form>

    <p style="text-align: center; margin-top: 1rem; color: var(--muted);">
        Sudah punya akun? <a href="{{ route('pengguna.login') }}" style="color: var(--accent); text-decoration: none;">Login</a>
    </p>
</div>
@endsection