<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\LoanMaintenance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class LoanMaintenanceTest extends TestCase
{
    private string $student;

    protected function setUp(): void
    {
        parent::setUp();
        DB::unprepared('
            CREATE TABLE profiles (id TEXT PRIMARY KEY, name TEXT, email TEXT, role TEXT, nim TEXT, phone TEXT, is_verified INTEGER);
            CREATE TABLE hardware_units (id INTEGER PRIMARY KEY, project_id INTEGER, serial_code TEXT, condition TEXT, status TEXT);
            CREATE TABLE lockers (id INTEGER PRIMARY KEY, code TEXT, status TEXT, door_status TEXT NOT NULL DEFAULT \'closed\', updated_at TEXT);
            CREATE TABLE borrowings (id INTEGER PRIMARY KEY, user_id TEXT, unit_id INTEGER, locker_id INTEGER, status TEXT,
                start_date TEXT, due_date TEXT, picked_up_at TEXT, returned_at TEXT, created_at TEXT, updated_at TEXT);
            CREATE TABLE qr_tokens (id INTEGER PRIMARY KEY, borrowing_id INTEGER, token TEXT, expires_at TEXT, status TEXT, created_at TEXT);
            CREATE TABLE notifications (id INTEGER PRIMARY KEY, user_id TEXT, type TEXT, message TEXT, is_read INTEGER, created_at TEXT);
            CREATE TABLE activity_logs (id INTEGER PRIMARY KEY, user_id TEXT, locker_id INTEGER, action TEXT, created_at TEXT);
        ');
        $this->student = (string) Str::uuid();
        DB::table('profiles')->insert(['id' => $this->student, 'name' => 'Mahasiswa', 'email' => 'm@student.unsap.ac.id', 'role' => 'mahasiswa', 'nim' => '1', 'phone' => '1']);
    }

    /** Peminjaman lengkap dengan unit, loker, dan (opsional) tiket. */
    private function loan(int $id, string $status, array $o = []): void
    {
        DB::table('hardware_units')->insert(['id' => $id, 'project_id' => 1, 'serial_code' => "U-$id", 'condition' => 'baik', 'status' => 'borrowed']);
        DB::table('lockers')->insert(['id' => $id, 'code' => "A-0$id", 'status' => 'occupied', 'door_status' => $o['door'] ?? 'closed']);
        DB::table('borrowings')->insert([
            'id' => $id, 'user_id' => $this->student, 'unit_id' => $id, 'locker_id' => $id, 'status' => $status,
            'start_date' => today()->toDateString(), 'due_date' => $o['due'] ?? today()->addWeek()->toDateString(),
        ]);
        if (isset($o['token'])) {
            DB::table('qr_tokens')->insert(['borrowing_id' => $id, 'token' => 'secret', 'status' => $o['token'][0], 'expires_at' => $o['token'][1]]);
        }
    }

    public function test_expired_ticket_is_cancelled_and_frees_locker_and_unit(): void
    {
        $this->loan(1, 'approved', ['token' => ['active', now()->subHour()->toDateTimeString()]]);
        // Trigger Supabase biasanya menulis pesan umum ini; harus digantikan satu pesan yang menjelaskan alasannya.
        DB::table('notifications')->insert(['user_id' => $this->student, 'type' => 'borrowing_status', 'message' => 'Pengajuan peminjaman #1 dibatalkan.', 'is_read' => 0, 'created_at' => now()->toDateTimeString()]);

        $this->assertSame(1, LoanMaintenance::expireTickets());

        $this->assertDatabaseHas('borrowings', ['id' => 1, 'status' => 'cancelled']);
        $this->assertDatabaseHas('hardware_units', ['id' => 1, 'status' => 'available']);
        $this->assertDatabaseHas('lockers', ['id' => 1, 'status' => 'available']);
        $this->assertDatabaseHas('qr_tokens', ['borrowing_id' => 1, 'status' => 'expired']);
        $this->assertDatabaseMissing('notifications', ['message' => 'Pengajuan peminjaman #1 dibatalkan.']);
        $this->assertSame(1, DB::table('notifications')->where('user_id', $this->student)->count());
        $this->assertStringContainsString('kedaluwarsa', DB::table('notifications')->value('message'));

        $this->assertSame(0, LoanMaintenance::expireTickets(), 'harus idempoten');
    }

    public function test_only_truly_stale_approved_loans_are_touched(): void
    {
        $this->loan(1, 'approved', ['token' => ['active', now()->addHours(5)->toDateTimeString()]]); // tiket masih berlaku
        $this->loan(2, 'approved');                                                                    // tanpa tiket sama sekali
        $this->loan(3, 'active', ['token' => ['used', now()->subDay()->toDateTimeString()]]);          // sudah diambil
        $this->loan(4, 'pending');

        $this->assertSame(0, LoanMaintenance::expireTickets());
        $this->assertSame(['approved', 'approved', 'active', 'pending'], DB::table('borrowings')->orderBy('id')->pluck('status')->all());
        $this->assertSame(0, DB::table('hardware_units')->where('status', 'available')->count());
    }

    public function test_overdue_uses_calendar_day_in_jakarta(): void
    {
        $today = now('Asia/Jakarta')->toDateString();
        $this->loan(1, 'active', ['due' => now('Asia/Jakarta')->subDay()->toDateString()]);
        $this->loan(2, 'active', ['due' => $today]);                                    // jatuh tempo hari ini belum terlambat
        $this->loan(3, 'approved', ['due' => now('Asia/Jakarta')->subDays(3)->toDateString()]); // belum diambil: bukan terlambat

        $this->assertSame(1, LoanMaintenance::markOverdue());
        $this->assertSame(['overdue', 'active', 'approved'], DB::table('borrowings')->orderBy('id')->pluck('status')->all());
        $this->assertSame(0, LoanMaintenance::markOverdue());
    }

    public function test_scheduled_command_runs_both_jobs(): void
    {
        $this->loan(1, 'approved', ['token' => ['active', now()->subMinute()->toDateTimeString()]]);
        $this->loan(2, 'active', ['due' => now('Asia/Jakarta')->subDay()->toDateString()]);

        $this->artisan('peminjaman:rapikan')
            ->expectsOutput('Tiket kedaluwarsa dibatalkan: 1. Ditandai terlambat: 1.')
            ->assertExitCode(0);
    }

    public function test_admin_can_still_control_the_door_of_an_overdue_loan(): void
    {
        $admin = User::create(['id' => (string) Str::uuid(), 'name' => 'Admin', 'role' => 'admin', 'email' => 'admin@example.test']);
        $this->loan(1, 'overdue', ['door' => 'open']);

        $this->actingAs($admin)->post('/admin/lockers/1/door', ['door' => 'closed'])->assertRedirect();

        $this->assertDatabaseHas('lockers', ['id' => 1, 'door_status' => 'closed']);
        $this->assertDatabaseHas('activity_logs', ['locker_id' => 1, 'action' => 'pintu loker dikunci (admin)']);
    }

    public function test_ending_a_loan_from_the_admin_page_locks_the_door(): void
    {
        $admin = User::create(['id' => (string) Str::uuid(), 'name' => 'Admin', 'role' => 'admin', 'email' => 'admin@example.test']);
        $this->loan(1, 'active', ['door' => 'open']);

        $this->actingAs($admin)->patch('/admin/borrowings/1/status', ['status' => 'returned'])->assertRedirect();

        $this->assertDatabaseHas('lockers', ['id' => 1, 'door_status' => 'closed']);
    }
}
