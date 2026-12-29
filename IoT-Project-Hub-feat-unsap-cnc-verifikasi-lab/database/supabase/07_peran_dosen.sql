-- Peran 'dosen' untuk akun @unsap.ac.id (mahasiswa tetap @student.unsap.ac.id).
-- Supabase SQL Editor: jalankan BAGIAN 1 dulu (Run), lalu BAGIAN 2 di eksekusi terpisah.
-- (Nilai enum baru belum bisa dipakai dalam transaksi yang sama.)

-- ===== BAGIAN 1 =====
alter type public.user_role add value if not exists 'dosen';

-- ===== BAGIAN 2 =====
create or replace function public.apply_campus_role()
returns trigger language plpgsql set search_path = '' as $$
declare
  v_domain text := lower(split_part(coalesce(new.email, ''), '@', 2));
begin
  if new.role::text <> 'admin' then
    new.role := case
      when v_domain = 'unsap.ac.id'         then 'dosen'::public.user_role
      when v_domain = 'student.unsap.ac.id' then 'mahasiswa'::public.user_role
      else 'umum'::public.user_role end;
  end if;
  return new;
end;
$$;

update public.profiles set role = case
    when lower(split_part(coalesce(email, ''), '@', 2)) = 'unsap.ac.id'         then 'dosen'::public.user_role
    when lower(split_part(coalesce(email, ''), '@', 2)) = 'student.unsap.ac.id' then 'mahasiswa'::public.user_role
    else 'umum'::public.user_role end
where role::text <> 'admin';

-- Peminjaman: civitas (mahasiswa & dosen) + admin
drop policy if exists "borrowings: khusus civitas" on public.borrowings;
create policy "borrowings: khusus civitas" on public.borrowings as restrictive for insert to authenticated
  with check (exists (select 1 from public.profiles p where p.id = (select auth.uid()) and p.role::text in ('mahasiswa', 'dosen', 'admin')));
