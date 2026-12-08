<?php
class AuthController extends Controller {
    public function login(): void {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('');
        }
        $this->view('auth/login', ['title' => 'Login Sistem']);
    }

    // Login berurutan: cari username, cek kunci, verifikasi password, reset hitungan, lalu buat session.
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
    public function register(): void {
    if (isset($_SESSION['user_id'])) {
        $this->redirect('');
    }
    $this->view('auth/register', ['title' => 'Buat Akun']);
}

// Pendaftaran hanya menghubungkan akun baru ke NIM/NIDN terdaftar yang belum dipakai; role admin ditolak.
public function storeRegister(): void {
    if (isset($_SESSION['user_id'])) $this->redirect('');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('auth/register');

    $role = $_POST['role'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    // Role admin tidak boleh dibuat lewat form ini.
    if (!in_array($role, ['dosen', 'mahasiswa'], true) || $username === '') {
        $this->flash('danger', 'Jenis akun dan username wajib diisi.');
        $this->redirect('auth/register');
    }

    $label = $role === 'dosen' ? 'NIDN' : 'NIM';
    $userModel = $this->model('User');

    // Username harus sama persis dengan NIM/NIDN yang sudah didaftarkan admin.
    $profile = $userModel->findProfile($role, $username);
    if (!$profile || (string) $profile['identifier'] !== $username) {
        $this->flash('danger', $label . ' belum terdaftar. Hubungi admin.');
        $this->redirect('auth/register');
    }
    if ($userModel->profileInUse($role, $username)) {
        $this->flash('danger', $label . ' ini sudah memiliki akun. Silakan login atau gunakan Lupa password.');
        $this->redirect('auth/register');
    }
    if ($userModel->usernameExists($username)) {
        $this->flash('danger', 'Username sudah digunakan.');
        $this->redirect('auth/register');
    }
    if (strlen($password) < 6 || $password !== $passwordConfirm) {
        $this->flash('danger', 'Password minimal 6 karakter dan harus sama dengan konfirmasi.');
        $this->redirect('auth/register');
    }

    $userModel->createAccount([
        'username' => $username,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'full_name' => $profile['name'],
        'role' => $role,
        'nidn' => $role === 'dosen' ? $username : null,
        'nim' => $role === 'mahasiswa' ? $username : null,
    ]);
    $this->flash('success', 'Akun berhasil dibuat. Silakan login.');
    $this->redirect('auth/login');
    }

    public function forgot(): void {
    if (isset($_SESSION['user_id'])) {
        $this->redirect('');
    }
    $this->view('auth/forgot', ['title' => 'Lupa Password']);
}

// Reset memvalidasi nama terhadap akun; nama salah menambah percobaan gagal dan pesan tetap generik.
public function resetPassword(): void {
    if (isset($_SESSION['user_id'])) $this->redirect('');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('auth/forgot');

    $username = trim($_POST['username'] ?? '');
    $namaInput = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($username === '' || $namaInput === '') {
        $this->flash('danger', 'Username dan nama lengkap wajib diisi.');
        $this->redirect('auth/forgot');
    }

    $userModel = $this->model('User');
    $user = $userModel->findByUsername($username);

    // Username tidak ada atau akun admin: pesan sama dengan nama salah.
    if (!$user || $user['role'] === 'admin') {
        $this->flash('danger', 'Data tidak cocok.');
        $this->redirect('auth/forgot');
    }

    if ($userModel->isLocked($user)) {
        $this->flash('danger', pesan_terkunci($userModel->lockMinutesLeft($user)));
        $this->redirect('auth/forgot');
    }
    $userModel->releaseExpiredLock($user);

    // Nama salah dihitung sebagai percobaan gagal (aturan sama dengan login).
    if (normalisasi_nama($user['full_name'] ?? '') !== normalisasi_nama($namaInput)) {
        $hasil = $userModel->recordFailedAttempt((int) $user['id']);
        $this->flash('danger', pesan_gagal_percobaan('Data tidak cocok.', $hasil));
        $this->redirect('auth/forgot');
    }

    if (strlen($password) < 6 || $password !== $passwordConfirm) {
        $this->flash('danger', 'Password baru minimal 6 karakter dan harus sama dengan konfirmasi.');
        $this->redirect('auth/forgot');
    }

    $userModel->updatePassword((int) $user['id'], password_hash($password, PASSWORD_DEFAULT));
    $userModel->resetAttempts((int) $user['id']);
    $this->flash('success', 'Password berhasil diubah. Silakan login dengan password baru.');
    $this->redirect('auth/login');
    }

    public function logout(): void {
        session_unset();
        session_destroy();
        session_start();
        $this->flash('success', 'Berhasil logout dari sistem.');
        $this->redirect('auth/login');
    }
}