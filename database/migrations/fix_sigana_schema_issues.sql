-- Jalankan di Supabase SQL Editor (PostgreSQL) untuk menerapkan perbaikan skema SIGANA.

ALTER TABLE notifications
    ADD COLUMN IF NOT EXISTS disaster_id BIGINT NULL REFERENCES disasters(id) ON DELETE SET NULL ON UPDATE CASCADE;

CREATE INDEX IF NOT EXISTS notifications_disaster_id_idx ON notifications (disaster_id);

CREATE TABLE IF NOT EXISTS notification_reads (
    id BIGSERIAL PRIMARY KEY,
    notification_id BIGINT NOT NULL REFERENCES notifications(id) ON DELETE CASCADE,
    user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    read_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    UNIQUE (notification_id, user_id)
);

CREATE INDEX IF NOT EXISTS notification_reads_user_id_idx ON notification_reads (user_id);

UPDATE users SET role = 'user' WHERE role = 'users';
ALTER TABLE users ALTER COLUMN role SET DEFAULT 'user';
