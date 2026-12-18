<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\LoanNotice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class LoanNotificationTest extends TestCase
{
    private User $admin;
    private string $student;

    protected function setUp(): void
    {
        parent::setUp();
        DB::unprepared('
            CREATE TABLE profiles (id TEXT PRIMARY KEY, name TEXT, email TEXT, role TEXT, nim TEXT, phone TEXT, is_verified INTEGER);
            CREATE TABLE hardware_units (id INTEGER PRIMARY KEY, project_id INTEGER, serial_code TEXT, condition TEXT, status TEXT);
            CREATE TABLE lockers (id INTEGER PRIMARY KEY, code TEXT, status TEXT, door_status TEXT NOT NULL DEFAULT \'closed\', updated_at TEXT);
            CREATE TABLE borrowings (id INTEGER PRIMARY KEY, user_id TEXT, unit_id INTEGER, locker_id INTEGER, approved_by TEXT, status TEXT,
                start_date TEXT, due_date TEXT, picked_up_at TEXT, returned_at TEXT, created_at TEXT, updated_at TEXT);
            CREATE TABLE qr_tokens (id INTEGER PRIMARY KEY, borrowing_id INTEGER, token TEXT, expires_at TEXT, status TEXT, created_at TEXT);
            CREATE TABLE notifications (id INTEGER PRIMARY KEY, user_id TEXT, type TEXT, message TEXT, is_read INTEGER, created_at TEXT);
        ');
        $this->admin = User::create(['id' => (string) Str::uuid(), 'name' => 'Admin', 'role' => 'admin', 'email' => 'admin@example.test']);
        $this->student = (string) Str::uuid();
        DB::table('profiles')->insert(['id' => $this->student, 'name' => 'M', 'email' => 'm@student.unsap.ac.id', 'role' => 'mahasiswa', 'nim' => '1', 'phone' => '1']);
        DB::table('hardware_units')->insert(['id' => 1, 'project_id' => 1, 'serial_code' => 'U-1', 'condition' => 'baik', 'status' => 'available']);
        DB::table('lockers')->insert(['id' => 1, 'code' => 'A-01', 'status' => 'available']);
        DB::table('borrowings')->insert(['id' => 1, 'user_id' => $this->student, 'unit_id' => 1, 'status' => 'pending',
            'start_date' => today()->toDateString(), 'due_date' => today()->addWeek()->toDateString()]);
    }

    private function messages(): array
    {
        return DB::table('notifications')->where('user_id', $this->student)->orderBy('id')->pluck('message')->all();
    }

    private function trigger(string $status): void
    {
        // Meniru trigger Supabase: menulis pesan standarnya saat status berubah.
        DB::table('notifications')->insert(['user_id' => $this->student, 'type' => 'borrowing_status', 'is_read' => 0,
            'message' => LoanNotice::triggerMessage($status, 1), 'created_at' => now()->toDateTimeString()]);
    }

    public function test_approval_sends_exactly_one_notification_with_or_without_the_database_trigger(): void
    {
        $this->actingAs($this->admin)->post('/admin/borrowing-approval/1/approve')->assertRedirect();
        $this->assertSame([LoanNotice::triggerMessage('approved', 1)], $this->messages(), 'tanpa trigger: aplikasi yang menulis');

        DB::table('notifications')->delete();
        DB::table('borrowings')->update(['status' => 'pending']);
        DB::table('hardware_units')->update(['status' => 'available']);
        DB::table('lockers')->update(['status' => 'available']);
        $this->trigger('approved'); // dengan trigger: pesan sudah ada, aplikasi tidak menambah
        LoanNotice::ensure($this->student, 1, 'approved');
        $this->assertCount(1, $this->messages());
    }

    public function test_rejection_sends_exactly_one_notification(): void
    {
        $this->actingAs($this->admin)->post('/admin/borrowing-approval/1/reject')->assertRedirect();
        $this->assertSame([LoanNotice::triggerMessage('rejected', 1)], $this->messages());

        DB::table('notifications')->delete();
        $this->trigger('rejected');
        LoanNotice::ensure($this->student, 1, 'rejected');
        $this->assertCount(1, $this->messages());
    }

    public function test_replace_and_suppress_only_touch_the_matching_trigger_message(): void
    {
        $this->trigger('pending');   // pesan lain untuk peminjaman yang sama harus selamat
        $this->trigger('cancelled');
        LoanNotice::replace($this->student, 1, 'cancelled', 'Tiket kedaluwarsa.');
        $this->assertSame([LoanNotice::triggerMessage('pending', 1), 'Tiket kedaluwarsa.'], $this->messages());

        $this->trigger('active');
        LoanNotice::suppress($this->student, 1, 'active');
        $this->assertCount(2, $this->messages());
    }
}
