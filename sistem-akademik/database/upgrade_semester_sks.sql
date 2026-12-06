USE db_akademik;

ALTER TABLE mahasiswa
    ADD COLUMN semester_aktif TINYINT UNSIGNED NOT NULL DEFAULT 1 AFTER nama_mahasiswa;

ALTER TABLE matkul
    CHANGE COLUMN jam jam_mulai TIME NULL,
    ADD COLUMN jam_selesai TIME NULL AFTER jam_mulai;

UPDATE nilai
SET nilai_huruf = CASE
    WHEN nilai_angka >= 80 THEN 'A'
    WHEN nilai_angka >= 70 THEN 'B'
    WHEN nilai_angka >= 60 THEN 'C'
    WHEN nilai_angka >= 50 THEN 'D'
    ELSE 'E'
END
WHERE nilai_angka IS NOT NULL;
