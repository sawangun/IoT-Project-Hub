# Panduan Asisten AI (IoT Hub AI Assistant)

Halaman: `/asisten-ai` (route `ai.index`). Terbuka untuk guest dan pengguna login.

## Setelan `.env`
```
DB_AI_HOST= / DB_AI_PORT= / DB_AI_DATABASE= / DB_AI_USERNAME= / DB_AI_PASSWORD=
GEMINI_API_KEYS=key1,key2,key3      # pisahkan dengan koma
GROQ_API_KEY=...                    # cadangan otomatis
# opsional: GEMINI_MODEL, GROQ_MODEL, AI_HTTP_TIMEOUT, DB_AI_SSLMODE
```
Setelah mengubah `.env` jalankan `php artisan config:clear` (atau `config:cache` ulang bila memakai cache konfigurasi).

## Alur kerja
1. Backend membaca katalog dari database utama (`pgsql`, **READ-ONLY**: projects, kits, kit_items, components, project_components, hardware_units, lockers) dan menyuntikkannya ke system prompt. Hasilnya di-cache 60 detik.
2. Gemini (`gemini-2.5-flash`) dipanggil dengan rotasi key. Key yang kena 429 di-cooldown 75 detik; key yang tidak valid di-cooldown 30 menit. Bila semua key gagal, otomatis fallback ke Groq (`llama-3.3-70b-versatile`). Nama model yang menjawab tersimpan di `ai_messages.model_used`.
3. AI menutup jawaban dengan blok `[[REKOMENDASI]]{"items":[{"type":"kit","id":1}]}[[/REKOMENDASI]]`. Backend mencocokkan ID dengan database (ID palsu dibuang), lalu mengirim `recommended_items` berisi nama, harga Rupiah, stok, dan `checkout_url` ke `checkout.index?type=kit|component&id=...&qty=1`.
4. Pengguna login: percakapan disimpan di `pgsql_ai` (`ai_conversations`, `ai_messages`). Teks mentah (termasuk blok rekomendasi) disimpan, sehingga kartu dibangun ulang dengan harga/stok terbaru saat riwayat dibuka. Guest: tidak ada yang disimpan; riwayat hanya hidup di halaman.

## Endpoint
| Method | URL | Fungsi |
|---|---|---|
| GET | `/asisten-ai` | Halaman chat |
| GET | `/asisten-ai/percakapan` | Daftar riwayat (guest: kosong) |
| GET | `/asisten-ai/percakapan/{uuid}` | Isi pesan |
| POST | `/asisten-ai/kirim` | Kirim pesan (throttle 20/menit) |
| PATCH | `/asisten-ai/percakapan/{uuid}/pin` | Sematkan / lepas |
| DELETE | `/asisten-ai/percakapan/{uuid}` | Hapus obrolan + pesannya |

Setiap percakapan dicek kepemilikannya terhadap `profiles.id` (uuid Supabase) pengguna login.

## Catatan
- Tabel `pgsql_ai` tidak dibuat oleh migrasi; pakai tabel yang sudah ada di Supabase.
- Koneksi harus memakai role yang boleh menulis ke dua tabel tersebut (mis. `postgres`); RLS tidak berlaku untuk role itu.
- Bila `pgsql_ai` bermasalah, chat tetap berjalan tanpa penyimpanan.
- Pembayaran di checkout tetap simulasi demo.
- Uji logika parsing: `php artisan test --filter=AiAssistantServiceTest`.
