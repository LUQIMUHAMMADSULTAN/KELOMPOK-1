<?php
class Controller {
    public function view(string $view, array $data = []): void {
        extract($data);
        require ROOT_PATH . '/app/views/' . $view . '.php';
    }

    public function model(string $model) { 
        return new $model(); 
    }

    public function redirect(string $path): void {
        header('Location: ' . BASEURL . '/' . ltrim($path, '/'));
        exit;
    }

    public function flash(string $type, string $message): void {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public function requireLogin(): void {
        if (!isset($_SESSION['user_id'])) {
            $this->flash('danger', 'Silakan login terlebih dahulu.');
            $this->redirect('auth/login');
        }
    }

    public function requireRole(array $roles): void {
        $this->requireLogin();
        $role = $_SESSION['role'] ?? '';
        if (!in_array($role, $roles, true)) {
            $this->flash('danger', 'Anda tidak memiliki akses ke halaman tersebut.');
            $this->redirect('');
        }

        $profileKey = ['dosen' => 'nidn', 'mahasiswa' => 'nim'][$role] ?? null;
        if ($profileKey !== null && empty($_SESSION[$profileKey])) {
            session_unset();
            session_destroy();
            session_start();
            $this->flash('warning', 'Sesi akun perlu diperbarui. Silakan login kembali.');
            $this->redirect('auth/login');
        }
    }
}