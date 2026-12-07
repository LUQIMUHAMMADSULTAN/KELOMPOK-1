<?php
class MahasiswaController extends Controller {
    public function index(): void {
        $this->requireRole(['admin']);
        $this->view('mahasiswa/index', [
            'title' => 'Data Mahasiswa',
            'mahasiswa' => $this->model('Mahasiswa')->all(),
        ]);
    }

    public function create(): void {
        $this->requireRole(['admin']);
        $this->view('mahasiswa/create', ['title' => 'Tambah Mahasiswa']);
    }

    public function store(): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('mahasiswa');
        $input = array_map('trim', $_POST);
        $semesterAktif = filter_var($input['semester_aktif'] ?? null, FILTER_VALIDATE_INT);
        if (empty($input['nim']) || empty($input['nama_mahasiswa']) || $semesterAktif === false
            || $semesterAktif === null || $semesterAktif < 1 || $semesterAktif > 255) {
            $this->flash('danger', 'NIM, nama, dan semester aktif (1 sampai 255) wajib diisi.');
            $this->redirect('mahasiswa/create');
        }
        $this->model('Mahasiswa')->create([
            'nim' => $input['nim'],
            'nama_mahasiswa' => $input['nama_mahasiswa'],
            'semester_aktif' => $semesterAktif,
            'alamat' => ($input['alamat'] ?? '') !== '' ? $input['alamat'] : null,
        ]);
        $this->flash('success', 'Data mahasiswa berhasil ditambahkan.');
        $this->redirect('mahasiswa');
    }

    public function edit(string $nim): void {
        $this->requireRole(['admin']);
        $mahasiswa = $this->model('Mahasiswa')->findByNim($nim);
        if (!$mahasiswa) {
            $this->flash('danger', 'Data mahasiswa tidak ditemukan.');
            $this->redirect('mahasiswa');
        }
        $this->view('mahasiswa/edit', ['title' => 'Edit Mahasiswa', 'mahasiswa' => $mahasiswa]);
    }

    public function update(): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('mahasiswa');
        $input = array_map('trim', $_POST);
        $semesterAktif = filter_var($input['semester_aktif'] ?? null, FILTER_VALIDATE_INT);
        if (empty($input['nim']) || empty($input['nama_mahasiswa']) || $semesterAktif === false
            || $semesterAktif === null || $semesterAktif < 1 || $semesterAktif > 255) {
            $this->flash('danger', 'NIM, nama, dan semester aktif (1 sampai 255) wajib diisi.');
            $this->redirect('mahasiswa');
        }
        $this->model('Mahasiswa')->update($input['nim'], [
            'nama_mahasiswa' => $input['nama_mahasiswa'],
            'semester_aktif' => $semesterAktif,
            'alamat' => ($input['alamat'] ?? '') !== '' ? $input['alamat'] : null,
        ]);
        $this->flash('success', 'Data mahasiswa berhasil diperbarui.');
        $this->redirect('mahasiswa');
    }

    public function delete(string $nim): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('mahasiswa');
        $this->model('Mahasiswa')->deleteByNim($nim);
        $this->flash('success', 'Data mahasiswa berhasil dihapus.');
        $this->redirect('mahasiswa');
    }
}
