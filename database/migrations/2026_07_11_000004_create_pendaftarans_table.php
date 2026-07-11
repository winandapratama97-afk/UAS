<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calon_siswa_id')->constrained('calon_siswas')->cascadeOnDelete();
            $table->foreignId('jurusan_pilihan_1_id')->constrained('jurusans');
            $table->foreignId('jurusan_pilihan_2_id')->nullable()->constrained('jurusans');
            $table->string('no_pendaftaran', 30)->unique();
            $table->string('gelombang', 20)->default('1');
            $table->enum('status', [
                'draft', 'diajukan', 'verifikasi_berkas',
                'seleksi', 'diterima', 'ditolak', 'cadangan',
            ])->default('draft');
            $table->text('catatan_admin')->nullable();
            $table->date('tanggal_daftar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
