<!DOCTYPE html>
<html lang="<?= h($_SESSION['lang'] ?? 'en') ?>" id="htmlRoot">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle ?? SITE_NAME) ?></title>

    <!-- Dark mode class applied before Tailwind loads to prevent flash -->
    <script>
        (function(){
            var s = localStorage.getItem('darkMode');
            var p = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (s === 'true' || (s === null && p)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <!-- Tailwind CSS CDN with dark mode class strategy -->
    <script>
        window.tailwind = window.tailwind || {};
        window.tailwindConfig = { darkMode: 'class' };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>

    <!-- Custom styles -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dark.css">

    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>✅</text></svg>">
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen flex flex-col">

<?php if (isset($_SESSION['user_id'])): ?>
    <?php require_once __DIR__ . '/navbar.php'; ?>
<?php endif; ?>

<!-- Flash Message -->
<?php $flash = getFlash(); if ($flash): ?>
<div id="flashMessage"
     class="flash-<?= h($flash['type']) ?> max-w-7xl mx-auto mt-4 px-4 py-3 rounded-lg flex items-center justify-between"
     role="alert">
    <span><?= h($flash['message']) ?></span>
    <button onclick="this.parentElement.remove()" class="ml-4 text-lg font-bold opacity-70 hover:opacity-100">&times;</button>
</div>
<?php endif; ?>

<main class="flex-1">
