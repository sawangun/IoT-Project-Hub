-- Jalankan sekali di Supabase SQL Editor (setelah database/sql/hub-services.sql).
begin;
create table if not exists hub_private.cart_items (
  owner_id uuid   not null references public.profiles(id) on delete cascade,
  type     text   not null check (type in ('kit', 'component')),
  item_id  bigint not null,
  qty      int    not null check (qty > 0),
  added_at timestamptz not null default now(),
  primary key (owner_id, type, item_id)
);
revoke all on hub_private.cart_items from public, anon, authenticated;
commit;
