@extends('layouts.app')

@section('title', 'Daftar Tiket - Helpdesk TI Kampus')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1rem;">
        <h1 style="margin: 0;">Daftar Tiket Laporan Gangguan</h1>
        @auth
            <a href="{{ route('tickets.create') }}" class="btn btn-primary">+ Buat Tiket Baru</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">Login untuk Buat Tiket</a>
        @endauth
    </div>

    <form method="GET" action="{{ route('tickets.index') }}" class="filter-bar">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari judul / deskripsi..."
        >

        <select name="category_id">
            <option value="">-- Semua Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="status">
            <option value="">-- Semua Status --</option>
            <option value="open" @selected(request('status') === 'open')>Open</option>
            <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
            <option value="closed" @selected(request('status') === 'closed')>Closed</option>
        </select>

        <button type="submit" class="btn btn-primary">Filter</button>

        @if (request()->hasAny(['search', 'category_id', 'status']))
            <a href="{{ route('tickets.index') }}" class="btn">Reset</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul Tiket</th>
                <th>Kategori</th>
                <th>Pelapor</th>
                <th>Prioritas</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tickets as $ticket)
                <tr>
                    <td>#{{ $ticket->id }}</td>
                    <td>
                        <strong>{{ $ticket->title }}</strong>
                        @if ($ticket->attachment_path)
                            <span style="font-size: 0.75rem; background: #e0f2fe; color: #0369a1; padding: 0.1rem 0.45rem; border-radius: 4px; margin-left: 0.3rem;">Foto</span>
                        @endif
                        @if ($ticket->comments_count > 0)
                            <span style="font-size: 0.75rem; background: #f1f5f9; color: #475569; padding: 0.1rem 0.45rem; border-radius: 4px; margin-left: 0.25rem;">{{ $ticket->comments_count }} komentar</span>
                        @endif
                    </td>
                    <td>{{ $ticket->category->name }}</td>
                    <td>{{ $ticket->user->name }}</td>
                    <td>
                        <span class="badge badge-{{ $ticket->priority }}">
                            {{ $ticket->priority }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $ticket->status }}">
                            {{ str_replace('_', ' ', $ticket->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="action-group">
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn">Detail</a>
                            @can('update', $ticket)
                                <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-warning">Edit</a>
                            @endcan
                            @can('delete', $ticket)
                                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" style="margin: 0;"
                                      onsubmit="return confirm('Yakin ingin menghapus tiket #{{ $ticket->id }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #64748b; padding: 1.5rem;">
                        Tidak ada tiket yang sesuai dengan kriteria pencarian.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination-wrap">
        <div style="font-size: 0.9rem; color: #475569;">
            Menampilkan {{ $tickets->firstItem() ?? 0 }} - {{ $tickets->lastItem() ?? 0 }} dari {{ $tickets->total() }} tiket
        </div>
        <div>
            {{ $tickets->links() }}
        </div>
    </div>
</div>
@endsection
