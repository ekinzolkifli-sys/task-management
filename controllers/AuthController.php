<?php
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../models/User.php';

$page   = $_GET['page'] ?? 'login';
$errors = [];

// Already logged in — redirect by role
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'] ?? 'client';
    redirect($role === 'admin' ? 'dashboard' : ($role === 'team' ? 'team' : 'client'));
}

// ---- LOGIN ----
if ($page === 'login') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        CSRF::verify($_POST['_token'] ?? '');

        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password']      ?? '';
        $remember = isset($_POST['remember']);

        if (empty($email) || empty($password)) {
            $errors[] = __t('invalid_credentials');
        } else {
            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']         = $user['id'];
                $_SESSION['name']            = $user['name'];
                $_SESSION['role']            = $user['role'];
                $_SESSION['lang']            = $user['language'] ?? 'en';
                $_SESSION['profile_picture'] = $user['profile_picture'];

                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    setcookie('remember_token', $token, time() + (30 * 24 * 3600), '/', '', false, true);
                }

                setFlash('success', __t('login_success'));
                redirect('dashboard');
            } else {
                $errors[] = __t('invalid_credentials');
            }
        }
    }

    $pageTitle = __t('login') . ' — ' . SITE_NAME;
    require_once __DIR__ . '/../views/login.php';
}

// ---- REGISTER ----
if ($page === 'register') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        CSRF::verify($_POST['_token'] ?? '');

        $name      = trim($_POST['name']      ?? '');
        $email     = trim($_POST['email']     ?? '');
        $password  = $_POST['password']        ?? '';
        $confirm   = $_POST['confirm_password']?? '';
        $whatsapp  = trim($_POST['whatsapp']  ?? '+60');

        // Validate
        if (empty($name))                          $errors[] = 'Full name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = __t('email') . ' is not valid.';
        if (strlen($password) < 8)                 $errors[] = __t('password_min');
        if ($password !== $confirm)                $errors[] = __t('password_mismatch');
        if (!preg_match('/^\+60\d{8,10}$/', $whatsapp)) $errors[] = __t('whatsapp_format');

        if (empty($errors)) {
            $userModel = new User();
            if ($userModel->emailExists($email)) {
                $errors[] = __t('email_taken');
            } else {
                $hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                $id = $userModel->create([
                    'name'     => $name,
                    'email'    => $email,
                    'password' => $hashed,
                    'whatsapp' => $whatsapp,
                    'role'     => 'client',
                    'language' => 'en',
                ]);

                session_regenerate_id(true);
                $_SESSION['user_id']         = $id;
                $_SESSION['name']            = $name;
                $_SESSION['role']            = 'client';
                $_SESSION['lang']            = 'en';
                $_SESSION['profile_picture'] = null;

                setFlash('success', __t('register_success'));
                redirect('client');
            }
        }
    }

    $pageTitle = __t('register') . ' — ' . SITE_NAME;
    require_once __DIR__ . '/../views/register.php';
}
