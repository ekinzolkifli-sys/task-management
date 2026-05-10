<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="min-h-screen flex items-center justify-center py-12 px-4 bg-gray-50 dark:bg-gray-900">
    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= h(SITE_NAME) ?></h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm"><?= __t('register') ?></p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8">

            <?php if (!empty($errors)): ?>
            <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-xl p-4 mb-6">
                <?php foreach ($errors as $err): ?>
                    <p class="text-red-700 dark:text-red-400 text-sm flex items-center gap-2">
                        <span>⚠️</span> <?= h($err) ?>
                    </p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="index.php?page=register" class="space-y-5" novalidate>
                <?= CSRF::field() ?>

                <!-- Full Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __t('full_name') ?>
                    </label>
                    <input type="text" id="name" name="name" required autocomplete="name"
                           value="<?= h($_POST['name'] ?? '') ?>"
                           placeholder="Ahmad bin Ali"
                           class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __t('email') ?>
                    </label>
                    <input type="email" id="email" name="email" required autocomplete="email"
                           value="<?= h($_POST['email'] ?? '') ?>"
                           placeholder="you@example.com"
                           class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400">
                </div>

                <!-- WhatsApp -->
                <div>
                    <label for="whatsapp" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __t('whatsapp') ?>
                    </label>
                    <input type="tel" id="whatsapp" name="whatsapp" required
                           value="<?= h($_POST['whatsapp'] ?? '+60') ?>"
                           placeholder="+60123456789"
                           class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400">
                    <p class="text-xs text-gray-400 mt-1">Format: +60XXXXXXXXX</p>
                </div>

                <!-- Password -->
                <div>
                    <label for="regPw" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __t('password') ?>
                    </label>
                    <div class="relative">
                        <input type="password" id="regPw" name="password" required autocomplete="new-password"
                               placeholder="••••••••"
                               class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 pr-12">
                        <button type="button" data-pw-toggle="regPw"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-lg">
                            👁
                        </button>
                    </div>
                    <p class="text-xs text-gray-400 mt-1"><?= __t('password_min') ?></p>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="confirmPw" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __t('confirm_password') ?>
                    </label>
                    <div class="relative">
                        <input type="password" id="confirmPw" name="confirm_password" required autocomplete="new-password"
                               placeholder="••••••••"
                               class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 pr-12">
                        <button type="button" data-pw-toggle="confirmPw"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-lg">
                            👁
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-xl transition shadow">
                    <?= __t('register') ?>
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
                <?= __t('already_have_account') ?>
                <a href="index.php?page=login" class="text-blue-600 hover:text-blue-700 font-medium">
                    <?= __t('login_here') ?>
                </a>
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
