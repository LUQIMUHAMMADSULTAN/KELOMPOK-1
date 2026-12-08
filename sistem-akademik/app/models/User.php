<?php
class User extends Model {
    protected string $table = 'users';

    // Aturan pembatasan login: salah 3x = akun terkunci 30 menit.
    const MAX_ATTEMPTS = 3;
    const LOCK_MINUTES = 30;

    // Status di database membuat batas percobaan tetap berlaku meski pengguna mengganti sesi/perangkat.
    // Akun terkunci bila locked_until masih di masa depan (waktu dari PHP, konsisten dengan saat disimpan).
    public function isLocked(array $user): bool {
        return !empty($user['locked_until']) && strtotime($user['locked_until']) > time();
    }

    public function lockMinutesLeft(array $user): int {
        // Pembulatan ke atas agar sisa waktu kurang dari satu menit tetap ditampilkan sebagai 1.
        $detik = strtotime($user['locked_until']) - time();
        return max(1, (int) ceil($detik / 60));
    }

    // Jika masa kunci sudah lewat, bersihkan penghitung agar mulai dari 0 lagi.
    public function releaseExpiredLock(array $user): void {
        if (!empty($user['locked_until']) && !$this->isLocked($user)) {
            $this->resetAttempts((int) $user['id']);
        }
    }

    public function resetAttempts(int $id): void {
        // Reset penghitung sekaligus menghapus waktu kunci setelah login berhasil atau kunci kedaluwarsa.
        $this->db->prepare(
            "UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?"
        )->execute([$id]);
    }

    // Catat 1 percobaan gagal. Mengembalikan ['locked' => bool, 'remaining' => int].
    public function recordFailedAttempt(int $id): array {
        // Hasil memberi tahu pemanggil apakah akun terkunci dan berapa percobaan yang masih tersedia.
        $this->db->prepare(
            "UPDATE users SET failed_attempts = failed_attempts + 1 WHERE id = ?"
        )->execute([$id]);

        $stmt = $this->db->prepare("SELECT failed_attempts FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $attempts = (int) $stmt->fetchColumn();

        if ($attempts >= self::MAX_ATTEMPTS) {
            $until = date('Y-m-d H:i:s', time() + self::LOCK_MINUTES * 60);
            $this->db->prepare(
                "UPDATE users SET failed_attempts = 0, locked_until = ? WHERE id = ?"
            )->execute([$until, $id]);
            return ['locked' => true, 'remaining' => 0];
        }
        return ['locked' => false, 'remaining' => self::MAX_ATTEMPTS - $attempts];
    }

    public function updatePassword(int $id, string $hash): bool {
        return $this->db->prepare(
            "UPDATE users SET password = ? WHERE id = ?"
        )->execute([$hash, $id]);
    }

    public function updateFoto(int $id, ?string $path): bool {
    return $this->db->prepare(
        "UPDATE users SET foto = ? WHERE id = ?"
    )->execute([$path, $id]);
    }

    public function allAccounts(): array {
        return $this->db->query(
            "SELECT u.id, u.username, u.full_name, u.role, u.nidn, u.nim,
                    d.nama_dosen, m.nama_mahasiswa
             FROM users u
             LEFT JOIN dosen d ON u.nidn = d.nidn
             LEFT JOIN mahasiswa m ON u.nim = m.nim
             ORDER BY u.role, u.username"
        )->fetchAll();
    }

    public function findAccount(int $id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findByUsername(string $username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function usernameExists(string $username, ?int $exceptId = null): bool {
        if ($exceptId === null) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $stmt->execute([$username]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id <> ?");
            $stmt->execute([$username, $exceptId]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function profilesAvailable(string $role): array {
        if ($role === 'dosen') {
            $sql = "SELECT d.nidn AS identifier, d.nama_dosen AS name
                    FROM dosen d
                    WHERE NOT EXISTS (
                        SELECT 1 FROM users u WHERE u.nidn = d.nidn";
        } elseif ($role === 'mahasiswa') {
            $sql = "SELECT m.nim AS identifier, m.nama_mahasiswa AS name
                    FROM mahasiswa m
                    WHERE NOT EXISTS (
                        SELECT 1 FROM users u WHERE u.nim = m.nim";
        } else {
            return [];
        }

        $sql .= ") ORDER BY name";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findProfile(string $role, string $identifier) {
        if ($role === 'dosen') {
            $stmt = $this->db->prepare("SELECT nidn AS identifier, nama_dosen AS name FROM dosen WHERE nidn = ?");
        } elseif ($role === 'mahasiswa') {
            $stmt = $this->db->prepare("SELECT nim AS identifier, nama_mahasiswa AS name FROM mahasiswa WHERE nim = ?");
        } else {
            return false;
        }
        $stmt->execute([$identifier]);
        return $stmt->fetch();
    }

    public function profileInUse(string $role, string $identifier): bool {
        $column = $role === 'dosen' ? 'nidn' : ($role === 'mahasiswa' ? 'nim' : null);
        if ($column === null) {
            return true;
        }

        $sql = "SELECT COUNT(*) FROM users WHERE {$column} = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$identifier]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function createAccount(array $data): bool {
        return $this->db->prepare(
            "INSERT INTO users (username, password, full_name, role, nidn, nim)
             VALUES (:username, :password, :full_name, :role, :nidn, :nim)"
        )->execute($data);
    }

    public function updateAccount(int $id, array $data): bool {
        $data['id'] = $id;
        if (!empty($data['password'])) {
            return $this->db->prepare(
                "UPDATE users SET username = :username, password = :password WHERE id = :id"
            )->execute($data);
        }
        return $this->db->prepare(
            "UPDATE users SET username = :username WHERE id = :id"
        )->execute($data);
    }

    public function deleteAccount(int $id): bool {
        return $this->db->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    }
}