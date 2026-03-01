<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
   public function run(): void
{
    // HAPUS ATAU KOMENTARI BARIS INI:
    // User::factory()->create([
    //     'name' => 'Test User',
    //     'email' => 'test@example.com',
    // ]);

    // Biarkan bagian Kelas dan Kriteria tetap ada:
    \App\Models\Kelas::firstOrCreate(['nama_kelas' => 'XII RPL 1'], ['wali_kelas' => 'Bpk. Budi']);
    \App\Models\Kelas::firstOrCreate(['nama_kelas' => 'XII RPL 2'], ['wali_kelas' => 'Ibu Siti']);

    \App\Models\Kriteria::firstOrCreate(['nama_kriteria' => 'Kebersihan Lantai'], ['bobot' => 25]);
    \App\Models\Kriteria::firstOrCreate(['nama_kriteria' => 'Kerapihan Meja'], ['bobot' => 25]);
    \App\Models\Kriteria::firstOrCreate(['nama_kriteria' => 'Kebersihan Jendela'], ['bobot' => 25]);
    \App\Models\Kriteria::firstOrCreate(['nama_kriteria' => 'Kelengkapan Alat'], ['bobot' => 25]);
}
}
