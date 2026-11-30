@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="card login-card">
    <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="brand">RBP Kasir</div>
            <p class="text-muted mb-0">Masuk ke sistem POS & inventaris</p>
        </div>

        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password"
                       class="form-control @error('password') is-invalid @enderror" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-teal w-100 py-2">Masuk</button>
        </form>

        <div class="mt-4 small text-muted">
            <div>Admin: admin@toko.com / password</div>
            <div>Owner: owner@toko.com / password</div>
        </div>
    </div>
</div>
@endsection
