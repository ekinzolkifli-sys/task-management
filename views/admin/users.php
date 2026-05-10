<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __t('manage_users') ?></h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1"><?= count($users) ?> <?= __t('total_users') ?></p>
        </div>
        <a href="index.php?page=admin&action=create_user"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl transition shadow">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <?= __t('add_user') ?>
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm overflow-hidden">
        <?php if (empty($users)): ?>
        <div class="py-16 text-center text-gray-400 dark:text-gray-500">
            <p><?= __t('no_records') ?></p>
        </div>
        <?php else: ?>
        <div class="table-wrap">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('name') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('email') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('whatsapp') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('role') ?></th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('created_at') ?></th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __t('actions') ?></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <?php foreach ($users as $i => $u): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition <?= $u['id'] === $_SESSION['user_id'] ? 'bg-blue-50/30 dark:bg-blue-900/10' : '' ?>">
                        <td class="px-6 py-4 text-gray-400 dark:text-gray-500 text-xs"><?= $i + 1 ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <?php
                                $pic = $u['profile_picture'];
                                $avatarSrc = ($pic && file_exists(UPLOAD_DIR . $pic))
                                    ? BASE_URL . 'uploads/' . h($pic)
                                    : BASE_URL . 'assets/images/default-avatar.svg';
                                ?>
                                <img src="<?= $avatarSrc ?>" alt="Avatar"
                                     class="w-8 h-8 rounded-full object-cover border border-gray-200 dark:border-gray-600">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white"><?= h($u['name']) ?></p>
                                    <?php if ($u['id'] === $_SESSION['user_id']): ?>
                                    <span class="text-xs text-blue-500">(You)</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300"><?= h($u['email']) ?></td>
                        <td class="px-6 py-4 text-gray-500 dark:text-gray-400"><?= h($u['whatsapp']) ?></td>
                        <td class="px-6 py-4">
                            <?php
                            $roleCls = match($u['role']) {
                                'admin'  => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
                                'team'   => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                default  => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                            };
                            ?>
                            <span class="badge <?= $roleCls ?> capitalize"><?= h($u['role']) ?></span>
                        </td>
                        <td class="px-6 py-4 text-gray-400 dark:text-gray-500 text-xs whitespace-nowrap">
                            <?= h(date('d M Y', strtotime($u['created_at']))) ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="index.php?page=admin&action=edit_user&id=<?= $u['id'] ?>"
                                   class="inline-flex items-center gap-1 text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition">
                                    ✏️ <?= __t('edit') ?>
                                </a>

                                <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                <form id="del-user-<?= $u['id'] ?>" method="POST" action="index.php?page=admin&action=delete_user" class="inline">
                                    <?= CSRF::field() ?>
                                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                </form>
                                <button type="button"
                                        data-confirm="<?= h(__t('confirm_delete')) ?>"
                                        data-form="del-user-<?= $u['id'] ?>"
                                        class="inline-flex items-center gap-1 text-xs bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 hover:bg-red-100 px-3 py-1.5 rounded-lg transition">
                                    🗑️ <?= __t('delete') ?>
                                </button>
                                <?php endif; ?>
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
