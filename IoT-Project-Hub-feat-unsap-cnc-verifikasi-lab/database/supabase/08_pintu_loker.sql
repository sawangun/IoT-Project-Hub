-- Status pintu loker. Jalankan sekali di Supabase SQL Editor.
alter table public.lockers
  add column if not exists door_status text not null default 'closed' check (door_status in ('open', 'closed')),
  add column if not exists updated_at timestamptz not null default now();
