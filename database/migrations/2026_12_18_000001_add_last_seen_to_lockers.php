<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lockers', function (Blueprint $table) {
            if (! Schema::hasColumn('lockers', 'last_seen_at')) {
                $table->timestampTz('last_seen_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('lockers', function (Blueprint $table) {
            $table->dropColumn('last_seen_at');
        });
    }
};
