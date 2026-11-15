<?php

namespace App\Http\Controllers;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = [
            ['id' => 1, 'title' => 'Wi-Fi lab tidak tersambung'],
            ['id' => 2, 'title' => 'Proyektor ruang belajar redup'],
        ];

        return view('tickets.index', compact('tickets'));
    }

    public function profil()
    {
        $pelapor = [
            'nama' => 'Alya Rahmadhani',
            'prodi' => 'S1 Teknik Informatika',
            'masalah_ti' => [
                'Koneksi Wi-Fi laboratorium terputus atau lambat',
                'Proyektor ruang kelas redup atau tidak terdeteksi',
                'Kendala akses akun portal akademik mahasiswa',
            ],
        ];

        return view('tickets.profil', compact('pelapor'));
    }
}
