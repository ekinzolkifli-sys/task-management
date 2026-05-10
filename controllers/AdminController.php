<?php
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/TaskFile.php';

// Admin only
if ($_SESSION['role'] !== 'admin') {
    setFlash('error', 'Access denied.');
    redirect('dashboard');
}

$taskModel = new Task();
$userModel = new User();
$action    = $_GET['action'] ?? 'list_tasks';
$errors    = [];

// ===== TASK ACTIONS =====

if ($action === 'list_tasks') {
    $tasks = $taskModel->getAllTasks();
    $pageTitle = __t('manage_tasks') . ' — ' . SITE_NAME;
    require_once __DIR__ . '/../views/admin/tasks.php';
    exit;
}

if ($action === 'create_task') {
    $task      = null;
    $teamUsers = $userModel->getUsersByRole('team');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        CSRF::verify($_POST['_token'] ?? '');
        $title       = trim($_POST['title']       ?? '');
        $description = trim($_POST['description'] ?? '');
        $assignedTo  = (int) ($_POST['assigned_to'] ?? 0);
        $status      = $_POST['status'] ?? 'pending';

        if (empty($title)) $errors[] = 'Task title is required.';
        if (!in_array($status, ['pending','in_progress','completed'], true)) $status = 'pending';

        if (empty($errors)) {
            $taskModel->create([
                'title'       => $title,
                'description' => $description,
                'assigned_to' => $assignedTo ?: null,
                'status'      => $status,
            ]);
            setFlash('success', __t('task_created'));
            redirect('admin', ['action' => 'list_tasks']);
        }
    }

    $pageTitle = __t('add_task') . ' — ' . SITE_NAME;
    require_once __DIR__ . '/../views/admin/task_form.php';
    exit;
}

if ($action === 'edit_task') {
    $id   = (int) ($_GET['id'] ?? 0);
    $task = $taskModel->getById($id);
    if (!$task) { setFlash('error', __t('task_not_found')); redirect('admin', ['action' => 'list_tasks']); }
    $teamUsers = $userModel->getUsersByRole('team');
    $taskFiles = (new TaskFile())->getByTask($id);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        CSRF::verify($_POST['_token'] ?? '');
        $title       = trim($_POST['title']       ?? '');
        $description = trim($_POST['description'] ?? '');
        $assignedTo  = (int) ($_POST['assigned_to'] ?? 0);
        $status      = $_POST['status'] ?? 'pending';

        if (empty($title)) $errors[] = 'Task title is required.';
        if (!in_array($status, ['pending','in_progress','completed'], true)) $status = 'pending';

        if (empty($errors)) {
            $taskModel->update($id, [
                'title'       => $title,
                'description' => $description,
                'assigned_to' => $assignedTo ?: null,
                'status'      => $status,
            ]);
            setFlash('success', __t('task_updated'));
            redirect('admin', ['action' => 'list_tasks']);
        }
    }

    $pageTitle = __t('edit_task') . ' — ' . SITE_NAME;
    require_once __DIR__ . '/../views/admin/task_form.php';
    exit;
}

if ($action === 'delete_task') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        CSRF::verify($_POST['_token'] ?? '');
        $id = (int) ($_POST['id'] ?? 0);
        $taskModel->delete($id);
        setFlash('success', __t('task_deleted'));
    }
    redirect('admin', ['action' => 'list_tasks']);
    exit;
}

// ===== USER ACTIONS =====

if ($action === 'list_users') {
    $users = $userModel->getAllUsers();
    $pageTitle = __t('manage_users') . ' — ' . SITE_NAME;
    require_once __DIR__ . '/../views/admin/users.php';
    exit;
}

if ($action === 'create_user') {
    $editUser = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        CSRF::verify($_POST['_token'] ?? '');
        $name     = trim($_POST['name']     ?? '');
        $email    = trim($_POST['email']    ?? '');
        $whatsapp = trim($_POST['whatsapp'] ?? '+60');
        $role     = $_POST['role']          ?? 'client';
        $password = $_POST['password']      ?? '';

        if (empty($name))   $errors[] = 'Name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
        if (strlen($password) < 8) $errors[] = __t('password_min');
        if (!in_array($role, ['admin','team','client'], true)) $role = 'client';

        if (empty($errors)) {
            if ($userModel->emailExists($email)) {
                $errors[] = __t('email_taken');
            } else {
                $hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                $userModel->create(['name'=>$name,'email'=>$email,'password'=>$hashed,'whatsapp'=>$whatsapp,'role'=>$role]);
                setFlash('success', __t('user_created'));
                redirect('admin', ['action' => 'list_users']);
            }
        }
    }

    $pageTitle = __t('add_user') . ' — ' . SITE_NAME;
    require_once __DIR__ . '/../views/admin/user_form.php';
    exit;
}

if ($action === 'edit_user') {
    $id       = (int) ($_GET['id'] ?? 0);
    $editUser = $userModel->findById($id);
    if (!$editUser) { setFlash('error', __t('user_not_found')); redirect('admin', ['action' => 'list_users']); }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        CSRF::verify($_POST['_token'] ?? '');
        $name     = trim($_POST['name']     ?? '');
        $email    = trim($_POST['email']    ?? '');
        $whatsapp = trim($_POST['whatsapp'] ?? '');
        $role     = $_POST['role']          ?? 'client';
        $password = $_POST['password']      ?? '';

        if (empty($name))   $errors[] = 'Name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
        if (!in_array($role, ['admin','team','client'], true)) $role = 'client';

        if (empty($errors)) {
            if ($userModel->emailExists($email, $id)) {
                $errors[] = __t('email_taken');
            } else {
                $userModel->updateByAdmin($id, ['name'=>$name,'email'=>$email,'whatsapp'=>$whatsapp,'role'=>$role]);
                if (!empty($password)) {
                    if (strlen($password) < 8) {
                        $errors[] = __t('password_min');
                    } else {
                        $hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                        $userModel->updatePassword($id, $hashed);
                    }
                }
                if (empty($errors)) {
                    setFlash('success', __t('user_updated'));
                    redirect('admin', ['action' => 'list_users']);
                }
            }
        }
    }

    $pageTitle = __t('edit_user') . ' — ' . SITE_NAME;
    require_once __DIR__ . '/../views/admin/user_form.php';
    exit;
}

if ($action === 'delete_user') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        CSRF::verify($_POST['_token'] ?? '');
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === (int) $_SESSION['user_id']) {
            setFlash('error', __t('cannot_delete_self'));
        } else {
            $userModel->deleteUser($id);
            setFlash('success', __t('user_deleted'));
        }
    }
    redirect('admin', ['action' => 'list_users']);
    exit;
}

// Default fallback
redirect('admin', ['action' => 'list_tasks']);
