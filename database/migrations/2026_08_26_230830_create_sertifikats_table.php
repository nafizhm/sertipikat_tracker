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
        Schema::create('sertifikats', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sertifikat')->unique();
            $table->string('jenis', 50);
            $table->string('atas_nama');
            $table->decimal('luas', 12, 2);
            $table->string('nomor_kavling', 100)->nullable();
            $table->string('cluster_perumahan')->nullable();
            $table->date('tanggal_terbit');
            $table->string('scan_path')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sertifikats');
    }
};
