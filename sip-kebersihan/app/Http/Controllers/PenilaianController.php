<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Kelas;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PenilaianController extends Controller
{
    /**
     * Halaman Utama: Menampilkan Juara (Podium), Statistik, dan Grafik Semua Kelas
     */
    public function dashboard()
    {
        // 1. Statistik Utama
        $total_lokasi = Kelas::count(); 
        $rata_rata = Penilaian::avg('skor_total') ?? 0;
        $daftar_kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        // 2. Fitur Podium: Top 3 Skor Tertinggi
        $top_kelas = Penilaian::with('kelas')
            ->orderBy('skor_total', 'desc')
            ->take(3)
            ->get();

        // 3. LOGIKA GRAFIK: Menampilkan SEMUA KELAS dengan skor terbarunya
        $labels = [];
        $skor = [];

        foreach ($daftar_kelas as $kelas) {
            $labels[] = $kelas->nama_kelas;
            
            // Ambil penilaian paling baru khusus untuk kelas ini saja
            $latest_score = Penilaian::where('kelas_id', $kelas->id)
                ->latest()
                ->first();
                
            $skor[] = $latest_score ? $latest_score->skor_total : 0;
        }

        return view('dashboard', compact(
            'total_lokasi', 
            'rata_rata', 
            'daftar_kelas', 
            'labels', 
            'skor', 
            'top_kelas'
        ));
    }

    /**
     * Halaman Riwayat: Form Input & Tabel Riwayat (Dengan Filter Tanggal)
     */
    public function index(Request $request)
    {
        $daftar_kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        $kriterias = Kriteria::all();

        $query = Penilaian::with(['kelas', 'user']);

        if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
            $query->whereBetween('created_at', [
                $request->tgl_mulai . ' 00:00:00', 
                $request->tgl_selesai . ' 23:59:59'
            ]);
        }

        $penilaians = $query->latest()->get();

        return view('penilaian.index', compact('penilaians', 'daftar_kelas', 'kriterias'));
    }

    /**
     * Simpan Data Penilaian Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'skor_kriteria' => 'required|array', 
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', 
        ]);

        $total_nilai = 0;
        foreach ($request->skor_kriteria as $id => $skor_input) {
            $kriteria = Kriteria::find($id);
            if ($kriteria) {
                $nilai_input = $skor_input ?? 0;
                $total_nilai += ($nilai_input * $kriteria->bobot) / 100;
            }
        }

        $path = null;
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('bukti_kebersihan', 'public');
        }

        Penilaian::create([
            'kelas_id'   => $request->kelas_id,
            'user_id'    => Auth::id(),
            'skor_total' => round($total_nilai, 2),
            'catatan'    => $request->catatan,
            'foto_bukti' => $path,
        ]);

        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil disimpan!');
    }

    /**
     * Hapus Data Penilaian
     */
    public function destroy($id)
    {
        $penilaian = Penilaian::findOrFail($id);
        
        if ($penilaian->foto_bukti) {
            Storage::disk('public')->delete($penilaian->foto_bukti);
        }

        $penilaian->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }

    /**
     * Halaman Edit Penilaian
     */
    public function edit($id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $daftar_kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('penilaian.edit', compact('penilaian', 'daftar_kelas'));
    }

    /**
     * Update Data Penilaian
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'skor' => 'required|numeric|min:0|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $penilaian = Penilaian::findOrFail($id);
        
        $data = [
            'kelas_id' => $request->kelas_id,
            'skor_total' => $request->skor,
            'catatan' => $request->catatan,
        ];

        if ($request->hasFile('foto')) {
            if ($penilaian->foto_bukti) {
                Storage::disk('public')->delete($penilaian->foto_bukti);
            }
            $data['foto_bukti'] = $request->file('foto')->store('bukti_kebersihan', 'public');
        }

        $penilaian->update($data);

        return redirect()->route('penilaian.index')->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Cetak Laporan
     */
    public function cetak(Request $request)
    {
        $query = Penilaian::with(['kelas', 'user']);

        if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
            $query->whereBetween('created_at', [
                $request->tgl_mulai . ' 00:00:00', 
                $request->tgl_selesai . ' 23:59:59'
            ]);
        }

        $penilaians = $query->latest()->get();
        $tanggal = now()->translatedFormat('d F Y');
        
        return view('penilaian.cetak', compact('penilaians', 'tanggal'));
    }
}