# Integrasi Telegram pesanan IoT Project Hub

1. Buat bot melalui @BotFather dan salin token.
2. Buat grup privat admin/CNC, tambahkan bot, lalu ambil chat_id grup melalui getUpdates setelah ada pesan baru.
3. Dapatkan ID numerik akun Telegram admin/operator yang boleh mengubah status.
4. Isi Render: TELEGRAM_BOT_TOKEN, TELEGRAM_ORDER_CHAT_ID, TELEGRAM_WEBHOOK_SECRET (acak, 64 karakter hex), TELEGRAM_ALLOWED_USER_IDS (ID dipisah koma).
5. Jalankan database/supabase/06_telegram_order_tracking.sql di Supabase SQL Editor SEBELUM deploy.
6. Deploy branch, lalu jalankan php artisan optimize:clear dan php artisan telegram:webhook:set melalui Render Shell.
7. Scheduler yang sudah ada akan mengirim ulang notifikasi pending/failed.

Pesan dikirim setelah status invoice Meldapay tervalidasi paid. Tombol berurutan: Mulai dikemas -> Tandai dikirim -> Tandai selesai. Hanya operator terdaftar dan callback dari pesan/grup order yang tersimpan yang dapat mengubah status.

Pesan grup berisi data pembeli, nomor HP, alamat, catatan, barang, dan total. Gunakan grup privat dan batasi keanggotaan pada pihak operasional yang berwenang. Jangan commit token atau secret ke GitHub.
