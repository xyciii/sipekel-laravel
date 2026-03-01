<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil 3 Besar untuk Juara (berdasarkan skor tertinggi terbaru)
        $top_kelas = Penilaian::with('kelas')
            ->orderBy('skor_total', 'desc')
            ->take(3)
            ->get();

        // 2. Ambil Statistik
        $total_lokasi = Kelas::count();
        $rata_rata = Penilaian::avg('skor_total') ?? 0;
        
        // 3. Ambil Semua Kelas untuk Tabel
        $daftar_kelas = Kelas::all();

        // 4. Data untuk Grafik (5 penilaian terakhir)
        $penilaian_terakhir = Penilaian::with('kelas')
            ->latest()
            ->take(5)
            ->get()
            ->reverse();

        $labels = $penilaian_terakhir->map(fn($p) => $p->kelas->nama_kelas ?? 'N/A');
        $skor = $penilaian_terakhir->pluck('skor_total');

        return view('dashboard', compact(
            'top_kelas', 
            'total_lokasi', 
            'rata_rata', 
            'daftar_kelas', 
            'labels', 
            'skor'
        ));
    }
}