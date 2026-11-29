@extends('layouts.app')

@section('title', 'Edit Tiket #' . $ticket->id . ' - Helpdesk TI Kampus')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1 style="margin: 0;">Edit Tiket #{{ $ticket->id }}</h1>
        <a href="{{ route('tickets.show', $ticket) }}" class="btn">&larr; Batal & Kembali</a>
    </div>

    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 1rem 0;">

    <p style="background: #f8fafc; padding: 0.65rem 0.9rem; border-radius: 6px; border-left: 4px solid #1b365d;">
        <strong>Pelapor Asli:</strong> {{ $ticket->user->name }} ({{ $ticket->user->email }})
    </p>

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

    <form method="POST" action="{{ route('tickets.update', $ticket) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="category_id">Kategori Gangguan</label>
            <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $ticket->category_id) == $category->id)>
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
                <option value="low" @selected(old('priority', $ticket->priority) === 'low')>Low (Rendah)</option>
                <option value="medium" @selected(old('priority', $ticket->priority) === 'medium')>Medium (Sedang)</option>
                <option value="high" @selected(old('priority', $ticket->priority) === 'high')>High (Tinggi)</option>
            </select>
            @error('priority')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Status Penanganan Tiket</label>
            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                <option value="open" @selected(old('status', $ticket->status) === 'open')>Open (Baru Dibuka)</option>
                <option value="in_progress" @selected(old('status', $ticket->status) === 'in_progress')>In Progress (Sedang Ditangani)</option>
                <option value="closed" @selected(old('status', $ticket->status) === 'closed')>Closed (Selesai / Ditutup)</option>
            </select>
            @error('status')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="title">Judul Tiket</label>
            <input
                type="text"
                name="title"
                id="title"
                value="{{ old('title', $ticket->title) }}"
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
                class="form-control @error('description') is-invalid @enderror"
            >{{ old('description', $ticket->description) }}</textarea>
            @error('description')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="attachment">Ganti Lampiran Foto Bukti (Opsional — JPG/PNG/WEBP, maks. 2 MB)</label>
            @if ($ticket->attachment_path)
                <div style="margin-bottom: 0.5rem;">
                    <img src="{{ asset('storage/' . $ticket->attachment_path) }}" alt="Lampiran saat ini" style="max-height: 140px; border-radius: 6px; border: 1px solid #cbd5e1;">
                </div>
            @endif
            <input
                type="file"
                name="attachment"
                id="attachment"
                accept="image/*"
                class="form-control @error('attachment') is-invalid @enderror"
            >
            @error('attachment')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: flex; gap: 0.75rem; margin-top: 1.25rem;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('tickets.show', $ticket) }}" class="btn">Batal</a>
        </div>
    </form>
</div>
@endsection
