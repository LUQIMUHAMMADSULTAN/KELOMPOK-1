<?php
class NilaiController extends Controller {
    public function index(): void {
        $this->requireRole(['admin', 'dosen', 'mahasiswa']);
        $nilaiModel = $this->model('Nilai');
        if ($_SESSION['role'] === 'dosen') {
            $nilai = $nilaiModel->allForDosen($_SESSION['nidn']);
        } elseif ($_SESSION['role'] === 'mahasiswa') {
            $nilai = $nilaiModel->allForMahasiswa($_SESSION['nim']);
        } else {
            $nilai = $nilaiModel->all();
        }
        $summary = $_SESSION['role'] === 'mahasiswa'
            ? $nilaiModel->academicSummaryForMahasiswa($_SESSION['nim'])
            : null;
        $this->view('nilai/index', [
            'title' => 'Data Nilai',
            'nilai' => $nilai,
            'summary' => $summary,
        ]);
    }

    public function create(): void {
        $this->requireRole(['admin', 'dosen']);
        $krs = $_SESSION['role'] === 'dosen'
            ? $this->model('Nilai')->availableKrsForDosen($_SESSION['nidn'])
            : $this->model('Krs')->all();
        $this->view('nilai/create', [
            'title' => 'Tambah Nilai',
            'krs' => $krs,
        ]);
    }

    public function store(): void {
        $this->requireRole(['admin', 'dosen']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('nilai');
        $input = array_map('trim', $_POST);
        $id_krs = (int) ($input['id_krs'] ?? 0);
        $nilaiAngka = filter_var($input['nilai_angka'] ?? null, FILTER_VALIDATE_INT);
        if ($id_krs <= 0 || $nilaiAngka === false || $nilaiAngka === null
            || $nilaiAngka < 0 || $nilaiAngka > 100) {
            $this->flash('danger', 'KRS wajib dipilih dan nilai angka harus berupa bilangan bulat 0 sampai 100.');
            $this->redirect('nilai/create');
        }

        $krsModel = $this->model('Krs');
        $krs = $_SESSION['role'] === 'dosen'
            ? $krsModel->findForDosen($id_krs, $_SESSION['nidn'])
            : $krsModel->find($id_krs);
        if (!$krs) {
            $this->flash('danger', 'KRS tidak ditemukan atau bukan mata kuliah yang Anda ajar.');
            $this->redirect('nilai');
        }
        if ($this->model('Nilai')->findByKrs($id_krs)) {
            $this->flash('danger', 'Nilai untuk KRS tersebut sudah tersedia.');
            $this->redirect('nilai');
        }

        $this->model('Nilai')->create([
            'id_krs' => $id_krs,
            'nilai_angka' => $nilaiAngka,
            'nilai_huruf' => konversi_nilai_huruf($nilaiAngka),
        ]);
        $this->flash('success', 'Nilai berhasil ditambahkan.');
        $this->redirect('nilai');
    }

    public function edit(int $id_nilai): void {
        $this->requireRole(['admin', 'dosen']);
        $nilaiModel = $this->model('Nilai');
        $nilai = $_SESSION['role'] === 'dosen'
            ? $nilaiModel->findForDosen($id_nilai, $_SESSION['nidn'])
            : $nilaiModel->find($id_nilai);
        if (!$nilai) {
            $this->flash('danger', 'Data nilai tidak ditemukan atau bukan mata kuliah yang Anda ajar.');
            $this->redirect('nilai');
        }
        $krs = $_SESSION['role'] === 'dosen'
            ? $this->model('Krs')->allForDosen($_SESSION['nidn'])
            : $this->model('Krs')->all();
        $this->view('nilai/edit', [
            'title' => 'Edit Nilai',
            'nilai' => $nilai,
            'krs' => $krs,
        ]);
    }

    public function update(): void {
        $this->requireRole(['admin', 'dosen']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('nilai');
        $input = array_map('trim', $_POST);
        $id_nilai = (int) ($input['id_nilai'] ?? 0);
        $id_krs = (int) ($input['id_krs'] ?? 0);
        $nilaiAngka = filter_var($input['nilai_angka'] ?? null, FILTER_VALIDATE_INT);
        if ($id_nilai <= 0 || $id_krs <= 0 || $nilaiAngka === false || $nilaiAngka === null
            || $nilaiAngka < 0 || $nilaiAngka > 100) {
            $this->flash('danger', 'Data nilai tidak valid.');
            $this->redirect('nilai');
        }

        $nilaiModel = $this->model('Nilai');
        $nilaiPadaKrs = $nilaiModel->findByKrs($id_krs);
        if ($nilaiPadaKrs && (int) $nilaiPadaKrs['id_nilai'] !== $id_nilai) {
            $this->flash('danger', 'KRS tersebut sudah memiliki nilai.');
            $this->redirect('nilai');
        }
        if ($_SESSION['role'] === 'dosen') {
            $currentNilai = $nilaiModel->findForDosen($id_nilai, $_SESSION['nidn']);
            $krs = $this->model('Krs')->findForDosen($id_krs, $_SESSION['nidn']);
            if (!$currentNilai || !$krs) {
                $this->flash('danger', 'Nilai atau KRS bukan mata kuliah yang Anda ajar.');
                $this->redirect('nilai');
            }
            $nilaiModel->updateForDosen($id_nilai, $_SESSION['nidn'], [
                'id_krs' => $id_krs,
                'nilai_angka' => $nilaiAngka,
                'nilai_huruf' => konversi_nilai_huruf($nilaiAngka),
            ]);
        } else {
            $nilaiModel->update($id_nilai, [
                'id_krs' => $id_krs,
                'nilai_angka' => $nilaiAngka,
                'nilai_huruf' => konversi_nilai_huruf($nilaiAngka),
            ]);
        }

        $this->flash('success', 'Nilai berhasil diperbarui.');
        $this->redirect('nilai');
    }

    public function delete(int $id_nilai): void {
        $this->requireRole(['admin', 'dosen']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('nilai');
        $nilaiModel = $this->model('Nilai');
        if ($_SESSION['role'] === 'dosen') {
            if (!$nilaiModel->findForDosen($id_nilai, $_SESSION['nidn'])) {
                $this->flash('danger', 'Nilai tidak ditemukan atau bukan mata kuliah yang Anda ajar.');
                $this->redirect('nilai');
            }
            $nilaiModel->deleteForDosen($id_nilai, $_SESSION['nidn']);
        } else {
            if (!$nilaiModel->find($id_nilai)) {
                $this->flash('danger', 'Data nilai tidak ditemukan.');
                $this->redirect('nilai');
            }
            $nilaiModel->delete($id_nilai);
        }
        $this->flash('success', 'Nilai berhasil dihapus.');
        $this->redirect('nilai');
    }
}
