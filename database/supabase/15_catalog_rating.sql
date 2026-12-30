-- Jalankan sekali di Supabase SQL Editor. Aman dijalankan ulang.
-- NULL berarti belum dinilai. Katalog menampilkan 5,0* tanpa membuat ulasan fiktif.
begin;

alter table public.kits
    add column if not exists catalog_rating numeric(2,1)
    check (catalog_rating between 1.0 and 5.0);

alter table public.components
    add column if not exists catalog_rating numeric(2,1)
    check (catalog_rating between 1.0 and 5.0);

commit;

-- Contoh opsional untuk admin. Ganti ID dan nilai sesuai data sebenarnya.
-- update public.kits set catalog_rating = 4.8 where id = 9;
-- update public.components set catalog_rating = 4.6 where id = 12;
-- Kembalikan nilai ke NULL untuk memakai tampilan bawaan.
