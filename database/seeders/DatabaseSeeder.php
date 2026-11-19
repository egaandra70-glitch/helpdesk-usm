<?php

namespace Database\Seeders;

use App\Models\{User, Category, Ticket};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $alya = User::updateOrCreate(
            ['email' => 'alya@example.test'],
            ['name' => 'Alya Demo', 'password' => Hash::make('Latihan-123!')]
        );

        $bima = User::updateOrCreate(
            ['email' => 'bima@example.test'],
            ['name' => 'Bima Demo', 'password' => Hash::make('Latihan-123!')]
        );

        // 3 Kategori Baseline
        foreach (['Jaringan', 'Perangkat', 'Akun'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        $categories = Category::orderBy('id')->get();

        // 12 Tiket Baseline (6 milik Alya, 6 milik Bima)
        for ($i = 1; $i <= 12; $i++) {
            $owner = $i <= 6 ? $alya : $bima;
            Ticket::updateOrCreate(
                [
                    'title' => 'Gangguan fasilitas TI nomor ' . $i,
                    'user_id' => $owner->id,
                ],
                [
                    'category_id' => $categories[($i - 1) % 3]->id,
                    'description' => 'Simulasi gangguan untuk praktikum framework.',
                    'priority' => ['low', 'medium', 'high'][($i - 1) % 3],
                    'status' => 'open',
                ]
            );
        }

        // =========================================================================
        // TUGAS INDIVIDU PERTEMUAN 2:
        // Kategori 'Layanan Akademik Digital' + 2 tiket latihan tambahan
        // =========================================================================
        $akademik = Category::firstOrCreate(['name' => 'Layanan Akademik Digital']);

        Ticket::updateOrCreate(
            [
                'title' => 'Gagal KRS online pada portal SIAKAD',
                'user_id' => $alya->id,
            ],
            [
                'category_id' => $akademik->id,
                'description' => 'Halaman pengisian KRS mengalami timeout saat memilih mata kuliah praktikum.',
                'priority' => 'high',
                'status' => 'open',
            ]
        );

        Ticket::updateOrCreate(
            [
                'title' => 'Sinkronisasi nilai praktikum di e-learning terlambat',
                'user_id' => $bima->id,
            ],
            [
                'category_id' => $akademik->id,
                'description' => 'Nilai tugas yang sudah dinilai dosen belum tampil pada rekap sistem akademik.',
                'priority' => 'medium',
                'status' => 'open',
            ]
        );
    }
}
