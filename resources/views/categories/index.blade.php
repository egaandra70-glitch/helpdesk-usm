@extends('layouts.app')

@section('title', 'Manajemen Kategori - Helpdesk TI Kampus')

@section('content')
<div class="card">
    <h1 style="margin-top: 0; color: #1b365d;">Manajemen Kategori Layanan TI</h1>

    <form method="POST" action="{{ route('categories.store') }}" style="display: flex; gap: 0.65rem; flex-wrap: wrap; margin-bottom: 1.25rem;">
        @csrf
        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="Nama kategori baru (misal: Server & Cloud)"
            class="form-control"
            style="max-width: 300px;"
        >
        <input
            type="text"
            name="description"
            value="{{ old('description') }}"
            placeholder="Deskripsi singkat (opsional)"
            class="form-control"
            style="max-width: 340px;"
        >
        <button type="submit" class="btn btn-primary">+ Tambah Kategori</button>
    </form>
    @error('name')
        <div class="error-text" style="margin-bottom: 1rem;">{{ $message }}</div>
    @enderror

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Total Tiket</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $cat)
                <tr>
                    <td>#{{ $cat->id }}</td>
                    <td><strong>{{ $cat->name }}</strong></td>
                    <td>{{ $cat->description ?? '-' }}</td>
                    <td>{{ $cat->tickets_count }} tiket</td>
                    <td>
                        <form method="POST" action="{{ route('categories.destroy', $cat) }}" style="margin: 0;"
                              onsubmit="return confirm('Hapus kategori {{ addslashes($cat->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
