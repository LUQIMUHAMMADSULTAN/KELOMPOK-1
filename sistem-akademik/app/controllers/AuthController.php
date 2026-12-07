<?php
class AuthController extends Controller {
    public function login(): void {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('');
        }
        $this->view('auth/login', ['title' => 'Login Sistem']);
    }

    public function authenticate(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('auth/login');

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $this->flash('danger', 'Username dan password wajib diisi.');
        $this->redirect('auth/login');
    }

    $userModel = $this->model('User');
    $user = $userModel->findByUsername($username);

    // Username tidak ada: pesan generik, tidak membocorkan apakah username terdaftar.
    if (!$user) {
        $this->flash('danger', 'Username atau password salah.');
        $this->redirect('auth/login');
    }

    // Akun sedang terkunci: tolak tanpa memeriksa password.
    if ($userModel->isLocked($user)) {
        $this->flash('danger', pesan_terkunci($userModel->lockMinutesLeft($user)));
        $this->redirect('auth/login');
    }
    // Masa kunci sudah lewat: reset penghitung.
    $userModel->releaseExpiredLock($user);

    if (!password_verify($password, $user['password'])) {
        $hasil = $userModel->recordFailedAttempt((int) $user['id']);
        $this->flash('danger', pesan_gagal_percobaan('Username atau password salah.', $hasil));
        $this->redirect('auth/login');
    }

    // Password benar: penghitung dikembalikan ke 0.
    $userModel->resetAttempts((int) $user['id']);

    if (($user['role'] === 'dosen' && empty($user['nidn']))
        || ($user['role'] === 'mahasiswa' && empty($user['nim']))) {
        $this->flash('danger', 'Akun belum terhubung ke data dosen atau mahasiswa.');
        $this->redirect('auth/login');
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['nidn'] = $user['nidn'];
    $_SESSION['nim'] = $user['nim'];

    $this->flash('success', 'Berhasil login. Selamat datang, ' . $user['full_name'] . '!');
    $this->redirect('');
    }

    public function logout(): void {
        session_unset();
        session_destroy();
        session_start();
        $this->flash('success', 'Berhasil logout dari sistem.');
        $this->redirect('auth/login');
    }
}