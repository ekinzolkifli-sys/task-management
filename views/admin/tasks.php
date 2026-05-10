<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __t('manage_tasks') ?></h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1"><?= count($tasks) ?> <?= __t('total_tasks') ?></p>
        </div>
        <a href="index.php?page=admin&action=create_task"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl transition shadow">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <?= __t('add_task') ?>
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm overflow-hidden">
        <?php if (empty($tasks)): ?>
        <div class="py-16 text-center text-gray-400 dark:text-gray-500">
            <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
            </svg>
            <p><?= __t('no_records') ?></p>
        </div>
        <?php else: ?>
        <div class="table-wrap">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('task_title') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('assign_to') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('task_status') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('created_at') ?></th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('actions') ?></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <?php foreach ($tasks as $i => $task): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                        <td class="px-6 py-4 text-gray-400 dark:text-gray-500 text-xs"><?= $i + 1 ?></td>
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white max-w-xs">
                            <div class="truncate"><?= h($task['title']) ?></div>
                            <?php if ($task['description']): ?>
                            <div class="text-xs text-gray-400 mt-0.5 truncate max-w-xs"><?= h(mb_substr($task['description'], 0, 80)) ?>...</div>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            <?= $task['assigned_name']
                                ? h($task['assigned_name'])
                                : '<span class="text-gray-300 dark:text-gray-600 text-xs italic">' . __t('unassigned') . '</span>' ?>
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
                            <div class="flex items-center justify-center gap-2">
                                <a href="index.php?page=admin&action=edit_task&id=<?= $task['id'] ?>"
                                   class="inline-flex items-center gap-1 text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50 px-3 py-1.5 rounded-lg transition">
                                    ✏️ <?= __t('edit') ?>
                                </a>

                                <!-- Delete form -->
                                <form id="del-task-<?= $task['id'] ?>" method="POST" action="index.php?page=admin&action=delete_task" class="inline">
                                    <?= CSRF::field() ?>
                                    <input type="hidden" name="id" value="<?= $task['id'] ?>">
                                </form>
                                <button type="button"
                                        data-confirm="<?= h(__t('confirm_delete')) ?>"
                                        data-form="del-task-<?= $task['id'] ?>"
                                        class="inline-flex items-center gap-1 text-xs bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/40 px-3 py-1.5 rounded-lg transition">
                                    🗑️ <?= __t('delete') ?>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
