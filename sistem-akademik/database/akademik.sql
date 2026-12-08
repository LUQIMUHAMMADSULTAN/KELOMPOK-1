CREATE DATABASE IF NOT EXISTS db_akademik
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE db_akademik;

DROP TABLE IF EXISTS nilai, krs, matkul, users, mahasiswa, dosen;

-- Data induk dosen menjadi rujukan pengajar; alamat opsional melengkapi profilnya.
CREATE TABLE dosen (
    nidn VARCHAR(20) PRIMARY KEY,
    nama_dosen VARCHAR(100),
    alamat TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE mahasiswa (
    nim VARCHAR(20) PRIMARY KEY,
    nama_mahasiswa VARCHAR(100),
    semester_aktif TINYINT UNSIGNED NOT NULL DEFAULT 1,
    -- Alamat bersifat opsional karena tidak selalu tersedia saat data dibuat.
    alamat TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Akun menyimpan identitas login, role, dan relasi ke profil akademik.
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    -- Foto disimpan sebagai path relatif ke file unggahan.
    foto VARCHAR(255) NULL,
    nidn VARCHAR(20) NULL,
    nim VARCHAR(20) NULL,
    role ENUM('admin','dosen','mahasiswa') NOT NULL DEFAULT 'dosen',
    -- Penghitung dan waktu kunci disimpan di database agar tidak hilang saat sesi berakhir.
    failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    locked_until DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_dosen FOREIGN KEY (nidn)
        REFERENCES dosen (nidn) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_users_mahasiswa FOREIGN KEY (nim)
        REFERENCES mahasiswa (nim) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Mata kuliah menghubungkan jadwal dan dosen pengampu.
CREATE TABLE matkul (
    kode_matkul VARCHAR(20) PRIMARY KEY,
    nama_matkul VARCHAR(50),
    sks CHAR(1),
    hari VARCHAR(20) NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    semester TINYINT UNSIGNED NOT NULL DEFAULT 1,
    nidn VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_matkul_dosen FOREIGN KEY (nidn)
        REFERENCES dosen (nidn) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- KRS mencatat mata kuliah yang diambil mahasiswa pada semester tertentu.
CREATE TABLE krs (
    id_krs INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20),
    kode_matkul VARCHAR(20),
    semester INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_krs_mahasiswa_matkul_semester (nim, kode_matkul, semester),
    CONSTRAINT fk_krs_mahasiswa FOREIGN KEY (nim)
        REFERENCES mahasiswa (nim) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_krs_matkul FOREIGN KEY (kode_matkul)
        REFERENCES matkul (kode_matkul) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Nilai terhubung ke satu entri KRS agar hasil studi mengikuti pengambilan mata kuliah.
CREATE TABLE nilai (
    id_nilai INT AUTO_INCREMENT PRIMARY KEY,
    id_krs INT UNIQUE,
    nilai_angka INT,
    nilai_huruf CHAR(1),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_nilai_krs FOREIGN KEY (id_krs)
        REFERENCES krs (id_krs) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- Akun awal untuk mengakses fitur administrasi sistem.
INSERT INTO users (username, password, full_name, role, nidn, nim)
VALUES (
    'admin',
    '$2y$10$eboWAK1L3ke9x6apAqYzc.Jia1idJE2KTHa4fww0X33mYV/S14X/.',
    'Administrator',
    'admin',
    NULL,
    NULL
);
