@extends('layouts.admin')

@section('content')
<div class="container" style="max-width: 800px; margin: 2rem auto; padding: 2rem; background: var(--card); border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h1 style="font-size: 1.5rem; font-weight: 700; color: #0f172a;">Ubah {{ $hp->brand }} {{ $hp->model }}</h1>
        <a href="{{ route('hp.manage') }}" style="color: var(--accent); text-decoration: none;">← Kembali</a>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fee2e2; color: #dc2626; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
            <ul style="margin: 0; padding-left: 1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('hp.update', $hp->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Merek dan Model -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
            <div>
                <label for="brand" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Merek</label>
                <input type="text" id="brand" name="brand" value="{{ $hp->brand }}" required
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
            </div>

            <div>
                <label for="model" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Model</label>
                <input type="text" id="model" name="model" value="{{ $hp->model }}" required
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
            </div>
        </div>

        <!-- Harga sewa per hari -->
        <div style="margin-bottom: 1rem;">
            <label for="price_per_day" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Harga sewa per hari (Rp)</label>
            <input type="number" id="price_per_day" name="price_per_day" value="{{ $hp->price_per_day }}"
                   style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
        </div>

        <!-- Gambar HP -->
        <div style="margin-bottom: 1rem;">
            <label for="image" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Gambar HP (opsional)</label>
            @if($hp->image)
                <div style="margin-bottom: 0.75rem; padding: 0.75rem; background: #f8fafc; border-radius: 0.5rem; border: 1px solid #e2e8f0;">
                    <p style="font-size: 0.875rem; color: var(--muted); margin-bottom: 0.5rem;">Gambar saat ini:</p>
                    <img src="{{ asset('storage/' . $hp->image) }}" alt="{{ $hp->brand }} {{ $hp->model }}" style="max-width: 100%; height: auto; border-radius: 0.5rem; max-height: 200px;">
                </div>
            @endif
            <input type="file" id="image" name="image" accept="image/*"
                   style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
            <p style="margin-top: 0.5rem; font-size: 0.875rem; color: var(--muted);">Biarkan kosong jika tidak ingin mengubah gambar</p>
        </div>

        <!-- Deskripsi -->
        <div style="margin-bottom: 1.5rem;">
            <label for="description" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Deskripsi (opsional)</label>
            <textarea id="description" name="description" rows="4"
                      style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem; resize: vertical;">{{ $hp->description }}</textarea>
        </div>

        <!-- Tombol -->
        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
            <a href="{{ route('admin.dashboard') }}" style="padding: 0.75rem 1.5rem; background: #6b7280; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; text-align: center;">Batal</a>
            <button type="submit" style="padding: 0.75rem 1.5rem; background: var(--accent); color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer;">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection