<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class LockerDeviceApiTest extends TestCase
{
    private const KEY = 'kunci-rahasia-tes';

    protected function setUp(): void
    {
        parent::setUp();
        config(['locker.device_key' => self::KEY, 'locker.auto_lock_seconds' => 30, 'locker.unlock_seconds' => 8]);
        DB::unprepared('
            CREATE TABLE profiles (id TEXT PRIMARY KEY, name TEXT, email TEXT, role TEXT, nim TEXT, phone TEXT, is_verified INTEGER);
            CREATE TABLE lockers (id INTEGER PRIMARY KEY, code TEXT, status TEXT, sensor_status TEXT NOT NULL DEFAULT \'online\',
                door_status TEXT NOT NULL DEFAULT \'closed\', updated_at TEXT, last_seen_at TEXT);
            CREATE TABLE borrowings (id INTEGER PRIMARY KEY, user_id TEXT, unit_id INTEGER, locker_id INTEGER, status TEXT, due_date TEXT);
            CREATE TABLE activity_logs (id INTEGER PRIMARY KEY, user_id TEXT, locker_id INTEGER, action TEXT, created_at TEXT);
        ');
    }

    private function locker(string $door = 'closed', ?string $changedAt = null, string $sensor = 'online'): void
    {
        DB::table('lockers')->insert(['id' => 1, 'code' => 'A-01', 'status' => 'occupied', 'door_status' => $door, 'sensor_status' => $sensor,
            'updated_at' => $changedAt ?? now()->toDateTimeString()]);
    }

    private function device(): static
    {
        return $this->withHeaders(['X-Device-Key' => self::KEY, 'Accept' => 'application/json']);
    }

    public function test_device_requests_need_the_right_key_and_a_known_locker(): void
    {
        $this->locker();
        $this->getJson('/perangkat/loker/A-01')->assertUnauthorized();
        $this->withHeaders(['X-Device-Key' => 'salah'])->getJson('/perangkat/loker/A-01')->assertUnauthorized();
        $this->postJson('/perangkat/loker/A-01/status', ['door' => 'closed'])->assertUnauthorized();
        $this->device()->getJson('/perangkat/loker/ZZ-99')->assertNotFound();

        config(['locker.device_key' => '']); // tanpa kunci terkonfigurasi, endpoint tertutup untuk semua
        $this->withHeaders(['X-Device-Key' => ''])->getJson('/perangkat/loker/A-01')->assertUnauthorized();
    }

    public function test_poll_returns_the_command_and_marks_the_device_online(): void
    {
        $this->locker('open');
        $this->device()->getJson('/perangkat/loker/A-01')
            ->assertOk()->assertJson(['door' => 'open', 'unlock_seconds' => 8])->assertJsonStructure(['server_time']);
        $this->assertNotNull(DB::table('lockers')->value('last_seen_at'));
    }

    public function test_an_open_door_is_locked_automatically_after_the_timeout(): void
    {
        $this->locker('open', now()->subSeconds(45)->toDateTimeString());
        $this->device()->getJson('/perangkat/loker/A-01')->assertJson(['door' => 'closed']);
        $this->assertDatabaseHas('lockers', ['id' => 1, 'door_status' => 'closed']);
        $this->assertDatabaseHas('activity_logs', ['locker_id' => 1, 'action' => 'pintu loker dikunci (otomatis)']);
    }

    public function test_a_recently_opened_door_stays_open_and_auto_lock_can_be_disabled(): void
    {
        $this->locker('open', now()->subSeconds(5)->toDateTimeString());
        $this->device()->getJson('/perangkat/loker/A-01')->assertJson(['door' => 'open']);

        DB::table('lockers')->update(['updated_at' => now()->subHour()->toDateTimeString()]);
        config(['locker.auto_lock_seconds' => 0]); // mode manual murni
        $this->device()->getJson('/perangkat/loker/A-01')->assertJson(['door' => 'open']);
    }

    public function test_device_report_of_a_closed_door_syncs_the_server(): void
    {
        $this->locker('open', now()->subSeconds(10)->toDateTimeString());
        $this->device()->postJson('/perangkat/loker/A-01/status', ['door' => 'closed'])->assertOk()->assertJson(['door' => 'closed']);
        $this->assertDatabaseHas('lockers', ['id' => 1, 'door_status' => 'closed']);
        $this->assertDatabaseHas('activity_logs', ['locker_id' => 1, 'action' => 'pintu loker dikunci (perangkat)']);
    }

    public function test_a_stale_closed_report_does_not_cancel_a_command_that_was_just_sent(): void
    {
        $this->locker('open', now()->toDateTimeString()); // admin baru menekan Buka
        $this->device()->postJson('/perangkat/loker/A-01/status', ['door' => 'closed'])->assertJson(['door' => 'open']);
        $this->assertDatabaseHas('lockers', ['id' => 1, 'door_status' => 'open']);
    }

    public function test_an_unexpected_open_door_is_logged_without_changing_the_command(): void
    {
        $this->locker('closed');
        $this->device()->postJson('/perangkat/loker/A-01/status', ['door' => 'open'])->assertJson(['door' => 'closed']);
        $this->assertDatabaseHas('activity_logs', ['locker_id' => 1, 'action' => 'pintu loker terbuka tanpa perintah (perangkat)']);
    }

    public function test_report_is_validated_and_can_flag_a_sensor_error(): void
    {
        $this->locker('closed', null, 'offline');
        $this->device()->postJson('/perangkat/loker/A-01/status', ['door' => 'setengah'])->assertUnprocessable();
        $this->device()->postJson('/perangkat/loker/A-01/status', ['door' => 'closed', 'sensor' => 'error'])->assertOk();
        $this->assertDatabaseHas('lockers', ['id' => 1, 'sensor_status' => 'error']);

        DB::table('lockers')->update(['sensor_status' => 'offline']);
        $this->device()->getJson('/perangkat/loker/A-01'); // alat hidup lagi
        $this->assertDatabaseHas('lockers', ['id' => 1, 'sensor_status' => 'online']);
    }

    public function test_device_endpoints_are_exempt_from_csrf_but_nothing_else_is(): void
    {
        // Tes HTTP mematikan CSRF otomatis, jadi pengecualiannya diperiksa langsung pada konfigurasi middleware.
        $never = (new \ReflectionProperty(PreventRequestForgery::class, 'neverVerify'))->getValue();
        $this->assertContains('perangkat/*', $never);
        $this->assertCount(1, $never);
    }

    public function test_admin_is_told_when_the_device_is_offline(): void
    {
        $admin = User::create(['id' => (string) Str::uuid(), 'name' => 'Admin', 'role' => 'admin', 'email' => 'admin@example.test']);
        $this->locker('closed');
        DB::table('borrowings')->insert(['id' => 1, 'user_id' => $admin->id, 'unit_id' => 1, 'locker_id' => 1, 'status' => 'active', 'due_date' => today()->addWeek()->toDateString()]);

        $this->actingAs($admin)->post('/admin/lockers/1/door', ['door' => 'open'])
            ->assertSessionHas('success', fn ($m) => str_contains($m, 'belum terhubung'));

        $this->device()->getJson('/perangkat/loker/A-01'); // perangkat online
        $this->actingAs($admin)->post('/admin/lockers/1/door', ['door' => 'closed'])
            ->assertSessionHas('success', fn ($m) => ! str_contains($m, 'belum terhubung'));
    }
}
