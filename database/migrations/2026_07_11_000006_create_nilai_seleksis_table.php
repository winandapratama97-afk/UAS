<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_seleksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftarans')->cascadeOnDelete();
            $table->enum('jenis_nilai', ['rapor', 'tes_tulis', 'wawancara']);
            $table->string('nama_komponen', 100);
            $table->decimal('nilai', 5, 2);
            $table->text('keterangan')->nullable();
            $table->foreignId('input_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_seleksis');
    }
};
