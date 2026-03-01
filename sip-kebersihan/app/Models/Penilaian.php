<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'penilaians';

    // Kolom yang boleh diisi (WAJIB ADA foto_bukti DI SINI)
    protected $fillable = [
        'kelas_id', 
        'user_id', 
        'skor_total', 
        'catatan',
        'foto_bukti' // Ini yang bikin foto lo muncul
    ];

    // Relasi ke tabel Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // Relasi ke User/OSIS yang menilai
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}