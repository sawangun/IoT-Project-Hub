<?php

namespace App\Http\Controllers;

use App\Services\Meldapay;
use App\Support\HubStats;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class UserPortalController extends Controller
{
    private function profileId(): ?string
    {
        $email = auth()->user()?->email;
        if (! $email || ! Schema::hasTable('profiles')) return null;
        return DB::table('profiles')->where('email', $email)->value('id');
    }

    public function dashboard(): View
    {
        $count = fn (string $table, ?callable $query = null) => Schema::hasTable($table)
            ? (($builder = DB::table($table)) && $query ? $query($builder) : DB::table($table)->count())
            : 0;

        $publishedProjects = Schema::hasTable('projects')
            ? HubStats::withProjectStats(DB::table('projects')->where('status', 'published')->select('projects.*'))
                ->orderByDesc('created_at')->limit(4)->get()
            : collect();
        // Proyek terpopuler: paling banyak disimpan, lalu paling banyak dilihat.
        $popularProjects = Schema::hasTable('projects')
            ? HubStats::withProjectStats(DB::table('projects')->where('status', 'published')->select('projects.*'))
                ->orderByDesc('saves_count')->orderByDesc('views_count')->orderByDesc('created_at')->limit(3)->get()
            : collect();
        // Proyek yang disimpan pengguna ini (terbaru dulu) beserta totalnya.
        $savedProjects = collect();
        $savedCount = HubStats::savedCountFor(auth()->id());
        if ($savedCount > 0) {
            $savedQuery = DB::table('projects as p')
                ->join('saved_projects as sp', 'sp.project_id', '=', 'p.id')
                ->where('sp.user_id', auth()->id())->where('p.status', 'published')
                ->select('p.*', 'sp.saved_at');
            $savedProjects = HubStats::withProjectStats($savedQuery, 'p')->orderByDesc('sp.saved_at')->limit(3)->get();
        }
        $topItems = $this->topPurchasedItems(4);
        $availableUnits = Schema::hasTable('hardware_units') ? DB::table('hardware_units')->where('status', 'available')->count() : 0;
        $availableLockers = Schema::hasTable('lockers') ? DB::table('lockers')->where('status', 'available')->count() : 0;
        $profileId = $this->profileId();
        $myBorrowings = collect();
        $myBorrowingCount = 0;
        $activeBorrowingCount = 0;
        $unreadNotifications = 0;

        if ($profileId && Schema::hasTable('borrowings')) {
            $myBorrowingCount = DB::table('borrowings')->where('user_id', $profileId)->count();
            $activeBorrowingCount = DB::table('borrowings')->where('user_id', $profileId)->whereIn('status', ['approved', 'active', 'overdue'])->count();
            $myBorrowings = DB::table('borrowings as b')
                ->leftJoin('hardware_units as hu', 'hu.id', '=', 'b.unit_id')
                ->leftJoin('projects as p', 'p.id', '=', 'hu.project_id')
                ->leftJoin('lockers as l', 'l.id', '=', 'b.locker_id')
                ->where('b.user_id', $profileId)
                ->select('b.*', 'p.title as project_title', 'hu.serial_code', 'l.code as locker_code')
                ->orderByDesc('b.created_at')->limit(3)->get();
        }
        if ($profileId && Schema::hasTable('notifications')) {
            $unreadNotifications = DB::table('notifications')->where('user_id', $profileId)->where('is_read', false)->count();
        }

        return view('dashboard.index', [
            'publishedProjects' => $publishedProjects,
            'projectCount' => $count('projects', fn ($q) => $q->where('status', 'published')->count()),
            'componentCount' => $count('components'),
            'kitCount' => $count('kits'),
            'availableUnits' => $availableUnits,
            'availableLockers' => $availableLockers,
            'myBorrowingCount' => $myBorrowingCount,
            'activeBorrowingCount' => $activeBorrowingCount,
            'myBorrowings' => $myBorrowings,
            'unreadNotifications' => $unreadNotifications,
            'popularProjects' => $popularProjects,
            'savedProjects' => $savedProjects,
            'savedCount' => $savedCount,
            'topItems' => $topItems,
            'profileReady' => (bool) $profileId,
        ]);
    }

    public function catalog(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', 'semua');
        $kits = collect();
        $components = collect();

        if (Schema::hasTable('kits') && Schema::hasTable('projects')) {
            $kitsQuery = DB::table('kits as k')->join('projects as p', 'p.id', '=', 'k.project_id')
                ->where('p.status', 'published')
                ->select('k.*', 'p.id as project_id', 'p.title as project_title', 'p.difficulty', 'p.description as project_description');
            $kits = $kitsQuery->orderBy('k.name')->get();
        }
        if (Schema::hasTable('components')) {
            $components = DB::table('components')->orderBy('name')->get();
        }

        // Berapa kali tiap kit/komponen dibeli (pesanan yang sudah dibayar).
        $kitBuys = HubStats::purchaseCounts('kit_id');
        $componentBuys = HubStats::purchaseCounts('component_id');
        $kits = $kits->map(function ($k) use ($kitBuys) { $k->purchase_count = $kitBuys[$k->id] ?? 0; return $k; });
        $components = $components->map(function ($c) use ($componentBuys) { $c->purchase_count = $componentBuys[$c->id] ?? 0; return $c; });

        return view('catalog.index', compact('kits', 'components', 'q', 'type'));
    }

    /** Kit & komponen yang paling sering dibeli, untuk beranda. */
    private function topPurchasedItems(int $limit): \Illuminate\Support\Collection
    {
        $rows = collect();
        if (Schema::hasTable('kits')) {
            $buys = HubStats::purchaseCounts('kit_id');
            if ($buys) {
                DB::table('kits')->whereIn('id', array_keys($buys))->get(['id', 'name', 'price'])
                    ->each(fn ($k) => $rows->push((object) ['type' => 'Kit', 'name' => $k->name, 'price' => (float) $k->price, 'buys' => $buys[$k->id]]));
            }
        }
        if (Schema::hasTable('components')) {
            $buys = HubStats::purchaseCounts('component_id');
            if ($buys) {
                DB::table('components')->whereIn('id', array_keys($buys))->get(['id', 'name', 'price'])
                    ->each(fn ($c) => $rows->push((object) ['type' => 'Komponen', 'name' => $c->name, 'price' => (float) $c->price, 'buys' => $buys[$c->id]]));
            }
        }
        return $rows->sortByDesc('buys')->take($limit)->values();
    }

    public function borrowings(): View
    {
        $profileId = $this->profileId();
        $borrowings = collect();
        $availableUnits = collect();
        $lockerStats = ['total' => 0, 'available' => 0, 'occupied' => 0, 'maintenance' => 0, 'offline' => 0];

        if (Schema::hasTable('lockers')) {
            foreach (DB::table('lockers')->select('status', DB::raw('count(*) as aggregate'))->groupBy('status')->get() as $row) {
                $lockerStats['total'] += (int) $row->aggregate;
                if (array_key_exists($row->status, $lockerStats)) $lockerStats[$row->status] = (int) $row->aggregate;
            }
        }
        if ($profileId && Schema::hasTable('borrowings')) {
            $borrowings = DB::table('borrowings as b')
                ->leftJoin('hardware_units as hu', 'hu.id', '=', 'b.unit_id')
                ->leftJoin('projects as p', 'p.id', '=', 'hu.project_id')
                ->leftJoin('lockers as l', 'l.id', '=', 'b.locker_id')
                ->where('b.user_id', $profileId)
                ->whereIn('b.status', ['pending', 'approved', 'active', 'overdue', 'rejected'])
                ->select('b.*', 'hu.serial_code', 'p.title as project_title', 'l.code as locker_code')
                ->orderByDesc('b.created_at')->get();
        }
        $selectedProjectId = request()->integer('project_id') ?: null;
        if (Schema::hasTable('hardware_units') && Schema::hasTable('projects')) {
            $availableQuery = DB::table('hardware_units as hu')->join('projects as p', 'p.id', '=', 'hu.project_id')
                ->where('hu.status', 'available')->where('p.status', 'published')
                ->select('hu.id', 'hu.serial_code', 'hu.condition', 'p.id as project_id', 'p.title', 'p.difficulty');
            if ($selectedProjectId) $availableQuery->where('p.id', $selectedProjectId);
            $availableUnits = $availableQuery->orderBy('p.title')->get();
        }

        return view('borrow.index', [
            'borrowings' => $borrowings,
            'availableUnits' => $availableUnits,
            'lockerStats' => $lockerStats,
            'profileId' => $profileId,
            'showAvailableUnits' => request()->query('tab') === 'tersedia',
            'selectedProjectId' => $selectedProjectId,
        ]);
    }


    public function createBorrowing(int $project): View
    {
        $profileId = $this->profileId();
        abort_unless($profileId, 403, 'Profil akun kampus belum terhubung. Lengkapi profil sebelum mengajukan peminjaman.');
        abort_unless(Schema::hasTable('projects') && Schema::hasTable('hardware_units'), 503, 'Data proyek dan perangkat belum tersedia.');
        $projectData = DB::table('projects')->where('id', $project)->where('status', 'published')->first();
        abort_if(!$projectData, 404);
        $units = DB::table('hardware_units')
            ->where('project_id', $project)
            ->where('status', 'available')
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('borrowings as open_request')
                    ->whereColumn('open_request.unit_id', 'hardware_units.id')
                    ->whereIn('open_request.status', ['pending', 'approved', 'active', 'overdue']);
            })
            ->orderBy('serial_code')
            ->get();
        $profile = DB::table('profiles')->where('id', $profileId)->first();
        return view('borrow.application', compact('projectData', 'units', 'profile'));
    }

    public function submitBorrowing(Request $request, int $project): RedirectResponse
    {
        $profileId = $this->profileId();
        abort_unless($profileId, 403, 'Profil akun kampus belum terhubung.');
        abort_unless(Schema::hasTable('borrowings') && Schema::hasTable('hardware_units'), 503, 'Fitur peminjaman belum tersedia.');
        \App\Support\LoanFiles::assertStorageReady();
        abort_unless(DB::table('projects')->where('id', $project)->where('status', 'published')->exists(), 404);
        $data = $request->validate([
            'unit_id' => ['required', 'integer'],
            'purpose' => ['required', 'string', 'min:10', 'max:1000'],
            'activity_type' => ['required', 'in:tugas_akhir,praktikum,riset,eksplorasi'],
            'due_date' => ['required', 'date', 'after_or_equal:tomorrow', 'before_or_equal:'.now()->addDays(30)->toDateString()],
            'agree' => ['accepted'],
        ]);
        $borrowingId = DB::transaction(function () use ($request, $profileId, $data, $project) {
            // Serialize requests for the same physical unit. A pending request also
            // reserves the unit logically, even before an admin approves it.
            $unit = DB::table('hardware_units')
                ->where('id', $data['unit_id'])
                ->where('project_id', $project)
                ->lockForUpdate()
                ->first();

            abort_unless($unit && $unit->status === 'available', 422,
                'Unit yang dipilih sudah tidak tersedia. Silakan muat ulang halaman.');

            $hasOpenRequest = DB::table('borrowings')
                ->where('unit_id', $unit->id)
                ->whereIn('status', ['pending', 'approved', 'active', 'overdue'])
                ->exists();

            abort_if($hasOpenRequest, 422,
                'Unit sedang diajukan atau dipinjam pengguna lain. Silakan pilih unit berbeda.');

            $values = [
                'user_id' => $profileId, 'unit_id' => $unit->id, 'status' => 'pending',
                'start_date' => now()->toDateString(), 'due_date' => $data['due_date'],
                'created_at' => now(), 'updated_at' => now(),
            ];
            if (Schema::hasColumn('borrowings', 'purpose')) $values['purpose'] = $data['purpose'];
            if (Schema::hasColumn('borrowings', 'activity_type')) $values['activity_type'] = $data['activity_type'];
            $id = DB::table('borrowings')->insertGetId($values);
            \App\Support\LoanFiles::save($request, $id);
            return $id;
        });
        return redirect()->route('borrow.ticket', $borrowingId)->with('submitted', true);
    }

    public function borrowingTicket(int $borrowing): View
    {
        $profileId = $this->profileId();
        abort_unless($profileId && Schema::hasTable('borrowings'), 403);
        \App\Support\LoanFiles::assertStorageReady();
        $loan = DB::table('borrowings as b')
            ->join('hardware_units as hu', 'hu.id', '=', 'b.unit_id')
            ->join('projects as p', 'p.id', '=', 'hu.project_id')
            ->leftJoin('lockers as l', 'l.id', '=', 'b.locker_id')
            ->leftJoin('qr_tokens as q', 'q.borrowing_id', '=', 'b.id')
            ->where('b.id', $borrowing)->where('b.user_id', $profileId)
            ->select('b.*', 'hu.serial_code', 'p.title as project_title', 'l.code as locker_code', 'q.token', 'q.expires_at as qr_expires_at', 'q.status as qr_status')->first();
        abort_if(!$loan, 404);
        $hasDocuments = $loan->status === 'pending' && DB::table('hub_private.loan_files')->where('borrowing_id', $borrowing)->exists();
        return view('borrow.ticket', compact('loan','hasDocuments'));
    }

    public function documents(Request $request, int $borrowing): RedirectResponse
    {
        \App\Support\LoanFiles::assertStorageReady();
        DB::transaction(function () use ($request, $borrowing) {
            $loan = DB::table('borrowings')->where('id',$borrowing)->where('user_id',$this->profileId())
                ->where('status','pending')->lockForUpdate()->first();
            abort_unless($loan,404);
            abort_if(DB::table('hub_private.loan_files')->where('borrowing_id',$borrowing)->exists(),409);
            \App\Support\LoanFiles::save($request,$borrowing);
        });
        return back()->with('success','Dokumen diterima.');
    }

    public function returnForm(int $borrowing): View|RedirectResponse
    {
        $profileId = $this->profileId();
        abort_unless($profileId && Schema::hasTable('borrowings'), 403);

        $loan = DB::table('borrowings as b')
            ->join('hardware_units as hu', 'hu.id', '=', 'b.unit_id')
            ->join('projects as p', 'p.id', '=', 'hu.project_id')
            ->leftJoin('lockers as l', 'l.id', '=', 'b.locker_id')
            ->where('b.id', $borrowing)
            ->where('b.user_id', $profileId)
            ->select('b.*', 'hu.serial_code', 'hu.condition as unit_condition', 'p.title as project_title', 'l.code as locker_code', 'l.door_status')
            ->first();

        abort_unless($loan, 404);
        abort_unless(in_array($loan->status, ['active', 'overdue'], true), 403, 'Form pengembalian hanya tersedia untuk peminjaman yang sedang aktif.');

        if (! empty($loan->return_photo_path)) {
            return redirect()->route('borrow.ticket', $borrowing);
        }

        return view('borrow.return', compact('loan'));
    }

    /**
     * Catat bukti pengembalian. Foto wajib berasal dari kamera browser,
     * sedangkan waktu pada server menjadi timestamp resmi pencatatan.
     */
    public function returnBorrowing(Request $request, int $borrowing): RedirectResponse
    {
        $profileId = $this->profileId();
        abort_unless($profileId, 403, 'Profil akun kampus belum terhubung.');
        abort_unless(Schema::hasTable('borrowings') && Schema::hasTable('hardware_units'), 503, 'Data peminjaman belum tersedia.');

        foreach (['return_photo_path', 'return_photo_taken_at', 'return_condition', 'return_checklist', 'return_notes'] as $column) {
            abort_unless(Schema::hasColumn('borrowings', $column), 503, 'Kolom bukti pengembalian belum tersedia. Jalankan SQL penambahan kolom yang disertakan pada paket aplikasi.');
        }

        $data = $request->validate([
            'return_photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:8192'],
            'camera_captured' => ['required', 'in:1'],
            'return_condition' => ['required', 'in:baik,perlu_perbaikan,rusak'],
            'return_checklist' => ['required', 'array', 'min:4'],
            'return_checklist.locker_placed' => ['required', 'accepted'],
            'return_checklist.cables_arranged' => ['required', 'accepted'],
            'return_checklist.components_complete' => ['required', 'accepted'],
            'return_checklist.power_safe' => ['required', 'accepted'],
            'return_notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'return_photo.required' => 'Ambil foto bukti pengembalian menggunakan kamera terlebih dahulu.',
            'camera_captured.in' => 'Foto harus diambil langsung dari kamera pada halaman ini.',
            'return_checklist.*.accepted' => 'Pastikan seluruh pemeriksaan pengembalian sudah dicentang.',
        ]);

        $loan = DB::table('borrowings')->where('id', $borrowing)->where('user_id', $profileId)->first();
        abort_unless($loan && in_array($loan->status, ['active', 'overdue'], true), 403, 'Peminjaman ini tidak dapat dikembalikan.');

        $path = \App\Support\MediaStorage::putPrivate($request->file('return_photo'), "return-evidence/{$borrowing}");
        if (! $path) {
            return back()->withInput()->with('error', 'Foto gagal disimpan. Silakan ambil ulang foto.');
        }

        try {
            DB::transaction(function () use ($borrowing, $data, $path) {
                $lockedLoan = DB::table('borrowings')->where('id', $borrowing)->lockForUpdate()->first();
                if (! $lockedLoan || $lockedLoan->return_photo_path || ! in_array($lockedLoan->status, ['active', 'overdue'], true)) {
                    throw new \RuntimeException('Status peminjaman sudah berubah. Muat ulang halaman.');
                }

                $now = now();
                DB::table('borrowings')->where('id', $borrowing)->update([
                    'return_photo_path' => $path,
                    'return_photo_taken_at' => $now,
                    'return_condition' => $data['return_condition'],
                    'return_checklist' => json_encode($data['return_checklist']),
                    'return_notes' => $data['return_notes'] ?? null,
                    'updated_at' => $now,
                ]);

                \App\Support\LockerAccess::closeDoor($lockedLoan->locker_id);
            });
        } catch (\Throwable $e) {
            \App\Support\MediaStorage::delete($path);
            throw $e;
        }

        return redirect()->route('borrow.index')->with('success', 'Bukti diterima. Menunggu pemeriksaan admin.');
    }

    /**
     * Riwayat transaksi pembelian dan peminjaman milik pengguna.
     * Pembelian dibaca dari orders dan order_items; peminjaman tetap dari borrowings.
     */
    public function history(): View
    {
        $profileId = $this->profileId();
        $borrowings = collect();
        $purchases = collect();

        if ($profileId && Schema::hasTable('borrowings')) {
            $borrowings = DB::table('borrowings as b')
                ->leftJoin('hardware_units as hu', 'hu.id', '=', 'b.unit_id')
                ->leftJoin('projects as p', 'p.id', '=', 'hu.project_id')
                ->leftJoin('lockers as l', 'l.id', '=', 'b.locker_id')
                ->where('b.user_id', $profileId)
                ->select('b.*',
                    'hu.serial_code', 'p.title as project_title', 'l.code as locker_code')
                ->orderByDesc('b.created_at')->get();
        }

        if ($profileId && Schema::hasTable('orders')) {
            $purchases = DB::table('orders as o')
                ->leftJoin('order_items as oi','oi.order_id','=','o.id')
                ->leftJoin('kits as k','k.id','=','oi.kit_id')
                ->leftJoin('components as c','c.id','=','oi.component_id')
                ->where('o.user_id',$profileId)
                ->select('o.id','o.created_at','o.total','o.payment_method','o.status','o.meldapay_status',
                    DB::raw("string_agg(coalesce(k.name,c.name,'Item'), ', ') as item_name"),
                    DB::raw("CASE WHEN COUNT(oi.kit_id) > 0 THEN 'kit' ELSE 'component' END as item_type"),
                    DB::raw('coalesce(sum(oi.qty),0)::int as quantity'))
                ->groupBy('o.id','o.created_at','o.total','o.payment_method','o.status','o.meldapay_status')
                ->orderByDesc('o.created_at')->get();
        }

        return view('user.history', compact('borrowings', 'purchases', 'profileId'));
    }

    /** Halaman checkout menggunakan item yang dipilih dari katalog. */
    public function checkout(Request $request): View
    {
        $owner = $this->profileId();
        abort_unless($owner,403);
        $addresses = DB::table('hub_private.addresses')->where('owner_id',$owner)
            ->orderByDesc('is_primary')->orderByDesc('id')->get()->map(function ($row) {
                return ['id'=>$row->id,'primary'=>$row->is_primary] + decrypt($row->payload);
            });
        $catalog = \App\Support\Cart::catalog();
        $type = $request->has('kit_id') || $request->query('type') === 'kit' ? 'kit' : 'component';
        $id = $request->integer($type.'_id') ?: $request->integer('id');
        $default = [['type'=>$type,'id'=>$id,'qty'=>max(1,$request->integer('qty',1))]];
        $fromCart = (bool) old('from_cart', $request->boolean('cart'));
        if ($request->boolean('cart')) {
            $chosen = array_filter((array) $request->query('pilih', []), 'is_string');
            $default = \App\Support\Cart::items($owner)
                ->filter(fn ($i) => $i->available && (! $chosen || in_array($i->key, $chosen, true)))
                ->map(fn ($i) => ['type'=>$i->type,'id'=>$i->id,'qty'=>$i->qty])->values()->all();
        }
        $initial = old('items', $default);
        return view('user.checkout',compact('addresses','catalog','initial','fromCart'));
    }

    /** Simpan alamat pengiriman ke daftar alamat akun sebelum pesanan dibuat. */
    public function storeShippingAddress(Request $request): \Illuminate\Http\JsonResponse
    {
        $profileId = $this->profileId();
        abort_unless($profileId, 403, 'Profil Supabase tidak ditemukan.');

        $data = $request->validate($this->addressRules());

        $saved = DB::transaction(function () use ($data, $profileId) {
            $book = DB::table('hub_private.addresses')->where('owner_id', $profileId);
            $primary = !empty($data['primary']) || !(clone $book)->exists();

            if ($primary) {
                (clone $book)->update(['is_primary' => false]);
            }

            $address = \Illuminate\Support\Arr::only($data, self::ADDRESS_FIELDS);

            $id = $book->insertGetId([
                'owner_id' => $profileId,
                'payload' => encrypt($address),
                'is_primary' => $primary,
            ]);

            return ['id' => $id, 'primary' => $primary] + $address;
        });

        return response()->json(['address' => $saved], 201);
    }

    private const ADDRESS_FIELDS = ['label', 'recipient', 'phone', 'postal', 'street', 'village', 'district', 'city', 'province'];

    private function addressRules(): array
    {
        return [
            'label' => 'required|string|max:50',
            'recipient' => 'required|string|max:120',
            'phone' => ['required', 'regex:/^\+?[0-9]{8,15}$/D'],
            'postal' => 'required|string|digits:5',
            'street' => 'required|string|min:8|max:400',
            'village' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'primary' => 'sometimes|boolean',
        ];
    }

    public function updateShippingAddress(Request $request, int $address): \Illuminate\Http\JsonResponse
    {
        $profileId = $this->profileId();
        abort_unless($profileId, 403);
        $data = $request->validate($this->addressRules());

        $saved = DB::transaction(function () use ($data, $profileId, $address) {
            $book = DB::table('hub_private.addresses')->where('owner_id', $profileId);
            $row = (clone $book)->where('id', $address)->lockForUpdate()->first();
            abort_unless($row, 404);
            // Alamat utama tidak bisa "dicabut" begitu saja; pilih alamat lain sebagai utama.
            $primary = !empty($data['primary']) || $row->is_primary;
            if ($primary) (clone $book)->update(['is_primary' => false]);
            $values = \Illuminate\Support\Arr::only($data, self::ADDRESS_FIELDS);
            (clone $book)->where('id', $address)->update(['payload' => encrypt($values), 'is_primary' => $primary]);

            return ['id' => $address, 'primary' => (bool) $primary] + $values;
        });

        return response()->json(['address' => $saved]);
    }

    public function destroyShippingAddress(int $address): \Illuminate\Http\JsonResponse
    {
        $profileId = $this->profileId();
        abort_unless($profileId, 403);

        $newPrimary = DB::transaction(function () use ($profileId, $address) {
            $book = DB::table('hub_private.addresses')->where('owner_id', $profileId);
            $row = (clone $book)->where('id', $address)->lockForUpdate()->first();
            abort_unless($row, 404);
            (clone $book)->where('id', $address)->delete();
            if (! $row->is_primary) return null;
            $next = (clone $book)->orderByDesc('id')->value('id');
            if ($next) (clone $book)->where('id', $next)->update(['is_primary' => true]);

            return $next;
        });

        return response()->json(['primary_id' => $newPrimary]);
    }

    public function storePurchase(Request $request): RedirectResponse
    {
        abort_unless(Schema::hasTable('orders') && Schema::hasTable('order_items'), 503,
            'Tabel orders dan order_items belum tersedia pada Supabase.');
        $profileId = $this->profileId();
        abort_unless($profileId, 403, 'Profil Supabase tidak ditemukan.');
        abort_unless(DB::table('profiles')->where('id',$profileId)->where('is_verified',true)->exists(),403,'Akun harus terverifikasi sebelum melakukan pemesanan.');

        if (!$request->has('items') && $request->has('item_id')) {
            $request->merge(['items' => [[
                'id' => $request->input('item_id'), 'type' => $request->input('item_type'),
                'qty' => $request->input('quantity'),
            ]]]);
        }
        $data = $request->validate([
            'items' => 'required|array|min:1|max:100',
            'items.*' => 'array:id,type,qty',
            'items.*.id' => 'required|integer|min:1',
            'items.*.type' => 'required|in:kit,component',
            'items.*.qty' => 'required|integer|min:1|max:9999',
            'payment_method' => 'required|in:qris',
            'checkout_key' => 'required|uuid',
            'customer_name' => 'required|string|max:120',
            'customer_type' => 'required|in:Mahasiswa,Dosen,Umum,Peneliti,Admin',
            'address_id' => ['required','string','max:18','regex:/^(new|[1-9][0-9]*)$/D'],
            'address' => 'exclude_unless:address_id,new|required|array:label,recipient,phone,postal,street,village,district,city,province',
            'address.label' => 'exclude_unless:address_id,new|required|string|max:50',
            'address.recipient' => 'exclude_unless:address_id,new|required|string|max:120',
            'address.phone' => 'exclude_unless:address_id,new|required|regex:/^\+?[0-9]{8,15}$/D',
            'address.postal' => 'exclude_unless:address_id,new|required|string|digits:5',
            'address.street' => 'exclude_unless:address_id,new|required|string|min:8|max:400',
            'address.village' => 'exclude_unless:address_id,new|sometimes|nullable|string|max:100',
            'address.district' => 'exclude_unless:address_id,new|required|string|max:100',
            'address.city' => 'exclude_unless:address_id,new|required|string|max:100',
            'address.province' => 'exclude_unless:address_id,new|required|string|max:100',
            'primary' => 'sometimes|boolean',
            'notes' => 'nullable|string|max:200',
            'consent' => 'accepted',
            'from_cart' => 'sometimes|boolean',
        ]);

        $orderId = DB::transaction(function () use ($data, $profileId) {
            DB::table('profiles')->where('id', $profileId)->lockForUpdate()->first();
            $key = $data['checkout_key'] ?? (string) \Illuminate\Support\Str::uuid();
            $existing = DB::table('orders')->where('checkout_key', $key)->where('user_id', $profileId)->value('id');
            if ($existing) {
                return $existing;
            }
            $book = DB::table('hub_private.addresses')->where('owner_id',$profileId);
            $primary = !empty($data['primary']) || !(clone $book)->exists();
            if ($primary) (clone $book)->update(['is_primary'=>false]);
            if ($data['address_id'] === 'new') {
                $address = $data['address'];
                $book->insert(['owner_id'=>$profileId,'payload'=>encrypt($address),'is_primary'=>$primary]);
            } else {
                $selected = $book->where('id',$data['address_id'])->first();
                abort_unless($selected,404);
                $address = decrypt($selected->payload);
                if ($primary) $book->update(['is_primary'=>true]);
            }
            $pickup = ['method'=>'delivery','shipping'=>0,'details'=>encrypt([
                'address'=>$address,'name'=>$data['customer_name'],'type'=>$data['customer_type'],'notes'=>$data['notes'] ?? '',
            ])];
            $id = DB::table('orders')->insertGetId([
                'user_id' => $profileId, 'checkout_key' => $key, 'total' => 0,
                'pickup_details' => $pickup ? json_encode($pickup, JSON_THROW_ON_ERROR) : null,
                'payment_method' => $data['payment_method'], 'status' => 'pending',
                'telegram_notification_status' => 'pending',
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $total = 0;
            foreach (collect($data['items'])->sortBy([['type', 'asc'], ['id', 'asc']]) as $line) {
                $kit = $line['type'] === 'kit';
                $table = $kit ? 'kits' : 'components';
                $item = DB::table($table)->where('id', $line['id'])->lockForUpdate()->first();
                if (!$item || $item->price <= 0 || $item->stock < $line['qty']
                    || ($kit && !DB::table('projects')->where('id',$item->project_id)->where('status','published')->exists())) {
                    throw ValidationException::withMessages(['items' => 'Stok berubah. Silakan periksa keranjang kembali.']);
                }
                DB::table($table)->where('id', $item->id)->decrement('stock', $line['qty']);
                DB::table('order_items')->insert([
                    'order_id' => $id, 'kit_id' => $kit ? $item->id : null,
                    'component_id' => $kit ? null : $item->id,
                    'qty' => $line['qty'], 'unit_price' => $item->price,
                ]);
                $total += round((float) $item->price * 100) * $line['qty'];
            }
            $amount = $total / 100;
            DB::table('orders')->where('id', $id)->update(['total' => $amount]);
            if ($data['payment_method'] === 'qris') {
                $this->issueInvoice($id, $amount);
            }
            return $id;
        });

        // Barang yang sudah jadi pesanan dikeluarkan dari keranjang.
        if (!empty($data['from_cart']) && \App\Support\Cart::ready()) {
            foreach ($data['items'] as $line) {
                \App\Support\Cart::remove($profileId, $line['type'], (int) $line['id']);
            }
        }

        return redirect()->route('checkout.payment', $orderId);
    }

    private function issueInvoice(int $order, float $amount): void
    {
        if ($amount <= 0 || floor($amount) !== $amount) {
            throw ValidationException::withMessages(['payment' => 'Nominal QRIS harus berupa rupiah bulat dan lebih dari nol.']);
        }
        app(Meldapay::class)->issue($order, (int) $amount);
    }

    public function checkPayment(int $order): RedirectResponse
    {
        $profile = $this->profileId();
        abort_unless($profile, 403);
        $owned = DB::table('orders')->where('user_id', $profile)->where('id', $order)->where('payment_method', 'qris');
        $purchase = (clone $owned)->first();
        abort_unless($purchase, 404);
        if ($purchase->status === 'pending' && !$purchase->meldapay_id) {
            // A pending order created before Meldapay was installed.
            DB::transaction(function () use ($owned, $order) {
                $locked = $owned->lockForUpdate()->first();
                if ($locked->status === 'pending' && !$locked->meldapay_id) {
                    $this->issueInvoice($order, (float) $locked->total);
                }
            });
        } else {
            app(Meldapay::class)->sync($purchase);
        }
        return redirect()->route('checkout.payment', $order);
    }

    /** Menampilkan ringkasan pembayaran dari orders dan order_items Supabase. */
    public function payment(int $order): View
    {
        $profileId = $this->profileId();
        abort_unless($profileId && Schema::hasTable('orders'),403);
        $purchase = DB::table('orders as o')
            ->leftJoin('order_items as oi','oi.order_id','=','o.id')
            ->leftJoin('kits as k','k.id','=','oi.kit_id')
            ->leftJoin('components as c','c.id','=','oi.component_id')
            ->where('o.id',$order)->where('o.user_id',$profileId)
            ->select('o.*',
                DB::raw("string_agg(concat(coalesce(k.name,c.name,'Item'), ' (', oi.qty, ' unit)'), chr(10) order by oi.id) as item_details"),
                DB::raw("string_agg(coalesce(k.name,c.name,'Item'), ', ') as item_name"),
                DB::raw("CASE WHEN COUNT(oi.kit_id) > 0 THEN 'kit' ELSE 'component' END as item_type"),
                DB::raw('coalesce(sum(oi.qty),0)::int as quantity'))
            ->groupBy('o.id')->first();
        abort_unless($purchase,404);
        abort_unless($purchase->payment_method === 'qris',410,'Pembayaran COD sudah dihentikan.');
        $confirmationUrl = null;
        $phone = preg_replace('/[\s()+-]/', '', (string) config('services.admin_whatsapp'));
        $statusLabels = [
            'pending' => 'Menunggu pembayaran', 'paid' => 'Lunas, menunggu diproses',
            'processing' => 'Sedang dikemas', 'shipped' => 'Dalam pengiriman',
            'completed' => 'Pesanan selesai', 'cancelled' => 'Pesanan dibatalkan',
            'ready_pickup' => 'Siap diambil',
        ];
        $statusLabel = $statusLabels[$purchase->status] ?? ucfirst(str_replace('_', ' ', $purchase->status));
        if ($purchase->meldapay_status === 'paid' && preg_match('/^[1-9][0-9]{7,14}$/D', $phone)) {
            $message = implode("\n", [
                'Halo Admin IoT Project Hub, saya ingin menanyakan perkembangan pesanan.',
                "ID pesanan: #{$purchase->id}",
                "Status saat ini: {$statusLabel}",
                'Rincian barang:',
                $purchase->item_details,
                'Boleh diinformasikan perkembangan pengiriman pesanan saya?',
                'Terima kasih.',
            ]);
            $confirmationUrl = 'https://wa.me/'.$phone.'?text='.rawurlencode($message);
        }

        return view('user.qris', compact('purchase', 'confirmationUrl'));
    }

    public function proposals(): View
    {
        $me = $this->profileId();
        abort_unless($me,403);
        $mine = DB::table('projects')->where('creator_id',$me)->latest()->get();
        $pending = auth()->user()->role === 'dosen'
            ? DB::table('projects')->where('status','pending')->where('creator_id','<>',$me)
                ->whereNull('reviewed_by')->latest()->get() : collect();
        return view('user.proposals',compact('mine','pending'));
    }

    public function propose(Request $request): RedirectResponse
    {
        $me = $this->profileId();
        abort_unless($me,403);
        $data = $request->validate([
            'title'=>'required|string|max:120','description'=>'required|string|max:700',
            'category'=>'required|string|max:60','difficulty'=>'required|in:pemula,menengah,mahir',
            'hardware'=>'nullable|string|max:240','repo_url'=>'nullable|url:https|max:500',
            'image'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image_url'] = \App\Support\MediaStorage::putPublic($request->file('image'), 'projects');
        }
        DB::table('projects')->insert($data + [
            'creator_id'=>$me,'maker_name'=>auth()->user()->name,'status'=>'pending',
            'created_at'=>now(),'updated_at'=>now(),
        ]);
        return back()->with('success','Pengajuan dikirim untuk ditinjau.');
    }

    public function verifyProject(int $project): RedirectResponse
    {
        $me = $this->profileId();
        abort_unless($me && auth()->user()->is_verified,403);
        $updated = DB::table('projects')->where('id',$project)->where('status','pending')
            ->where('creator_id','<>',$me)->whereNull('reviewed_by')
            ->update(['reviewed_by'=>$me,'updated_at'=>now()]);
        abort_unless($updated,409);
        return back()->with('success','Proyek diverifikasi. Publikasi tetap dilakukan admin.');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function profile(): View
    {
        $user = auth()->user();
        $profileId = $this->profileId();
        $savedCount = $profileId && Schema::hasTable('saved_projects')
            ? DB::table('saved_projects')->where('user_id', $profileId)->count() : 0;
        $borrowingCount = $profileId && Schema::hasTable('borrowings')
            ? DB::table('borrowings')->where('user_id', $profileId)->count() : 0;
        $projectCount = Schema::hasTable('projects')
            ? DB::table('projects')->where('creator_id', $profileId)->count() : 0;
        $savedProjects = collect();
        if ($profileId && Schema::hasTable('saved_projects') && Schema::hasTable('projects')) {
            $savedProjects = DB::table('projects as p')->join('saved_projects as sp', 'sp.project_id', '=', 'p.id')
                ->where('sp.user_id', $profileId)->where('p.status', 'published')
                ->select('p.id', 'p.title', 'p.difficulty', 'p.description')->orderByDesc('sp.saved_at')->limit(3)->get();
        }
        return view('user.profile', compact('user', 'profileId', 'savedCount', 'borrowingCount', 'projectCount', 'savedProjects'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => [auth()->user()->role === 'mahasiswa' ? 'required' : 'nullable', 'string', 'max:50'],
            'phone' => ['required', 'string', 'max:30'],
        ]);
        $profileId = $this->profileId();
        abort_unless($profileId && Schema::hasTable('profiles'), 403, 'Profil akun belum terhubung.');
        DB::table('profiles')->where('id', $profileId)->update([
            'name' => $data['name'], 'nim' => $data['nim'] ?? auth()->user()->nim,
            'phone' => $data['phone'] ?? null, 'updated_at' => now(),
        ]);
        auth()->user()->name = $data['name'];
        auth()->user()->nim = $data['nim'] ?? auth()->user()->nim;
        auth()->user()->phone = $data['phone'] ?? null;
        return redirect()->route('user.profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
