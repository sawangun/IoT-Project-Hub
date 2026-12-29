# IoT Hub Kampus UNSAP

Aplikasi Laravel untuk eksplorasi proyek, rekomendasi AI, penjualan kit melalui mitra CNC, dan peminjaman unit laboratorium.

## Sebelum menerapkan perubahan

1. Cadangkan database. Jalankan [hub-services.sql](database/sql/hub-services.sql) pada Supabase sebagai pemilik database aplikasi sebelum deploy. Pastikan koneksi Laravel berhak menggunakan skema privat dan sequence alamat. Jangan tambahkan skema ini ke skema API publik.
2. Pertahankan APP_KEY yang sama antar-deploy untuk membaca alamat dan lampiran. Pastikan batas upload PHP minimal 3 MB per berkas dan post_max_size minimal 8 MB. Gunakan penyimpanan persisten untuk storage/app/public bagi foto proyek dan bukti pengembalian.
3. Atur MELDAPAY_API_KEY untuk akun merchant tim, ADMIN_WHATSAPP_NUMBER untuk konfirmasi pembeli, dan CNC_WHATSAPP_NUMBER dalam format 62 tanpa tanda tambah untuk penerusan manual. Jangan commit kunci atau data penerima.
4. Pastikan penjadwal Laravel menjalankan meldapay:sync setiap menit. Uji nominal barang, biaya QRIS, kedaluwarsa, pemulihan stok oleh trigger Supabase dan penerimaan dana merchant sebelum membuka transaksi. Ongkir nol. Stok katalog mewakili ketersediaan CNC yang diperbarui manual, terpisah dari unit lab.
5. Jalankan php artisan route:list, php artisan view:cache, php artisan test dan node --test tests/checkout-ui.cjs. Uji dengan akun umum, mahasiswa, dosen dan admin di staging.

## Panduan operasional

- Pengguna dapat membuka /panduan dari menu profil. Admin membuka /admin/help-center.
- Pengajuan mahasiswa dan dosen menunggu publikasi admin. Dosen terverifikasi dapat memeriksa pengajuan orang lain.
- Pengajuan langsung wajib disertai kartu kampus. Untuk antrean atau pengajuan yang dibuat admin, peminjam mengunggahnya di detail tiket. Dokumen dihapus ketika admin memberi keputusan.
- Saat pengembalian, peminjam mengirim bukti. Admin memeriksa foto dan perangkat sebelum menutup pinjaman. Hanya unit baik yang diumumkan tersedia.
- Untuk pesanan lunas, admin membuka WhatsApp CNC dari Pesanan pembelian. Periksa pesan sebelum mengirim dan tandai diteruskan setelah dikirim.

## Dokumentasi Landing Page

Berikut merupakan screenshot tampilan landing page IoT Project Hub yang
telah dikembangkan.

### 1. Bagian Hero / Halaman Utama

Bagian pembuka landing page memperkenalkan IoT Project Hub sebagai
portal proyek IoT kampus. Pengguna dapat langsung memilih menu untuk
menjelajahi proyek atau melihat panduan peminjaman. Bagian ini juga
menampilkan ringkasan informasi proyek, kompartemen locker, dan
laboratorium.

![Landing page - bagian hero](screenshots/01-landing-hero.png)

### 2. Fitur yang Ditawarkan

Bagian ini menjelaskan manfaat utama platform, seperti akses informasi
peminjaman, pengenalan kit dan komponen, referensi proyek, serta panduan
alur penggunaan fasilitas.

![Landing page - fitur utama](screenshots/02-fitur-utama.png)

### 3. Proyek Pilihan

Bagian proyek pilihan menampilkan beberapa contoh referensi proyek IoT,
seperti sistem deteksi banjir, integrasi lampu lalu lintas, smart
farming, dan smart city. Pengguna dapat menjelajahi proyek untuk
memperoleh inspirasi sebelum mengembangkan prototipe sendiri.

![Landing page - proyek pilihan](screenshots/03-proyek-pilihan.png)

### 4. Alur Penggunaan Platform

Bagian ini menjelaskan tahapan awal bagi pengguna, yaitu menemukan
perangkat yang dibutuhkan, masuk ke akun, kemudian mengajukan peminjaman
sesuai prosedur laboratorium.

![Landing page - alur peminjaman](screenshots/04-alur-peminjaman.png)

### 5. Ajakan Bergabung dan Footer

Pada bagian akhir landing page terdapat ajakan untuk membuat akun agar
pengguna dapat melanjutkan ke fitur proyek dan peminjaman. Footer memuat
deskripsi singkat platform serta tautan navigasi dan eksplorasi.

![Landing page - CTA dan footer](screenshots/05-cta-dan-footer.png)

