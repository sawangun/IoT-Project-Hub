<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanFiles
{
    public static function save(Request $request, int $id): void
    {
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
