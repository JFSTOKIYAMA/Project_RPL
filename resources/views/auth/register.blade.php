@extends('layout')

@section('content')
<div class="container" style="max-width: 400px; margin: 2rem auto; padding: 2rem; background: var(--card); border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
    <h2 style="text-align: center; margin-bottom: 1.5rem; color: #0f172a;">Registrasi Admin</h2>

    @if ($errors->any())
        <div style="background: #fee2e2; color: #dc2626; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            <ul style="margin: 0; padding-left: 1rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div style="margin-bottom: 1rem;">
            <label for="name" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                   style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
        </div>

        <div style="margin-bottom: 1rem;">
            <label for="email" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                   style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
        </div>

        <div style="margin-bottom: 1rem;">
            <label for="password" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Password</label>
            <input type="password" id="password" name="password" required
                   style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="password_confirmation" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                   style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
        </div>

        <button type="submit" style="width: 100%; padding: 0.75rem; background: var(--accent); color: white; border: none; border-radius: 0.5rem; font-size: 1rem; font-weight: 600; cursor: pointer;">
            Registrasi
        </button>
    </form>

    <p style="text-align: center; margin-top: 1rem; color: var(--muted);">
        Sudah punya akun? <a href="{{ route('login') }}" style="color: var(--accent); text-decoration: none;">Login</a>
    </p>
</div>
@endsection