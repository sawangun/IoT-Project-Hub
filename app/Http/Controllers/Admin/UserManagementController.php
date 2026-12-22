<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;

class UserManagementController extends Controller
{
    private function userRows()
    {
        return DB::table('profiles as p')
            ->leftJoin('borrowings as b','b.user_id','=','p.id')
            ->leftJoin('projects as pr','pr.creator_id','=','p.id')
            ->select('p.id','p.name','p.email','p.nim','p.phone','p.role','p.is_verified',
                DB::raw('COUNT(DISTINCT b.id) as borrowing_count'),
                DB::raw('COUNT(DISTINCT pr.id) as project_count'))
            ->groupBy('p.id','p.name','p.email','p.nim','p.phone','p.role','p.is_verified')
            ->orderByDesc('p.created_at')->get()->map(fn($u)=>[
                'id'=>$u->id,'initial'=>strtoupper(substr($u->name ?? 'U',0,2)),
                'name'=>$u->name,'identity'=>$u->nim ?: '—','role'=>ucfirst($u->role),
                'program'=>'—','semester'=>'—','rfid'=>'Belum terdaftar',
                'locker'=>'Akses sesuai status akun','project'=>'—',
                'project_meta'=>$u->project_count.' proyek terdaftar',
                'status'=>$u->is_verified ? 'Terverifikasi' : 'Belum verifikasi',
                'email'=>$u->email,'phone'=>$u->phone ?: '—','advisor'=>'—',
                'borrowing_count'=>(int)$u->borrowing_count,
            ]);
    }

    public function index(): View
    {
        $users=$this->userRows();
        return view('admin.users.index',[
            'users'=>$users,'totalUsers'=>$users->count(),
            'verifiedUsers'=>DB::table('profiles')->where('is_verified',true)->count(),
            'researchProjects'=>DB::table('projects')->whereIn('status',['pending','published'])->count(),
            'overdueBorrowings'=>DB::table('borrowings')->where('status','overdue')->count(),
            'studentUsers'=>DB::table('profiles')->where('role','mahasiswa')->count(),
            'lecturerUsers'=>DB::table('profiles')->where('role','dosen')->count(),
            'generalUsers'=>DB::table('profiles')->where('role','umum')->count(),
            'adminUsers'=>DB::table('profiles')->where('role','admin')->count(),
        ]);
    }

    public function create(): View { return view('admin.users.create'); }

    public function store(Request $request)
    {
        $data=$request->validate([
            'name'=>['required','string','max:120'],
            'identity'=>['nullable','string','max:50'],
            'email'=>['required','email','max:160'],
            'phone'=>['nullable','string','max:30'],
            'role'=>['required','in:mahasiswa,dosen,umum'],
            'password'=>['required','string','min:8','max:72'],
        ]);
        $url=rtrim((string)config('services.supabase.url'),'/');
        $serviceKey=(string)config('services.supabase.service_role_key');
        abort_if(!$url || !$serviceKey,503,'SUPABASE_URL dan SUPABASE_SERVICE_ROLE_KEY harus diatur untuk membuat akun dari admin.');
        $response=Http::withHeaders([
            'apikey'=>$serviceKey,'Authorization'=>'Bearer '.$serviceKey,
            'Accept'=>'application/json','Content-Type'=>'application/json',
        ])->timeout(20)->post($url.'/auth/v1/admin/users',[
            'email'=>$data['email'],'password'=>$data['password'],'email_confirm'=>true,
            'user_metadata'=>[
                'name'=>$data['name'],'nim'=>$data['identity'] ?? '',
                'phone'=>$data['phone'] ?? '','role'=>$data['role'],
            ],
        ]);
        if(!$response->successful()){
            return back()->withErrors(['email'=>$response->json('msg') ?? $response->json('message') ?? 'Supabase Auth gagal membuat akun.'])
                ->withInput($request->except('password'));
        }
        return redirect()->route('admin.users.index')->with('success','Akun berhasil dibuat melalui Supabase Auth. Profil dibuat otomatis oleh trigger database.');
    }

    public function show(string $user): View
    {
        $profile=DB::table('profiles')->where('id',$user)->first();
        abort_if(!$profile,404);
        $borrowings=DB::table('borrowings')->where('user_id',$user)->orderByDesc('created_at')->limit(10)->get();
        $projects=DB::table('projects')->where('creator_id',$user)->orderByDesc('created_at')->limit(10)->get();
        $row=[
            'id'=>$profile->id,'initial'=>strtoupper(substr($profile->name ?? 'U',0,2)),
            'name'=>$profile->name,'identity'=>$profile->nim ?: '—','role'=>ucfirst($profile->role),
            'program'=>'—','semester'=>'—','rfid'=>'Belum terdaftar','locker'=>'Akses sesuai status akun',
            'project'=>$projects->first()->title ?? 'Belum ada proyek','project_meta'=>$projects->count().' proyek',
            'status'=>$profile->is_verified ? 'Terverifikasi' : 'Belum verifikasi',
            'email'=>$profile->email,'phone'=>$profile->phone ?: '—','advisor'=>'—',
            'borrowing_count'=>$borrowings->count(),'borrowings'=>$borrowings,'projects'=>$projects,
        ];
        return view('admin.users.show',['user'=>$row]);
    }

    public function profile(): View { return view('admin.profile'); }

    public function help(): View
    {
        $databaseConnected = false;
        $hasLockers = false;
        $hasHeartbeat = false;
        $lockerTotal = 0;
        $lockerOnline = 0;
        $overdueBorrowings = 0;
        $ticketTableReady = false;
        $ticketStats = ['open' => 0, 'in_progress' => 0, 'resolved' => 0, 'closed' => 0];
        $tickets = collect();

        try {
            DB::select('select 1');
            $databaseConnected = true;

            $hasLockers = Schema::hasTable('lockers');
            $hasHeartbeat = $hasLockers && Schema::hasColumn('lockers', 'last_seen_at');
            if ($hasLockers) {
                $lockerTotal = DB::table('lockers')->count();
                if ($hasHeartbeat) {
                    $lockerOnline = DB::table('lockers')
                        ->whereNotNull('last_seen_at')
                        ->where('last_seen_at', '>=', now()->subSeconds((int) config('locker.offline_after_seconds', 60)))
                        ->count();
                }
            }

            if (Schema::hasTable('borrowings')) {
                $overdueBorrowings = DB::table('borrowings')->where('status', 'overdue')->count();
            }

            $ticketTableReady = Schema::hasTable('admin_help_tickets');
            if ($ticketTableReady) {
                foreach (DB::table('admin_help_tickets')
                    ->select('status', DB::raw('COUNT(*) as total'))
                    ->groupBy('status')->get() as $row) {
                    if (array_key_exists($row->status, $ticketStats)) {
                        $ticketStats[$row->status] = (int) $row->total;
                    }
                }

                $tickets = DB::table('admin_help_tickets as t')
                    ->leftJoin('profiles as p', 'p.id', '=', 't.reported_by')
                    ->select('t.*', 'p.name as reporter_name', 'p.email as reporter_email')
                    ->orderByDesc('t.created_at')->limit(20)->get();
            }
        } catch (\\Throwable $exception) {
            report($exception);
        }

        $adminWhatsappNumber = preg_replace('/\\\\D+/', '', (string) config('services.admin_whatsapp', ''));
        $adminWhatsappUrl = $adminWhatsappNumber !== ''
            ? 'https://wa.me/' . $adminWhatsappNumber . '?text=' . rawurlencode('Halo Admin Sawangun, saya membutuhkan bantuan terkait IoT Hub.')
            : null;
        $adminSupportHours = trim((string) config('services.admin_support_hours', ''));

        // These values mirror the current implementation:
        // ApprovalController issues a 24-hour token; LockerAccess rotates the visual QR every 30 seconds.
        $qrTokenLifetimeHours = 24;
        $qrRefreshSeconds = 30;
        $offlineAfterSeconds = (int) config('locker.offline_after_seconds', 60);

        return view('admin.help', compact(
            'databaseConnected',
            'hasLockers',
            'hasHeartbeat',
            'lockerTotal',
            'lockerOnline',
            'ticketTableReady',
            'ticketStats',
            'tickets',
            'adminWhatsappNumber',
            'adminWhatsappUrl',
            'adminSupportHours',
            'qrTokenLifetimeHours',
            'qrRefreshSeconds',
            'offlineAfterSeconds',
            'overdueBorrowings'
        ));
    }

    public function downloadHelpDocument(string $document)
    {
        $documents = [
            'borrowings' => ['ADMIN_BORROWINGS_GUIDE.md', 'Panduan-Admin-Peminjaman.md'],
            'hardware-units' => ['ADMIN_HARDWARE_UNITS_GUIDE.md', 'Panduan-Unit-Perangkat.md'],
            'inventory' => ['ADMIN_INVENTORY_GUIDE.md', 'Panduan-Inventaris.md'],
            'smart-locker' => ['PANDUAN_ESP32_LOKER.md', 'Panduan-Smart-Locker-ESP32.md'],
            'qr-meldapay' => ['PANDUAN_QR_MELDAPAY.md', 'Panduan-QR-dan-Meldapay.md'],
            'telegram-orders' => ['PANDUAN_TELEGRAM_PESANAN.md', 'Panduan-Integrasi-Telegram-Pesanan.md'],
        ];

        abort_unless(isset($documents[$document]), 404);
        [$file, $downloadName] = $documents[$document];
        $path = base_path($file);
        abort_unless(is_file($path), 404, 'Dokumentasi tidak ditemukan di server.');

        return response()->download($path, $downloadName, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function storeHelpTicket(Request $request): RedirectResponse
    {
        abort_unless(Schema::hasTable('admin_help_tickets'), 503,
            'Tabel tiket bantuan belum tersedia. Jalankan migration admin_help_tickets terlebih dahulu.');

        $data = $request->validate([
            'category' => ['required', 'in:locker,borrowing,project,purchase,account,other'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'device_reference' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $ticketId = DB::table('admin_help_tickets')->insertGetId([
            'reported_by' => auth()->id(),
            'category' => $data['category'],
            'priority' => $data['priority'],
            'device_reference' => $data['device_reference'] ?? null,
            'description' => $data['description'],
            'status' => 'open',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->to(route('admin.help') . '#tickets')
            ->with('success', 'Tiket bantuan #' . $ticketId . ' berhasil dikirim.');
    }

    public function updateHelpTicket(Request $request, int $ticket): RedirectResponse
    {
        abort_unless(Schema::hasTable('admin_help_tickets'), 503);

        $data = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved,closed'],
            'admin_response' => ['nullable', 'string', 'max:3000'],
        ]);

        $existing = DB::table('admin_help_tickets')->where('id', $ticket)->first();
        abort_if(!$existing, 404, 'Tiket bantuan tidak ditemukan.');

        $update = [
            'status' => $data['status'],
            'handled_by' => auth()->id(),
            'updated_at' => now(),
        ];
        if (array_key_exists('admin_response', $data)) {
            $update['admin_response'] = $data['admin_response'];
        }
        $update['resolved_at'] = in_array($data['status'], ['resolved', 'closed'], true)
            ? ($existing->resolved_at ?: now())
            : null;

        DB::table('admin_help_tickets')->where('id', $ticket)->update($update);

        return redirect()->to(route('admin.help') . '#tickets')
            ->with('success', 'Status tiket bantuan #' . $ticket . ' berhasil diperbarui.');
    }
}
