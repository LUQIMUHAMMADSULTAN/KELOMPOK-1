USE db_akademik;
-- Menambahkan alamat agar profil dosen dan mahasiswa dapat menyimpan lokasi.
-- Alamat untuk profil mahasiswa dan dosen
ALTER TABLE mahasiswa ADD COLUMN alamat TEXT NULL AFTER semester_aktif;
ALTER TABLE dosen ADD COLUMN alamat TEXT NULL AFTER nama_dosen;
-- Menyimpan status percobaan login agar aturan kunci akun tetap berlaku lintas sesi.
-- Pembatasan percobaan login (3x salah = kunci 30 menit)
ALTER TABLE users ADD COLUMN failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER role;
ALTER TABLE users ADD COLUMN locked_until DATETIME NULL AFTER failed_attempts;