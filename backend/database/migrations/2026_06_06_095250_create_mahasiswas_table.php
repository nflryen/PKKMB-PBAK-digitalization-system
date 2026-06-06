<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nim')->unique();
            $table->string('nama_lengkap');
            $table->foreignUuid('gugus_id')->nullable()->constrained('gugus')->nullOnDelete();
            $table->date('tanggal_lahir'); // Sebagai password default
            $table->string('password_hash');
            $table->string('qr_token')->unique(); // Token untuk barcode
            $table->integer('poin_disiplin')->default(100);
            $table->integer('poin_keaktifan')->default(0);
            $table->integer('poin_penugasan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
