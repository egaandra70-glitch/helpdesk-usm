<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['user', 'category'])
            ->withCount('comments')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('title', 'like', "%{$s}%")->orWhere('description', 'like', "%{$s}%"));
        }

        return TicketResource::collection($query->paginate(10));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'category'])->loadCount('comments');
        return new TicketResource($ticket);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title'       => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:10'],
            'priority'    => ['required', 'in:low,medium,high'],
        ]);

        $user = $request->user() ?? User::first();
        $validated['user_id'] = $user->id;
        $validated['status'] = 'open';

        $ticket = Ticket::create($validated);
        $ticket->load(['user', 'category']);

        return (new TicketResource($ticket))
            ->additional(['message' => 'Tiket berhasil dibuat melalui REST API.'])
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'title'       => ['sometimes', 'string', 'min:5', 'max:120'],
            'description' => ['sometimes', 'string', 'min:10'],
            'priority'    => ['sometimes', 'in:low,medium,high'],
            'status'      => ['sometimes', 'in:open,in_progress,closed'],
        ]);

        $ticket->update($validated);
        $ticket->load(['user', 'category']);

        return (new TicketResource($ticket))
            ->additional(['message' => 'Tiket #' . $ticket->id . ' berhasil diperbarui via API.']);
    }

    public function destroy(Ticket $ticket)
    {
        $id = $ticket->id;
        $ticket->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Tiket #' . $id . ' berhasil dihapus via API.',
        ]);
    }
}
