<?php
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/User.php';

$taskModel = new Task();
$role      = $_SESSION['role'] ?? 'client';
$userId    = (int) $_SESSION['user_id'];

// Admin sees all tasks, team/client see only their own
$userId4Count = ($role === 'admin') ? null : $userId;
$counts = $taskModel->countByStatus($userId4Count);

// Recent tasks (limit 10 for dashboard)
if ($role === 'admin') {
    $tasks = $taskModel->getAllTasks();
} else {
    $tasks = $taskModel->getTasksByUser($userId);
}

// Limit to 10 for dashboard widget
$recentTasks = array_slice($tasks, 0, 10);

$pageTitle = __t('dashboard') . ' — ' . SITE_NAME;
require_once __DIR__ . '/../views/dashboard.php';
