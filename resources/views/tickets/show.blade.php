@extends('layouts.app')

@section('title', 'Detail Tiket #' . $ticket->id . ' - Helpdesk TI Kampus')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
        <h1 style="margin: 0;">Detail Tiket #{{ $ticket->id }}</h1>
        <div class="action-group">
            @can('update', $ticket)
                <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-warning">Edit Tiket</a>
            @endcan
            @can('delete', $ticket)
                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" style="margin: 0;"
                      onsubmit="return confirm('Yakin ingin menghapus tiket #{{ $ticket->id }} ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus Tiket</button>
                </form>
            @endcan
            <a href="{{ route('tickets.index') }}" class="btn">&larr; Kembali ke Daftar</a>
        </div>
    </div>

    <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 1rem 0;">

    <h2 style="margin-top: 0; color: #1b365d;">{{ $ticket->title }}</h2>

    <p>
        <strong>Kategori:</strong> {{ $ticket->category->name }} &nbsp;|&nbsp;
        <strong>Prioritas:</strong> <span class="badge badge-{{ $ticket->priority }}">{{ $ticket->priority }}</span> &nbsp;|&nbsp;
        <strong>Status:</strong> <span class="badge badge-{{ $ticket->status }}">{{ str_replace('_', ' ', $ticket->status) }}</span>
    </p>

    <p>
        <strong>Pelapor:</strong> {{ $ticket->user->name }} ({{ $ticket->user->email }})<br>
        <strong>Waktu Dibuat:</strong> {{ $ticket->created_at->format('d M Y, H:i') }} WIB<br>
        <strong>Terakhir Diperbarui:</strong> {{ $ticket->updated_at->format('d M Y, H:i') }} WIB
    </p>

    <div style="background: #f8fafc; border-left: 4px solid #1b365d; padding: 1rem; border-radius: 4px; margin-top: 1rem;">
        <strong>Deskripsi Masalah:</strong>
        <p style="margin-bottom: 0;">{{ $ticket->description }}</p>
    </div>
</div>
@endsection
