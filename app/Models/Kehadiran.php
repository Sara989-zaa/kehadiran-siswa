<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    use HasFactory;

    protected $table = 'kehadiran';

    protected $fillable = [
        'siswa_id', 'user_id', 'tanggal', 'status', 'keterangan', 'bukti_surat',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Satu catatan kehadiran milik satu siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Guru (user) yang mencatat
    public function pencatat()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}