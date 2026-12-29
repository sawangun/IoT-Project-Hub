-- Jalankan sekali di Supabase SQL Editor.
-- project-images  : gambar proyek (publik).
-- return-evidence : foto bukti pengembalian (privat, hanya dibuka lewat halaman admin).
insert into storage.buckets (id, name, public)
values ('project-images', 'project-images', true), ('return-evidence', 'return-evidence', false)
on conflict (id) do nothing;
