@extends('layouts.app')

@section('title', 'Profil Pelapor - Helpdesk TI Kampus')

@section('content')
<div class="card">
    <h1 style="margin-top: 0;">Profil Pelapor</h1>
    <p><strong>Nama Pelapor:</strong> {{ $pelapor['nama'] }}</p>
    <p><strong>Program Studi:</strong> {{ $pelapor['prodi'] }}</p>

    <h2>Daftar Masalah TI yang Sering Dilaporkan</h2>
    <ul>
        @foreach ($pelapor['masalah_ti'] as $masalah)
            <li>{{ $masalah }}</li>
        @endforeach
    </ul>

    <p style="margin-top: 1.5rem;">
        <a href="{{ route('tickets.index') }}" class="btn btn-primary">&larr; Kembali ke Daftar Tiket</a>
    </p>
</div>
@endsection
