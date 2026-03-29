@extends('layout')

@section('content')
<section class="container" style="padding:3rem 1rem;">
  <div class="card" role="main" aria-labelledby="androidTitle">
    <h1 id="androidTitle" class="title">Peminjaman Android</h1>
    <p class="subtitle">Pilih model Android yang ingin Anda pinjam. Kami menawarkan berbagai merek dan paket singkat untuk kebutuhan Anda.</p>

    <ul style="text-align:left; margin:1rem auto; max-width:560px; color:#334155;">
      <li><strong>Samsung Galaxy</strong> — berbagai seri (S, A)</li>
      <li><strong>Xiaomi / Redmi</strong> — pilihan nilai terbaik</li>
      <li><strong>Oppo / Realme</strong> — pilihan stylish dan terjangkau</li>
    </ul>

    <div style="margin-top:1rem; display:flex; gap:0.75rem; justify-content:center;">
      <a href="{{ route('index') }}" class="action-continue">Kembali</a>
      <a href="{{ route('hp.index.android') }}" class="btn btn-android" style="display:inline-flex; align-items:center;">Lihat Paket</a>
    </div>
  </div>
</section>
@endsection
