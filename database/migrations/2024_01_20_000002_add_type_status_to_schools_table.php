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
            $table->enum('jenis_sekolah', ['SMA', 'SMK', 'MAN'])->default('SMA')->after('kepala_sekolah');
            $table->enum('status', ['Negeri', 'Swasta'])->default('Negeri')->after('jenis_sekolah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn(['jenis_sekolah', 'status']);
        });
    }
};
