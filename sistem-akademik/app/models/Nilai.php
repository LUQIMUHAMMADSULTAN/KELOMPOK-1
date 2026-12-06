<?php
class Nilai extends Model {
    protected string $table = 'nilai';

    public function all(): array {
        $rows = $this->db->query(
            "SELECT n.*, k.nim, k.kode_matkul, k.semester, m.nama_mahasiswa, c.nama_matkul
             FROM nilai n
             LEFT JOIN krs k ON n.id_krs = k.id_krs
             LEFT JOIN mahasiswa m ON k.nim = m.nim
             LEFT JOIN matkul c ON k.kode_matkul = c.kode_matkul
             ORDER BY n.created_at DESC"
        )->fetchAll();
        return $this->withCalculatedLetters($rows);
    }

    public function allForDosen(string $nidn): array {
        $stmt = $this->db->prepare(
            "SELECT n.*, k.nim, k.kode_matkul, k.semester, m.nama_mahasiswa, c.nama_matkul
             FROM nilai n
             JOIN krs k ON n.id_krs = k.id_krs
             JOIN mahasiswa m ON k.nim = m.nim
             JOIN matkul c ON k.kode_matkul = c.kode_matkul
             WHERE c.nidn = ?
             ORDER BY n.created_at DESC"
        );
        $stmt->execute([$nidn]);
        return $this->withCalculatedLetters($stmt->fetchAll());
    }

    public function allForMahasiswa(string $nim): array {
        $stmt = $this->db->prepare(
            "SELECT n.*, k.nim, k.kode_matkul, k.semester, m.nama_mahasiswa, c.nama_matkul
             FROM nilai n
             JOIN krs k ON n.id_krs = k.id_krs
             JOIN mahasiswa m ON k.nim = m.nim
             JOIN matkul c ON k.kode_matkul = c.kode_matkul
             WHERE k.nim = ?
             ORDER BY k.semester, c.nama_matkul"
        );
        $stmt->execute([$nim]);
        return $this->withCalculatedLetters($stmt->fetchAll());
    }

    public function academicSummaryForMahasiswa(string $nim): array {
        $stmt = $this->db->prepare(
            "SELECT k.semester, n.nilai_angka, m.sks
             FROM nilai n
             JOIN krs k ON n.id_krs = k.id_krs
             JOIN matkul m ON k.kode_matkul = m.kode_matkul
             WHERE k.nim = ? AND n.nilai_angka IS NOT NULL
               AND CAST(m.sks AS UNSIGNED) > 0
             ORDER BY k.semester"
        );
        $stmt->execute([$nim]);
        return $this->calculateAcademicSummary($stmt->fetchAll());
    }

    private function calculateAcademicSummary(array $rows): array {
        $totalMutu = 0.0;
        $totalSks = 0;
        $semesterTotals = [];
        foreach ($rows as $row) {
            $semester = (int) $row['semester'];
            $sks = (int) $row['sks'];
            if ($sks <= 0 || $row['nilai_angka'] === null) {
                continue;
            }
            $huruf = konversi_nilai_huruf((int) $row['nilai_angka']);
            $mutu = bobot_nilai_huruf($huruf) * $sks;

            $totalMutu += $mutu;
            $totalSks += $sks;
            $semesterTotals[$semester]['mutu'] = ($semesterTotals[$semester]['mutu'] ?? 0) + $mutu;
            $semesterTotals[$semester]['sks'] = ($semesterTotals[$semester]['sks'] ?? 0) + $sks;
        }

        $ips = [];
        foreach ($semesterTotals as $semester => $totals) {
            $ips[$semester] = round($totals['mutu'] / $totals['sks'], 2);
        }

        return [
            'ipk' => $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 0.0,
            'ips' => $ips,
        ];
    }

    public function availableKrsForDosen(string $nidn): array {
        $stmt = $this->db->prepare(
            "SELECT k.*, m.nama_mahasiswa, c.nama_matkul
             FROM krs k
             JOIN mahasiswa m ON k.nim = m.nim
             JOIN matkul c ON k.kode_matkul = c.kode_matkul
             LEFT JOIN nilai n ON n.id_krs = k.id_krs
             WHERE c.nidn = ? AND n.id_nilai IS NULL
             ORDER BY k.semester, m.nama_mahasiswa, c.nama_matkul"
        );
        $stmt->execute([$nidn]);
        return $stmt->fetchAll();
    }

    public function findForDosen(int $id_nilai, string $nidn) {
        $stmt = $this->db->prepare(
            "SELECT n.*, k.nim, k.kode_matkul, k.semester, m.nama_mahasiswa, c.nama_matkul
             FROM nilai n
             JOIN krs k ON n.id_krs = k.id_krs
             JOIN mahasiswa m ON k.nim = m.nim
             JOIN matkul c ON k.kode_matkul = c.kode_matkul
             WHERE n.id_nilai = ? AND c.nidn = ?"
        );
        $stmt->execute([$id_nilai, $nidn]);
        return $stmt->fetch();
    }

    public function findByKrs(int $id_krs) {
        $stmt = $this->db->prepare("SELECT * FROM nilai WHERE id_krs = ?");
        $stmt->execute([$id_krs]);
        return $stmt->fetch();
    }

    private function withCalculatedLetters(array $rows): array {
        foreach ($rows as &$row) {
            if ($row['nilai_angka'] !== null) {
                $row['nilai_huruf'] = konversi_nilai_huruf((int) $row['nilai_angka']);
            }
        }
        unset($row);
        return $rows;
    }

    public function find(int $id_nilai) {
        $stmt = $this->db->prepare("SELECT * FROM nilai WHERE id_nilai = ?");
        $stmt->execute([$id_nilai]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        return $this->db->prepare(
            "INSERT INTO nilai (id_krs, nilai_angka, nilai_huruf)
             VALUES (:id_krs, :nilai_angka, :nilai_huruf)"
        )->execute($data);
    }

    public function update(int $id_nilai, array $data): bool {
        $data['id_nilai'] = $id_nilai;
        return $this->db->prepare(
            "UPDATE nilai SET id_krs = :id_krs, nilai_angka = :nilai_angka,
             nilai_huruf = :nilai_huruf WHERE id_nilai = :id_nilai"
        )->execute($data);
    }

    public function delete(int $id_nilai): bool {
        return $this->db->prepare("DELETE FROM nilai WHERE id_nilai = ?")->execute([$id_nilai]);
    }

    public function updateForDosen(int $id_nilai, string $nidn, array $data): bool {
        $data['id_nilai'] = $id_nilai;
        $data['nidn'] = $nidn;
        return $this->db->prepare(
            "UPDATE nilai n
             JOIN krs k ON n.id_krs = k.id_krs
             JOIN matkul c ON k.kode_matkul = c.kode_matkul
             SET n.id_krs = :id_krs, n.nilai_angka = :nilai_angka, n.nilai_huruf = :nilai_huruf
             WHERE n.id_nilai = :id_nilai AND c.nidn = :nidn"
        )->execute($data);
    }

    public function deleteForDosen(int $id_nilai, string $nidn): bool {
        return $this->db->prepare(
            "DELETE n FROM nilai n
             JOIN krs k ON n.id_krs = k.id_krs
             JOIN matkul c ON k.kode_matkul = c.kode_matkul
             WHERE n.id_nilai = ? AND c.nidn = ?"
        )->execute([$id_nilai, $nidn]);
    }
}
