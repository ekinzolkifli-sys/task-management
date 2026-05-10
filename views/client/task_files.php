<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">

    <div class="flex items-center gap-3 mb-6">
        <a href="index.php?page=client"
           class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __t('task_files') ?></h1>
    </div>

    <!-- Task Banner -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 mb-6">
        <div class="flex items-start justify-between gap-4">
            <div class="flex-1 min-w-0">
                <span class="badge <?= statusBadgeClass($task['status']) ?> mb-2">
                    <?= statusLabel($task['status']) ?>
                </span>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white"><?= h($task['title']) ?></h2>
                <?php if ($task['description']): ?>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2"><?= h($task['description']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Upload Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 mb-6">
        <h3 class="font-semibold text-gray-800 dark:text-white mb-4"><?= __t('upload_files') ?></h3>

        <form method="POST" action="index.php?page=client&action=task_files&id=<?= $task['id'] ?>"
              enctype="multipart/form-data" class="space-y-4">
            <?= CSRF::field() ?>
            <input type="hidden" name="action_type" value="upload">

            <div id="dropZone"
                 class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-8 text-center hover:border-blue-500 dark:hover:border-blue-400 transition cursor-pointer">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
                <p class="text-gray-600 dark:text-gray-400 text-sm mb-1"><?= __t('drag_drop_files') ?></p>
                <p class="text-xs text-gray-400 mb-4"><?= __t('allowed_types') ?></p>
                <input type="file" id="fileInput" name="files[]" multiple
                       accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.zip"
                       class="hidden">
                <button type="button" onclick="document.getElementById('fileInput').click()"
                        class="bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-sm font-medium px-4 py-2 rounded-lg transition">
                    📁 <?= __t('choose_files') ?>
                </button>
                <div id="fileList" class="mt-4 space-y-1 text-sm text-left"></div>
            </div>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl transition shadow">
                <?= __t('upload') ?>
            </button>
        </form>
    </div>

    <!-- Files List -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 dark:text-white mb-4"><?= __t('attached_files') ?> (<?= count($files) ?>)</h3>

        <?php if (empty($files)): ?>
        <div class="py-12 text-center text-gray-400 dark:text-gray-500">
            <p class="text-4xl mb-3">📁</p>
            <p class="text-sm"><?= __t('no_files') ?></p>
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
                <a href="index.php?page=files&action=download&id=<?= $f['id'] ?>"
                   class="text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition whitespace-nowrap">
                    ⬇ <?= __t('download') ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <p class="text-xs text-gray-400 mt-4">ℹ️ Anda hanya boleh upload dan download. Hubungi admin untuk delete.</p>
    </div>
</div>

<script src="<?= BASE_URL ?>assets/js/files.js"></script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
