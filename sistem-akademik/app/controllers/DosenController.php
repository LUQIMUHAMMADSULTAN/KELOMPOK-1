<?php
class DosenController extends Controller {
    // Hanya admin yang dapat mengelola daftar profil dosen.
    public function index(): void {
        $this->requireRole(['admin']);
        $this->view('dosen/index', [
            'title' => 'Data Dosen',
            'dosen' => $this->model('Dosen')->all(),
        ]);
    }

    // Tampilkan formulir kosong untuk menambahkan profil baru.
    public function create(): void {
        $this->requireRole(['admin']);
        $this->view('dosen/create', ['title' => 'Tambah Dosen']);
    }

    // Validasi input wajib sebelum menyimpan profil dosen dan alamat opsional.
    public function store(): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('dosen');
        $input = array_map('trim', $_POST);
        if (empty($input['nidn']) || empty($input['nama_dosen'])) {
            $this->flash('danger', 'NIDN dan nama dosen wajib diisi.');
            $this->redirect('dosen/create');
        }
        $this->model('Dosen')->create([
            'nidn' => $input['nidn'],
            'nama_dosen' => $input['nama_dosen'],
            'alamat' => ($input['alamat'] ?? '') !== '' ? $input['alamat'] : null,
        ]);
        $this->flash('success', 'Data dosen berhasil ditambahkan.');
        $this->redirect('dosen');
    }

    // Muat profil berdasarkan NIDN untuk mengisi formulir edit.
    public function edit(string $nidn): void {
        $this->requireRole(['admin']);
        $dosen = $this->model('Dosen')->findByNidn($nidn);
        if (!$dosen) {
            $this->flash('danger', 'Data dosen tidak ditemukan.');
            $this->redirect('dosen');
        }
        $this->view('dosen/edit', ['title' => 'Edit Dosen', 'dosen' => $dosen]);
    }

    // Perbarui data dosen setelah memastikan identitas dan nama tersedia.
    public function update(): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('dosen');
        $input = array_map('trim', $_POST);
        if (empty($input['nidn']) || empty($input['nama_dosen'])) {
            $this->flash('danger', 'NIDN dan nama dosen wajib diisi.');
            $this->redirect('dosen');
        }
        $this->model('Dosen')->update($input['nidn'], [
            'nama_dosen' => $input['nama_dosen'],
            'alamat' => ($input['alamat'] ?? '') !== '' ? $input['alamat'] : null,
        ]);
        $this->flash('success', 'Data dosen berhasil diperbarui.');
        $this->redirect('dosen');
    }

    // Hanya terima penghapusan melalui POST untuk menghindari perubahan dari tautan biasa.
    public function delete(string $nidn): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('dosen');
        $this->model('Dosen')->deleteByNidn($nidn);
        $this->flash('success', 'Data dosen berhasil dihapus.');
        $this->redirect('dosen');
    }
}
