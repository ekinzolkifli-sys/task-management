<?php
require_once __DIR__ . '/Database.php';

class User {

    public function findByEmail(string $email): array|false {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById(int $id): array|false {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): int {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password, whatsapp, role, language)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'],
            $data['email'],
            $data['password'],
            $data['whatsapp'] ?? '+60',
            $data['role']     ?? 'client',
            $data['language'] ?? 'en',
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'UPDATE users SET name = ?, whatsapp = ?, language = ? WHERE id = ?'
        );
        return $stmt->execute([$data['name'], $data['whatsapp'], $data['language'], $id]);
    }

    public function updatePassword(int $id, string $hashed): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
        return $stmt->execute([$hashed, $id]);
    }

    public function updatePicture(int $id, string $filename): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('UPDATE users SET profile_picture = ? WHERE id = ?');
        return $stmt->execute([$filename, $id]);
    }

    public function updateRole(int $id, string $role): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
        return $stmt->execute([$role, $id]);
    }

    public function updateByAdmin(int $id, array $data): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'UPDATE users SET name = ?, email = ?, whatsapp = ?, role = ? WHERE id = ?'
        );
        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['whatsapp'],
            $data['role'],
            $id,
        ]);
    }

    public function getAllUsers(): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->query('SELECT * FROM users ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function getUsersByRole(string $role): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE role = ? ORDER BY name ASC');
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }

    public function deleteUser(int $id): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function emailExists(string $email, int $excludeId = 0): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
        $stmt->execute([$email, $excludeId]);
        return (bool) $stmt->fetch();
    }
}
