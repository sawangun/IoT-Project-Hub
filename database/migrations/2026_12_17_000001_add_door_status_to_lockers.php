<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lockers', function (Blueprint $table) {
            if (! Schema::hasColumn('lockers', 'door_status')) {
                $table->string('door_status', 10)->default('closed');
            }
            if (! Schema::hasColumn('lockers', 'updated_at')) {
                $table->timestampTz('updated_at')->useCurrent();
            }
        });
    }

    public function down(): void
    {
        Schema::table('lockers', function (Blueprint $table) {
            $table->dropColumn('door_status');
        });
    }
};
