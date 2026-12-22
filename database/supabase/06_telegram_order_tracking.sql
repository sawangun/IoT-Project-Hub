-- Run once in Supabase SQL Editor before deploying Telegram integration.
alter type public.order_status add value if not exists 'shipped';

alter table public.orders
  add column if not exists telegram_notification_status text,
  add column if not exists telegram_chat_id text,
  add column if not exists telegram_message_id bigint,
  add column if not exists telegram_last_attempt_at timestamptz,
  add column if not exists telegram_notified_at timestamptz,
  add column if not exists telegram_notification_error text;

do $$
begin
  if not exists (select 1 from pg_constraint where conname = 'orders_telegram_notification_status_check'
    and conrelid = 'public.orders'::regclass) then
    alter table public.orders add constraint orders_telegram_notification_status_check
      check (telegram_notification_status is null or telegram_notification_status in ('pending','sending','sent','failed','skipped'));
  end if;
end;
$$;

create index if not exists orders_telegram_notification_retry
  on public.orders(status, telegram_notification_status, telegram_last_attempt_at)
  where telegram_notification_status is not null;

-- Preserve existing stock restoration and in-app order notification behavior.
create or replace function public.on_order_status_change()
returns trigger language plpgsql security definer set search_path = ''
as $$
declare v_message text;
begin
  if old.status is distinct from new.status then
    if new.status = 'cancelled' and old.status <> 'cancelled' then
      update public.kits k set stock = k.stock + s.q
        from (select kit_id, sum(qty)::int q from public.order_items where order_id = new.id and kit_id is not null group by kit_id) s
       where k.id = s.kit_id;
      update public.components c set stock = c.stock + s.q
        from (select component_id, sum(qty)::int q from public.order_items where order_id = new.id and component_id is not null group by component_id) s
       where c.id = s.component_id;
    end if;
    v_message := case new.status::text
      when 'pending' then 'Pesanan #' || new.id || ' dibuat dan menunggu pembayaran.'
      when 'paid' then 'Pembayaran pesanan #' || new.id || ' diterima.'
      when 'processing' then 'Pesanan #' || new.id || ' sedang dikemas.'
      when 'shipped' then 'Pesanan #' || new.id || ' sedang dalam pengiriman.'
      when 'ready_pickup' then 'Pesanan #' || new.id || ' siap diambil di kampus.'
      when 'completed' then 'Pesanan #' || new.id || ' selesai.'
      when 'cancelled' then 'Pesanan #' || new.id || ' dibatalkan.'
      else 'Status pesanan #' || new.id || ' diperbarui menjadi ' || new.status::text || '.'
    end;
    insert into public.notifications(user_id,type,message) values(new.user_id,'order_status',v_message);
  end if;
  return new;
end;
$$;
-- New orders are marked pending by Laravel. Existing orders remain NULL and are not re-sent.
