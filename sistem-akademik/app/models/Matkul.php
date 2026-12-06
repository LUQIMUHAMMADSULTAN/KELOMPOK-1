<?php
class Matkul extends Model {
    protected string $table = 'matkul';

    public function all(): array {
        return $this->db->query(
            "SELECT m.*, d.nama_dosen
             FROM matkul m
             LEFT JOIN dosen d ON m.nidn = d.nidn
             ORDER BY m.nama_matkul"
        )->fetchAll();
    }

    public function allForDosen(string $nidn): array {
        $stmt = $this->db->prepare(
            "SELECT m.*, d.nama_dosen
             FROM matkul m
             LEFT JOIN dosen d ON m.nidn = d.nidn
             WHERE m.nidn = ?
             ORDER BY m.nama_matkul"
        );
        $stmt->execute([$nidn]);
        return $stmt->fetchAll();
    }

    public function allForMahasiswa(string $nim, int $semesterAktif, bool $canTakeAdvanced): array {
        $sql = "SELECT m.*, d.nama_dosen, k.id_krs
                FROM matkul m
                LEFT JOIN dosen d ON m.nidn = d.nidn
                LEFT JOIN krs k ON k.kode_matkul = m.kode_matkul
                    AND k.semester = ? AND k.nim = ?
                WHERE (m.semester = ?";
        $params = [$semesterAktif, $nim, $semesterAktif];
        if ($canTakeAdvanced) {
            $sql .= " OR (m.semester > ? AND MOD(m.semester, 2) = MOD(?, 2))";
            $params[] = $semesterAktif;
            $params[] = $semesterAktif;
        }
        $sql .= ") ORDER BY m.semester, m.hari, m.jam_mulai, m.nama_matkul";

        $stmt = $this->db->prepare(
            $sql
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findByKodeMatkul(string $kode_matkul) {
        $stmt = $this->db->prepare("SELECT * FROM matkul WHERE kode_matkul = ?");
        $stmt->execute([$kode_matkul]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        return $this->db->prepare(
            "INSERT INTO matkul (kode_matkul, nama_matkul, sks, hari, jam_mulai, jam_selesai, semester, nidn)
             VALUES (:kode_matkul, :nama_matkul, :sks, :hari, :jam_mulai, :jam_selesai, :semester, :nidn)"
        )->execute($data);
    }

    public function update(string $kode_matkul, array $data): bool {
        $data['kode_matkul'] = $kode_matkul;
        return $this->db->prepare(
            "UPDATE matkul SET nama_matkul = :nama_matkul, sks = :sks, hari = :hari,
             jam_mulai = :jam_mulai, jam_selesai = :jam_selesai,
             semester = :semester, nidn = :nidn WHERE kode_matkul = :kode_matkul"
        )->execute($data);
    }

    public function deleteByKodeMatkul(string $kode_matkul): bool {
        return $this->db->prepare("DELETE FROM matkul WHERE kode_matkul = ?")->execute([$kode_matkul]);
    }
}
