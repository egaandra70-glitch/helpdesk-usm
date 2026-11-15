<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Profil Pelapor - Helpdesk TI Kampus</title>
</head>
<body>
    <h1>Profil Pelapor</h1>
    <p><strong>Nama Pelapor:</strong> {{ $pelapor['nama'] }}</p>
    <p><strong>Program Studi:</strong> {{ $pelapor['prodi'] }}</p>
    <h2>Daftar Masalah TI yang Sering Dilaporkan</h2>
    <ul>
        @foreach ($pelapor['masalah_ti'] as $masalah)
            <li>{{ $masalah }}</li>
        @endforeach
    </ul>
    <p><a href="{{ route('tickets.index') }}">Kembali ke Daftar Tiket</a></p>
</body>
</html>
