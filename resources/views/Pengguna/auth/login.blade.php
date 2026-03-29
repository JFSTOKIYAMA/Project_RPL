@extends('layouts.auth')

@section('content')
<div class="container" style="max-width: 400px; margin: 2rem auto; padding: 2rem; background: var(--card); border-radius: 0.75rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
    <h2 style="text-align: center; margin-bottom: 1.5rem; color: #0f172a;">Login Pengguna</h2>

    @if ($errors->any())
        <div style="background: #fee2e2; color: #dc2626; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem;">
            <ul style="margin: 0; padding-left: 1rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pengguna.login') }}">
        @csrf

        <div style="margin-bottom: 1rem;">
            <label for="email" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                   style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="password" style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Password</label>
            <input type="password" id="password" name="password" required
                   style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem;">
        </div>

        <button type="submit" style="width: 100%; padding: 0.75rem; background: var(--accent); color: white; border: none; border-radius: 0.5rem; font-size: 1rem; font-weight: 600; cursor: pointer;">
            Login
        </button>
    </form>

    <p style="text-align: center; margin-top: 1rem; color: var(--muted);">
        Belum punya akun? <a href="{{ route('pengguna.register') }}" style="color: var(--accent); text-decoration: none;">Registrasi</a>
    </p>
</div>
@endsection