<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_poin', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->foreignUuid('penindak_id')->constrained('users')->cascadeOnDelete();
            $table->enum('jenis_poin', ['kedisiplinan', 'keaktifan', 'penugasan']);
            $table->integer('jumlah_poin');
            $table->string('alasan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_poin');
    }
};
