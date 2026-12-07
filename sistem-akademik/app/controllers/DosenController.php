<?php
class DosenController extends Controller {
    public function index(): void {
        $this->requireRole(['admin']);
        $this->view('dosen/index', [
            'title' => 'Data Dosen',
            'dosen' => $this->model('Dosen')->all(),
        ]);
    }

    public function create(): void {
        $this->requireRole(['admin']);
        $this->view('dosen/create', ['title' => 'Tambah Dosen']);
    }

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

    public function edit(string $nidn): void {
        $this->requireRole(['admin']);
        $dosen = $this->model('Dosen')->findByNidn($nidn);
        if (!$dosen) {
            $this->flash('danger', 'Data dosen tidak ditemukan.');
            $this->redirect('dosen');
        }
        $this->view('dosen/edit', ['title' => 'Edit Dosen', 'dosen' => $dosen]);
    }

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

    public function delete(string $nidn): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('dosen');
        $this->model('Dosen')->deleteByNidn($nidn);
        $this->flash('success', 'Data dosen berhasil dihapus.');
        $this->redirect('dosen');
    }
}
