-- Jalankan sekali jika tabel water_level_reports sudah ada dari versi fitur input manual.
ALTER TABLE sigana.water_level_reports
    ADD COLUMN IF NOT EXISTS photo_path VARCHAR(255) NULL,
    ADD COLUMN IF NOT EXISTS photo_mime_type VARCHAR(50) NULL,
    ADD COLUMN IF NOT EXISTS measurement_confidence VARCHAR(20) NULL,
    ADD COLUMN IF NOT EXISTS measurement_reference VARCHAR(255) NULL;
