-- Pusat Bantuan Admin: tiket kendala yang disimpan di Supabase PostgreSQL.
-- Aman dijalankan lebih dari sekali.
CREATE TABLE IF NOT EXISTS public.admin_help_tickets (
    id BIGSERIAL PRIMARY KEY,
    reported_by UUID NULL,
    category VARCHAR(40) NOT NULL,
    priority VARCHAR(20) NOT NULL DEFAULT 'normal',
    device_reference VARCHAR(120) NULL,
    description TEXT NOT NULL,
    status VARCHAR(24) NOT NULL DEFAULT 'open',
    admin_response TEXT NULL,
    handled_by UUID NULL,
    resolved_at TIMESTAMPTZ NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT admin_help_tickets_category_check
        CHECK (category IN ('locker', 'borrowing', 'project', 'purchase', 'account', 'other')),
    CONSTRAINT admin_help_tickets_priority_check
        CHECK (priority IN ('low', 'normal', 'high', 'urgent')),
    CONSTRAINT admin_help_tickets_status_check
        CHECK (status IN ('open', 'in_progress', 'resolved', 'closed'))
);

ALTER TABLE public.admin_help_tickets ENABLE ROW LEVEL SECURITY;

CREATE INDEX IF NOT EXISTS admin_help_tickets_status_created_idx
    ON public.admin_help_tickets (status, created_at DESC);
CREATE INDEX IF NOT EXISTS admin_help_tickets_reporter_created_idx
    ON public.admin_help_tickets (reported_by, created_at DESC);
