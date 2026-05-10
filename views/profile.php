<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">

    <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-8"><?= __t('my_profile') ?></h1>

    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-xl p-4 mb-6">
        <?php foreach ($errors as $err): ?>
            <p class="text-red-700 dark:text-red-400 text-sm">⚠️ <?= h($err) ?></p>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Avatar -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 text-center">

            <?php
            $pic = $user['profile_picture'] ?? null;
            $avatarSrc = ($pic && file_exists(UPLOAD_DIR . $pic))
                ? BASE_URL . 'uploads/' . h($pic)
                : BASE_URL . 'assets/images/default-avatar.svg';
            ?>
            <img id="avatarPreview" src="<?= $avatarSrc ?>" alt="Avatar"
                 class="w-28 h-28 rounded-full mx-auto object-cover avatar-ring mb-4">

            <h3 class="font-semibold text-gray-800 dark:text-white text-lg"><?= h($user['name']) ?></h3>
            <p class="text-sm text-gray-500 dark:text-gray-400"><?= h($user['email']) ?></p>
            <span class="inline-block mt-2 badge <?= match($user['role']) {
                'admin' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
                'team'  => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                default => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
            } ?> capitalize"><?= h($user['role']) ?></span>

            <!-- Upload picture form -->
            <form id="uploadForm" method="POST" action="index.php?page=profile" enctype="multipart/form-data" class="mt-5">
                <?= CSRF::field() ?>
                <input type="hidden" name="action" value="upload_picture">
                <input type="file" id="pictureInput" name="picture"
                       accept="image/jpeg,image/png,image/gif,image/webp" class="hidden">
                <label for="pictureInput"
                       class="inline-block cursor-pointer bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-sm font-medium px-4 py-2 rounded-xl transition">
                    📷 <?= __t('upload_picture') ?>
                </label>
                <p class="text-xs text-gray-400 mt-2">JPG, PNG, GIF, WEBP · max 2MB</p>
            </form>
        </div>

        <!-- Right: Forms -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Profile Info -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6">
                <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-5 pb-3 border-b border-gray-100 dark:border-gray-700">
                    Personal Information
                </h2>
                <form method="POST" action="index.php?page=profile" class="space-y-4" novalidate>
                    <?= CSRF::field() ?>
                    <input type="hidden" name="action" value="update_profile">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"><?= __t('name') ?></label>
                        <input type="text" name="name" required
                               value="<?= h($user['name']) ?>"
                               class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"><?= __t('email') ?></label>
                        <input type="email" value="<?= h($user['email']) ?>" disabled
                               class="w-full border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 text-sm bg-gray-50 dark:bg-gray-700/50 text-gray-400 cursor-not-allowed">
                        <p class="text-xs text-gray-400 mt-1">Email cannot be changed.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"><?= __t('whatsapp') ?></label>
                        <input type="tel" name="whatsapp"
                               value="<?= h($user['whatsapp']) ?>"
                               placeholder="+60123456789"
                               class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                        <p class="text-xs text-gray-400 mt-1">Format: +60XXXXXXXXX</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"><?= __t('language') ?></label>
                        <select name="language"
                                class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="en" <?= ($user['language'] ?? 'en') === 'en' ? 'selected' : '' ?>>English</option>
                            <option value="ms" <?= ($user['language'] ?? 'en') === 'ms' ? 'selected' : '' ?>>Bahasa Malaysia</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl transition">
                        <?= __t('save_changes') ?>
                    </button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6">
                <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-5 pb-3 border-b border-gray-100 dark:border-gray-700">
                    <?= __t('change_password') ?>
                </h2>
                <form method="POST" action="index.php?page=profile" class="space-y-4" novalidate>
                    <?= CSRF::field() ?>
                    <input type="hidden" name="action" value="change_password">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"><?= __t('current_password') ?></label>
                        <div class="relative">
                            <input type="password" id="current_pw" name="current_password" required
                                   placeholder="••••••••"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white pr-12">
                            <button type="button" data-pw-toggle="current_pw"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-lg">👁</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"><?= __t('new_password') ?></label>
                        <div class="relative">
                            <input type="password" id="new_password" name="new_password" required
                                   placeholder="••••••••"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white pr-12">
                            <button type="button" data-pw-toggle="new_password"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-lg">👁</button>
                        </div>
                        <!-- Password strength bar -->
                        <div class="mt-2 h-1 bg-gray-200 dark:bg-gray-700 rounded">
                            <div id="passwordStrength" class="h-1 rounded w-0 transition-all duration-300 bg-gray-300"></div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5"><?= __t('confirm_new_password') ?></label>
                        <div class="relative">
                            <input type="password" id="confirm_new_pw" name="confirm_new_password" required
                                   placeholder="••••••••"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white pr-12">
                            <button type="button" data-pw-toggle="confirm_new_pw"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-lg">👁</button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full sm:w-auto bg-gray-800 hover:bg-gray-900 dark:bg-gray-600 dark:hover:bg-gray-500 text-white font-semibold px-6 py-2.5 rounded-xl transition">
                        <?= __t('change_password') ?>
                    </button>
                </form>
            </div>

        </div><!-- /right -->
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
