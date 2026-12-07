<?php
class ProfilController extends Controller {
    public function index(): void {
        $this->requireRole(['dosen', 'mahasiswa']);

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

        $this->view('profil/index', [
            'title' => 'Profil Saya',
            'profil' => $profil,
            'matkul' => $matkul,
        ]);
    }
}