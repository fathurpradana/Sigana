-- Jalankan sekali di Supabase SQL Editor jika evacuation_points sudah ada.
-- Menambah hubungan titik evakuasi dengan satu kejadian bencana terverifikasi.
ALTER TABLE sigana.evacuation_points
    ADD COLUMN IF NOT EXISTS disaster_id BIGINT NULL;

DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM pg_constraint
        WHERE conname = 'evacuation_points_disaster_id_foreign'
          AND conrelid = 'sigana.evacuation_points'::regclass
    ) THEN
        ALTER TABLE sigana.evacuation_points
            ADD CONSTRAINT evacuation_points_disaster_id_foreign
            FOREIGN KEY (disaster_id) REFERENCES sigana.disasters(id) ON DELETE SET NULL;
    END IF;
END $$;

CREATE INDEX IF NOT EXISTS evacuation_points_disaster_id_idx
    ON sigana.evacuation_points (disaster_id);
