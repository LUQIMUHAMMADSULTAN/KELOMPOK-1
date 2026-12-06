<?php
class User extends Model {
    protected string $table = 'users';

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