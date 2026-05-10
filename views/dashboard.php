<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

    <!-- Welcome Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            <?= __t('hello') ?>, <?= h($_SESSION['name'] ?? '') ?>! 👋
        </h1>
        <div class="flex items-center gap-2 mt-1">
            <p class="text-gray-500 dark:text-gray-400 text-sm"><?= __t('your_role') ?>:</p>
            <?php
            $roleColor = match($_SESSION['role'] ?? 'client') {
                'admin'  => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
                'team'   => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                default  => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
            };
            ?>
            <span class="badge <?= $roleColor ?> capitalize">
                <?= h($_SESSION['role'] ?? 'client') ?>
            </span>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

        <!-- Total -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-5 card-hover stat-blue">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white"><?= $counts['total'] ?></p>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1"><?= __t('total_tasks') ?></p>
        </div>

        <!-- Completed -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-5 card-hover stat-green">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-green-100 dark:bg-green-900/50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white"><?= $counts['completed'] ?></p>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1"><?= __t('completed_tasks') ?></p>
        </div>

        <!-- Pending -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-5 card-hover stat-yellow">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-900/50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white"><?= $counts['pending'] ?></p>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1"><?= __t('pending_tasks') ?></p>
        </div>

        <!-- In Progress -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-5 card-hover stat-orange">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-orange-100 dark:bg-orange-900/50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white"><?= $counts['in_progress'] ?></p>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1"><?= __t('in_progress_tasks') ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Recent Tasks Table -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                <h2 class="font-semibold text-gray-800 dark:text-white"><?= __t('recent_tasks') ?></h2>
                <?php if (isAdmin()): ?>
                <a href="index.php?page=admin&action=list_tasks"
                   class="text-sm text-blue-600 hover:text-blue-700 font-medium"><?= __t('view_all_tasks') ?></a>
                <?php elseif (isTeam()): ?>
                <a href="index.php?page=team" class="text-sm text-blue-600 hover:text-blue-700 font-medium"><?= __t('view_all_tasks') ?></a>
                <?php else: ?>
                <a href="index.php?page=client" class="text-sm text-blue-600 hover:text-blue-700 font-medium"><?= __t('view_all_tasks') ?></a>
                <?php endif; ?>
            </div>

            <?php if (empty($recentTasks)): ?>
            <div class="px-6 py-12 text-center text-gray-400 dark:text-gray-500">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                </svg>
                <p><?= __t('no_tasks_assigned') ?></p>
            </div>
            <?php else: ?>
            <div class="table-wrap">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('task_title') ?></th>
                            <?php if (isAdmin()): ?>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('assign_to') ?></th>
                            <?php endif; ?>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('task_status') ?></th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('created_at') ?></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        <?php foreach ($recentTasks as $task): ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white max-w-xs truncate">
                                <?= h($task['title']) ?>
                            </td>
                            <?php if (isAdmin()): ?>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400">
                                <?= $task['assigned_name'] ? h($task['assigned_name']) : '<span class="text-gray-300 dark:text-gray-600">' . __t('unassigned') . '</span>' ?>
                            </td>
                            <?php endif; ?>
                            <td class="px-6 py-4">
                                <span class="badge <?= statusBadgeClass($task['status']) ?>">
                                    <?= statusLabel($task['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-400 dark:text-gray-500 text-xs whitespace-nowrap">
                                <?= h(date('d M Y', strtotime($task['created_at']))) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6">
            <h2 class="font-semibold text-gray-800 dark:text-white mb-5"><?= __t('quick_actions') ?></h2>
            <div class="space-y-3">
                <a href="index.php?page=profile"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition group">
                    <div class="w-9 h-9 bg-blue-100 dark:bg-blue-900/50 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200 group-hover:text-blue-600"><?= __t('my_profile') ?></span>
                </a>

                <?php if (isAdmin()): ?>
                <a href="index.php?page=admin&action=create_task"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition group">
                    <div class="w-9 h-9 bg-green-100 dark:bg-green-900/50 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200 group-hover:text-green-600"><?= __t('add_new_task') ?></span>
                </a>
                <a href="index.php?page=admin&action=list_users"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition group">
                    <div class="w-9 h-9 bg-purple-100 dark:bg-purple-900/50 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200 group-hover:text-purple-600"><?= __t('manage_users') ?></span>
                </a>
                <?php elseif (isTeam()): ?>
                <a href="index.php?page=team"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition group">
                    <div class="w-9 h-9 bg-orange-100 dark:bg-orange-900/50 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200 group-hover:text-orange-600"><?= __t('my_tasks') ?></span>
                </a>
                <?php else: ?>
                <a href="index.php?page=client"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition group">
                    <div class="w-9 h-9 bg-teal-100 dark:bg-teal-900/50 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200 group-hover:text-teal-600"><?= __t('my_tasks') ?></span>
                </a>
                <?php endif; ?>

                <a href="logout.php"
                   class="flex items-center gap-3 p-3 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/20 transition group">
                    <div class="w-9 h-9 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200 group-hover:text-red-600"><?= __t('logout') ?></span>
                </a>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
