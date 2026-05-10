<?php
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../models/TaskFile.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/User.php';

// Block client from File Manager entirely
if (($_SESSION['role'] ?? '') === 'client') {
    setFlash('error', __t('access_denied'));
    redirect('dashboard');
}

$fileModel = new TaskFile();
$role      = $_SESSION['role'] ?? '';
$userId    = (int) $_SESSION['user_id'];
$action    = $_GET['action'] ?? 'list';

// ---- Allowed types whitelist ----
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
    'application/octet-stream'                                                => 'bin', // fallback rejected later
];
$MAX_SIZE = 10 * 1024 * 1024; // 10MB

// ===== UPLOAD (admin/team via FileController; client uploads via ClientController) =====
if ($action === 'upload' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::verify($_POST['_token'] ?? '');
    $taskId = (int) ($_POST['task_id'] ?? 0);

    $taskModel = new Task();
    $task = $taskModel->getById($taskId);
    if (!$task) { setFlash('error', __t('task_not_found')); redirect('files'); }

    // Team can only upload to own tasks
    if ($role === 'team' && (int)$task['assigned_to'] !== $userId) {
        setFlash('error', __t('access_denied'));
        redirect('files');
    }

    [$ok, $errs] = handleMultiUpload($_FILES['files'] ?? null, $taskId, $userId, $fileModel, $ALLOWED, $MAX_SIZE);

    if ($ok > 0) {
        setFlash('success', __t('file_uploaded', ['count' => $ok]));
    }
    if (!empty($errs)) {
        setFlash('error', implode(' / ', $errs));
    }
    redirect('files');
}

// ===== DELETE =====
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::verify($_POST['_token'] ?? '');
    $id   = (int) ($_POST['id'] ?? 0);
    $file = $fileModel->getById($id);

    if (!$file) {
        setFlash('error', __t('file_not_found'));
    } elseif (!$fileModel->userCanAccess($id, $userId, $role)) {
        setFlash('error', __t('access_denied'));
    } else {
        // Delete physical file
        $path = UPLOAD_DIR . 'files/' . $file['filename'];
        if (file_exists($path)) @unlink($path);
        $fileModel->delete($id);
        setFlash('success', __t('file_deleted'));
    }

    // Redirect back where came from
    $back = $_POST['back'] ?? 'files';
    if (in_array($back, ['files'], true)) {
        redirect('files');
    } else {
        // Could be team/admin task detail
        header('Location: ' . BASE_URL . 'index.php?' . $back);
        exit;
    }
}

// ===== DOWNLOAD =====
if ($action === 'download') {
    $id   = (int) ($_GET['id'] ?? 0);
    $file = $fileModel->getById($id);

    if (!$file) { http_response_code(404); exit('File not found.'); }
    if (!$fileModel->userCanAccess($id, $userId, $role)) {
        http_response_code(403);
        exit('Access denied.');
    }

    $path = UPLOAD_DIR . 'files/' . $file['filename'];
    if (!file_exists($path)) { http_response_code(404); exit('File missing on disk.'); }

    header('Content-Description: File Transfer');
    header('Content-Type: ' . $file['mime_type']);
    header('Content-Disposition: attachment; filename="' . addslashes($file['original_name']) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($path));
    readfile($path);
    exit;
}

// ===== PREVIEW (inline) — images + PDF only =====
if ($action === 'preview') {
    $id   = (int) ($_GET['id'] ?? 0);
    $file = $fileModel->getById($id);

    if (!$file) { http_response_code(404); exit; }
    if (!$fileModel->userCanAccess($id, $userId, $role)) {
        http_response_code(403);
        exit;
    }

    // Only allow inline preview for safe types
    $previewable = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf'];
    if (!in_array($file['mime_type'], $previewable, true)) {
        http_response_code(415);
        exit('Preview not supported for this file type.');
    }

    $path = UPLOAD_DIR . 'files/' . $file['filename'];
    if (!file_exists($path)) { http_response_code(404); exit; }

    header('Content-Type: ' . $file['mime_type']);
    header('Content-Disposition: inline; filename="' . addslashes($file['original_name']) . '"');
    header('Content-Length: ' . filesize($path));
    header('X-Content-Type-Options: nosniff');
    readfile($path);
    exit;
}

// ===== LIST (default) =====
$files = ($role === 'admin')
    ? $fileModel->getAll()
    : $fileModel->getByUserTasks($userId);

// For upload picker on the page
$taskModel = new Task();
$tasksForUpload = ($role === 'admin')
    ? $taskModel->getAllTasks()
    : $taskModel->getTasksByUser($userId);

$pageTitle = __t('file_manager') . ' — ' . SITE_NAME;
$extraJs   = 'files.js';
require_once __DIR__ . '/../views/files/manager.php';


// ============================================================
// Helper: process multiple file uploads — returns [count_ok, errors[]]
// ============================================================
function handleMultiUpload(?array $filesInput, int $taskId, int $userId, TaskFile $model, array $allowed, int $maxSize): array {
    $ok     = 0;
    $errors = [];

    if (!$filesInput || !isset($filesInput['tmp_name']) || !is_array($filesInput['tmp_name'])) {
        $errors[] = 'No files received.';
        return [$ok, $errors];
    }

    $count = count($filesInput['tmp_name']);
    for ($i = 0; $i < $count; $i++) {
        $err  = $filesInput['error'][$i];
        $tmp  = $filesInput['tmp_name'][$i];
        $size = $filesInput['size'][$i];
        $name = basename($filesInput['name'][$i]);

        if ($err === UPLOAD_ERR_NO_FILE) continue;
        if ($err !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload error for "' . htmlspecialchars($name) . '"';
            continue;
        }
        if ($size > $maxSize) {
            $errors[] = __t('file_too_large_10', ['name' => htmlspecialchars($name)]);
            continue;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($tmp);

        if (!isset($allowed[$mime]) || $allowed[$mime] === 'bin') {
            $errors[] = __t('invalid_file_type_x', ['name' => htmlspecialchars($name)]);
            continue;
        }

        $ext = $allowed[$mime];
        $stored = 'task' . $taskId . '_' . uniqid('', true) . '.' . $ext;
        $stored = preg_replace('/[^a-zA-Z0-9._-]/', '', $stored);

        $destDir = UPLOAD_DIR . 'files/';
        if (!is_dir($destDir)) {
            @mkdir($destDir, 0755, true);
        }

        if (!move_uploaded_file($tmp, $destDir . $stored)) {
            $errors[] = 'Failed to save "' . htmlspecialchars($name) . '"';
            continue;
        }

        $model->create([
            'task_id'       => $taskId,
            'uploaded_by'   => $userId,
            'filename'      => $stored,
            'original_name' => $name,
            'file_size'     => $size,
            'mime_type'     => $mime,
        ]);
        $ok++;
    }

    return [$ok, $errors];
}
