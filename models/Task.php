<?php
require_once __DIR__ . '/Database.php';

class Task {

    public function getAllTasks(): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->query(
            'SELECT t.*, u.name AS assigned_name
             FROM tasks t
             LEFT JOIN users u ON t.assigned_to = u.id
             ORDER BY t.created_at DESC'
        );
        return $stmt->fetchAll();
    }

    public function getTasksByUser(int $userId): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'SELECT t.*, u.name AS assigned_name
             FROM tasks t
             LEFT JOIN users u ON t.assigned_to = u.id
             WHERE t.assigned_to = ?
             ORDER BY t.created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'SELECT t.*, u.name AS assigned_name
             FROM tasks t
             LEFT JOIN users u ON t.assigned_to = u.id
             WHERE t.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): int {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO tasks (title, description, assigned_to, status)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['title'],
            $data['description'] ?? null,
            $data['assigned_to']  ?: null,
            $data['status']       ?? 'pending',
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'UPDATE tasks SET title = ?, description = ?, assigned_to = ?, status = ? WHERE id = ?'
        );
        return $stmt->execute([
            $data['title'],
            $data['description'] ?? null,
            $data['assigned_to']  ?: null,
            $data['status'],
            $id,
        ]);
    }

    public function updateStatus(int $id, string $status): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('UPDATE tasks SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }

    public function delete(int $id): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function countByStatus(?int $userId = null): array {
        $pdo    = Database::getInstance();
        $where  = $userId !== null ? 'WHERE assigned_to = ?' : '';
        $params = $userId !== null ? [$userId] : [];
        $stmt   = $pdo->prepare(
            "SELECT
               COUNT(*) AS total,
               SUM(status = 'completed')  AS completed,
               SUM(status = 'pending')    AS pending,
               SUM(status = 'in_progress') AS in_progress
             FROM tasks $where"
        );
        $stmt->execute($params);
        $row = $stmt->fetch();
        return [
            'total'       => (int) ($row['total']       ?? 0),
            'completed'   => (int) ($row['completed']   ?? 0),
            'pending'     => (int) ($row['pending']     ?? 0),
            'in_progress' => (int) ($row['in_progress'] ?? 0),
        ];
    }
}
