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

    <?php if ($task && isset($taskFiles)): ?>
    <!-- Attached files section (edit mode only) -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-8 mt-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                📎 <?= __t('attached_files') ?> <span class="text-gray-400 text-sm">(<?= count($taskFiles) ?>)</span>
            </h3>
            <a href="index.php?page=files"
               class="text-xs text-blue-600 hover:text-blue-700 font-medium">
                <?= __t('file_manager') ?> →
            </a>
        </div>

        <?php if (empty($taskFiles)): ?>
        <div class="py-8 text-center text-gray-400 dark:text-gray-500 text-sm">
            <?= __t('no_files') ?>
        </div>
        <?php else: ?>
        <div class="space-y-2">
            <?php foreach ($taskFiles as $f): ?>
            <?php
            $isImage = str_starts_with($f['mime_type'], 'image/');
            $isPdf   = $f['mime_type'] === 'application/pdf';
            $icon = $isImage ? '🖼️' : ($isPdf ? '📄' : (str_contains($f['mime_type'], 'word') ? '📝' : (str_contains($f['mime_type'], 'sheet') || str_contains($f['mime_type'], 'excel') ? '📊' : (str_contains($f['mime_type'], 'zip') ? '🗜️' : '📁'))));
            ?>
            <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-700/40">
                <div class="flex items-center gap-3 min-w-0 flex-1">
                    <span class="text-2xl flex-shrink-0"><?= $icon ?></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate"><?= h($f['original_name']) ?></p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">
                            <?= number_format($f['file_size'] / 1024, 1) ?> KB · <?= h($f['uploader_name'] ?? '-') ?>
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 flex-shrink-0">
                    <a href="index.php?page=files&action=download&id=<?= $f['id'] ?>"
                       class="text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition">
                        ⬇ <?= __t('download') ?>
                    </a>
                    <form id="del-af-<?= $f['id'] ?>" method="POST" action="index.php?page=files&action=delete" class="inline">
                        <?= CSRF::field() ?>
                        <input type="hidden" name="id" value="<?= $f['id'] ?>">
                        <input type="hidden" name="back" value="page=admin&action=edit_task&id=<?= $task['id'] ?>">
                    </form>
                    <button type="button"
                            data-confirm="<?= h(__t('confirm_delete')) ?>"
                            data-form="del-af-<?= $f['id'] ?>"
                            class="text-xs bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 hover:bg-red-100 px-3 py-1.5 rounded-lg transition">
                        🗑
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
