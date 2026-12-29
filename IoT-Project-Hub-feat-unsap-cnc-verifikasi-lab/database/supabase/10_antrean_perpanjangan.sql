-- Antrean proyek + perpanjangan peminjaman. Jalankan sekali di Supabase SQL Editor.
create table if not exists public.waitlists (
  id            bigint generated always as identity primary key,
  user_id       uuid   not null references public.profiles (id) on delete cascade,
  project_id    bigint not null references public.projects (id) on delete cascade,
  mode          text   not null check (mode in ('notify', 'queue')),
  activity_type text,
  purpose       text,
  duration_days int    check (duration_days between 1 and 30),
  status        text   not null default 'waiting' check (status in ('waiting', 'notified', 'selected', 'cancelled')),
  borrowing_id  bigint references public.borrowings (id) on delete set null,
  created_at    timestamptz not null default now(),
  updated_at    timestamptz not null default now()
);
create unique index if not exists waitlists_one_waiting on public.waitlists (user_id, project_id) where status = 'waiting';

create table if not exists public.borrowing_extensions (
  id           bigint generated always as identity primary key,
  borrowing_id bigint not null references public.borrowings (id) on delete cascade,
  old_due_date date   not null,
  new_due_date date   not null,
  reason       text   not null,
  status       text   not null default 'pending' check (status in ('pending', 'approved', 'rejected')),
  reviewed_by  uuid   references public.profiles (id) on delete set null,
  reviewed_at  timestamptz,
  created_at   timestamptz not null default now()
);
create unique index if not exists extensions_one_pending on public.borrowing_extensions (borrowing_id) where status = 'pending';

-- Tanpa policy: tabel tidak bisa diakses lewat API publik Supabase, hanya lewat aplikasi Laravel.
alter table public.waitlists            enable row level security;
alter table public.borrowing_extensions enable row level security;
