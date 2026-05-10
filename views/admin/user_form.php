<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="max-w-xl mx-auto px-4 sm:px-6 py-8">

    <div class="flex items-center gap-3 mb-6">
        <a href="index.php?page=admin&action=list_users"
           class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            <?= $editUser ? __t('edit_user') : __t('add_user') ?>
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
              action="index.php?page=admin&action=<?= $editUser ? 'edit_user&id=' . $editUser['id'] : 'create_user' ?>"
              class="space-y-5" novalidate>
            <?= CSRF::field() ?>

            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    <?= __t('name') ?> <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" required
                       value="<?= h($editUser['name'] ?? $_POST['name'] ?? '') ?>"
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    <?= __t('email') ?> <span class="text-red-500">*</span>
                </label>
                <input type="email" name="email" required
                       value="<?= h($editUser['email'] ?? $_POST['email'] ?? '') ?>"
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>

            <!-- WhatsApp -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    <?= __t('whatsapp') ?>
                </label>
                <input type="tel" name="whatsapp"
                       value="<?= h($editUser['whatsapp'] ?? $_POST['whatsapp'] ?? '+60') ?>"
                       placeholder="+60123456789"
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>

            <!-- Role -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    <?= __t('role') ?> <span class="text-red-500">*</span>
                </label>
                <select name="role"
                        class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <?php
                    $currentRole = $editUser['role'] ?? $_POST['role'] ?? 'client';
                    $roles = ['admin' => __t('role_admin'), 'team' => __t('role_team'), 'client' => __t('role_client')];
                    foreach ($roles as $val => $label):
                    ?>
                    <option value="<?= $val ?>" <?= $currentRole === $val ? 'selected' : '' ?>>
                        <?= h($label) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                    <?= __t('password') ?>
                    <?php if ($editUser): ?>
                    <span class="text-gray-400 text-xs font-normal">(Leave blank to keep current)</span>
                    <?php else: ?>
                    <span class="text-red-500">*</span>
                    <?php endif; ?>
                </label>
                <div class="relative">
                    <input type="password" id="userPw" name="password"
                           <?= $editUser ? '' : 'required' ?>
                           placeholder="<?= $editUser ? 'Leave blank to keep current' : 'Min 8 characters' ?>"
                           class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white pr-12">
                    <button type="button" data-pw-toggle="userPw"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-lg">👁</button>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl transition shadow">
                    <?= $editUser ? __t('save_changes') : __t('add_user') ?>
                </button>
                <a href="index.php?page=admin&action=list_users"
                   class="bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium px-6 py-2.5 rounded-xl transition">
                    <?= __t('cancel') ?>
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
