<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $t) {
            if (! Schema::hasColumn('borrowings', 'purpose')) $t->text('purpose')->nullable();
            if (! Schema::hasColumn('borrowings', 'activity_type')) $t->string('activity_type', 30)->nullable();
        });
    }
    public function down(): void {}
};
