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
        Schema::rename('sertifikats', 'sertipikats');

        Schema::table('sertipikats', function (Blueprint $table) {
            $table->renameColumn('nomor_sertifikat', 'nomor_sertipikat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sertipikats', function (Blueprint $table) {
            $table->renameColumn('nomor_sertipikat', 'nomor_sertifikat');
        });

        Schema::rename('sertipikats', 'sertifikats');
    }
};
