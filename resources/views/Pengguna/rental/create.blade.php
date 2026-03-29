@extends('layout')

@section('content')
<div class="container" style="max-width: 700px; margin: 2rem auto; padding: 2rem; background: var(--card); border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <h1 style="font-size: 1.5rem; font-weight: 700; color: #0f172a; margin: 0; margin-bottom: 0.5rem;">Ajukan Peminjaman HP</h1>
            <p style="color: var(--muted); margin: 0;">Isi detail peminjaman untuk {{ $hp->brand }} {{ $hp->model }}</p>
        </div>
    </div>

    <form action="{{ route('rentals.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="hp_id" value="{{ $hp->id }}">

        <!-- Tanggal Mulai dan Tanggal Selesai -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
            <div>
                <label for="start_date" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Tanggal Mulai</label>
                <input type="date" id="start_date" name="start_date" required min="{{ date('Y-m-d') }}"
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
            </div>

            <div>
                <label for="end_date" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Tanggal Selesai</label>
                <input type="date" id="end_date" name="end_date" required
                       style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
            </div>
        </div>

        <!-- Harga Info -->
        <div style="margin-bottom: 1.5rem; padding: 1rem; background: #f0f9ff; border-left: 4px solid var(--accent); border-radius: 0.5rem;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <p style="color: var(--muted); font-size: 0.875rem; margin: 0; margin-bottom: 0.25rem;">Harga per Hari</p>
                    <p style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0;">Rp {{ number_format($hp->price_per_day, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p style="color: var(--muted); font-size: 0.875rem; margin: 0; margin-bottom: 0.25rem;">Total Harga</p>
                    <p id="total-price" style="font-size: 1.25rem; font-weight: 700; color: var(--accent); margin: 0;">Rp 0</p>
                </div>
            </div>
        </div>

        <!-- Bukti Transfer -->
        <div style="margin-bottom: 1.5rem;">
            <label for="bukti_transfer" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Bukti Transfer (Opsional)</label>
            <input type="file" id="bukti_transfer" name="bukti_transfer" accept="image/*"
                   style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
            <p style="color: var(--muted); font-size: 0.875rem; margin-top: 0.5rem; margin-bottom: 0;">Format: JPEG, PNG, JPG, GIF. Ukuran maksimal: 2MB</p>
        </div>

        <!-- Tombol -->
        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="flex: 1; padding: 0.75rem 1.5rem; background: var(--accent); color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; font-size: 1rem;">Ajukan Peminjaman</button>
            <a href="{{ route('hp.index.' . $hp->type) }}" style="flex: 1; padding: 0.75rem 1.5rem; background: #6b7280; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 600; text-align: center; font-size: 1rem;">Kembali</a>
        </div>
    </form>
</div>

<script>
  document.getElementById('start_date').addEventListener('change', calculatePrice);
  document.getElementById('end_date').addEventListener('change', calculatePrice);

  function calculatePrice() {
    const startDate = new Date(document.getElementById('start_date').value);
    const endDate = new Date(document.getElementById('end_date').value);
    const pricePerDay = {{ $hp->price_per_day }};
    if (startDate && endDate && endDate >= startDate) {
      const days = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)) + 1;
      const total = days * pricePerDay;
      document.getElementById('total-price').textContent = 'Rp ' + total.toLocaleString('id-ID');
    } else {
      document.getElementById('total-price').textContent = 'Rp 0';
    }
  }
</script>
@endsection