<?php
require_once __DIR__ . '/../models/Task.php';

// Client role only
if ($_SESSION['role'] !== 'client') {
    setFlash('error', 'Access denied.');
    redirect('dashboard');
}

$taskModel = new Task();
$userId    = (int) $_SESSION['user_id'];

$tasks  = $taskModel->getTasksByUser($userId);
$counts = $taskModel->countByStatus($userId);

$pageTitle = __t('my_tasks') . ' — ' . SITE_NAME;
require_once __DIR__ . '/../views/client/tasks.php';
