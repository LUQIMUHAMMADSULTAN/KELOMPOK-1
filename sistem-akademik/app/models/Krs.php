<?php
class Krs extends Model {
    protected string $table = 'krs';

    public function all(): array {
        return $this->db->query(
            "SELECT k.*, m.nama_mahasiswa, c.nama_matkul, c.sks, c.hari,
                    c.jam_mulai, c.jam_selesai, c.semester AS semester_matkul
             FROM krs k
             LEFT JOIN mahasiswa m ON k.nim = m.nim
             LEFT JOIN matkul c ON k.kode_matkul = c.kode_matkul
             ORDER BY k.created_at DESC"
        )->fetchAll();
    }

    public function allForMahasiswa(string $nim): array {
        $stmt = $this->db->prepare(
            "SELECT k.*, m.nama_mahasiswa, c.nama_matkul, c.sks, c.hari,
                    c.jam_mulai, c.jam_selesai, c.semester AS semester_matkul,
                    d.nama_dosen, n.nilai_angka, n.nilai_huruf
             FROM krs k
             LEFT JOIN mahasiswa m ON k.nim = m.nim
             LEFT JOIN matkul c ON k.kode_matkul = c.kode_matkul
             LEFT JOIN dosen d ON c.nidn = d.nidn
             LEFT JOIN nilai n ON n.id_krs = k.id_krs
             WHERE k.nim = ?
             ORDER BY k.semester, c.hari, c.jam_mulai, c.nama_matkul"
        );
        $stmt->execute([$nim]);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            if ($row['nilai_angka'] !== null) {
                $row['nilai_huruf'] = konversi_nilai_huruf((int) $row['nilai_angka']);
            }
        }
        unset($row);
        return $rows;
    }

    public function allForDosen(string $nidn): array {
        $stmt = $this->db->prepare(
            "SELECT k.*, m.nama_mahasiswa, c.nama_matkul, c.sks, c.hari,
                    c.jam_mulai, c.jam_selesai, c.semester AS semester_matkul,
                    n.id_nilai, n.nilai_angka, n.nilai_huruf
             FROM krs k
             JOIN mahasiswa m ON k.nim = m.nim
             JOIN matkul c ON k.kode_matkul = c.kode_matkul
             LEFT JOIN nilai n ON n.id_krs = k.id_krs
             WHERE c.nidn = ?
             ORDER BY k.semester, m.nama_mahasiswa, c.nama_matkul"
        );
        $stmt->execute([$nidn]);
        return $stmt->fetchAll();
    }

    public function hasForMahasiswa(string $nim, string $kode_matkul, int $semester): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM krs WHERE nim = ? AND kode_matkul = ? AND semester = ?"
        );
        $stmt->execute([$nim, $kode_matkul, $semester]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function creditsForMahasiswaInSemester(string $nim, int $semester): int {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(CAST(m.sks AS UNSIGNED)), 0)
             FROM krs k
             JOIN matkul m ON k.kode_matkul = m.kode_matkul
             WHERE k.nim = ? AND k.semester = ?"
        );
        $stmt->execute([$nim, $semester]);
        return (int) $stmt->fetchColumn();
    }

    public function hasScheduleConflict(
        string $nim,
        int $semester,
        string $hari,
        string $jamMulai,
        string $jamSelesai
    ): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM krs k
             JOIN matkul m ON k.kode_matkul = m.kode_matkul
             WHERE k.nim = ? AND k.semester = ? AND m.hari = ?
               AND m.jam_mulai < ? AND m.jam_selesai > ?"
        );
        $stmt->execute([$nim, $semester, $hari, $jamSelesai, $jamMulai]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function hasIncompleteScheduleForMahasiswa(string $nim, int $semester): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM krs k
             JOIN matkul m ON k.kode_matkul = m.kode_matkul
             WHERE k.nim = ? AND k.semester = ?
               AND (m.jam_mulai IS NULL OR m.jam_selesai IS NULL)"
        );
        $stmt->execute([$nim, $semester]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function findForDosen(int $id_krs, string $nidn) {
        $stmt = $this->db->prepare(
            "SELECT k.* FROM krs k
             JOIN matkul c ON k.kode_matkul = c.kode_matkul
             WHERE k.id_krs = ? AND c.nidn = ?"
        );
        $stmt->execute([$id_krs, $nidn]);
        return $stmt->fetch();
    }

    public function find(int $id_krs) {
        $stmt = $this->db->prepare("SELECT * FROM krs WHERE id_krs = ?");
        $stmt->execute([$id_krs]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        return $this->db->prepare(
            "INSERT INTO krs (nim, kode_matkul, semester)
             VALUES (:nim, :kode_matkul, :semester)"
        )->execute($data);
    }

    public function update(int $id_krs, array $data): bool {
        $data['id_krs'] = $id_krs;
        return $this->db->prepare(
            "UPDATE krs SET nim = :nim, kode_matkul = :kode_matkul, semester = :semester
             WHERE id_krs = :id_krs"
        )->execute($data);
    }

    public function delete(int $id_krs): bool {
        return $this->db->prepare("DELETE FROM krs WHERE id_krs = ?")->execute([$id_krs]);
    }
}
