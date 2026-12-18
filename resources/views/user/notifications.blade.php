@extends('layouts.app')
@section('title', 'Notifikasi | IoT Project Hub')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/notifications.css') }}?v=4">
@endpush
@section('content')
@php
    $unread = $items->where('is_read', false)->count();
    $groups = $items->groupBy(fn ($i) => \Illuminate\Support\Carbon::parse($i->created_at)->timezone('Asia/Jakarta')->isSameDay(now('Asia/Jakarta')) ? 'Hari ini' : 'Sebelumnya');
    // Jenis tampilan ditentukan dari isi pesan.
    $look = function (string $message) {
        $m = mb_strtolower($message);
        if (str_contains($m, 'ditolak') || str_contains($m, 'belum disetujui') || str_contains($m, 'melewati')) return ['bad', '<path d="M18 6 6 18M6 6l12 12"/>'];
        if (str_contains($m, 'disetujui') || str_contains($m, 'selesai')) return ['ok', '<path d="M20 6 9 17l-5-5"/>'];
        if (str_contains($m, 'tersedia lagi')) return ['info', '<path d="M21 8 12 3 3 8v8l9 5 9-5zM3 8l9 5 9-5M12 13v8"/>'];
        return ['', '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 0 1-3.4 0"/>'];
    };
@endphp
<div class="nt">
    <header class="nt-head">
        <div>
            <h1>Notifikasi</h1>
            <p>{{ $unread ? "$unread belum dibaca" : 'Semua sudah dibaca' }}</p>
        </div>
        @if($items->isNotEmpty())
            <form method="POST" action="{{ route('notifications.clear') }}" id="nt-clear-form">
                @csrf @method('DELETE')
                <button type="submit" class="nt-clear">Hapus semua</button>
            </form>
        @endif
    </header>

    @if(session('success'))<p class="nt-flash" role="status">{{ session('success') }}</p>@endif

    @forelse($groups as $label => $group)
        <h2>{{ $label }}</h2>
        <ul class="nt-list">
            @foreach($group as $item)
                @php [$tone, $path] = $look($item->message); @endphp
                <li class="{{ $item->is_read ? '' : 'is-new' }}">
                    <span class="nt-ico {{ $tone }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $path !!}</svg></span>
                    <div class="nt-body">
                        <p>{{ $item->message }}</p>
                        <small>{{ \Illuminate\Support\Carbon::parse($item->created_at)->locale('id')->diffForHumans() }}@unless($item->is_read) <b>Baru</b>@endunless</small>
                    </div>
                    <form method="POST" action="{{ route('notifications.delete', $item->id) }}" class="nt-del-form">@csrf @method('DELETE')
                        <button type="submit" class="nt-del" aria-label="Hapus notifikasi" title="Hapus">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg>
                        </button>
                    </form>
                </li>
            @endforeach
        </ul>
    @empty
        <div class="nt-empty">
            <strong>Belum ada notifikasi</strong>
            <p>Kabar tentang peminjaman dan antreanmu akan muncul di sini.</p>
            <a href="{{ route('projects.index') }}">Jelajahi proyek</a>
        </div>
    @endforelse

    @if($items->isNotEmpty())
        {{-- Ditampilkan oleh skrip setelah semua notifikasi terhapus. --}}
        <div class="nt-empty" id="nt-empty-js" hidden>
            <strong>Belum ada notifikasi</strong>
            <p>Kabar tentang peminjaman dan antreanmu akan muncul di sini.</p>
            <a href="{{ route('projects.index') }}">Jelajahi proyek</a>
        </div>
    @endif

    <div class="nt-toasts" id="nt-toasts" role="status" aria-live="polite"></div>

    @if($items->isNotEmpty())
        <dialog class="nt-dialog" id="nt-confirm" aria-labelledby="nt-confirm-title" aria-describedby="nt-confirm-desc">
            <span class="nt-dialog-ico" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/></svg>
            </span>
            <h3 id="nt-confirm-title">Hapus semua notifikasi?</h3>
            <p id="nt-confirm-desc">Semua notifikasimu akan dihapus permanen dan tidak bisa dikembalikan.</p>
            <div class="nt-dialog-actions">
                <button type="button" class="nt-btn" id="nt-confirm-cancel" autofocus>Batal</button>
                <button type="button" class="nt-btn nt-btn-danger" id="nt-confirm-ok">Ya, hapus semua</button>
            </div>
        </dialog>
    @endif
</div>

<script>
(function () {
    var form = document.getElementById('nt-clear-form');
    var dlg = document.getElementById('nt-confirm');
    if (!form || !dlg || typeof dlg.showModal !== 'function') return; // tanpa dialog: form tetap terkirim biasa

    var ok = document.getElementById('nt-confirm-ok');
    var cancel = document.getElementById('nt-confirm-cancel');

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        dlg.showModal();
    });
    cancel.addEventListener('click', function () { dlg.close(); });
    ok.addEventListener('click', function () {
        ok.disabled = true;
        ok.textContent = 'Menghapus…';
        form.submit();
    });
    // Klik di area gelap (di luar kotak) menutup dialog.
    dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
})();
</script>

<script>
(function () {
    var UNDO_MS = 5000;
    var box = document.getElementById('nt-toasts');
    var meta = document.querySelector('meta[name="csrf-token"]');
    if (!box || !window.fetch || !meta) return; // tanpa JS: form biasa tetap berfungsi
    var pending = [];

    function send(form, keepalive) {
        return fetch(form.action, {
            method: 'POST',
            keepalive: !!keepalive,
            credentials: 'same-origin',
            headers: {'X-CSRF-TOKEN': meta.content, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
            body: new URLSearchParams({_method: 'DELETE'})
        });
    }

    // Sembunyikan judul grup/daftar yang kosong, dan tampilkan keadaan kosong bila semuanya habis.
    function sync() {
        document.querySelectorAll('.nt-list').forEach(function (ul) {
            var any = Array.prototype.some.call(ul.children, function (li) { return !li.hidden; });
            ul.hidden = !any;
            var h = ul.previousElementSibling;
            if (h && h.tagName === 'H2') h.hidden = !any;
        });
        var left = document.querySelectorAll('.nt-list li:not([hidden])').length;
        var empty = document.getElementById('nt-empty-js');
        var clear = document.querySelector('.nt-clear');
        if (empty) empty.hidden = left > 0;
        if (clear) clear.closest('form').hidden = left === 0;
    }

    function toast(text, actionLabel, onAction, ms) {
        var t = document.createElement('div');
        t.className = 'nt-toast';
        var span = document.createElement('span');
        span.textContent = text;
        t.appendChild(span);
        if (actionLabel) {
            var b = document.createElement('button');
            b.type = 'button';
            b.textContent = actionLabel;
            b.addEventListener('click', onAction);
            t.appendChild(b);
        }
        var bar = document.createElement('i');
        bar.style.animationDuration = ms + 'ms';
        t.appendChild(bar);
        box.appendChild(t);
        return t;
    }

    document.addEventListener('submit', function (e) {
        var form = e.target.closest ? e.target.closest('.nt-del-form') : null;
        if (!form) return;
        e.preventDefault();
        var li = form.closest('li');
        if (!li || li.hidden) return;

        li.hidden = true;
        sync();

        var entry = {form: form, li: li, done: false, timer: null, el: null};
        entry.finish = function () { // hapus sungguhan di server
            if (entry.done) return;
            entry.done = true;
            clearTimeout(entry.timer);
            if (entry.el) entry.el.remove();
            pending.splice(pending.indexOf(entry), 1);
            send(form).then(function (r) {
                if (!r.ok) throw new Error('gagal');
                li.remove();
                sync();
            }).catch(function () {
                li.hidden = false; // kembalikan agar tidak ada yang hilang diam-diam
                sync();
                var err = toast('Gagal menghapus notifikasi. Coba lagi.', null, null, 4000);
                setTimeout(function () { err.remove(); }, 4000);
            });
        };
        entry.undo = function () {
            if (entry.done) return;
            entry.done = true;
            clearTimeout(entry.timer);
            entry.el.remove();
            pending.splice(pending.indexOf(entry), 1);
            li.hidden = false;
            sync();
        };
        entry.el = toast('Notifikasi dihapus', 'Urungkan', entry.undo, UNDO_MS);
        entry.timer = setTimeout(entry.finish, UNDO_MS);
        pending.push(entry);
    });

    // Bila halaman ditutup/ditinggalkan saat masih ada jeda, selesaikan penghapusannya.
    function flush() {
        pending.slice().forEach(function (entry) {
            if (entry.done) return;
            entry.done = true;
            clearTimeout(entry.timer);
            send(entry.form, true);
        });
        pending = [];
    }
    window.addEventListener('pagehide', flush);
    document.addEventListener('visibilitychange', function () { if (document.visibilityState === 'hidden') flush(); });
})();
</script>
@endsection
