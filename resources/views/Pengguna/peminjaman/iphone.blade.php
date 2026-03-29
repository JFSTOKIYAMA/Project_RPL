@extends('layout')

@section('content')
<section class="container" style="padding:3rem 1rem;">
  <div class="card" role="main" aria-labelledby="iphoneTitle">
    <h1 id="iphoneTitle" class="title">Peminjaman iPhone</h1>
    <p class="subtitle">Kami menyediakan iPhone dengan kondisi terbaik — cocok untuk kebutuhan presentasi, testing atau liburan.</p>

    <ul style="text-align:left; margin:1rem auto; max-width:560px; color:#334155;">
      <li><strong>iPhone 13 / 14 / 15</strong> — model terbaru tersedia</li>
      <li><strong>iPhone SE</strong> — solusi hemat</li>
      <li>Layanan ekstra: asuransi tambahan & perlindungan layar</li>
    </ul>

    <div style="margin-top:1rem; display:flex; gap:0.75rem; justify-content:center;">
      <a href="{{ route('index') }}" class="action-continue">Kembali</a>
      <a href="{{ route('hp.index.iphone') }}" class="btn btn-iphone" style="display:inline-flex; align-items:center;">Lihat Paket</a>
    </div>
  </div>
</section>
@endsection
