<?php
namespace App\Http\Controllers;

use App\Support\LockerAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SmartLockerController extends Controller
{
    public function code(int $borrowing)
    {
        $profile = DB::table('profiles')->where('email', auth()->user()->email)->value('id');
        $secret = DB::table('borrowings as b')->join('qr_tokens as q', 'q.borrowing_id', '=', 'b.id')
            ->where('b.id', $borrowing)->where('b.user_id', $profile)->where('b.status', 'approved')
            ->where('q.status', 'active')->where('q.expires_at', '>', now())->value('q.token');
        abort_unless($secret, 404);
        return response()->json(['code' => LockerAccess::code($borrowing, $secret)])->header('Cache-Control', 'no-store');
    }

    public function remote(int $borrowing)
    {
        return LockerAccess::open($borrowing)
            ? back()->with('success', 'Loker dibuka via remote.')
            : back()->withErrors('Tidak bisa dibuka: tiket sudah dipakai, kedaluwarsa, atau loker belum ditentukan.');
    }

    public function door(Request $request, int $locker)
    {
        $door = $request->validate(['door' => ['required', 'in:open,closed']])['door'];
        abort_unless(DB::table('borrowings')->where('locker_id', $locker)->where('status', 'active')->exists(), 403, 'Scan QR atau buka via remote dulu.');
        DB::table('lockers')->where('id', $locker)->update(['door_status' => $door, 'updated_at' => now()]);
        return back()->with('success', $door === 'open' ? 'Pintu dibuka.' : 'Pintu ditutup.');
    }

    /** Di-polling oleh alat (ESP32) untuk menggerakkan solenoid. */
    public function device(Request $request, string $code)
    {
        $key = (string) config('locker.device_key');
        abort_unless($key !== '' && hash_equals($key, (string) $request->header('X-Device-Key')), 401);
        $door = DB::table('lockers')->where('code', $code)->value('door_status');
        abort_unless($door, 404);
        return response()->json(['door' => $door]);
    }
}
