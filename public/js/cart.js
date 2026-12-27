/* Tambah ke keranjang tanpa memuat ulang halaman. Tanpa JS, form tetap terkirim biasa. */
document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-cart-add]');
    if (!form) return;
    event.preventDefault();

    const button = event.submitter || form.querySelector('button');
    const notify = (message, type) => window.swPopup ? window.swPopup({ message, type }) : alert(message);
    button.disabled = true;
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            credentials: 'same-origin',
            headers: { Accept: 'application/json' },
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(data.message || 'Barang gagal dimasukkan ke keranjang.');

        document.querySelectorAll('[data-cart-count]').forEach((badge) => {
            badge.textContent = data.count > 99 ? '99+' : data.count;
            badge.hidden = data.count < 1;
        });
        notify(data.message, 'success');
    } catch (error) {
        notify(error.message || 'Koneksi bermasalah. Coba lagi.', 'error');
    } finally {
        button.disabled = false;
    }
});
