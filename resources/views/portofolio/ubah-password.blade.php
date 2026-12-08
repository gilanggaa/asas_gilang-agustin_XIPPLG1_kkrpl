@extends('layouts.app')
@section('title', 'Ubah Password')
@section('content')
<section class="page-pass">
    <div class="pass-card">
        <h4 class="mb-1">Ubah Password</h4>
        <p class="text-muted mb-4">{{ auth()->user()->name }} &middot; {{ auth()->user()->email }}</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('ubah_password.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="current_password" class="form-label">Password lama</label>
                <input type="password" name="current_password" id="current_password"
                       class="form-control @error('current_password') is-invalid @enderror" required>
                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password baru</label>
                <input type="password" name="password" id="password"
                       class="form-control @error('password') is-invalid @enderror" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Konfirmasi password baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn-figma">Simpan</button>
            <a href="{{ route('dashboard') }}" class="d-block text-center mt-3 text-dark">Kembali ke Dashboard</a>
        </form>
    </div>
</section>
@endsection
