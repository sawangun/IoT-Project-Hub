-- Jalankan sekali di Supabase SQL Editor.
create or replace function public.apply_campus_role()
returns trigger language plpgsql set search_path = '' as $$
begin
  if new.role::text <> 'admin' then
    new.role := case when lower(split_part(coalesce(new.email, ''), '@', 2)) in ('student.unsap.ac.id', 'unsap.ac.id')
      then 'mahasiswa'::public.user_role else 'umum'::public.user_role end;
  end if;
  return new;
end;
$$;

drop trigger if exists trg_profiles_campus_role on public.profiles;
create trigger trg_profiles_campus_role before insert on public.profiles
  for each row execute function public.apply_campus_role();

update public.profiles set role = case when lower(split_part(coalesce(email, ''), '@', 2)) in ('student.unsap.ac.id', 'unsap.ac.id')
  then 'mahasiswa'::public.user_role else 'umum'::public.user_role end
where role::text <> 'admin';

drop policy if exists "borrowings: khusus civitas" on public.borrowings;
create policy "borrowings: khusus civitas" on public.borrowings as restrictive for insert to authenticated
  with check (exists (select 1 from public.profiles p where p.id = (select auth.uid()) and p.role::text in ('mahasiswa', 'admin')));
