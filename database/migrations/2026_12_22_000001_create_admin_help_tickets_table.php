<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('admin_help_tickets')) {
            return;
        }

        Schema::create('admin_help_tickets', function (Blueprint $table) {
            $table->bigIncrements('id');
            // Profile IDs originate from Supabase Auth; no FK keeps this additive migration safe
            // for installations where profiles are managed by Supabase SQL rather than Laravel.
            $table->uuid('reported_by')->nullable();
            $table->string('category', 40);
            $table->string('priority', 20)->default('normal');
            $table->string('device_reference', 120)->nullable();
            $table->text('description');
            $table->string('status', 24)->default('open');
            $table->text('admin_response')->nullable();
            $table->uuid('handled_by')->nullable();
            $table->timestampTz('resolved_at')->nullable();
            $table->timestampsTz();

            $table->index(['status', 'created_at'], 'admin_help_tickets_status_created_idx');
            $table->index(['reported_by', 'created_at'], 'admin_help_tickets_reporter_created_idx');
        });

        // Tickets are accessed by the Laravel server through its PostgreSQL connection.
        // Keep the public Supabase API from exposing this operational table to anon clients.
        DB::statement('ALTER TABLE admin_help_tickets ENABLE ROW LEVEL SECURITY');
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_help_tickets');
    }
};
