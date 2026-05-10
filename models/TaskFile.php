<?php
require_once __DIR__ . '/Database.php';

class TaskFile {

    public function getByTask(int $taskId): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'SELECT f.*, u.name AS uploader_name
             FROM task_files f
             LEFT JOIN users u ON f.uploaded_by = u.id
             WHERE f.task_id = ?
             ORDER BY f.created_at DESC'
        );
        $stmt->execute([$taskId]);
        return $stmt->fetchAll();
    }

    public function getAll(): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->query(
            'SELECT f.*,
                    u.name AS uploader_name,
                    t.title AS task_title,
                    t.assigned_to AS task_assigned_to
             FROM task_files f
             LEFT JOIN users u ON f.uploaded_by = u.id
             LEFT JOIN tasks t ON f.task_id     = t.id
             ORDER BY f.created_at DESC'
        );
        return $stmt->fetchAll();
    }

    public function getByUserTasks(int $userId): array {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'SELECT f.*,
                    u.name AS uploader_name,
                    t.title AS task_title,
                    t.assigned_to AS task_assigned_to
             FROM task_files f
             LEFT JOIN users u ON f.uploaded_by = u.id
             INNER JOIN tasks t ON f.task_id    = t.id
             WHERE t.assigned_to = ?
             ORDER BY f.created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'SELECT f.*,
                    u.name AS uploader_name,
                    t.title AS task_title,
                    t.assigned_to AS task_assigned_to
             FROM task_files f
             LEFT JOIN users u ON f.uploaded_by = u.id
             LEFT JOIN tasks t ON f.task_id     = t.id
             WHERE f.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): int {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO task_files (task_id, uploaded_by, filename, original_name, file_size, mime_type)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['task_id'],
            $data['uploaded_by'],
            $data['filename'],
            $data['original_name'],
            $data['file_size'],
            $data['mime_type'],
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function delete(int $id): bool {
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM task_files WHERE id = ?');
        return $stmt->execute([$id]);
    }

    /**
     * Check if user can access a specific file based on role + task assignment.
     * - admin  : always true
     * - team   : task.assigned_to === userId
     * - client : task.assigned_to === userId
     */
    public function userCanAccess(int $fileId, int $userId, string $role): bool {
        if ($role === 'admin') return true;
        $file = $this->getById($fileId);
        if (!$file) return false;
        return (int)$file['task_assigned_to'] === $userId;
    }

    public function countAll(): int {
        $pdo  = Database::getInstance();
        return (int) $pdo->query('SELECT COUNT(*) FROM task_files')->fetchColumn();
    }
}
