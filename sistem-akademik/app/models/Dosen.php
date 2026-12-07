<?php
class Dosen extends Model {
    protected string $table = 'dosen';

    public function all(): array {
        return $this->db->query("SELECT * FROM dosen ORDER BY nama_dosen")->fetchAll();
    }

    public function findByNidn(string $nidn) {
        $stmt = $this->db->prepare("SELECT * FROM dosen WHERE nidn = ?");
        $stmt->execute([$nidn]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        return $this->db->prepare(
           "INSERT INTO dosen (nidn, nama_dosen, alamat) VALUES (:nidn, :nama_dosen, :alamat)"
        )->execute($data);
    }

    public function update(string $nidn, array $data): bool {
        $data['nidn'] = $nidn;
        return $this->db->prepare(
            "UPDATE dosen SET nama_dosen = :nama_dosen, alamat = :alamat WHERE nidn = :nidn"
        )->execute($data);
    }

    public function deleteByNidn(string $nidn): bool {
        return $this->db->prepare("DELETE FROM dosen WHERE nidn = ?")->execute([$nidn]);
    }
}
