<?php
class HomeController extends Controller {
    public function index(): void {
        $this->requireLogin();

        if ($_SESSION['role'] === 'dosen') {
            $this->redirect('matkul');
        }
        if ($_SESSION['role'] === 'mahasiswa') {
            $this->redirect('krs');
        }
        $this->requireRole(['admin']);

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'totalDosen' => $this->model('Dosen')->count(),
            'totalMahasiswa' => $this->model('Mahasiswa')->count(),
            'totalMatkul' => $this->model('Matkul')->count(),
            'totalKrs' => $this->model('Krs')->count(),
            'totalNilai' => $this->model('Nilai')->count(),
        ]);
    }
}