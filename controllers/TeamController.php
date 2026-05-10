<?php
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/TaskFile.php';

if ($_SESSION['role'] !== 'team') {
    setFlash('error', 'Access denied.');
    redirect('dashboard');
}

$taskModel = new Task();
$fileModel = new TaskFile();
$userId    = (int) $_SESSION['user_id'];
$action    = $_GET['action'] ?? 'list';
$errors    = [];

// Allowed file types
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

// ---- Status update ----
if ($action === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::verify($_POST['_token'] ?? '');
    $id     = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if (!in_array($status, ['pending','in_progress','completed'], true)) {
        setFlash('error', 'Invalid status.');
    } else {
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

// ---- Task detail (with file upload) ----
if ($action === 'detail') {
    $id   = (int) ($_GET['id'] ?? 0);
    $task = $taskModel->getById($id);
    if (!$task || (int)$task['assigned_to'] !== $userId) {
        setFlash('error', __t('task_not_found'));
        redirect('team');
    }

    // Handle upload
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action_type'] ?? '') === 'upload') {
        CSRF::verify($_POST['_token'] ?? '');

        $ok     = 0;
        $upErrs = [];

        if (isset($_FILES['files']['tmp_name']) && is_array($_FILES['files']['tmp_name'])) {
            $count = count($_FILES['files']['tmp_name']);
            for ($i = 0; $i < $count; $i++) {
                $err  = $_FILES['files']['error'][$i];
                $tmp  = $_FILES['files']['tmp_name'][$i];
                $size = $_FILES['files']['size'][$i];
                $name = basename($_FILES['files']['name'][$i]);

                if ($err === UPLOAD_ERR_NO_FILE) continue;
                if ($err !== UPLOAD_ERR_OK)     { $upErrs[] = 'Upload error.'; continue; }
                if ($size > $MAX_SIZE)          { $upErrs[] = __t('file_too_large_10', ['name' => $name]); continue; }

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime  = $finfo->file($tmp);
                if (!isset($ALLOWED[$mime])) {
                    $upErrs[] = __t('invalid_file_type_x', ['name' => $name]);
                    continue;
                }

                $ext    = $ALLOWED[$mime];
                $stored = preg_replace('/[^a-zA-Z0-9._-]/', '', 'task' . $id . '_' . uniqid('', true) . '.' . $ext);
                $destDir = UPLOAD_DIR . 'files/';
                if (!is_dir($destDir)) @mkdir($destDir, 0755, true);

                if (move_uploaded_file($tmp, $destDir . $stored)) {
                    $fileModel->create([
                        'task_id'       => $id,
                        'uploaded_by'   => $userId,
                        'filename'      => $stored,
                        'original_name' => $name,
                        'file_size'     => $size,
                        'mime_type'     => $mime,
                    ]);
                    $ok++;
                }
            }
        }

        if ($ok > 0) setFlash('success', __t('file_uploaded', ['count' => $ok]));
        if (!empty($upErrs)) setFlash('error', implode(' / ', $upErrs));
        header('Location: ' . BASE_URL . 'index.php?page=team&action=detail&id=' . $id);
        exit;
    }

    // Handle delete file
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action_type'] ?? '') === 'delete_file') {
        CSRF::verify($_POST['_token'] ?? '');
        $fileId = (int) ($_POST['file_id'] ?? 0);
        $file   = $fileModel->getById($fileId);

        if ($file && $fileModel->userCanAccess($fileId, $userId, 'team')) {
            $path = UPLOAD_DIR . 'files/' . $file['filename'];
            if (file_exists($path)) @unlink($path);
            $fileModel->delete($fileId);
            setFlash('success', __t('file_deleted'));
        } else {
            setFlash('error', __t('access_denied'));
        }
        header('Location: ' . BASE_URL . 'index.php?page=team&action=detail&id=' . $id);
        exit;
    }

    $files = $fileModel->getByTask($id);
    $pageTitle = __t('task_detail') . ' — ' . SITE_NAME;
    require_once __DIR__ . '/../views/team/task_detail.php';
    exit;
}

// ---- List (default) ----
$tasks  = $taskModel->getTasksByUser($userId);
$counts = $taskModel->countByStatus($userId);
$pageTitle = __t('my_tasks') . ' — ' . SITE_NAME;
require_once __DIR__ . '/../views/team/tasks.php';
