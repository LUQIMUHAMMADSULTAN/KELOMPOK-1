<?php
class UsersController extends Controller {
    public function index(): void {
        $this->requireRole(['admin']);
        $this->view('users/index', [
            'title' => 'Pengelolaan Akun',
            'users' => $this->model('User')->allAccounts(),
        ]);
    }

    public function create(string $role = ''): void {
        $this->requireRole(['admin']);
        if (!in_array($role, ['dosen', 'mahasiswa'], true)) {
            $this->flash('danger', 'Pilih jenis akun dosen atau mahasiswa.');
            $this->redirect('users');
        }
        $this->view('users/create', [
            'title' => 'Buat Akun ' . ucfirst($role),
            'role' => $role,
            'profiles' => $this->model('User')->profilesAvailable($role),
        ]);
    }

    public function store(): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('users');

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        $role = $_POST['role'] ?? '';
        $identifier = trim($_POST['profile_id'] ?? '');

        if ($username === '' || !in_array($role, ['dosen', 'mahasiswa'], true) || $identifier === '') {
            $this->flash('danger', 'Username, jenis akun, dan profil wajib dipilih.');
            $this->redirect('users');
        }
        if (strlen($password) < 6 || $password !== $passwordConfirm) {
            $this->flash('danger', 'Password minimal 6 karakter dan harus sama dengan konfirmasi.');
            $this->redirect('users/create/' . $role);
        }

        $userModel = $this->model('User');
        if ($userModel->usernameExists($username)) {
            $this->flash('danger', 'Username sudah digunakan.');
            $this->redirect('users/create/' . $role);
        }
        $profile = $userModel->findProfile($role, $identifier);
        if (!$profile || $userModel->profileInUse($role, $identifier)) {
            $this->flash('danger', 'Profil tidak ditemukan atau sudah memiliki akun.');
            $this->redirect('users/create/' . $role);
        }

        $userModel->createAccount([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'full_name' => $profile['name'],
            'role' => $role,
            'nidn' => $role === 'dosen' ? $identifier : null,
            'nim' => $role === 'mahasiswa' ? $identifier : null,
        ]);
        $this->flash('success', 'Akun ' . $role . ' berhasil dibuat.');
        $this->redirect('users');
    }

    public function edit(int $id): void {
        $this->requireRole(['admin']);
        $user = $this->model('User')->findAccount($id);
        if (!$user) {
            $this->flash('danger', 'Akun tidak ditemukan.');
            $this->redirect('users');
        }
        $this->view('users/edit', [
            'title' => 'Edit Akun',
            'user' => $user,
        ]);
    }

    public function update(): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('users');

        $id = (int) ($_POST['id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        $userModel = $this->model('User');
        $user = $id > 0 ? $userModel->findAccount($id) : false;

        if (!$user || $username === '') {
            $this->flash('danger', 'Akun atau username tidak valid.');
            $this->redirect('users');
        }
        if ($userModel->usernameExists($username, $id)) {
            $this->flash('danger', 'Username sudah digunakan.');
            $this->redirect('users/edit/' . $id);
        }
        if (($password === '' && $passwordConfirm !== '')
            || ($password !== '' && (strlen($password) < 6 || $password !== $passwordConfirm))) {
            $this->flash('danger', 'Password baru minimal 6 karakter dan harus sama dengan konfirmasi.');
            $this->redirect('users/edit/' . $id);
        }

        $userModel->updateAccount($id, [
            'username' => $username,
            'password' => $password === '' ? null : password_hash($password, PASSWORD_DEFAULT),
        ]);
        $this->flash('success', 'Akun berhasil diperbarui.');
        $this->redirect('users');
    }

    public function delete(int $id): void {
        $this->requireRole(['admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('users');
        if ($id === (int) $_SESSION['user_id']) {
            $this->flash('danger', 'Akun yang sedang digunakan tidak dapat dihapus.');
            $this->redirect('users');
        }

        $userModel = $this->model('User');
        if (!$userModel->findAccount($id)) {
            $this->flash('danger', 'Akun tidak ditemukan.');
            $this->redirect('users');
        }
        $userModel->deleteAccount($id);
        $this->flash('success', 'Akun berhasil dihapus.');
        $this->redirect('users');
    }
}
