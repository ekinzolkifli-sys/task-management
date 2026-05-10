<?php
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/TaskFile.php';

// Client role only
if ($_SESSION['role'] !== 'client') {
    setFlash('error', 'Access denied.');
    redirect('dashboard');
}

$taskModel = new Task();
$fileModel = new TaskFile();
$userId    = (int) $_SESSION['user_id'];
$action    = $_GET['action'] ?? 'list';

// Allowed file types (must match FileController)
$ALLOWED = [
    'application/pdf'                                                         => 'pdf',
    'application/msword'                                                      => 'doc',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
    'application/vnd.ms-excel'                                                => 'xls',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'       => 'xlsx',
    'image/jpeg'                                                              => 'jpg',
    'image/png'                                                               => 'png',
    'application/zip'                                                         => 'zip',
    'application/x-zip-compressed'                                            => 'zip',
];
$MAX_SIZE = 10 * 1024 * 1024;

// ===== TASK FILES PAGE =====
if ($action === 'task_files') {
    $taskId = (int) ($_GET['id'] ?? 0);
    $task   = $taskModel->getById($taskId);

    // Verify task exists and belongs to client
    if (!$task || (int)$task['assigned_to'] !== $userId) {
        setFlash('error', __t('task_not_found'));
        redirect('client');
    }

    // Handle upload (multi-file)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action_type'] ?? '') === 'upload') {
        CSRF::verify($_POST['_token'] ?? '');

        $ok     = 0;
        $errors = [];

        if (isset($_FILES['files']['tmp_name']) && is_array($_FILES['files']['tmp_name'])) {
            $count = count($_FILES['files']['tmp_name']);
            for ($i = 0; $i < $count; $i++) {
                $err  = $_FILES['files']['error'][$i];
                $tmp  = $_FILES['files']['tmp_name'][$i];
                $size = $_FILES['files']['size'][$i];
                $name = basename($_FILES['files']['name'][$i]);

                if ($err === UPLOAD_ERR_NO_FILE) continue;
                if ($err !== UPLOAD_ERR_OK)     { $errors[] = 'Upload error.'; continue; }
                if ($size > $MAX_SIZE)          { $errors[] = __t('file_too_large_10', ['name' => $name]); continue; }

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime  = $finfo->file($tmp);
                if (!isset($ALLOWED[$mime])) {
                    $errors[] = __t('invalid_file_type_x', ['name' => $name]);
                    continue;
                }

                $ext    = $ALLOWED[$mime];
                $stored = preg_replace('/[^a-zA-Z0-9._-]/', '', 'task' . $taskId . '_' . uniqid('', true) . '.' . $ext);
                $destDir = UPLOAD_DIR . 'files/';
                if (!is_dir($destDir)) @mkdir($destDir, 0755, true);

                if (move_uploaded_file($tmp, $destDir . $stored)) {
                    $fileModel->create([
                        'task_id'       => $taskId,
                        'uploaded_by'   => $userId,
                        'filename'      => $stored,
                        'original_name' => $name,
                        'file_size'     => $size,
                        'mime_type'     => $mime,
                    ]);
                    $ok++;
                } else {
                    $errors[] = 'Failed to save "' . $name . '"';
                }
            }
        }

        if ($ok > 0) setFlash('success', __t('file_uploaded', ['count' => $ok]));
        if (!empty($errors)) setFlash('error', implode(' / ', $errors));
        header('Location: ' . BASE_URL . 'index.php?page=client&action=task_files&id=' . $taskId);
        exit;
    }

    // Display files
    $files = $fileModel->getByTask($taskId);
    $pageTitle = __t('task_files') . ' — ' . SITE_NAME;
    require_once __DIR__ . '/../views/client/task_files.php';
    exit;
}

// ===== DEFAULT: LIST TASKS =====
$tasks  = $taskModel->getTasksByUser($userId);
$counts = $taskModel->countByStatus($userId);

$pageTitle = __t('my_tasks') . ' — ' . SITE_NAME;
require_once __DIR__ . '/../views/client/tasks.php';
