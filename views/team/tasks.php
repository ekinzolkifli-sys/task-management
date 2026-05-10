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

    <!-- Task cards -->
    <?php if (empty($tasks)): ?>
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm py-16 text-center text-gray-400 dark:text-gray-500">
        <p class="text-5xl mb-4">📭</p>
        <p><?= __t('no_tasks_assigned') ?></p>
    </div>
    <?php else: ?>
    <div class="space-y-4">
        <?php foreach ($tasks as $task): ?>
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 card-hover">
            <div class="flex-1 min-w-0">
                <div class="flex items-start gap-3">
                    <span class="badge <?= statusBadgeClass($task['status']) ?> mt-0.5 whitespace-nowrap">
                        <?= statusLabel($task['status']) ?>
                    </span>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white"><?= h($task['title']) ?></h3>
                        <?php if ($task['description']): ?>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 line-clamp-2"><?= h($task['description']) ?></p>
                        <?php endif; ?>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-2">
                            <?= h(date('d M Y', strtotime($task['created_at']))) ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 flex-shrink-0">
                <!-- Quick status update -->
                <form method="POST" action="index.php?page=team&action=update_status" class="inline">
                    <?= CSRF::field() ?>
                    <input type="hidden" name="id" value="<?= $task['id'] ?>">
                    <select name="status" onchange="this.form.submit()"
                            class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-1.5 text-xs bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="pending"     <?= $task['status']==='pending'     ? 'selected':'' ?>><?= __t('status_pending') ?></option>
                        <option value="in_progress" <?= $task['status']==='in_progress' ? 'selected':'' ?>><?= __t('status_in_progress') ?></option>
                        <option value="completed"   <?= $task['status']==='completed'   ? 'selected':'' ?>><?= __t('status_completed') ?></option>
                    </select>
                </form>

                <a href="index.php?page=team&action=detail&id=<?= $task['id'] ?>"
                   class="text-xs bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 px-3 py-1.5 rounded-lg transition whitespace-nowrap">
                    View →
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
