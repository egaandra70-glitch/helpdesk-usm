@extends('layouts.app')

@section('title', 'Buat Tiket Baru - Helpdesk TI Kampus')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1 style="margin: 0;">Buat Tiket Laporan Gangguan Baru</h1>
        <a href="{{ route('tickets.index') }}" class="btn">&larr; Kembali</a>
    </div>

    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 1rem 0;">

    @if ($errors->any())
        <div class="alert-danger">
            <strong>Periksa kembali isian formulir Anda:</strong>
            <ul style="margin: 0.4rem 0 0 1.2rem; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tickets.store') }}">
        @csrf

        <div class="form-group">
            <label for="user_id">Pelapor</label>
            <select name="user_id" id="user_id" class="form-control @error('user_id') is-invalid @enderror">
                <option value="">-- Pilih Pelapor --</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="category_id">Kategori Gangguan</label>
            <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="priority">Tingkat Prioritas</label>
            <select name="priority" id="priority" class="form-control @error('priority') is-invalid @enderror">
                <option value="low" @selected(old('priority', 'medium') === 'low')>Low (Rendah)</option>
                <option value="medium" @selected(old('priority', 'medium') === 'medium')>Medium (Sedang)</option>
                <option value="high" @selected(old('priority', 'medium') === 'high')>High (Tinggi)</option>
            </select>
            @error('priority')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="title">Judul Tiket</label>
            <input
                type="text"
                name="title"
                id="title"
                value="{{ old('title') }}"
                placeholder="Contoh: Wi-Fi Gedung M Lantai 3 tidak dapat terhubung"
                class="form-control @error('title') is-invalid @enderror"
            >
            @error('title')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Deskripsi Detail Masalah</label>
            <textarea
                name="description"
                id="description"
                rows="4"
                placeholder="Jelaskan lokasi ruangan, kronologi gangguan, dan pesan error jika ada..."
                class="form-control @error('description') is-invalid @enderror"
            >{{ old('description') }}</textarea>
            @error('description')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: flex; gap: 0.75rem; margin-top: 1.25rem;">
            <button type="submit" class="btn btn-primary">Simpan Tiket</button>
            <a href="{{ route('tickets.index') }}" class="btn">Batal</a>
        </div>
    </form>
</div>
@endsection
