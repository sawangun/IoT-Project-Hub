<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\LockerAccess;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class BorrowingJourneyTest extends TestCase
{
    public function test_student_can_save_a_project_borrow_a_unit_collect_it_and_return_it(): void
    {
        Storage::fake('public');
        DB::statement("ATTACH DATABASE ':memory:' AS hub_private");
        DB::unprepared('
            CREATE TABLE hub_private.loan_files (
                borrowing_id INTEGER PRIMARY KEY, identity_file TEXT NOT NULL, letter TEXT,
                submitted_at TEXT DEFAULT CURRENT_TIMESTAMP
            );
            CREATE TABLE profiles (id TEXT PRIMARY KEY, name TEXT, email TEXT, role TEXT, nim TEXT, phone TEXT, is_verified INTEGER);
            CREATE TABLE projects (id INTEGER PRIMARY KEY, title TEXT, description TEXT, difficulty TEXT, status TEXT, created_at TEXT, creator_id TEXT);
            CREATE TABLE hardware_units (id INTEGER PRIMARY KEY, project_id INTEGER, serial_code TEXT, condition TEXT, status TEXT);
            CREATE TABLE lockers (id INTEGER PRIMARY KEY, code TEXT, status TEXT, door_status TEXT NOT NULL DEFAULT \'closed\', updated_at TEXT);
            CREATE TABLE activity_logs (id INTEGER PRIMARY KEY, user_id TEXT, locker_id INTEGER, action TEXT, created_at TEXT);
            CREATE TABLE notifications (id INTEGER PRIMARY KEY, user_id TEXT, type TEXT, message TEXT, is_read INTEGER, created_at TEXT);
            CREATE TABLE borrowings (id INTEGER PRIMARY KEY, user_id TEXT, unit_id INTEGER, locker_id INTEGER, approved_by TEXT,
                purpose TEXT, activity_type TEXT, status TEXT, start_date TEXT, due_date TEXT, picked_up_at TEXT, returned_at TEXT,
                return_photo_path TEXT, return_photo_taken_at TEXT, return_condition TEXT, return_checklist TEXT, return_notes TEXT,
                created_at TEXT, updated_at TEXT);
            CREATE TABLE qr_tokens (id INTEGER PRIMARY KEY, borrowing_id INTEGER, token TEXT, expires_at TEXT, status TEXT, created_at TEXT);
            CREATE TABLE saved_projects (user_id TEXT, project_id INTEGER, saved_at TEXT, PRIMARY KEY(user_id, project_id));
        ');
        $student = User::create(['id' => (string) Str::uuid(), 'name' => 'Mahasiswa', 'role' => 'mahasiswa', 'email' => 'student@student.unsap.ac.id', 'nim' => '2201001', 'phone' => '081200000001']);
        $other = User::create(['id' => (string) Str::uuid(), 'name' => 'Mahasiswa Lain', 'role' => 'mahasiswa', 'email' => 'other@student.unsap.ac.id', 'nim' => '2201002', 'phone' => '081200000002']);
        $admin = User::create(['id' => (string) Str::uuid(), 'name' => 'Admin', 'role' => 'admin', 'email' => 'admin@example.test']);
        DB::table('projects')->insert(['id' => 1, 'title' => 'Sensor udara', 'difficulty' => 'pemula', 'status' => 'published']);
        DB::table('hardware_units')->insert(['id' => 3, 'project_id' => 1, 'serial_code' => 'LAB-3', 'condition' => 'baik', 'status' => 'available']);
        DB::table('lockers')->insert(['id' => 1, 'code' => 'A-01', 'status' => 'available']);

        $this->actingAs($student)->get('/projects')->assertOk()->assertSee(route('projects.like', 1));
        $this->post('/projects/1/like')->assertRedirect();
        $this->get('/projects/1')->assertOk()->assertSee('Tersimpan');
        $form = route('borrow.create', ['project' => 1, 'unit' => 3]);
        $this->get('/peminjaman?tab=tersedia')->assertOk()->assertSee($form);
        $this->get($form)->assertOk()->assertSee('LAB-3');
        $this->post('/peminjaman/ajukan/1', [
            'unit_id' => 3, 'activity_type' => 'riset', 'purpose' => 'Pengamatan kualitas udara',
            'due_date' => now()->addWeek()->toDateString(), 'agree' => 1,
            'identity_file' => UploadedFile::fake()->image('ktm.jpg'),
        ])->assertRedirect(route('borrow.ticket', 1));
        $this->get('/peminjaman/1/tiket')->assertOk()->assertSee('menunggu pemeriksaan');
        $this->actingAs($admin)->post('/admin/borrowing-approval/1/approve')->assertRedirect();
        $token = DB::table('qr_tokens')->value('token');
        $this->actingAs($student)->get('/peminjaman/1/tiket')->assertOk()->assertSee('LK1.1.')->assertDontSee($token); // rahasia tidak pernah dikirim ke browser
        // QR dinamis: kode berganti tiap 30 detik, jadi yang dipindai adalah kode turunan, bukan token mentah.
        $code = LockerAccess::code(1, $token);
        $this->actingAs($admin)->post('/admin/qr-codes', ['token' => $token])->assertSessionHas('error');
        $this->post('/admin/qr-codes', ['token' => $code])->assertSessionHas('success');
        $this->post('/admin/qr-codes', ['token' => $code])->assertSessionHas('error');
        $this->assertDatabaseHas('borrowings', ['id' => 1, 'status' => 'active']);
        $this->assertDatabaseHas('lockers', ['id' => 1, 'door_status' => 'open']);

        // Admin menutup pintu dari halaman smart locker.
        $this->post('/admin/lockers/1/door', ['door' => 'closed'])->assertRedirect();
        $this->assertDatabaseHas('lockers', ['id' => 1, 'door_status' => 'closed']);

        // Pengembalian: peminjam TIDAK bisa membuka loker sendiri; petugas yang membukanya dari panel admin.
        $this->actingAs($student)->get('/peminjaman/1/pengembalian')->assertOk()->assertSee('Minta petugas membuka loker');
        $this->post('/peminjaman/1/pintu-pengembalian', ['door' => 'open'])->assertNotFound();
        $this->post('/admin/lockers/1/door', ['door' => 'open'])->assertRedirectToRoute('dashboard'); // bukan admin
        $this->assertDatabaseHas('lockers', ['id' => 1, 'door_status' => 'closed']);
        $this->actingAs($other)->post('/admin/lockers/1/door', ['door' => 'open']);
        $this->assertDatabaseHas('lockers', ['id' => 1, 'door_status' => 'closed']);
        $this->actingAs($admin)->post('/admin/lockers/1/door', ['door' => 'open'])->assertRedirect();
        $this->assertDatabaseHas('lockers', ['id' => 1, 'door_status' => 'open']);
        $this->actingAs($student)->get('/peminjaman/1/pengembalian')->assertOk()->assertSee('Petugas sudah membuka pintu loker');
        $this->post('/peminjaman/1/kembalikan', [
            'return_photo' => UploadedFile::fake()->image('bukti.jpg'), 'camera_captured' => '1',
            'return_condition' => 'baik', 'return_checklist' => array_fill_keys([
                'locker_placed', 'cables_arranged', 'components_complete', 'power_safe',
            ], '1'),
        ])->assertRedirect(route('borrow.index'));
        $this->assertDatabaseHas('hardware_units', ['id' => 3, 'status' => 'available']);
        $this->assertDatabaseHas('lockers', ['id' => 1, 'status' => 'available', 'door_status' => 'closed']);
        $this->get('/peminjaman/1/tiket')->assertOk()->assertSee('Perangkat sudah dikembalikan');
        Storage::disk('public')->assertExists(DB::table('borrowings')->value('return_photo_path'));
    }
}
