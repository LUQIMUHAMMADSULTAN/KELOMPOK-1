<?php
class Mahasiswa extends Model {
    protected string $table = 'mahasiswa';

    // Ambil seluruh mahasiswa untuk daftar yang ditampilkan menurut nama.
    public function all(): array {
        return $this->db->query("SELECT * FROM mahasiswa ORDER BY nama_mahasiswa")->fetchAll();
    }

    // Cari satu profil menggunakan NIM sebagai identitas unik.
    public function findByNim(string $nim) {
        $stmt = $this->db->prepare("SELECT * FROM mahasiswa WHERE nim = ?");
        $stmt->execute([$nim]);
        return $stmt->fetch();
    }

    // Simpan identitas, semester aktif, dan alamat mahasiswa baru.
    public function create(array $data): bool {
        return $this->db->prepare(
            "INSERT INTO mahasiswa (nim, nama_mahasiswa, semester_aktif, alamat)
             VALUES (:nim, :nama_mahasiswa, :semester_aktif, :alamat)"
        )->execute($data);
    }

    // Perbarui data selain NIM agar identitas utama tetap konsisten.
    public function update(string $nim, array $data): bool {
        $data['nim'] = $nim;
        return $this->db->prepare(
            "UPDATE mahasiswa SET nama_mahasiswa = :nama_mahasiswa,
             semester_aktif = :semester_aktif, alamat = :alamat WHERE nim = :nim"
        )->execute($data);
    }

    // Hapus profil berdasarkan identitas NIM.
    public function deleteByNim(string $nim): bool {
        return $this->db->prepare("DELETE FROM mahasiswa WHERE nim = ?")->execute([$nim]);
    }
}
