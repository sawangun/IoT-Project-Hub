# Perubahan: beranda baru, simpan/dilihat/dibeli

Salin isi folder ini ke root proyek (timpa file yang sama), lalu:
1. Jalankan `database/supabase/09_statistik_proyek.sql` di Supabase SQL Editor
   (atau `php artisan migrate`) untuk menambah kolom `projects.views_count`.
2. Kosongkan cache view: `php artisan view:clear`.

- Ulasan/rating dihapus dari kartu proyek, detail proyek, beranda tamu, dan kit & komponen.
- Simpan: tanpa reload, angka tiap proyek + total di badge navbar naik/turun otomatis.
- Dilihat: dihitung asli (1x per sesi per proyek), tampil sebagai teks kecil beraksen ikon abu-abu.
- Kit & komponen: "N kali dibeli" dari pesanan berstatus paid/processing/ready_pickup/completed.
