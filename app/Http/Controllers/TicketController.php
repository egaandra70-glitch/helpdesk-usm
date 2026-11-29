<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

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

        return view('tickets.create', compact('categories'));
    }

    public function store(StoreTicketRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = Auth::id();
        $validated['status'] = 'open';

        $ticket = Ticket::create($validated);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Tiket #' . $ticket->id . ' berhasil dibuat atas nama ' . Auth::user()->name . '!');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'category']);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        Gate::authorize('update', $ticket);

        $categories = Category::orderBy('name')->get();

        return view('tickets.edit', compact('ticket', 'categories'));
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket)
    {
        Gate::authorize('update', $ticket);

        $ticket->update($request->validated());

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Tiket #' . $ticket->id . ' berhasil diperbarui!');
    }

    public function destroy(Ticket $ticket)
    {
        Gate::authorize('delete', $ticket);

        $ticketId = $ticket->id;
        $ticketTitle = $ticket->title;
        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Tiket #' . $ticketId . ' ("' . $ticketTitle . '") berhasil dihapus dari sistem.');
    }

    public function profil()
    {
        $user = Auth::user();
        $pelapor = [
            'nama' => $user ? $user->name : 'Alya Rahmadhani (Tamu)',
            'prodi' => 'S1 Teknik Informatika — FTIK USM',
            'masalah_ti' => [
                'Koneksi Wi-Fi laboratorium terputus atau lambat',
                'Proyektor ruang kelas redup atau tidak terdeteksi',
                'Kendala akses akun portal akademik mahasiswa',
            ],
        ];

        return view('tickets.profil', compact('pelapor'));
    }
}
