# Notifikasi, antrean, dan perpanjangan

1. Salin isi zip ini ke root proyek (timpa file yang sama).
2. Jalankan `database/supabase/10_antrean_perpanjangan.sql` di Supabase SQL Editor.
3. `php artisan view:clear` dan `php artisan route:clear`.

Coba: akun A pinjam proyek sampai berstatus aktif, akun B antre di halaman proyek,
A kembalikan dengan kondisi "baik", lalu admin buka menu "Antrean & Perpanjangan".
