<?php
class Mahasiswa extends Model {
    protected string $table = 'mahasiswa';

    public function all(): array {
        return $this->db->query("SELECT * FROM mahasiswa ORDER BY nama_mahasiswa")->fetchAll();
    }

    public function findByNim(string $nim) {
        $stmt = $this->db->prepare("SELECT * FROM mahasiswa WHERE nim = ?");
        $stmt->execute([$nim]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        return $this->db->prepare(
            "INSERT INTO mahasiswa (nim, nama_mahasiswa, semester_aktif, alamat)
             VALUES (:nim, :nama_mahasiswa, :semester_aktif, :alamat)"
        )->execute($data);
    }

    public function update(string $nim, array $data): bool {
        $data['nim'] = $nim;
        return $this->db->prepare(
            "UPDATE mahasiswa SET nama_mahasiswa = :nama_mahasiswa,
             semester_aktif = :semester_aktif, alamat = :alamat WHERE nim = :nim"
        )->execute($data);
    }

    public function deleteByNim(string $nim): bool {
        return $this->db->prepare("DELETE FROM mahasiswa WHERE nim = ?")->execute([$nim]);
    }
}
