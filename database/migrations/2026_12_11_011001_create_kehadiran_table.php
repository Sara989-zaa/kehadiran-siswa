<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('kehadiran', function (Blueprint $table) {
        $table->id();
        $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
        $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        $table->date('tanggal');
        $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpa']);
        $table->string('keterangan')->nullable();
        $table->string('bukti_surat')->nullable();
        $table->timestamps();

        // satu siswa hanya boleh punya satu catatan per hari
        $table->unique(['siswa_id', 'tanggal']);
    });
}

public function down(): void
{
    Schema::dropIfExists('kehadiran');
}
};
