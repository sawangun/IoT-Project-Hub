-- Detak jantung perangkat loker (ESP32). Jalankan sekali di Supabase SQL Editor.
alter table public.lockers
  add column if not exists last_seen_at timestamptz;
