<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'nis', 'nama', 'jenis_kelamin', 'alamat', 'kelas_id', 'foto',
    ];

    // Satu siswa milik satu kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Satu siswa punya banyak catatan kehadiran
    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class);
    }

    // Alamat foto siswa; kalau belum ada, dibuatkan avatar inisial nama
    public function getFotoUrlAttribute()
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : 'https://ui-avatars.com/api/?background=0d9488&color=fff&name=' . urlencode($this->nama);
    }
}