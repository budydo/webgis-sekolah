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
        Schema::table('schools', function (Blueprint $table) {
            $table->integer('guru_bersertifikat')->default(0)->after('status')->comment('Jumlah guru bersertifikat');
            $table->boolean('fasilitas_lengkap')->default(false)->after('guru_bersertifikat')->comment('Indikator fasilitas lengkap');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn(['guru_bersertifikat', 'fasilitas_lengkap']);
        });
    }
};
