@extends('layouts.app')

@section('title', 'Login - Helpdesk TI Kampus')

@section('content')
<div class="card" style="max-width: 460px; margin: 1.5rem auto;">
    <h1 style="margin-top: 0; color: #1b365d;">Login Helpdesk TI Kampus</h1>
    <p style="color: #475569; font-size: 0.92rem;">Masuk menggunakan akun mahasiswa atau staf FTIK USM untuk membuat dan mengelola tiket laporan.</p>

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                placeholder="contoh: alya@student.usm.ac.id"
                class="form-control @error('email') is-invalid @enderror"
                autofocus
            >
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input
                type="password"
                name="password"
                id="password"
                placeholder="Masukkan kata sandi"
                class="form-control @error('password') is-invalid @enderror"
            >
            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 0.45rem;">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember" style="margin: 0; font-weight: 400;">Ingat sesi masuk saya</label>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.6rem;">Masuk</button>
    </form>

    <p style="margin-top: 1.1rem; margin-bottom: 0; font-size: 0.9rem; text-align: center;">
        Belum punya akun? <a href="{{ route('register') }}" style="color: #1b365d; font-weight: 600;">Daftar di sini</a>
    </p>
</div>
@endsection
