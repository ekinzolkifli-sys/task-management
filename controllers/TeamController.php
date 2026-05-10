<?php
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../models/Task.php';

// Team role only
if ($_SESSION['role'] !== 'team') {
    setFlash('error', 'Access denied.');
    redirect('dashboard');
}

$taskModel = new Task();
$userId    = (int) $_SESSION['user_id'];
$action    = $_GET['action'] ?? 'list';
$errors    = [];

// Update status
if ($action === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::verify($_POST['_token'] ?? '');
    $id     = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (!in_array($status, ['pending','in_progress','completed'], true)) {
        setFlash('error', 'Invalid status.');
    } else {
        // Verify this task belongs to the user
        $task = $taskModel->getById($id);
        if ($task && (int)$task['assigned_to'] === $userId) {
            $taskModel->updateStatus($id, $status);
            setFlash('success', __t('status_updated'));
        } else {
            setFlash('error', 'Task not found or access denied.');
        }
    }
    redirect('team');
    exit;
}

// Task detail
if ($action === 'detail') {
    $id   = (int) ($_GET['id'] ?? 0);
    $task = $taskModel->getById($id);
    if (!$task || (int)$task['assigned_to'] !== $userId) {
        setFlash('error', __t('task_not_found'));
        redirect('team');
    }
    $pageTitle = __t('task_detail') . ' — ' . SITE_NAME;
    require_once __DIR__ . '/../views/team/task_detail.php';
    exit;
}

// Default: list
$tasks = $taskModel->getTasksByUser($userId);
$counts = $taskModel->countByStatus($userId);
$pageTitle = __t('my_tasks') . ' — ' . SITE_NAME;
require_once __DIR__ . '/../views/team/tasks.php';
