<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">

    <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6"><?= __t('my_tasks') ?></h1>

    <!-- Mini stats -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
        <?php
        $miniStats = [
            ['label' => __t('total_tasks'),       'val' => $counts['total'],       'cls' => 'text-blue-600',   'icon' => '📋'],
            ['label' => __t('completed_tasks'),   'val' => $counts['completed'],   'cls' => 'text-green-600',  'icon' => '✅'],
            ['label' => __t('pending_tasks'),     'val' => $counts['pending'],     'cls' => 'text-yellow-600', 'icon' => '⏳'],
            ['label' => __t('in_progress_tasks'), 'val' => $counts['in_progress'], 'cls' => 'text-orange-600', 'icon' => '⚡'],
        ];
        foreach ($miniStats as $s):
        ?>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 text-center">
            <div class="text-2xl mb-1"><?= $s['icon'] ?></div>
            <p class="text-2xl font-bold <?= $s['cls'] ?>"><?= $s['val'] ?></p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5"><?= $s['label'] ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Tasks read-only -->
    <?php if (empty($tasks)): ?>
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm py-16 text-center text-gray-400 dark:text-gray-500">
        <p class="text-5xl mb-4">📭</p>
        <p><?= __t('no_tasks_assigned') ?></p>
    </div>
    <?php else: ?>
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm overflow-hidden">
        <div class="table-wrap">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('task_title') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('task_description') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('task_status') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('created_at') ?></th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('files') ?></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <?php foreach ($tasks as $i => $task): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                        <td class="px-6 py-4 text-gray-400 dark:text-gray-500 text-xs"><?= $i + 1 ?></td>
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                            <?= h($task['title']) ?>
                        </td>
                        <td class="px-6 py-4 text-gray-500 dark:text-gray-400 max-w-xs">
                            <?php if ($task['description']): ?>
                            <span class="line-clamp-2 text-xs"><?= h(mb_substr($task['description'], 0, 100)) ?></span>
                            <?php else: ?>
                            <span class="text-gray-300 dark:text-gray-600 text-xs italic">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="badge <?= statusBadgeClass($task['status']) ?>">
                                <?= statusLabel($task['status']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-400 dark:text-gray-500 text-xs whitespace-nowrap">
                            <?= h(date('d M Y', strtotime($task['created_at']))) ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="index.php?page=client&action=task_files&id=<?= $task['id'] ?>"
                               class="inline-flex items-center gap-1 text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50 px-3 py-1.5 rounded-lg transition">
                                📁 <?= __t('view_files') ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
