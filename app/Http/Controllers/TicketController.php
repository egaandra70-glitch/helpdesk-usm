<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $query = Ticket::with(['user', 'category'])
            ->latest();

        // Filter berdasarkan kategori (jika dipilih)
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter berdasarkan status (jika dipilih)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian berdasarkan judul atau deskripsi
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Pagination 8 tiket per halaman + mempertahankan query string filter
        $tickets = $query->paginate(8)->withQueryString();

        return view('tickets.index', compact('tickets', 'categories'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'category']);

        return view('tickets.show', compact('ticket'));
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
