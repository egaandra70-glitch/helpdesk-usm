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

    @if ($ticket->attachment_path)
        <div style="margin-top: 1.25rem;">
            <strong>Lampiran Foto Bukti Gangguan:</strong>
            <div style="margin-top: 0.5rem;">
                <a href="{{ asset('storage/' . $ticket->attachment_path) }}" target="_blank">
                    <img src="{{ asset('storage/' . $ticket->attachment_path) }}" alt="Lampiran Tiket #{{ $ticket->id }}" style="max-width: 100%; max-height: 360px; border-radius: 8px; border: 1px solid #cbd5e1;">
                </a>
            </div>
        </div>
    @endif
</div>

<div class="card">
    <h2 style="margin-top: 0; color: #1b365d;">Diskusi & Tindak Lanjut Tiket ({{ $ticket->comments->count() }})</h2>

    @auth
        <form method="POST" action="{{ route('tickets.comments.store', $ticket) }}" style="margin-bottom: 1.5rem;">
            @csrf
            <div class="form-group" style="margin-bottom: 0.6rem;">
                <label for="body">Tambahkan Komentar / Pembaruan Penanganan</label>
                <textarea
                    name="body"
                    id="body"
                    rows="3"
                    placeholder="Tulis keterangan tambahan atau catatan tindak lanjut teknisi..."
                    class="form-control @error('body') is-invalid @enderror"
                >{{ old('body') }}</textarea>
                @error('body')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Kirim Komentar</button>
        </form>
    @else
        <p style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 6px; color: #475569;">
            Silakan <a href="{{ route('login') }}" style="color: #1b365d; font-weight: 600;">Login</a> untuk menambahkan komentar tindak lanjut pada tiket ini.
        </p>
    @endauth

    @forelse ($ticket->comments as $comment)
        <div style="border-top: 1px solid #e2e8f0; padding: 0.9rem 0; display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
            <div>
                <div style="font-weight: 600; color: #1e293b;">
                    {{ $comment->user->name }}
                    <span style="font-weight: 400; font-size: 0.82rem; color: #64748b; margin-left: 0.4rem;">
                        {{ $comment->created_at->diffForHumans() }} ({{ $comment->created_at->format('d M Y, H:i') }})
                    </span>
                </div>
                <p style="margin: 0.35rem 0 0 0; color: #334155;">{{ $comment->body }}</p>
            </div>
            @auth
                @if (Auth::id() === $comment->user_id || str_contains(strtolower(Auth::user()->email), 'admin'))
                    <form method="POST" action="{{ route('tickets.comments.destroy', [$ticket, $comment]) }}" style="margin: 0;"
                          onsubmit="return confirm('Hapus komentar ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.55rem; font-size: 0.78rem;">Hapus</button>
                    </form>
                @endif
            @endauth
        </div>
    @empty
        <p style="color: #64748b; margin-bottom: 0;">Belum ada komentar tindak lanjut pada tiket ini.</p>
    @endforelse
</div>
@endsection
