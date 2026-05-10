<?php
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../models/User.php';

$userModel = new User();
$userId    = (int) $_SESSION['user_id'];
$errors    = [];
$success   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::verify($_POST['_token'] ?? '');
    $action = $_POST['action'] ?? '';

    // ---- Set language ----
    if ($action === 'set_language') {
        $lang = in_array($_POST['lang'] ?? '', ['en', 'ms'], true) ? $_POST['lang'] : 'en';
        $_SESSION['lang'] = $lang;
        $userModel->update($userId, [
            'name'      => $_SESSION['name'],
            'whatsapp'  => '',
            'language'  => $lang,
        ]);
        header('Location: ' . BASE_URL . 'index.php?page=' . ($_GET['page'] ?? 'profile'));
        exit;
    }

    // ---- Update profile ----
    if ($action === 'update_profile') {
        $name     = trim($_POST['name']     ?? '');
        $whatsapp = trim($_POST['whatsapp'] ?? '');
        $language = in_array($_POST['language'] ?? '', ['en', 'ms'], true) ? $_POST['language'] : 'en';

        if (empty($name))     $errors[] = 'Name is required.';
        if (!preg_match('/^\+60\d{8,10}$/', $whatsapp)) $errors[] = __t('whatsapp_format');

        if (empty($errors)) {
            $userModel->update($userId, ['name' => $name, 'whatsapp' => $whatsapp, 'language' => $language]);
            $_SESSION['name'] = $name;
            $_SESSION['lang'] = $language;
            $lang = require __DIR__ . '/../languages/' . $language . '.php'; // reload lang
            setFlash('success', __t('profile_updated'));
            header('Location: ' . BASE_URL . 'index.php?page=profile');
            exit;
        }
    }

    // ---- Change password ----
    if ($action === 'change_password') {
        $currentPw = $_POST['current_password'] ?? '';
        $newPw     = $_POST['new_password']     ?? '';
        $confirmPw = $_POST['confirm_new_password'] ?? '';

        $user = $userModel->findById($userId);

        if (!$user || !password_verify($currentPw, $user['password'])) {
            $errors[] = __t('old_password_wrong');
        } elseif (strlen($newPw) < 8) {
            $errors[] = __t('password_min');
        } elseif ($newPw !== $confirmPw) {
            $errors[] = __t('password_mismatch');
        }

        if (empty($errors)) {
            $hashed = password_hash($newPw, PASSWORD_BCRYPT, ['cost' => 12]);
            $userModel->updatePassword($userId, $hashed);
            setFlash('success', __t('password_changed'));
            header('Location: ' . BASE_URL . 'index.php?page=profile');
            exit;
        }
    }

    // ---- Upload picture ----
    if ($action === 'upload_picture') {
        if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $finfo   = new finfo(FILEINFO_MIME_TYPE);
            $mime    = $finfo->file($_FILES['picture']['tmp_name']);
            $size    = $_FILES['picture']['size'];

            if (!in_array($mime, $allowed, true)) {
                $errors[] = __t('invalid_file_type');
            } elseif ($size > 2 * 1024 * 1024) {
                $errors[] = __t('file_too_large');
            } else {
                $ext      = pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION);
                $ext      = strtolower(preg_replace('/[^a-z0-9]/i', '', $ext));
                $filename = uniqid('avatar_', true) . '.' . $ext;

                if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
                move_uploaded_file($_FILES['picture']['tmp_name'], UPLOAD_DIR . $filename);

                // Delete old picture
                $user = $userModel->findById($userId);
                if ($user && $user['profile_picture'] && file_exists(UPLOAD_DIR . $user['profile_picture'])) {
                    unlink(UPLOAD_DIR . $user['profile_picture']);
                }

                $userModel->updatePicture($userId, $filename);
                $_SESSION['profile_picture'] = $filename;

                setFlash('success', __t('picture_updated'));
                header('Location: ' . BASE_URL . 'index.php?page=profile');
                exit;
            }
        } else {
            $errors[] = 'No file uploaded or upload error.';
        }
    }
}

$user      = $userModel->findById($userId);
$pageTitle = __t('my_profile') . ' — ' . SITE_NAME;
$extraJs   = 'profile.js';
require_once __DIR__ . '/../views/profile.php';
