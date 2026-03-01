<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan SIPEKEL SMKN 1 MAJA</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; padding: 20px; line-height: 1.5; color: #000; }
        .header { text-align: center; border-bottom: 4px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2, .header h1, .header p { margin: 0; }
        .header h1 { font-size: 24px; }
        .header p { font-size: 12px; font-style: italic; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        th { background-color: #f2f2f2; padding: 10px; font-size: 13px; }
        td { padding: 8px; font-size: 12px; }
        
        .footer { margin-top: 40px; float: right; text-align: center; width: 250px; }
        
        /* CSS Khusus untuk tombol agar tidak ikut ter-print */
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }

        /* Styling tombol biar lebih cakep */
        .btn-kembali {
            display: inline-block;
            padding: 10px 25px;
            background-color: #1e293b;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-family: Arial, sans-serif;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-kembali:hover { background-color: #334155; }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h2>PEMERINTAH DAERAH PROVINSI JAWA BARAT</h2>
        <h1>SMK NEGERI 1 MAJA</h1>
        <p>Jl. Pasukan Sindangkasih No.1, Kec. Maja, Kab. Majalengka, Jawa Barat</p>
    </div>

    <h3 style="text-align:center; text-decoration: underline; margin-bottom: 5px;">LAPORAN MONITORING KEBERSIHAN LINGKUNGAN</h3>
    <p style="text-align:center; font-size: 12px; margin-bottom: 20px;">Periode Laporan: {{ $tanggal ?? date('d-m-Y') }}</p>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Nama Kelas / Unit</th>
                <th width="80">Skor</th>
                <th>Catatan</th>
                <th width="120">Petugas</th>
                <th width="100">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penilaians as $key => $p)
            <tr>
                <td align="center">{{ $key + 1 }}</td>
                <td><strong>{{ $p->kelas->nama_kelas ?? 'Data Terhapus' }}</strong></td>
                <td align="center">
                    {{ number_format($p->skor_total, 1) }}%
                </td>
                <td>{{ $p->catatan ?? '-' }}</td>
                <td align="center">{{ $p->user->name ?? 'Sistem' }}</td>
                <td align="center">{{ $p->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" align="center">Tidak ada data penilaian.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Maja, {{ date('d F Y') }}</p>
        <p>Petugas Kebersihan,</p>
        <br><br><br><br>
        <p><strong>( {{ auth()->user()->name ?? '________________' }} )</strong></p>
    </div>

    {{-- Area Tombol Kembali --}}
    <div class="no-print" style="margin-top: 100px; text-align: center; clear: both; padding-top: 20px;">
        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin-bottom: 20px;">
        <p style="color: #64748b; font-family: Arial; margin-bottom: 15px;">Selesai mencetak atau melihat preview?</p>
        
        {{-- Gunakan route dashboard langsung agar lebih pasti --}}
        <a href="{{ route('dashboard') }}" class="btn-kembali">
            ⬅️ Kembali ke Aplikasi
        </a>
    </div>

</body>
</html>