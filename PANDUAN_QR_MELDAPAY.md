# Scan QR peminjaman dan pembayaran QRIS

## Memasang pembaruan

1. Gunakan konfigurasi `.env` aplikasi yang sudah terhubung ke Supabase. Di SQL Editor database tersebut, jalankan **hanya** `database/supabase/05_meldapay.sql`. SQL tambahan ini memakai tabel dan trigger stok dari skema proyek.
2. Ambil API key dari menu Profil merchant Meldapay. Isi `MELDAPAY_API_KEY` di `.env` server. Jalankan `php artisan optimize:clear` dari direktori proyek.
3. Jalankan Laravel Scheduler agar invoice tetap diperiksa saat pembeli menutup halaman. Pada server Linux, pasang cron berikut dan sesuaikan direktori serta perintah PHP.

   ```cron
   * * * * * cd /path/IoT-Project-HubAIA && php artisan schedule:run >> /dev/null 2>&1
   ```

   Untuk pengembangan lokal gunakan `php artisan schedule:work`. Pemeriksaan satu kali dapat dijalankan dengan `php artisan meldapay:sync`. Integrasi menggunakan endpoint status invoice, sehingga pengaturan Callback URL bersifat opsional.

## Pengambilan perangkat

Setujui pengajuan seperti biasa. Buka **Admin → Scan QR Peminjaman**, lalu aktifkan kamera saat perangkat siap diserahkan. Minta peminjam menunjukkan QR di halaman tiket. Pemindaian yang berhasil mencatat waktu pengambilan, mengubah status menjadi aktif, dan menghabiskan token. Hasil menampilkan nomor peminjaman, nama peminjam, dan nomor seri unit. Pemindai USB atau token yang disalin dari tiket juga bisa digunakan.

Akses kamera memerlukan HTTPS atau localhost dan izin browser. Browser tanpa pembaca QR bawaan memuat decoder html5-qrcode 2.3.8 dari jsDelivr. Jika jaringan kampus memblokirnya, gunakan kolom token atau pemindai USB.

## Pembayaran kit dan komponen

Pilih QRIS di checkout. Halaman invoice menampilkan subtotal pesanan setelah voucher, biaya dari Meldapay, total yang harus dibayar, QRIS, tautan pembayaran, dan masa berlaku. Harga serta ketersediaan barang diperiksa kembali di server. QRIS memerlukan nominal rupiah bulat positif.

Status diperiksa berkala saat invoice terbuka. Pembeli juga bisa memakai **Cek status pembayaran**. Invoice terbayar menjadi pesanan lunas setelah ID dan nominal cocok. Status expired atau cancelled dari Meldapay membatalkan pesanan. Trigger stok Supabase mengembalikan unit yang dipesan. Jika koneksi ke Meldapay gagal, status pembayaran bisa diperiksa lagi. Pesanan QRIS lama yang masih pending dapat membuka invoice dari riwayat tanpa membuat pesanan kedua.

Metode bayar di meja menggunakan alur simulasi proyek sebelumnya. Tombol simulasi hanya berlaku untuk metode itu.
