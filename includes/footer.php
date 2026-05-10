</main>

<footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-auto">
    <div class="max-w-7xl mx-auto px-4 py-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-3">
            <div class="flex items-center space-x-2">
                <div class="w-6 h-6 bg-blue-600 rounded flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <span class="text-sm font-semibold text-gray-700 dark:text-gray-300"><?= h(SITE_NAME) ?></span>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-3 text-sm text-gray-500 dark:text-gray-400">
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                        <path d="M11.937 0C5.354 0 0 5.354 0 11.937c0 2.105.553 4.076 1.521 5.785L.057 23.943l6.385-1.674A11.896 11.896 0 0011.937 23.874C18.52 23.874 23.874 18.52 23.874 11.937 23.874 5.354 18.52 0 11.937 0z" fill-rule="evenodd" clip-rule="evenodd"/>
                    </svg>
                    <a href="https://wa.me/601154272790" target="_blank" rel="noopener"
                       class="hover:text-green-600 transition"><?= h(CONTACT_WA) ?></a>
                </span>
                <span class="hidden sm:block text-gray-300 dark:text-gray-600">|</span>
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <a href="mailto:<?= h(CONTACT_EMAIL) ?>"
                       class="hover:text-blue-600 transition"><?= h(CONTACT_EMAIL) ?></a>
                </span>
            </div>

            <p class="text-xs text-gray-400 dark:text-gray-500">
                &copy; <?= date('Y') ?> <?= h(SITE_NAME) ?>. <?= __t('all_rights_reserved') ?>
            </p>
        </div>
    </div>
</footer>

<script src="<?= BASE_URL ?>assets/js/darkmode.js"></script>
<script src="<?= BASE_URL ?>assets/js/app.js"></script>
<?php if (isset($extraJs)): ?>
    <script src="<?= BASE_URL ?>assets/js/<?= h($extraJs) ?>"></script>
<?php endif; ?>
</body>
</html>
