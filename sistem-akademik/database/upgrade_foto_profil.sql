USE db_akademik;

-- Menyimpan lokasi foto profil agar file tidak perlu disimpan langsung di tabel.
ALTER TABLE users ADD COLUMN foto VARCHAR(255) NULL AFTER full_name;