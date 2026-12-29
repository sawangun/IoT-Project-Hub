-- 09_statistik_proyek.sql
-- Menambahkan penghitung "dilihat" pada proyek. Jalankan sekali di Supabase SQL Editor.
-- Jumlah "disimpan" tidak butuh kolom: dihitung langsung dari tabel saved_projects.
-- Jumlah "dibeli" kit/komponen dihitung dari order_items pada pesanan yang sudah dibayar.

alter table public.projects
  add column if not exists views_count bigint not null default 0;

create index if not exists order_items_kit_id_idx       on public.order_items (kit_id)       where kit_id is not null;
create index if not exists order_items_component_id_idx on public.order_items (component_id) where component_id is not null;
