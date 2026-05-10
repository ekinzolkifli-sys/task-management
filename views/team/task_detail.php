<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">

    <div class="flex items-center gap-3 mb-6">
        <a href="index.php?page=team"
           class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __t('task_detail') ?></h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-8 space-y-6">

        <!-- Status badge -->
        <div>
            <span class="badge <?= statusBadgeClass($task['status']) ?> text-sm px-3 py-1">
                <?= statusLabel($task['status']) ?>
            </span>
        </div>

        <!-- Title -->
        <div>
            <h2 class="text-xl font-bold text-gray-900 dark:text-white"><?= h($task['title']) ?></h2>
        </div>

        <!-- Description -->
        <?php if ($task['description']): ?>
        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-4">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2"><?= __t('task_description') ?></p>
            <p class="text-gray-800 dark:text-gray-200 whitespace-pre-wrap text-sm"><?= h($task['description']) ?></p>
        </div>
        <?php endif; ?>

        <!-- Meta -->
        <div class="text-sm text-gray-500 dark:text-gray-400">
            <?= __t('created_at') ?>: <?= h(date('d M Y, H:i', strtotime($task['created_at']))) ?>
        </div>

        <!-- Update status form -->
        <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4"><?= __t('update_status') ?></h3>
            <form method="POST" action="index.php?page=team&action=update_status" class="flex gap-3 flex-wrap">
                <?= CSRF::field() ?>
                <input type="hidden" name="id" value="<?= $task['id'] ?>">
                <select name="status"
                        class="border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="pending"     <?= $task['status']==='pending'     ? 'selected':'' ?>><?= __t('status_pending') ?></option>
                    <option value="in_progress" <?= $task['status']==='in_progress' ? 'selected':'' ?>><?= __t('status_in_progress') ?></option>
                    <option value="completed"   <?= $task['status']==='completed'   ? 'selected':'' ?>><?= __t('status_completed') ?></option>
                </select>
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-xl transition text-sm">
                    <?= __t('update_status') ?>
                </button>
            </form>
        </div>
    </div>

    <!-- Files Section -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-8 mt-6">
        <h3 class="text-base font-semibold text-gray-800 dark:text-white mb-5 flex items-center gap-2">
            📎 <?= __t('attached_files') ?> <span class="text-gray-400 text-sm">(<?= count($files) ?>)</span>
        </h3>

        <!-- Upload form -->
        <form method="POST" action="index.php?page=team&action=detail&id=<?= $task['id'] ?>"
              enctype="multipart/form-data" class="mb-6">
            <?= CSRF::field() ?>
            <input type="hidden" name="action_type" value="upload">

            <div id="dropZone"
                 class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-6 text-center hover:border-blue-500 transition cursor-pointer">
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-1"><?= __t('drag_drop_files') ?></p>
                <p class="text-xs text-gray-400 mb-3"><?= __t('allowed_types') ?></p>
                <input type="file" id="fileInput" name="files[]" multiple
                       accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.zip" class="hidden">
                <button type="button" onclick="document.getElementById('fileInput').click()"
                        class="bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-sm font-medium px-4 py-2 rounded-lg transition">
                    📁 <?= __t('choose_files') ?>
                </button>
                <div id="fileList" class="mt-3 space-y-1 text-sm text-left"></div>
            </div>

            <button type="submit"
                    class="mt-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-xl transition shadow text-sm">
                <?= __t('upload') ?>
            </button>
        </form>

        <!-- File list -->
        <?php if (empty($files)): ?>
        <div class="py-8 text-center text-gray-400 dark:text-gray-500 text-sm">
            <?= __t('no_files') ?>
        </div>
        <?php else: ?>
        <div class="space-y-2">
            <?php foreach ($files as $f): ?>
            <?php
            $isImage = str_starts_with($f['mime_type'], 'image/');
            $isPdf   = $f['mime_type'] === 'application/pdf';
            $icon = $isImage ? '🖼️' : ($isPdf ? '📄' : (str_contains($f['mime_type'], 'word') ? '📝' : (str_contains($f['mime_type'], 'sheet') || str_contains($f['mime_type'], 'excel') ? '📊' : (str_contains($f['mime_type'], 'zip') ? '🗜️' : '📁'))));
            ?>
            <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-700/40 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                <div class="flex items-center gap-3 min-w-0 flex-1">
                    <span class="text-2xl flex-shrink-0"><?= $icon ?></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate"><?= h($f['original_name']) ?></p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">
                            <?= number_format($f['file_size'] / 1024, 1) ?> KB ·
                            <?= h($f['uploader_name'] ?? '-') ?> ·
                            <?= h(date('d M Y H:i', strtotime($f['created_at']))) ?>
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 flex-shrink-0">
                    <a href="index.php?page=files&action=download&id=<?= $f['id'] ?>"
                       class="text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition">
                        ⬇
                    </a>
                    <form id="del-tf-<?= $f['id'] ?>" method="POST" action="index.php?page=team&action=detail&id=<?= $task['id'] ?>" class="inline">
                        <?= CSRF::field() ?>
                        <input type="hidden" name="action_type" value="delete_file">
                        <input type="hidden" name="file_id" value="<?= $f['id'] ?>">
                    </form>
                    <button type="button"
                            data-confirm="<?= h(__t('confirm_delete')) ?>"
                            data-form="del-tf-<?= $f['id'] ?>"
                            class="text-xs bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 hover:bg-red-100 px-3 py-1.5 rounded-lg transition">
                        🗑
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="<?= BASE_URL ?>assets/js/files.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
