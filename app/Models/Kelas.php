<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = ['nama_kelas', 'wali_kelas', 'tahun_ajaran'];

    // Satu kelas punya banyak siswa
    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }
}