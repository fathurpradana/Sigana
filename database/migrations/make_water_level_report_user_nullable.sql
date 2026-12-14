-- Mengizinkan pengunjung tanpa login menyimpan riwayat hasil Pantau Air.
ALTER TABLE water_level_reports
    ALTER COLUMN user_id DROP NOT NULL;
