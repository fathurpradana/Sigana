-- Jalankan sekali di Supabase SQL Editor untuk membatasi masa aktif tautan keluarga.
ALTER TABLE sigana.family_safe_checks
    ADD COLUMN IF NOT EXISTS share_expires_at TIMESTAMP NULL;

UPDATE sigana.family_safe_checks
SET share_expires_at = checked_at + INTERVAL '24 hours'
WHERE share_token_hash IS NOT NULL
  AND share_expires_at IS NULL;
