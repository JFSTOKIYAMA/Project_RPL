@extends('layouts.admin')

@section('content')
<div class="container" style="max-width: 700px; margin: 2rem auto; padding: 2rem; background: #f3e5f5; border-radius: 0.75rem; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
        <h1 style="font-size: 1.75rem; font-weight: 800; background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin: 0;">👤 Detail Pengguna</h1>
        <a href="{{ route('admin.dashboard') }}" style="color: #3b82f6; text-decoration: none; font-weight: 600; transition: color 0.2s;">← Kembali</a>
    </div>

    <div style="space-y: 1rem;">
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">👤 Nama</label>
            <p style="padding: 0.75rem; background: linear-gradient(135deg, #f0f9ff 0%, #f0fdf4 100%); border-radius: 0.5rem; border: 2px solid #e2e8f0; color: #0f172a; font-weight: 600;">{{ $pengguna->nama }}</p>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">📧 Email</label>
            <p style="padding: 0.75rem; background: linear-gradient(135deg, #f0f9ff 0%, #f0fdf4 100%); border-radius: 0.5rem; border: 2px solid #e2e8f0; color: #0f172a;">{{ $pengguna->email }}</p>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">📍 Alamat</label>
            <p style="padding: 0.75rem; background: linear-gradient(135deg, #f0f9ff 0%, #f0fdf4 100%); border-radius: 0.5rem; border: 2px solid #e2e8f0; color: #0f172a; line-height: 1.6;">{{ $pengguna->alamat }}</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <label style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">📱 No. Telepon</label>
                <p style="padding: 0.75rem; background: linear-gradient(135deg, #f0f9ff 0%, #f0fdf4 100%); border-radius: 0.5rem; border: 2px solid #e2e8f0; color: #0f172a; font-weight: 500;">{{ $pengguna->nomer_telepon }}</p>
            </div>

            <div>
                <label style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">☎️ Telepon Lain</label>
                <p style="padding: 0.75rem; background: linear-gradient(135deg, #f0f9ff 0%, #f0fdf4 100%); border-radius: 0.5rem; border: 2px solid #e2e8f0; color: #0f172a; font-weight: 500;">{{ $pengguna->telepon_lain ?: '—' }}</p>
            </div>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">🆔 Nomor KTP</label>
            <p style="padding: 0.75rem; background: linear-gradient(135deg, #f0f9ff 0%, #f0fdf4 100%); border-radius: 0.5rem; border: 2px solid #e2e8f0; color: #0f172a; font-weight: 600; font-family: monospace; letter-spacing: 0.05em;">{{ $pengguna->ktp }}</p>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 700; margin-bottom: 0.5rem; color: #1e293b;">📸 Foto KTP</label>
            @if($pengguna->image_ktp)
                <div style="padding: 1rem; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-radius: 0.5rem; border: 2px solid #86efac;">
                    <img src="{{ asset('storage/ktp/' . $pengguna->image_ktp) }}" alt="Foto KTP" style="max-width: 100%; max-height: 400px; border-radius: 0.5rem; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);" onclick="window.open('{{ asset('storage/ktp/' . $pengguna->image_ktp) }}', '_blank')">
                    <p style="margin-top: 0.75rem; font-size: 0.875rem; color: #166534; font-weight: 600;">👆 Klik untuk membuka versi full size</p>
                </div>
            @else
                <div style="padding: 1rem; background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%); border-radius: 0.5rem; border: 2px solid #d8b4fe; color: #6b21a8;">
                    <p style="margin: 0; font-weight: 600;">❌ Tidak ada foto KTP yang diunggah</p>
                </div>
            @endif
        </div>
    </div>

    <div style="margin-top: 2rem; display: flex; gap: 1rem;">
        <a href="{{ route('pengguna.edit', $pengguna) }}" style="flex: 1; padding: 0.75rem; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; text-decoration: none; border-radius: 0.5rem; text-align: center; font-weight: 700; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.3);">✏️ Edit</a>
        <form method="POST" action="{{ route('pengguna.destroy', $pengguna) }}" style="flex: 1;">
            @csrf
            @method('DELETE')
            <button type="submit" style="width: 100%; padding: 0.75rem; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; border-radius: 0.5rem; font-weight: 700; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.3);" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">🗑️ Hapus</button>
        </form>
    </div>
</div>
@endsection