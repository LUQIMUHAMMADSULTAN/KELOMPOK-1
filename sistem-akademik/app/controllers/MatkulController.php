<?php
class MatkulController extends Controller {
    public function index(): void {
        $this->requireRole(['admin', 'dosen', 'mahasiswa']);
        $matkulModel = $this->model('Matkul');
        if ($_SESSION['role'] === 'dosen') {
            $matkul = $matkulModel->allForDosen($_SESSION['nidn']);
        } elseif ($_SESSION['role'] === 'mahasiswa') {
            $nim = $_SESSION['nim'];
            $mahasiswa = $this->model('Mahasiswa')->findByNim($nim);
            if (!$mahasiswa) {
                $this->flash('danger', 'Data mahasiswa untuk akun ini tidak ditemukan.');
                $this->redirect('auth/logout');
            }
            $summary = $this->model('Nilai')->academicSummaryForMahasiswa($nim);
            $semesterAktif = (int) $mahasiswa['semester_aktif'];
            $canTakeAdvanced = $summary['ipk'] > 3.0;
            $maxSks = $canTakeAdvanced ? 24 : 18;
            $usedSks = $this->model('Krs')->creditsForMahasiswaInSemester($nim, $semesterAktif);
            $matkul = $matkulModel->allForMahasiswa($nim, $semesterAktif, $canTakeAdvanced);
        } else {
            $matkul = $matkulModel->all();
        }
        $this->view('matkul/index', [
            'title' => 'Jadwal Mata Kuliah',
            'matkul' => $matkul,
            'semesterAktif' => $semesterAktif ?? null,
            'ipk' => $summary['ipk'] ?? null,
            'canTakeAdvanced' => $canTakeAdvanced ?? false,
            'usedSks' => $usedSks ?? null,
            'maxSks' => $maxSks ?? null,
        ]);
    }

    public function create(): void {
        $this->requireRole(['admin']);
        $this->view('matkul/create', [
            'title' => 'Tambah Mata Kuliah',
            'dosen' => $this->model('Dosen')->all(),
        ]);
    }

    public function store(): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('matkul');
        $input = array_map('trim', $_POST);
        $sks = filter_var($input['sks'] ?? null, FILTER_VALIDATE_INT);
        $semester = filter_var($input['semester'] ?? null, FILTER_VALIDATE_INT);
        $jamMulai = $input['jam_mulai'] ?? '';
        $jamSelesai = $input['jam_selesai'] ?? '';
        if (empty($input['kode_matkul']) || empty($input['nama_matkul']) || empty($input['hari'])
            || $sks === false || $sks === null || $sks < 1 || $sks > 9
            || $semester === false || $semester === null || $semester < 1 || $semester > 255
            || $jamMulai === '' || $jamSelesai === '' || $jamSelesai <= $jamMulai) {
            $this->flash('danger', 'Lengkapi data mata kuliah, SKS 1-9, semester, dan rentang jam yang valid.');
            $this->redirect('matkul/create');
        }
        $this->model('Matkul')->create([
            'kode_matkul' => $input['kode_matkul'],
            'nama_matkul' => $input['nama_matkul'],
            'sks' => $sks,
            'hari' => $input['hari'],
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'semester' => $semester,
            'nidn' => !empty($input['nidn']) ? $input['nidn'] : null,
        ]);
        $this->flash('success', 'Mata kuliah berhasil ditambahkan.');
        $this->redirect('matkul');
    }

    public function edit(string $kode_matkul): void {
        $this->requireRole(['admin']);
        $matkul = $this->model('Matkul')->findByKodeMatkul($kode_matkul);
        if (!$matkul) {
            $this->flash('danger', 'Mata kuliah tidak ditemukan.');
            $this->redirect('matkul');
        }
        $this->view('matkul/edit', [
            'title' => 'Edit Mata Kuliah',
            'matkul' => $matkul,
            'dosen' => $this->model('Dosen')->all(),
        ]);
    }

    public function update(): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('matkul');
        $input = array_map('trim', $_POST);
        $sks = filter_var($input['sks'] ?? null, FILTER_VALIDATE_INT);
        $semester = filter_var($input['semester'] ?? null, FILTER_VALIDATE_INT);
        $jamMulai = $input['jam_mulai'] ?? '';
        $jamSelesai = $input['jam_selesai'] ?? '';
        if (empty($input['kode_matkul']) || empty($input['nama_matkul']) || empty($input['hari'])
            || $sks === false || $sks === null || $sks < 1 || $sks > 9
            || $semester === false || $semester === null || $semester < 1 || $semester > 255
            || $jamMulai === '' || $jamSelesai === '' || $jamSelesai <= $jamMulai) {
            $this->flash('danger', 'Lengkapi data mata kuliah, SKS 1-9, semester, dan rentang jam yang valid.');
            $this->redirect('matkul');
        }
        $this->model('Matkul')->update($input['kode_matkul'], [
            'nama_matkul' => $input['nama_matkul'],
            'sks' => $sks,
            'hari' => $input['hari'],
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'semester' => $semester,
            'nidn' => !empty($input['nidn']) ? $input['nidn'] : null,
        ]);
        $this->flash('success', 'Mata kuliah berhasil diperbarui.');
        $this->redirect('matkul');
    }

    public function delete(string $kode_matkul): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('matkul');
        $this->model('Matkul')->deleteByKodeMatkul($kode_matkul);
        $this->flash('success', 'Mata kuliah berhasil dihapus.');
        $this->redirect('matkul');
    }
}
