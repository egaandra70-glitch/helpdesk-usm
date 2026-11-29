<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketCommentController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'body.required' => 'Isi komentar tindak lanjut wajib diisi.',
            'body.min'      => 'Komentar minimal 3 karakter.',
            'body.max'      => 'Komentar maksimal 1000 karakter.',
        ]);

        $ticket->comments()->create([
            'user_id' => Auth::id(),
            'body'    => $validated['body'],
        ]);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Komentar tindak lanjut berhasil ditambahkan.');
    }

    public function destroy(Ticket $ticket, TicketComment $comment)
    {
        if ($comment->ticket_id !== $ticket->id) {
            abort(404);
        }

        if (Auth::id() !== $comment->user_id && !str_contains(strtolower(Auth::user()->email), 'admin')) {
            abort(403);
        }

        $comment->delete();

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Komentar berhasil dihapus.');
    }
}
