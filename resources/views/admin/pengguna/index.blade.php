@extends('layouts.admin')

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; font-weight: 700; color: #0f172a;">Kelola Pengguna</h1>
        <a href="{{ route('pengguna.create') }}" style="padding: 0.75rem 1.5rem; background: var(--accent); color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600;">Tambah Pengguna Baru</a>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background: var(--card); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #374151;">Nama</th>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #374151;">Alamat</th>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #374151;">No. Telepon</th>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #374151;">Telepon Lain</th>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #374151;">KTP</th>
                        <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #374151;">Foto KTP</th>
                        <th style="padding: 0.75rem; text-align: center; font-weight: 600; color: #374151;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengguna as $user)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 0.75rem;">{{ $user->nama }}</td>
                            <td style="padding: 0.75rem;">{{ $user->alamat }}</td>
                            <td style="padding: 0.75rem;">{{ $user->nomer_telepon }}</td>
                            <td style="padding: 0.75rem;">{{ $user->telepon_lain }}</td>
                            <td style="padding: 0.75rem;">{{ $user->ktp }}</td>
                            <td style="padding: 0.75rem;">
                                @if($user->image_ktp)
                                    <img src="{{ asset('storage/' . $user->image_ktp) }}" alt="Foto KTP" style="max-width: 80px; max-height: 80px; border-radius: 0.25rem; cursor: pointer;" onclick="window.open('{{ asset('storage/' . $user->image_ktp) }}', '_blank')">
                                @else
                                    <span style="color: var(--muted);">-</span>
                                @endif
                            </td>
                            <td style="padding: 0.75rem; text-align: center;">
                                <a href="{{ route('pengguna.show', $user) }}" style="color: var(--accent); text-decoration: none; margin-right: 0.5rem;">Lihat</a>
                                <a href="{{ route('pengguna.edit', $user) }}" style="color: #f59e0b; text-decoration: none; margin-right: 0.5rem;">Edit</a>
                                <form method="POST" action="{{ route('pengguna.destroy', $user) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color: #dc2626; background: none; border: none; text-decoration: underline; cursor: pointer;" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 1rem; text-align: center; color: var(--muted);">Belum ada pengguna yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($pengguna->hasPages())
            <div style="margin-top: 1.5rem; text-align: center;">
                {{ $pengguna->links() }}
            </div>
        @endif
    </div>

    <div style="margin-top: 2rem; text-align: center;">
        <a href="{{ route('admin.dashboard') }}" style="color: var(--accent); text-decoration: none;">← Kembali ke Dashboard</a>
    </div>
</div>
@endsection