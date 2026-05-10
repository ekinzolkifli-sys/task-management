<?php
function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function __t(string $key, array $replace = []): string {
    global $lang;
    $text = $lang[$key] ?? $key;
    foreach ($replace as $k => $v) {
        $text = str_replace(':' . $k, $v, $text);
    }
    return $text;
}

function redirect(string $page, array $params = []): void {
    $query = http_build_query(array_merge(['page' => $page], $params));
    header('Location: ' . BASE_URL . 'index.php?' . $query);
    exit;
}

function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function avatarUrl(?string $filename): string {
    if ($filename && file_exists(UPLOAD_DIR . $filename)) {
        return BASE_URL . UPLOAD_URL . h($filename);
    }
    return BASE_URL . 'assets/images/default-avatar.svg';
}

function currentPage(): string {
    return $_GET['page'] ?? 'dashboard';
}

function isAdmin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isTeam(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'team';
}

function isClient(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'client';
}

function requireRole(string ...$roles): void {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $roles, true)) {
        setFlash('error', 'Access denied.');
        redirect('dashboard');
    }
}

function statusBadgeClass(string $status): string {
    return match($status) {
        'completed'   => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        'in_progress' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        default       => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
    };
}

function statusLabel(string $status): string {
    return match($status) {
        'completed'   => __t('status_completed'),
        'in_progress' => __t('status_in_progress'),
        default       => __t('status_pending'),
    };
}
