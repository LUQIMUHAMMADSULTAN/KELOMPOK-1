<?php
class MahasiswaController extends Controller {
    // Hanya admin yang dapat mengelola daftar profil mahasiswa.
    public function index(): void {
        $this->requireRole(['admin']);
        $this->view('mahasiswa/index', [
            'title' => 'Data Mahasiswa',
            'mahasiswa' => $this->model('Mahasiswa')->all(),
        ]);
    }

    // Tampilkan formulir kosong untuk menambahkan profil baru.
    public function create(): void {
        $this->requireRole(['admin']);
        $this->view('mahasiswa/create', ['title' => 'Tambah Mahasiswa']);
    }

    // Pastikan semester aktif berupa bilangan dalam rentang yang didukung sebelum menyimpan.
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

    // Muat profil berdasarkan NIM untuk mengisi formulir edit.
    public function edit(string $nim): void {
        $this->requireRole(['admin']);
        $mahasiswa = $this->model('Mahasiswa')->findByNim($nim);
        if (!$mahasiswa) {
            $this->flash('danger', 'Data mahasiswa tidak ditemukan.');
            $this->redirect('mahasiswa');
        }
        $this->view('mahasiswa/edit', ['title' => 'Edit Mahasiswa', 'mahasiswa' => $mahasiswa]);
    }

    // Validasi ulang data utama agar pembaruan tidak menyimpan semester yang tidak sah.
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

    // Hanya terima penghapusan melalui POST untuk menghindari perubahan dari tautan biasa.
    public function delete(string $nim): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('mahasiswa');
        $this->model('Mahasiswa')->deleteByNim($nim);
        $this->flash('success', 'Data mahasiswa berhasil dihapus.');
        $this->redirect('mahasiswa');
    }
}
