<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Waitlist;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProjectWaitlistTest extends TestCase
{
    private const URL = '/projects/9/antrean';
    private const QUEUE = [
        'mode' => 'queue', 'purpose' => 'Riset suhu ruangan',
        'activity_type' => 'riset', 'duration_days' => 7,
    ];

    protected function setUp(): void
    {
        parent::setUp();
        DB::unprepared('
            CREATE TABLE profiles (id TEXT PRIMARY KEY, name TEXT, email TEXT, role TEXT, nim TEXT, phone TEXT);
            CREATE TABLE projects (id INTEGER PRIMARY KEY, title TEXT, status TEXT);
            CREATE TABLE hardware_units (id INTEGER PRIMARY KEY, project_id INTEGER, status TEXT);
            CREATE TABLE borrowings (id INTEGER PRIMARY KEY, unit_id INTEGER, user_id TEXT, status TEXT);
            CREATE TABLE waitlists (id INTEGER PRIMARY KEY, project_id INTEGER, user_id TEXT, mode TEXT,
                purpose TEXT, duration_days INTEGER, activity_type TEXT, status TEXT, created_at TEXT, updated_at TEXT);
            CREATE TABLE notifications (id INTEGER PRIMARY KEY, user_id TEXT, type TEXT, message TEXT, is_read INTEGER, created_at TEXT);
        ');
        $this->actingAs(User::create([
            'id' => (string) Str::uuid(), 'name' => 'M', 'role' => 'mahasiswa',
            'email' => 'm@student.unsap.ac.id', 'nim' => '123', 'phone' => '081234567890',
        ]));
        DB::table('projects')->insert(['id' => 9, 'title' => 'Suhu', 'status' => 'published']);
        DB::table('hardware_units')->insert(['id' => 1, 'project_id' => 9, 'status' => 'borrowed']);
    }

    public function test_upgrade_and_cancel_without_duplicate_entries(): void
    {
        $this->post(self::URL, ['mode' => 'notify'])->assertRedirect('/projects/9#antrean');
        $this->post(self::URL, self::QUEUE)->assertSessionHasNoErrors();
        $this->post(self::URL, self::QUEUE)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('waitlists', 1);
        $this->assertDatabaseHas('waitlists', self::QUEUE + ['status' => 'waiting']);
        $this->delete(self::URL)->assertRedirect();
        $this->assertDatabaseHas('waitlists', ['status' => 'cancelled']);
    }

    public function test_current_borrower_can_subscribe_once_but_cannot_requeue(): void
    {
        DB::table('borrowings')->insert(['unit_id' => 1, 'user_id' => auth()->id(), 'status' => 'active']);
        $this->post(self::URL, ['mode' => 'notify'])->assertSessionHasNoErrors();
        $this->post(self::URL, self::QUEUE)->assertSessionHasErrors('queue');
        DB::table('hardware_units')->update(['status' => 'available']);
        Waitlist::announce(1);
        Waitlist::announce(1);
        $this->assertDatabaseCount('notifications', 1);
        $this->assertDatabaseHas('waitlists', ['status' => 'notified']);
    }

    public function test_available_unit_and_invalid_request_do_not_create_entries(): void
    {
        $this->post(self::URL, ['mode' => 'queue'])->assertSessionHasErrors('purpose');
        DB::table('hardware_units')->update(['status' => 'available']);
        $this->post(self::URL, self::QUEUE)->assertSessionHas('waitlist_message');
        $this->assertDatabaseCount('waitlists', 0);
    }
}
