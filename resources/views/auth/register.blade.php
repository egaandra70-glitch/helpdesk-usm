@extends('layouts.app')

@section('title', 'Register Akun - Helpdesk TI Kampus')

@section('content')
<div class="card" style="max-width: 480px; margin: 1.5rem auto;">
    <h1 style="margin-top: 0; color: #1b365d;">Registrasi Akun Pelapor</h1>
    <p style="color: #475569; font-size: 0.92rem;">Buat akun baru untuk mulai melaporkan gangguan layanan TI kampus.</p>

    <form method="POST" action="{{ route('register.post') }}">
        @csrf

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name') }}"
                placeholder="Contoh: Ega Andra Irawan"
                class="form-control @error('name') is-invalid @enderror"
                autofocus
            >
            @error('name')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                placeholder="contoh: ega@student.usm.ac.id"
                class="form-control @error('email') is-invalid @enderror"
            >
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Kata Sandi (min. 6 karakter)</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control @error('password') is-invalid @enderror"
            >
            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Kata Sandi</label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                class="form-control"
            >
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.6rem;">Daftar Sekarang</button>
    </form>

    <p style="margin-top: 1.1rem; margin-bottom: 0; font-size: 0.9rem; text-align: center;">
        Sudah memiliki akun? <a href="{{ route('login') }}" style="color: #1b365d; font-weight: 600;">Login di sini</a>
    </p>
</div>
@endsection
