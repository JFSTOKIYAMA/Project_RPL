@extends('layout')

@section('content')
<style>
  .hp-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
    margin: 2.5rem 0;
  }

  /* Card */
  .hp-card {
    background: #f0fdf4;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    position: relative;
    border-top: 4px solid #10b981;
  }

  .hp-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 25px -5px rgba(16, 185, 129, 0.3);
  }

  /* Image */
  .hp-card-image {
    width: 100%;
    height: 220px;
    object-fit: cover;
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    transition: transform 0.4s ease;
  }

  .hp-card:hover .hp-card-image {
    transform: scale(1.06);
  }

  /* Body */
  .hp-card-body {
    padding: 1.5rem;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
  }

  /* Title */
  .hp-card-title {
    font-size: 1.2rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 0.5rem;
  }

  /* Description */
  .hp-card-description {
    font-size: 0.9rem;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 1rem;
  }

  /* Price */
  .hp-card-price {
    font-weight: 800;
    font-size: 1.15rem;
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    color: #065f46;
    padding: 0.75rem;
    border-radius: 0.5rem;
    margin-top: auto;
    margin-bottom: 1rem;
    text-align: center;
  }

  /* Button */
  .hp-card-button {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    padding: 0.8rem 1rem;
    border: none;
    border-radius: 0.6rem;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: all 0.25s ease;
    box-shadow: 0 4px 12px -2px rgba(16, 185, 129, 0.3);
  }

  .hp-card-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 20px -2px rgba(16, 185, 129, 0.4);
  }

  .hp-card-button:active {
    transform: scale(0.98);
  }
</style>

<section class="container" style="padding:2rem 1rem; max-width: 1200px; margin: 0 auto;">
  <div style="margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
    <h1 style="font-size: 2.25rem; font-weight: 800; background: linear-gradient(135deg, #10b981 0%, #059669 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin: 0 0 0.5rem 0;">🤖 Daftar HP Android Tersedia</h1>
    <p style="color: #64748b; margin: 0; font-size: 1.05rem; font-weight: 500;">Pilih HP Android yang ingin Anda pinjam dari koleksi lengkap kami</p>
  </div>

  @if($hps->count() > 0)
    <div class="hp-grid">
      @foreach($hps as $hp)
        <div class="hp-card">
          @if($hp->image)
            <img src="{{ asset('storage/' . $hp->image) }}" alt="{{ $hp->brand }} {{ $hp->model }}" class="hp-card-image">
          @else
            <div class="hp-card-image" style="display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 2rem;">
              📱
            </div>
          @endif
          <div class="hp-card-body">
            <h5 class="hp-card-title">{{ $hp->brand }} {{ $hp->model }}</h5>
            <p class="hp-card-description">{{ $hp->description }}</p>
            <p class="hp-card-price">Harga per hari: Rp {{ number_format($hp->price_per_day, 0, ',', '.') }}</p>
            <a href="{{ route('rentals.create', $hp->id) }}" class="hp-card-button">Pinjam Sekarang</a>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <div style="text-align: center; padding: 3rem 2rem; background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-radius: 0.75rem; color: #065f46; border-left: 4px solid #10b981; box-shadow: 0 4px 12px -2px rgba(16, 185, 129, 0.2);">
      <p style="font-size: 1.2rem; margin: 0; font-weight: 700;">😔 Tidak ada HP Android tersedia saat ini</p>
      <p style="margin-top: 0.5rem; color: #22c55e;">Silakan cek kembali nanti atau lihat koleksi iPhone kami</p>
    </div>
  @endif

  <div style="margin-top: 2.5rem; text-align: center; padding-top: 2rem; border-top: 2px solid #e2e8f0;">
    <a href="{{ route('index') }}" style="padding: 0.8rem 1.8rem; background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 700; display: inline-block; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);">← Kembali ke Menu</a>
  </div>
</section>
@endsection