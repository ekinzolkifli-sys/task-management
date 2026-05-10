<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="min-h-screen flex items-center justify-center py-12 px-4 bg-gray-50 dark:bg-gray-900">
    <div class="w-full max-w-md">

        <!-- Logo card -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= h(SITE_NAME) ?></h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm"><?= __t('login') ?></p>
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

            <form method="POST" action="index.php?page=login" class="space-y-5" novalidate>
                <?= CSRF::field() ?>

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

                <!-- Password -->
                <div>
                    <label for="loginPw" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                        <?= __t('password') ?>
                    </label>
                    <div class="relative">
                        <input type="password" id="loginPw" name="password" required autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full border border-gray-300 dark:border-gray-600 rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 pr-12">
                        <button type="button" data-pw-toggle="loginPw"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-lg">
                            👁
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember"
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded">
                    <label for="remember" class="ml-2 text-sm text-gray-600 dark:text-gray-400">
                        <?= __t('remember_me') ?>
                    </label>
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-xl transition shadow">
                    <?= __t('login') ?>
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
                <?= __t('dont_have_account') ?>
                <a href="index.php?page=register" class="text-blue-600 hover:text-blue-700 font-medium">
                    <?= __t('register_here') ?>
                </a>
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
