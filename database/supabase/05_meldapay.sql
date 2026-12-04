-- Jalankan setelah 01_schema.sql. Baris pesanan lama tetap dapat dibaca.
alter table public.orders
  add column if not exists checkout_key uuid,
  add column if not exists meldapay_id text,
  add column if not exists meldapay_fee bigint,
  add column if not exists meldapay_total bigint,
  add column if not exists meldapay_qr text,
  add column if not exists meldapay_link text,
  add column if not exists meldapay_expiry text,
  add column if not exists meldapay_status text;
create unique index if not exists orders_checkout_key on public.orders(user_id, checkout_key);
create unique index if not exists orders_meldapay_id on public.orders(meldapay_id);
