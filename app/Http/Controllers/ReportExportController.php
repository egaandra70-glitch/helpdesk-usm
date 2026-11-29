<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends Controller
{
    public function exportCsv(): StreamedResponse
    {
        $filename = 'laporan-tiket-helpdesk-usm-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Judul Tiket', 'Kategori', 'Pelapor', 'Email Pelapor', 'Prioritas', 'Status', 'Waktu Dibuat']);

            Ticket::with(['user', 'category'])
                ->latest()
                ->chunk(100, function ($tickets) use ($handle) {
                    foreach ($tickets as $t) {
                        fputcsv($handle, [
                            $t->id,
                            $t->title,
                            $t->category?->name ?? '-',
                            $t->user?->name ?? '-',
                            $t->user?->email ?? '-',
                            strtoupper($t->priority),
                            strtoupper($t->status),
                            $t->created_at?->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
