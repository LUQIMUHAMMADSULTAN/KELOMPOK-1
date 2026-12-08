<?php
class ProfilController extends Controller {
    public function index(): void {
        $this->requireRole(['dosen', 'mahasiswa']);

        // Identitas dari session mencegah pengguna mengganti URL untuk melihat profil akun lain.
        // Data diambil dari session (NIM/NIDN akun yang login), bukan dari URL.
        if ($_SESSION['role'] === 'dosen') {
            $nidn = (string) $_SESSION['nidn'];
            $profil = $this->model('Dosen')->findByNidn($nidn);
            $matkul = $this->model('Matkul')->allForDosen($nidn);
        } else {
            $profil = $this->model('Mahasiswa')->findByNim((string) $_SESSION['nim']);
            $matkul = [];
        }

        if (!$profil) {
            $this->flash('danger', 'Data profil tidak ditemukan.');
            $this->redirect('');
        }

        $akun = $this->model('User')->findAccount((int) $_SESSION['user_id']);

        $this->view('profil/index', [
            'title' => 'Profil Saya',
            'profil' => $profil,
            'matkul' => $matkul,
            'foto' => $akun['foto'] ?? null,
        ]);
    }

    // Simpan file baru dan perbarui akun lebih dulu agar foto lama tetap tersedia jika proses gagal.
    public function uploadFoto(): void {
        $this->requireRole(['dosen', 'mahasiswa']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('profil');

        // File yang melebihi batas server membuat $_FILES kosong sama sekali.
        if (empty($_FILES['foto'])) {
            $this->flash('danger', 'Foto tidak terkirim. Ukurannya mungkin melebihi batas server.');
            $this->redirect('profil');
        }

        $userModel = $this->model('User');
        $id = (int) $_SESSION['user_id'];
        $akun = $userModel->findAccount($id);

        try {
            $baru = Upload::foto($_FILES['foto']);
        } catch (RuntimeException $e) {
            $this->flash('danger', 'Foto gagal diunggah: ' . $e->getMessage());
            $this->redirect('profil');
        }

        if (!$userModel->updateFoto($id, $baru)) {
            Upload::hapus($baru);
            $this->flash('danger', 'Foto gagal disimpan.');
            $this->redirect('profil');
        }

        // Foto lama dihapus setelah yang baru berhasil tersimpan.
        Upload::hapus($akun['foto'] ?? null);
        $this->flash('success', 'Foto profil berhasil diperbarui.');
        $this->redirect('profil');
    }

    // Hapus referensi foto dari akun sebelum menghapus file agar data tidak menunjuk file yang hilang.
    public function hapusFoto(): void {
        $this->requireRole(['dosen', 'mahasiswa']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('profil');

        $userModel = $this->model('User');
        $id = (int) $_SESSION['user_id'];
        $akun = $userModel->findAccount($id);

        if (!empty($akun['foto']) && $userModel->updateFoto($id, null)) {
            Upload::hapus($akun['foto']);
            $this->flash('success', 'Foto profil dihapus.');
        }
        $this->redirect('profil');
    }
}