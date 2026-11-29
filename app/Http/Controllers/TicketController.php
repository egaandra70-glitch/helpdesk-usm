<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $query = Ticket::with(['user', 'category'])
            ->latest();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tickets = $query->paginate(8)->withQueryString();

        return view('tickets.index', compact('tickets', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('tickets.create', compact('categories', 'users'));
    }

    public function store(StoreTicketRequest $request)
    {
        $validated = $request->validated();
        $validated['status'] = 'open';

        $ticket = Ticket::create($validated);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Tiket #' . $ticket->id . ' berhasil dibuat dan tersimpan ke sistem!');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'category']);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $categories = Category::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('tickets.edit', compact('ticket', 'categories', 'users'));
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket)
    {
        $ticket->update($request->validated());

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Tiket #' . $ticket->id . ' berhasil diperbarui!');
    }

    public function destroy(Ticket $ticket)
    {
        $ticketId = $ticket->id;
        $ticketTitle = $ticket->title;
        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('success', "Tiket #{$ticketId} ("{$ticketTitle}") berhasil dihapus dari sistem.");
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
