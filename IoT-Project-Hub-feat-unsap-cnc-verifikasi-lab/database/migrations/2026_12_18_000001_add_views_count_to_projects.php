<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('projects')) return;
        Schema::table('projects', function (Blueprint $table) {
            // Penghitung "dilihat" asli: bertambah satu kali per sesi pengunjung.
            if (!Schema::hasColumn('projects', 'views_count')) {
                $table->unsignedBigInteger('views_count')->default(0);
            }
        });
    }

    public function down(): void
    {
        // Sengaja dipertahankan agar data hitungan tidak hilang tanpa sengaja.
    }
};
