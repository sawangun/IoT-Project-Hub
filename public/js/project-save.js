/* Simpan proyek tanpa muat ulang halaman, dengan angka yang diperbarui otomatis.
   Form: <form data-save-form data-project-id="12" method="POST" action="..."> + tombol [data-save-btn].
   Angka: elemen [data-save-count="12"] (jumlah penyimpan proyek) dan [data-saved-total] (total simpananmu). */
(function () {
    'use strict';
    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    var toastEl, toastTimer;

    function toast(msg, off) {
        if (!toastEl) {
            toastEl = document.createElement('div');
            toastEl.className = 'hs-toast';
            toastEl.setAttribute('role', 'status');
            document.body.appendChild(toastEl);
        }
        toastEl.innerHTML = '<i></i><span></span>';
        toastEl.querySelector('span').textContent = msg;
        toastEl.classList.toggle('is-off', !!off);
        requestAnimationFrame(function () { toastEl.classList.add('is-show'); });
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toastEl.classList.remove('is-show'); }, 2200);
    }

    function fmt(n) { return Number(n).toLocaleString('id-ID'); }

    function setText(el, n) {
        var next = fmt(n);
        if (el.textContent.trim() === next) return;
        el.textContent = next;
        el.classList.remove('hs-bump'); void el.offsetWidth; el.classList.add('hs-bump');
    }

    function paintButtons(id, saved) {
        document.querySelectorAll('form[data-save-form][data-project-id="' + id + '"] [data-save-btn]').forEach(function (btn) {
            btn.classList.toggle('is-saved', saved);
            btn.classList.toggle('saved', saved);
            btn.classList.toggle('is-liked', saved);
            btn.setAttribute('aria-pressed', saved ? 'true' : 'false');
            btn.title = saved ? 'Hapus dari simpanan' : 'Simpan proyek';
            var label = btn.querySelector('[data-save-label]');
            if (label) label.textContent = saved ? 'Tersimpan' : 'Simpan';
        });
    }

    function updateTotal(total) {
        document.querySelectorAll('[data-saved-total]').forEach(function (el) {
            if (el.classList.contains('nav-saved-badge')) {
                el.hidden = total < 1;
            }
            setText(el, total);
        });
        document.querySelectorAll('[data-saved-total-text]').forEach(function (el) {
            el.textContent = fmt(total) + ' proyek tersimpan';
        });
    }

    function handleLeave(id, total) {
        var card = document.querySelector('[data-saved-card][data-project-id="' + id + '"]');
        if (!card) return;
        card.classList.add('hs-leaving');
        setTimeout(function () {
            card.remove();
            if (!document.querySelector('[data-saved-card]')) {
                var empty = document.getElementById('spEmptyAfter');
                var grid = document.getElementById('spProjectGrid');
                var tools = document.querySelector('.sp-toolbar');
                if (grid) grid.hidden = true;
                if (tools) tools.hidden = true;
                if (empty) empty.hidden = false;
            }
        }, 280);
    }

    document.addEventListener('submit', function (e) {
        var form = e.target.closest('form[data-save-form]');
        if (!form || !window.fetch) return;
        e.preventDefault();
        var id = form.getAttribute('data-project-id');
        var btn = form.querySelector('[data-save-btn]');
        if (btn) btn.classList.add('is-busy');

        fetch(form.action, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        }).then(function (res) {
            if (!res.ok) throw new Error('http ' + res.status);
            return res.json();
        }).then(function (data) {
            paintButtons(id, data.saved);
            document.querySelectorAll('[data-save-count="' + id + '"]').forEach(function (el) { setText(el, data.count); });
            updateTotal(data.total);
            toast(data.saved ? 'Proyek disimpan' : 'Dihapus dari simpanan', !data.saved);
            if (!data.saved) handleLeave(id, data.total);
        }).catch(function () {
            form.submit(); // cadangan: kirim form biasa jika AJAX gagal
        }).then(function () {
            if (btn) btn.classList.remove('is-busy');
        });
    });
})();
