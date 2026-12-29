<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanFiles
{
    /**
     * Fail fast when the private Supabase document table is missing or the
     * Laravel database role cannot read/write it. This keeps submission errors
     * actionable instead of surfacing a generic insert exception mid-transaction.
     */
    public static function assertStorageReady(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        $state = DB::selectOne(<<<'SQL'
            with storage as (
                select
                    to_regnamespace('hub_private') as schema_oid,
                    to_regclass('hub_private.loan_files') as table_oid
            )
            select
                table_oid is not null as table_exists,
                coalesce(has_schema_privilege(current_user, schema_oid, 'USAGE'), false) as schema_access,
                case when table_oid is null then false
                     else has_table_privilege(current_user, table_oid, 'SELECT') end as select_access,
                case when table_oid is null then false
                     else has_table_privilege(current_user, table_oid, 'INSERT') end as insert_access
            from storage
        SQL);

        $ready = $state
            && $state->table_exists
            && $state->schema_access
            && $state->select_access
            && $state->insert_access;

        abort_unless($ready, 503,
            'Penyimpanan dokumen peminjaman belum siap. Jalankan database/sql/hub-services.sql pada Supabase sebagai pemilik database aplikasi, lalu pastikan DB_USERNAME Laravel memiliki akses USAGE pada skema hub_private serta SELECT dan INSERT pada tabel loan_files.');
    }

    public static function save(Request $request, int $id): void
    {
        self::assertStorageReady();

        $request->validate([
            'identity_file' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'letter' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3072',
        ]);
        DB::table('hub_private.loan_files')->insert([
            'borrowing_id' => $id,
            'identity_file' => encrypt($request->file('identity_file')->get()),
            'letter' => $request->hasFile('letter') ? encrypt($request->file('letter')->get()) : null,
        ]);
    }
}
