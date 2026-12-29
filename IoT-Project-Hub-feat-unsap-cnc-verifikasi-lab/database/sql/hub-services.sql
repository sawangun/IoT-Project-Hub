-- Run once on the application's Supabase Postgres database as the Laravel database owner.
begin;
create schema if not exists hub_private;
revoke all on schema hub_private from public, anon, authenticated;
create table if not exists hub_private.addresses (
 id bigserial primary key, owner_id uuid not null references public.profiles(id) on delete cascade,
 payload text not null, is_primary boolean not null default false
);
create unique index if not exists one_primary_address on hub_private.addresses(owner_id) where is_primary;
create table if not exists hub_private.loan_files (
 borrowing_id bigint primary key references public.borrowings(id) on delete cascade,
 identity_file text not null, letter text, submitted_at timestamptz not null default now()
);
revoke all on hub_private.addresses, hub_private.loan_files from public, anon, authenticated;
commit;
