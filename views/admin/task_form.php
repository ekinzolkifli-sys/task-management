<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">

    <div class="flex items-center gap-3 mb-6">
        <a href="index.php?page=admin&action=list_tasks"
           class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            <?= $task ? __t('edit_task') : __t('add_task') ?>
        </h1>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-xl p-4 mb-6">
        <?php foreach ($errors as $err): ?>
            <p class="text-red-700 dark:text-red-400 text-sm">⚠️ <?= h($err) ?></p>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-8">
        <form method="POST"
              action="index.php?page=admin&action=<?= $task ? 'edit_task&id=' . $task['id'] : 'create_task' ?>"
              class="space-y-5" novalidate>
            <?= CSRF::field() ?>

            <!-- Title -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    <?= __t('task_title') ?> <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" required
                       value="<?= h($task['title'] ?? $_POST['title'] ?? '') ?>"
                       placeholder="Enter task title..."
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    <?= __t('task_description') ?>
                </label>
                <textarea name="description" rows="4"
                          placeholder="Optional description..."
                          class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white resize-y"><?= h($task['description'] ?? $_POST['description'] ?? '') ?></textarea>
            </div>

            <!-- Assign To (team members only) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    <?= __t('assign_to') ?>
                </label>
                <select name="assigned_to"
                        class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">-- <?= __t('unassigned') ?> --</option>
                    <?php foreach ($teamUsers as $u): ?>
                    <option value="<?= $u['id'] ?>"
                        <?= (int)($task['assigned_to'] ?? $_POST['assigned_to'] ?? 0) === (int)$u['id'] ? 'selected' : '' ?>>
                        <?= h($u['name']) ?> (<?= h($u['email']) ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
                <?php if (empty($teamUsers)): ?>
                <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-1">
                    ⚠️ No team members found. <a href="index.php?page=admin&action=create_user" class="underline">Add a team member</a> first.
                </p>
                <?php endif; ?>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    <?= __t('task_status') ?>
                </label>
                <select name="status"
                        class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <?php
                    $currentStatus = $task['status'] ?? $_POST['status'] ?? 'pending';
                    $statuses = ['pending' => __t('status_pending'), 'in_progress' => __t('status_in_progress'), 'completed' => __t('status_completed')];
                    foreach ($statuses as $val => $label):
                    ?>
                    <option value="<?= $val ?>" <?= $currentStatus === $val ? 'selected' : '' ?>>
                        <?= h($label) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Submit -->
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl transition shadow">
                    <?= $task ? __t('save_changes') : __t('add_task') ?>
                </button>
                <a href="index.php?page=admin&action=list_tasks"
                   class="bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium px-6 py-2.5 rounded-xl transition">
                    <?= __t('cancel') ?>
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
