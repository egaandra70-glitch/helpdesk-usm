<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tickets' => Ticket::count(),
            'open_tickets'  => Ticket::where('status', 'open')->count(),
            'in_progress'   => Ticket::where('status', 'in_progress')->count(),
            'closed'        => Ticket::where('status', 'closed')->count(),
            'high_priority' => Ticket::where('priority', 'high')->count(),
            'total_users'   => User::count(),
        ];

        $byCategory = Category::withCount('tickets')
            ->orderByDesc('tickets_count')
            ->get();

        $byPriority = Ticket::select('priority', DB::raw('count(*) as total'))
            ->groupBy('priority')
            ->pluck('total', 'priority');

        $recentTickets = Ticket::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'byCategory', 'byPriority', 'recentTickets'));
    }
}
