@extends('layouts.admin')

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 2rem 1rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; font-weight: 700; color: #0f172a;">Kelola HP</h1>
        <div>
            <a href="{{ route('hp.create.android') }}" style="padding: 0.5rem 1rem; background: #10b981; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; margin-right: 0.5rem;">+ Tambah Android</a>
            <a href="{{ route('hp.create.iphone') }}" style="padding: 0.5rem 1rem; background: #3b82f6; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; margin-right: 0.5rem;">+ Tambah iPhone</a>
            <a href="{{ route('admin.dashboard') }}" style="padding: 0.5rem 1rem; background: #6b7280; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600;">Kembali</a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; border: 1px solid #6ee7b7;">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; border: 1px solid #fca5a5;">
            ✗ {{ session('error') }}
        </div>
    @endif

    <div style="background: var(--card); padding: 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); overflow-x: auto;">
        @if($hps->count() > 0)
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f3f4f6; border-bottom: 2px solid #e5e7eb;">
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #0f172a;">No.</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #0f172a;">Gambar</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #0f172a;">Brand</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #0f172a;">Model</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #0f172a;">Tipe</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #0f172a;">Harga/Hari</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #0f172a;">Deskripsi</th>
                        <th style="padding: 1rem; text-align: center; font-weight: 600; color: #0f172a;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hps as $index => $hp)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 1rem; color: #0f172a;">{{ $index + 1 }}</td>
                            <td style="padding: 1rem;">
                                @if($hp->image)
                                    <img src="{{ asset('storage/' . $hp->image) }}" alt="{{ $hp->brand }} {{ $hp->model }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 0.5rem;">
                                @else
                                    <div style="width: 60px; height: 60px; background: #f3f4f6; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 0.75rem;">
                                        No Image
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 1rem; color: #0f172a; font-weight: 500;">{{ $hp->brand }}</td>
                            <td style="padding: 1rem; color: #0f172a; font-weight: 500;">{{ $hp->model }}</td>
                            <td style="padding: 1rem;">
                                @if($hp->type === 'android')
                                    <span style="display: inline-block; padding: 0.25rem 0.75rem; background: #a0f0a0; color: #052e13; border-radius: 0.5rem; font-size: 0.8rem; font-weight: 600;">Android</span>
                                @else
                                    <span style="display: inline-block; padding: 0.25rem 0.75rem; background: #dbeafe; color: #042042; border-radius: 0.5rem; font-size: 0.8rem; font-weight: 600;">iPhone</span>
                                @endif
                            </td>
                            <td style="padding: 1rem; color: var(--accent); font-weight: 600;">Rp {{ number_format($hp->price_per_day ?? 0) }}</td>
                            <td style="padding: 1rem; color: var(--muted); max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $hp->description }}</td>
                            <td style="padding: 1rem; text-align: center;">
                                <a href="{{ route('hp.edit', $hp->id) }}" style="padding: 0.4rem 0.8rem; background: #f59e0b; color: white; text-decoration: none; border-radius: 0.5rem; font-size: 0.8rem; font-weight: 600; display: inline-block; margin-right: 0.5rem;">Edit</a>
                                <form method="POST" action="{{ route('hp.destroy', $hp->id) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="padding: 0.4rem 0.8rem; background: #dc2626; color: white; border: none; border-radius: 0.5rem; font-size: 0.8rem; font-weight: 600; cursor: pointer;" onclick="return confirm('Apakah Anda yakin ingin menghapus HP ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="text-align: center; padding: 3rem; color: var(--muted);">
                <p style="font-size: 1.1rem; margin: 0;">Belum ada HP yang ditambahkan.</p>
            </div>
        @endif
    </div>
</div>

<style>
    @media (max-width: 768px) {
        table {
            font-size: 0.85rem;
        }
        th, td {
            padding: 0.5rem !important;
        }
        h1 {
            font-size: 1.5rem !important;
        }
    }
</style>
@endsection
