<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __t('file_manager') ?></h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1"><?= count($files) ?> <?= __t('files') ?></p>
        </div>
        <button onclick="document.getElementById('uploadCard').scrollIntoView({behavior:'smooth'}); document.getElementById('taskSelect').focus();"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl transition shadow">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <?= __t('upload_files') ?>
        </button>
    </div>

    <!-- Upload Card -->
    <div id="uploadCard" class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 mb-6">
        <h2 class="font-semibold text-gray-800 dark:text-white mb-4"><?= __t('upload_files') ?></h2>

        <form method="POST" action="index.php?page=files&action=upload" enctype="multipart/form-data" class="space-y-4">
            <?= CSRF::field() ?>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    <?= __t('select_task') ?> <span class="text-red-500">*</span>
                </label>
                <select id="taskSelect" name="task_id" required
                        class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">— <?= __t('select_task') ?> —</option>
                    <?php foreach ($tasksForUpload as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= h($t['title']) ?> <?php if (!empty($t['assigned_name'])): ?>(<?= h($t['assigned_name']) ?>)<?php endif; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Drag-drop zone -->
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

    <!-- File list -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <h2 class="font-semibold text-gray-800 dark:text-white"><?= __t('all_files') ?></h2>
            <input type="text" id="filterInput" placeholder="<?= __t('search') ?>..."
                   class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-1.5 text-xs bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
        </div>

        <?php if (empty($files)): ?>
        <div class="py-16 text-center text-gray-400 dark:text-gray-500">
            <p class="text-5xl mb-3">📁</p>
            <p><?= __t('no_files') ?></p>
        </div>
        <?php else: ?>
        <div class="table-wrap">
            <table id="fileTable" class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('file_name') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('task_title') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('uploaded_by') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('file_size') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('uploaded_at') ?></th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('actions') ?></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <?php foreach ($files as $f): ?>
                    <?php
                    $isImage = str_starts_with($f['mime_type'], 'image/');
                    $isPdf   = $f['mime_type'] === 'application/pdf';
                    $previewable = $isImage || $isPdf;
                    $icon = $isImage ? '🖼️' : ($isPdf ? '📄' : (str_contains($f['mime_type'], 'word') ? '📝' : (str_contains($f['mime_type'], 'sheet') || str_contains($f['mime_type'], 'excel') ? '📊' : (str_contains($f['mime_type'], 'zip') ? '🗜️' : '📁'))));
                    ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition file-row">
                        <td class="px-6 py-4 file-name">
                            <div class="flex items-center gap-2">
                                <span class="text-xl"><?= $icon ?></span>
                                <span class="font-medium text-gray-900 dark:text-white truncate max-w-xs"><?= h($f['original_name']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300 max-w-xs truncate"><?= h($f['task_title'] ?? '-') ?></td>
                        <td class="px-6 py-4 text-gray-500 dark:text-gray-400"><?= h($f['uploader_name'] ?? '-') ?></td>
                        <td class="px-6 py-4 text-gray-500 dark:text-gray-400 text-xs whitespace-nowrap">
                            <?= number_format($f['file_size'] / 1024, 1) ?> KB
                        </td>
                        <td class="px-6 py-4 text-gray-400 dark:text-gray-500 text-xs whitespace-nowrap">
                            <?= h(date('d M Y H:i', strtotime($f['created_at']))) ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <?php if ($previewable): ?>
                                <button type="button"
                                        data-preview-id="<?= $f['id'] ?>"
                                        data-preview-mime="<?= h($f['mime_type']) ?>"
                                        data-preview-name="<?= h($f['original_name']) ?>"
                                        class="text-xs bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 hover:bg-purple-100 px-2.5 py-1.5 rounded-lg transition">
                                    👁
                                </button>
                                <?php endif; ?>
                                <a href="index.php?page=files&action=download&id=<?= $f['id'] ?>"
                                   class="text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 px-2.5 py-1.5 rounded-lg transition">
                                    ⬇
                                </a>
                                <form id="del-file-<?= $f['id'] ?>" method="POST" action="index.php?page=files&action=delete" class="inline">
                                    <?= CSRF::field() ?>
                                    <input type="hidden" name="id" value="<?= $f['id'] ?>">
                                    <input type="hidden" name="back" value="page=files">
                                </form>
                                <button type="button"
                                        data-confirm="<?= h(__t('confirm_delete')) ?>"
                                        data-form="del-file-<?= $f['id'] ?>"
                                        class="text-xs bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 hover:bg-red-100 px-2.5 py-1.5 rounded-lg transition">
                                    🗑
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

<!-- Preview Modal -->
<div id="previewModal" class="hidden fixed inset-0 z-[60] bg-black/80 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3 border-b border-gray-200 dark:border-gray-700">
            <h3 id="previewTitle" class="font-semibold text-gray-800 dark:text-white truncate flex-1"></h3>
            <button onclick="closePreviewModal()"
                    class="text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 text-2xl leading-none ml-3">&times;</button>
        </div>
        <div id="previewBody" class="flex-1 overflow-auto bg-gray-100 dark:bg-gray-900 flex items-center justify-center min-h-[300px]">
            <!-- Filled by JS -->
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
