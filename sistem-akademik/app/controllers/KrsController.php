<?php
class KrsController extends Controller {
    public function index(): void {
        $this->requireRole(['admin', 'mahasiswa']);
        $krsModel = $this->model('Krs');
        $isStudent = $_SESSION['role'] === 'mahasiswa';
        $mahasiswa = null;
        if ($isStudent) {
            $mahasiswa = $this->model('Mahasiswa')->findByNim($_SESSION['nim']);
            if (!$mahasiswa) {
                $this->flash('danger', 'Data mahasiswa untuk akun ini tidak ditemukan.');
                $this->redirect('auth/logout');
            }
        }
        $krs = $isStudent
            ? $krsModel->allForMahasiswa($_SESSION['nim'])
            : $krsModel->all();
        $semesterAktif = null;
        $usedSks = null;
        $maxSks = null;
        if ($isStudent) {
            $semesterAktif = (int) $mahasiswa['semester_aktif'];
            $summary = $this->model('Nilai')->academicSummaryForMahasiswa($_SESSION['nim']);
            $maxSks = $summary['ipk'] > 3.0 ? 24 : 18;
            $usedSks = $krsModel->creditsForMahasiswaInSemester($_SESSION['nim'], $semesterAktif);
        }

        $this->view('krs/index', [
            'title' => $_SESSION['role'] === 'mahasiswa' ? 'KRS dan Jadwal Saya' : 'Data KRS',
            'krs' => $krs,
            'semesterAktif' => $semesterAktif,
            'usedSks' => $usedSks,
            'maxSks' => $maxSks,
        ]);
    }

    public function create(): void {
        $this->requireRole(['admin', 'mahasiswa']);
        $isStudent = $_SESSION['role'] === 'mahasiswa';
        $semesterAktif = null;
        $usedSks = null;
        $maxSks = null;
        $ipk = null;
        $canTakeAdvanced = false;
        if ($isStudent) {
            $nim = $_SESSION['nim'];
            $mahasiswa = $this->model('Mahasiswa')->findByNim($nim);
            if (!$mahasiswa) {
                $this->flash('danger', 'Data mahasiswa untuk akun ini tidak ditemukan.');
                $this->redirect('auth/logout');
            }
            $semesterAktif = (int) $mahasiswa['semester_aktif'];
            $summary = $this->model('Nilai')->academicSummaryForMahasiswa($nim);
            $ipk = $summary['ipk'];
            $canTakeAdvanced = $ipk > 3.0;
            $maxSks = $canTakeAdvanced ? 24 : 18;
            $usedSks = $this->model('Krs')->creditsForMahasiswaInSemester($nim, $semesterAktif);
        }
        $this->view('krs/create', [
            'title' => 'Tambah KRS',
            'isStudent' => $isStudent,
            'mahasiswa' => $isStudent ? [] : $this->model('Mahasiswa')->all(),
            'matkul' => $isStudent
                ? $this->model('Matkul')->allForMahasiswa($nim, $semesterAktif, $canTakeAdvanced)
                : $this->model('Matkul')->all(),
            'semesterAktif' => $semesterAktif,
            'usedSks' => $usedSks,
            'maxSks' => $maxSks,
            'ipk' => $ipk,
            'canTakeAdvanced' => $canTakeAdvanced,
        ]);
    }

    public function store(): void {
        $this->requireRole(['admin', 'mahasiswa']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('krs');
        $input = array_map('trim', $_POST);
        $isStudent = $_SESSION['role'] === 'mahasiswa';
        $kode_matkul = $input['kode_matkul'] ?? '';

        if ($isStudent) {
            $nim = $_SESSION['nim'];
            $mahasiswa = $this->model('Mahasiswa')->findByNim($nim);
            if (!$mahasiswa) {
                $this->flash('danger', 'Data mahasiswa untuk akun ini tidak ditemukan.');
                $this->redirect('auth/logout');
            }
            $semester = (int) $mahasiswa['semester_aktif'];
            $summary = $this->model('Nilai')->academicSummaryForMahasiswa($nim);
            $canTakeAdvanced = $summary['ipk'] > 3.0;
            $maxSks = $canTakeAdvanced ? 24 : 18;
            $matkul = $this->model('Matkul')->findByKodeMatkul($kode_matkul);
            if (!$matkul) {
                $this->flash('danger', 'Mata kuliah tidak ditemukan.');
                $this->redirect('matkul');
            }
            $semesterMatkul = (int) $matkul['semester'];
            $isCurrentSemester = $semesterMatkul === $semester;
            $isEligibleAdvancedSemester = $canTakeAdvanced
                && $semesterMatkul > $semester
                && $semesterMatkul % 2 === $semester % 2;
            if (!$isCurrentSemester && !$isEligibleAdvancedSemester) {
                $this->flash('danger', 'Mata kuliah tidak tersedia untuk semester aktif dan IPK Anda.');
                $this->redirect('matkul');
            }

            $krsModel = $this->model('Krs');
            if ($krsModel->hasForMahasiswa($nim, $kode_matkul, $semester)) {
                $this->flash('danger', 'Mata kuliah tersebut sudah ada di KRS Anda.');
                $this->redirect('matkul');
            }
            if (empty($matkul['jam_mulai']) || empty($matkul['jam_selesai'])) {
                $this->flash('danger', 'Jadwal mata kuliah belum lengkap. Hubungi admin.');
                $this->redirect('matkul');
            }
            if ((int) $matkul['sks'] < 1) {
                $this->flash('danger', 'SKS mata kuliah belum valid. Hubungi admin.');
                $this->redirect('matkul');
            }
            if ($krsModel->hasIncompleteScheduleForMahasiswa($nim, $semester)) {
                $this->flash('danger', 'Perbarui rentang jadwal mata kuliah di KRS Anda sebelum mengambil mata kuliah lain.');
                $this->redirect('matkul');
            }
            $usedSks = $krsModel->creditsForMahasiswaInSemester($nim, $semester);
            if ($usedSks + (int) $matkul['sks'] > $maxSks) {
                $this->flash('danger', 'Pengambilan mata kuliah melebihi batas ' . $maxSks . ' SKS semester ini.');
                $this->redirect('matkul');
            }
            if ($krsModel->hasScheduleConflict(
                $nim,
                $semester,
                $matkul['hari'],
                $matkul['jam_mulai'],
                $matkul['jam_selesai']
            )) {
                $this->flash('danger', 'Jadwal bentrok dengan mata kuliah yang sudah diambil.');
                $this->redirect('matkul');
            }
        } else {
            $nim = $input['nim'] ?? '';
            $semester = (int) ($input['semester'] ?? 0);
            if ($nim === '' || $kode_matkul === '' || $semester <= 0) {
                $this->flash('danger', 'Mahasiswa, mata kuliah, dan semester wajib diisi.');
                $this->redirect('krs/create');
            }
            $krsModel = $this->model('Krs');
        }

        $krsModel->create([
            'nim' => $nim,
            'kode_matkul' => $kode_matkul,
            'semester' => $semester,
        ]);
        $this->flash('success', 'Data KRS berhasil ditambahkan.');
        $this->redirect('krs');
    }

    public function edit(int $id_krs): void {
        $this->requireRole(['admin']);
        $krs = $this->model('Krs')->find($id_krs);
        if (!$krs) {
            $this->flash('danger', 'Data KRS tidak ditemukan.');
            $this->redirect('krs');
        }
        $this->view('krs/edit', [
            'title' => 'Edit KRS',
            'krs' => $krs,
            'mahasiswa' => $this->model('Mahasiswa')->all(),
            'matkul' => $this->model('Matkul')->all(),
        ]);
    }

    public function update(): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('krs');
        $input = array_map('trim', $_POST);
        $id_krs = (int) ($input['id_krs'] ?? 0);
        if ($id_krs <= 0 || empty($input['nim']) || empty($input['kode_matkul']) || (int) ($input['semester'] ?? 0) <= 0) {
            $this->flash('danger', 'Data KRS tidak valid.');
            $this->redirect('krs');
        }
        $this->model('Krs')->update($id_krs, [
            'nim' => $input['nim'],
            'kode_matkul' => $input['kode_matkul'],
            'semester' => (int) $input['semester'],
        ]);
        $this->flash('success', 'Data KRS berhasil diperbarui.');
        $this->redirect('krs');
    }

    public function delete(int $id_krs): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('krs');
        $this->model('Krs')->delete($id_krs);
        $this->flash('success', 'Data KRS berhasil dihapus.');
        $this->redirect('krs');
    }
}
