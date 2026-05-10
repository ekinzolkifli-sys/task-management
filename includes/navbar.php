<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$currentAction = $_GET['action'] ?? '';
$userRole = $_SESSION['role'] ?? '';
$userName = $_SESSION['name'] ?? '';

function navLink(string $page, string $label, string $current, string $extra = ''): string {
    $active = ($current === $page)
        ? 'bg-blue-700 text-white'
        : 'text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700';
    return '<a href="index.php?page=' . $page . '" class="navbar-link px-3 py-2 rounded-md text-sm font-medium ' . $active . ' ' . $extra . '">' . $label . '</a>';
}
?>
<nav class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center space-x-3 flex-shrink-0">
                <a href="index.php?page=dashboard" class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <span class="font-bold text-lg text-blue-600 dark:text-blue-400 hidden sm:block">
                        <?= h(SITE_NAME) ?>
                    </span>
                </a>
            </div>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center space-x-1">
                <?= navLink('dashboard', __t('dashboard'), $currentPage) ?>
                <?php if ($userRole === 'admin'): ?>
                    <a href="index.php?page=admin&action=list_tasks"
                       class="navbar-link px-3 py-2 rounded-md text-sm font-medium <?= ($currentPage === 'admin' && in_array($currentAction, ['list_tasks','create_task','edit_task'])) ? 'bg-blue-700 text-white' : 'text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700' ?>">
                        <?= __t('manage_tasks') ?>
                    </a>
                    <a href="index.php?page=admin&action=list_users"
                       class="navbar-link px-3 py-2 rounded-md text-sm font-medium <?= ($currentPage === 'admin' && in_array($currentAction, ['list_users','create_user','edit_user'])) ? 'bg-blue-700 text-white' : 'text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700' ?>">
                        <?= __t('manage_users') ?>
                    </a>
                <?php elseif ($userRole === 'team'): ?>
                    <?= navLink('team', __t('my_tasks'), $currentPage) ?>
                <?php else: ?>
                    <?= navLink('client', __t('my_tasks'), $currentPage) ?>
                <?php endif; ?>
                <?php if ($userRole === 'admin' || $userRole === 'team'): ?>
                    <?= navLink('files', __t('file_manager'), $currentPage) ?>
                <?php endif; ?>
                <?= navLink('profile', __t('my_profile'), $currentPage) ?>
            </div>

            <!-- Right Side Controls -->
            <div class="flex items-center space-x-2">

                <!-- Language Switcher -->
                <div class="flex items-center space-x-1 text-xs">
                    <form method="POST" action="index.php?page=profile" class="inline">
                        <?= CSRF::field() ?>
                        <input type="hidden" name="action" value="set_language">
                        <?php $lang_code = $_SESSION['lang'] ?? 'en'; ?>
                        <button type="submit" name="lang" value="en"
                                class="px-2 py-1 rounded font-semibold transition <?= $lang_code === 'en' ? 'bg-blue-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' ?>">
                            EN
                        </button>
                        <button type="submit" name="lang" value="ms"
                                class="px-2 py-1 rounded font-semibold transition <?= $lang_code === 'ms' ? 'bg-blue-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' ?>">
                            MS
                        </button>
                    </form>
                </div>

                <!-- Dark Mode Toggle -->
                <button onclick="toggleDark()" title="<?= __t('dark_mode') ?>"
                        class="p-2 rounded-lg text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <!-- Sun icon -->
                    <svg id="iconSun" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                    </svg>
                    <!-- Moon icon -->
                    <svg id="iconMoon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                <!-- User Info + Logout (Desktop) -->
                <div class="hidden md:flex items-center space-x-2">
                    <div class="text-right hidden lg:block">
                        <p class="text-sm font-semibold text-gray-800 dark:text-white leading-tight"><?= h($userName) ?></p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 capitalize"><?= h($userRole) ?></p>
                    </div>
                    <?php
                    $pic = $_SESSION['profile_picture'] ?? null;
                    $avatarSrc = ($pic && file_exists(UPLOAD_DIR . $pic))
                        ? BASE_URL . 'uploads/' . h($pic)
                        : BASE_URL . 'assets/images/default-avatar.svg';
                    ?>
                    <img src="<?= $avatarSrc ?>" alt="Avatar"
                         class="w-8 h-8 rounded-full object-cover avatar-ring">
                    <a href="logout.php"
                       class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-sm rounded-lg font-medium transition">
                        <?= __t('logout') ?>
                    </a>
                </div>

                <!-- Mobile Hamburger -->
                <button id="navToggle"
                        class="md:hidden p-2 rounded-lg text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="navMobileMenu" class="hidden md:hidden border-t border-gray-200 dark:border-gray-700 py-3 space-y-1">
            <a href="index.php?page=dashboard" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-md"><?= __t('dashboard') ?></a>
            <?php if ($userRole === 'admin'): ?>
                <a href="index.php?page=admin&action=list_tasks" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-md"><?= __t('manage_tasks') ?></a>
                <a href="index.php?page=admin&action=list_users" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-md"><?= __t('manage_users') ?></a>
            <?php elseif ($userRole === 'team'): ?>
                <a href="index.php?page=team" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-md"><?= __t('my_tasks') ?></a>
            <?php else: ?>
                <a href="index.php?page=client" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-md"><?= __t('my_tasks') ?></a>
            <?php endif; ?>
            <?php if ($userRole === 'admin' || $userRole === 'team'): ?>
                <a href="index.php?page=files" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-md"><?= __t('file_manager') ?></a>
            <?php endif; ?>
            <a href="index.php?page=profile" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-md"><?= __t('my_profile') ?></a>
            <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-gray-700 rounded-md font-medium"><?= __t('logout') ?></a>
        </div>
    </div>
</nav>
