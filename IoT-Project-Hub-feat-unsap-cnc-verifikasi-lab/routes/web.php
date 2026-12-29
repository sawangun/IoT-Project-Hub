<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectManagementController;
use App\Http\Controllers\Admin\BorrowingManagementController;
use App\Http\Controllers\Admin\InventoryManagementController;
use App\Http\Controllers\UserPortalController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\TelegramWebhookController;
use App\Http\Controllers\AiChatController;

// Telegram callback webhook; Telegram authenticates requests through its secret-token header.
Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handle'])
    ->middleware('throttle:120,1')->name('telegram.webhook');

// Endpoint untuk perangkat loker (dilindungi X-Device-Key)
Route::get('/perangkat/loker/{code}', [\App\Http\Controllers\SmartLockerController::class, 'device'])->middleware('throttle:120,1');
Route::post('/perangkat/loker/{code}/status', [\App\Http\Controllers\SmartLockerController::class, 'deviceStatus'])->middleware('throttle:120,1');

// Halaman utama
// Route::get('/', function () {
//     return view('guest.home', [
//         'lockerStats' => [],
//     ]);
// })->name('home');

Route::get('/', function () {
    $projects = \Illuminate\Support\Facades\Schema::hasTable('projects')
        ? \App\Support\HubStats::withProjectStats(\Illuminate\Support\Facades\DB::table('projects')->where('status', 'published')->select('projects.*'))->orderByDesc('created_at')->limit(6)->get()
        : collect();
    return view('guest.home', [
        'projects' => $projects,
        'lockerStats' => [],
    ]);
})->name('home');

Route::view('/informasi-layanan', 'guest.service-info')->name('service.info');
// Tentang Kami dapat dibuka siapa saja, sebelum maupun sesudah login.
Route::view('/tentang-kami', 'pages.about')->name('about');

// Autentikasi: guest = belum login, pengguna = akun biasa, admin = pengelola.
Route::middleware("guest")->group(function () {
    Route::get("/auth/sso", [\App\Http\Controllers\AuthController::class, "redirectToSso"])->name("sso.redirect");
    Route::get("/auth/google", [\App\Http\Controllers\AuthController::class, "redirectToSso"])->defaults("provider", "google-umum")->name("google.redirect");
    Route::get("/auth/github", [\App\Http\Controllers\AuthController::class, "redirectToSso"])->defaults("provider", "github")->name("github.redirect");
    Route::get("/auth/sso/callback", [\App\Http\Controllers\AuthController::class, "handleSsoCallback"])->name("sso.callback");
    Route::get("/login", [\App\Http\Controllers\AuthController::class, "showLogin"])->name("login");
    Route::post("/login", [\App\Http\Controllers\AuthController::class, "login"])->name("login.store");
    Route::get("/register", [\App\Http\Controllers\AuthController::class, "showRegister"])->name("register");
    Route::post("/register", [\App\Http\Controllers\AuthController::class, "register"])->name("register.store");
});
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [\App\Http\Controllers\AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\AuthController::class, 'sendPasswordResetLink'])
        ->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password', [\App\Http\Controllers\AuthController::class, 'showResetPassword'])->name('password.reset');
});
Route::middleware('auth')->group(function () {
    Route::get('/lengkapi-profil', [\App\Http\Controllers\AuthController::class, 'showCompleteProfile'])->name('user.complete');
    Route::post('/lengkapi-profil', [\App\Http\Controllers\AuthController::class, 'completeProfile'])->name('user.complete.store');
});
Route::post("/logout", [\App\Http\Controllers\AuthController::class, "logout"])->middleware("auth")->name("logout");

// Pintasan /admin selalu mengarah ke dashboard admin, dengan pemeriksaan akses yang sama.
Route::get('/admin', fn () => redirect()->route('admin.dashboard'))
    ->middleware(['auth', 'role:admin'])
    ->name('admin.index');

// Area admin hanya dapat diakses akun dengan role admin.
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dokumen/{borrowing}/{kind}', [ApprovalController::class,'document'])->whereNumber('borrowing')->whereIn('kind',['identity_file','letter'])->name('admin.document');
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/purchase-orders', [PurchaseOrderController::class, 'index'])->name('admin.purchase-orders.index');
    Route::patch('/admin/purchase-orders/{order}/status', [PurchaseOrderController::class, 'updateStatus'])->whereNumber('order')->name('admin.purchase-orders.status');

    // Manajemen proyek admin: tersimpan di database Supabase.
    Route::prefix('/admin/projects')->name('admin.projects.')->controller(ProjectManagementController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{project}/edit', 'edit')->whereNumber('project')->name('edit');
        Route::put('/{project}', 'update')->whereNumber('project')->name('update');
        Route::delete('/{project}', 'destroy')->whereNumber('project')->name('destroy');
    });

    // Manajemen peminjaman admin: tersimpan di database Supabase.
    Route::prefix('/admin/borrowings')->name('admin.borrowings.')->controller(BorrowingManagementController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::patch('/{borrowing}/status', 'updateStatus')->whereNumber('borrowing')->name('status');
        Route::get('/{borrowing}/bukti', 'proof')->whereNumber('borrowing')->name('proof');
    });

    // Antrean proyek dan perpanjangan peminjaman.
    Route::controller(\App\Http\Controllers\Admin\WaitlistApprovalController::class)->group(function () {
        Route::get('/admin/antrean', 'index')->name('admin.waitlist.index');
        Route::post('/admin/antrean/{entry}/pilih', 'select')->whereNumber('entry')->name('admin.waitlist.select');
        Route::post('/admin/perpanjangan/{extension}/setujui', 'approveExtension')->whereNumber('extension')->name('admin.waitlist.extensions.approve');
        Route::post('/admin/perpanjangan/{extension}/tolak', 'rejectExtension')->whereNumber('extension')->name('admin.waitlist.extensions.reject');
    });

    // Smart locker, kit, dan komponen: tersimpan di database Supabase.
    Route::controller(InventoryManagementController::class)->group(function () {
        Route::get('/admin/hardware-units', 'hardwareUnitsIndex')->name('admin.inventory.hardware-units');
        Route::post('/admin/hardware-units', 'storeHardwareUnit')->name('admin.inventory.hardware-units.store');
        Route::patch('/admin/hardware-units/{unit}', 'updateHardwareUnit')->whereNumber('unit')->name('admin.inventory.hardware-units.update');
        Route::get('/admin/lockers', 'lockersIndex')->name('admin.inventory.lockers');
        Route::patch('/admin/lockers/{locker}/status', 'lockerStatus')->whereNumber('locker')->name('admin.inventory.locker-status');
        Route::get('/admin/kits-components', 'kitsIndex')->name('admin.inventory.kits');
        Route::get('/admin/kits-components/kits/create', 'createKit')->name('admin.inventory.kit-create');
        Route::post('/admin/kits-components/kits', 'storeKit')->name('admin.inventory.kit-store');
        Route::get('/admin/kits-components/components/create', 'createComponent')->name('admin.inventory.component-create');
        Route::post('/admin/kits-components/components', 'storeComponent')->name('admin.inventory.component-store');
    });


    // Halaman verifikasi & otorisasi sesuai desain admin terbaru.
    Route::controller(ApprovalController::class)->group(function () {
        Route::get('/admin/project-approval', 'projects')->name('admin.approvals.projects');
        Route::post('/admin/project-approval/{project}/approve', 'approveProject')->whereNumber('project')->name('admin.approvals.projects.approve');
        Route::post('/admin/project-approval/{project}/reject', 'rejectProject')->whereNumber('project')->name('admin.approvals.projects.reject');
        Route::get('/admin/borrowing-approval', 'borrowings')->name('admin.approvals.borrowings');
        Route::post('/admin/borrowing-approval/{borrowing}/approve', 'approveBorrowing')->whereNumber('borrowing')->name('admin.approvals.borrowings.approve');
        Route::post('/admin/borrowing-approval/{borrowing}/reject', 'rejectBorrowing')->whereNumber('borrowing')->name('admin.approvals.borrowings.reject');
        Route::post('/admin/qr-codes', 'scanPickup')->middleware('throttle:60,1')->name('admin.qr.scan');
        Route::get('/admin/qr-codes/{token?}', 'qrDetail')->name('admin.qr.show');
    });

    Route::controller(\App\Http\Controllers\SmartLockerController::class)->group(function () {
        Route::post('/admin/lockers/remote/{borrowing}', 'remote')->whereNumber('borrowing')->name('admin.lockers.remote');
        Route::post('/admin/lockers/{locker}/door', 'door')->whereNumber('locker')->name('admin.lockers.door');
    });

    // Laporan, audit trail, dan pengaturan sistem.
    Route::controller(SystemController::class)->group(function () {
        Route::get('/admin/reports', 'reports')->name('admin.reports');
        Route::get('/admin/activity-log', 'activity')->name('admin.activity');
        Route::get('/admin/settings', 'settings')->name('admin.settings');
    });

    // Manajemen pengguna, profil admin, dan pusat bantuan.
    Route::controller(UserManagementController::class)->group(function () {
        Route::get('/admin/users', 'index')->name('admin.users.index');
        Route::get('/admin/users/create', 'create')->name('admin.users.create');
        Route::post('/admin/users', 'store')->name('admin.users.store');
        Route::get('/admin/users/{user}', 'show')->whereUuid('user')->name('admin.users.show');
        Route::get('/admin/profile', 'profile')->name('admin.profile');
        Route::get('/admin/help-center', 'help')->name('admin.help');
        Route::get('/admin/help-center/documents/{document}', 'downloadHelpDocument')
            ->where('document', '[a-z-]+')->name('admin.help.documents');
        Route::post('/admin/help-center/tickets', 'storeHelpTicket')
            ->middleware('throttle:8,1')->name('admin.help.tickets.store');
        Route::patch('/admin/help-center/tickets/{ticket}', 'updateHelpTicket')
            ->whereNumber('ticket')->middleware('throttle:20,1')->name('admin.help.tickets.update');
    });

});

// Alias lama agar tautan /dashboard tetap menuju dashboard admin.
// Route::redirect('/dashboard', '/admin/dashboard')->name('dashboard');

// Asisten AI (IoT Hub AI Assistant): terbuka untuk guest dan pengguna login.
// Guest tidak menyimpan riwayat; pengguna login menyimpan riwayat di database pgsql_ai.
// Tombol "Beli" pada kartu rekomendasi mengarah ke checkout.index (area pengguna), sehingga guest
// otomatis diarahkan untuk masuk terlebih dahulu.
Route::prefix('/asisten-ai')->name('ai.')->controller(AiChatController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/percakapan', 'conversations')->name('conversations');
    Route::get('/percakapan/{conversation}', 'messages')->whereUuid('conversation')->name('messages');
    Route::post('/kirim', 'send')->middleware('throttle:20,1')->name('send');
    Route::patch('/percakapan/{conversation}/judul', 'rename')->whereUuid('conversation')->middleware('auth')->name('rename');
    Route::patch('/percakapan/{conversation}/pin', 'pin')->whereUuid('conversation')->name('pin');
    Route::delete('/percakapan/{conversation}', 'destroy')->whereUuid('conversation')->name('destroy');
});

// Area pengguna hanya dapat diakses akun dengan role pengguna.
Route::middleware(['auth', 'role:pengguna'])->group(function () {
    Route::view('/panduan', 'user.guide')->name('guide');
    Route::middleware('role:mahasiswa,dosen,admin')->group(function () {
        Route::post('/peminjaman/{borrowing}/dokumen',[UserPortalController::class,'documents'])->whereNumber('borrowing')->name('borrow.documents');
        Route::get('/pengajuan-proyek',[UserPortalController::class,'proposals'])->name('proposals');
        Route::post('/pengajuan-proyek',[UserPortalController::class,'propose'])->name('proposals.store');
        Route::post('/pengajuan-proyek/{project}/verifikasi',[UserPortalController::class,'verifyProject'])->middleware('role:dosen')->whereNumber('project')->name('proposals.verify');
    });
    Route::get('/dashboard', [UserPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil-saya', [UserPortalController::class, 'profile'])->name('user.profile');
    Route::put('/profil-saya', [UserPortalController::class, 'updateProfile'])->name('user.profile.update');
    Route::get('/proyek-tersimpan', [ProjectController::class, 'saved'])->name('projects.saved');
    Route::post('/projects/{project}/like', [ProjectController::class, 'toggleSaved'])->whereNumber('project')->name('projects.like');
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->whereNumber('project')->name('projects.show');
    Route::get('/kits-komponen', [UserPortalController::class, 'catalog'])->name('catalog.index');
    Route::get('/peminjaman', [UserPortalController::class, 'borrowings'])->middleware('role:mahasiswa,dosen,admin')->name('borrow.index');
    Route::get('/peminjaman/ajukan/{project}', [UserPortalController::class, 'createBorrowing'])->whereNumber('project')->middleware('role:mahasiswa,dosen,admin')->name('borrow.create');
    Route::post('/peminjaman/ajukan/{project}', [UserPortalController::class, 'submitBorrowing'])->whereNumber('project')->middleware('role:mahasiswa,dosen,admin')->name('borrow.submit');
    Route::get('/peminjaman/{borrowing}/pengembalian', [UserPortalController::class, 'returnForm'])->whereNumber('borrowing')->middleware('role:mahasiswa,dosen,admin')->name('borrow.return.form');
    Route::get('/peminjaman/{borrowing}/tiket', [UserPortalController::class, 'borrowingTicket'])->whereNumber('borrowing')->middleware('role:mahasiswa,dosen,admin')->name('borrow.ticket');
    Route::post('/peminjaman/{borrowing}/kembalikan', [UserPortalController::class, 'returnBorrowing'])->whereNumber('borrowing')->middleware('role:mahasiswa,dosen,admin')->name('borrow.return');

    Route::get('/peminjaman/{borrowing}/kode', [\App\Http\Controllers\SmartLockerController::class, 'code'])->whereNumber('borrowing')->middleware('role:mahasiswa,dosen,admin')->name('borrow.code');

    // Notifikasi, antrean, dan perpanjangan.
    Route::controller(\App\Http\Controllers\WaitlistController::class)->group(function () {
        Route::get('/notifikasi', 'notifications')->name('notifications.index');
        Route::delete('/notifikasi', 'clearNotifications')->name('notifications.clear');
        Route::delete('/notifikasi/{notification}', 'deleteNotification')->whereNumber('notification')->name('notifications.delete');
        Route::post('/projects/{project}/antrean', 'join')->whereNumber('project')->middleware('role:mahasiswa,dosen,admin')->name('waitlist.join');
        Route::delete('/projects/{project}/antrean', 'cancel')->whereNumber('project')->middleware('role:mahasiswa,dosen,admin')->name('waitlist.cancel');
        Route::post('/peminjaman/{borrowing}/perpanjang', 'extend')->whereNumber('borrowing')->middleware('role:mahasiswa,dosen,admin')->name('borrow.extend');
    });

    // Halaman tambahan untuk role pengguna (tanpa role/vendor).
    Route::get('/riwayat-transaksi', [UserPortalController::class, 'history'])->name('user.history');
    Route::controller(\App\Http\Controllers\CartController::class)->group(function () {
        Route::get('/keranjang', 'index')->name('cart.index');
        Route::post('/keranjang', 'store')->middleware('throttle:60,1')->name('cart.store');
        Route::patch('/keranjang/{type}/{id}', 'update')->whereIn('type', ['kit', 'component'])->whereNumber('id')->name('cart.update');
        Route::delete('/keranjang/{type}/{id}', 'destroy')->whereIn('type', ['kit', 'component'])->whereNumber('id')->name('cart.destroy');
    });
    Route::get('/wilayah/{level}/{code?}', \App\Http\Controllers\WilayahController::class)
        ->whereIn('level', ['provinces', 'regencies', 'districts', 'villages'])->whereNumber('code')
        ->middleware('throttle:120,1')->name('wilayah');
    Route::get('/checkout', [UserPortalController::class, 'checkout'])->name('checkout.index');
    Route::put('/checkout/alamat/{address}', [UserPortalController::class, 'updateShippingAddress'])->whereNumber('address')->middleware('throttle:20,1')->name('checkout.address.update');
    Route::delete('/checkout/alamat/{address}', [UserPortalController::class, 'destroyShippingAddress'])->whereNumber('address')->middleware('throttle:20,1')->name('checkout.address.destroy');
    Route::post('/checkout/alamat', [UserPortalController::class, 'storeShippingAddress'])->middleware('throttle:20,1')->name('checkout.address.store');
    Route::post('/checkout', [UserPortalController::class, 'storePurchase'])->name('checkout.store');
    Route::get('/checkout/{order}/pembayaran', [UserPortalController::class, 'payment'])->whereNumber('order')->name('checkout.payment');
    Route::post('/checkout/{order}/pembayaran/cek', [UserPortalController::class, 'checkPayment'])->whereNumber('order')->middleware('throttle:12,1')->name('checkout.payment.check');


});

// use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Route::get('/', function () {
//     return view('home');
// })->name('home');

// Route::middleware('guest')->group(function () {
//     Route::get('/login', [
//         AuthenticatedSessionController::class,
//         'create',
//     ])->name('login');

//     Route::post('/login', [
//         AuthenticatedSessionController::class,
//         'store',
//     ])->name('login.store');

//     Route::get('/register', [
//         AuthenticatedSessionController::class,
//         'register',
//     ])->name('register');

//     Route::post('/register', [
//         AuthenticatedSessionController::class,
//         'storeRegistration',
//     ])->name('register.store');
// });

// Route::middleware('auth')->group(function () {
//     Route::view('/dashboard', 'dashboard.index')
//         ->name('dashboard');

//     Route::post('/logout', [
//         AuthenticatedSessionController::class,
//         'destroy',
//     ])->name('logout');
// });
