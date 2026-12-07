-- Jalankan sekali di Supabase SQL Editor.
-- Pantau Air cukup menerima foto; lokasi dan koordinat tidak wajib diisi.
ALTER TABLE sigana.water_level_reports
    ALTER COLUMN location_name DROP NOT NULL,
    ALTER COLUMN latitude DROP NOT NULL,
    ALTER COLUMN longitude DROP NOT NULL;
