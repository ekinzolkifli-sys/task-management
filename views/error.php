<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="flex items-center justify-center min-h-96 px-4 py-16">
    <div class="text-center">
        <div class="text-8xl font-black text-blue-200 dark:text-gray-700 mb-4">404</div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">Page Not Found</h2>
        <p class="text-gray-500 dark:text-gray-400 mb-8">The page you're looking for doesn't exist or you don't have permission to view it.</p>
        <a href="index.php?page=dashboard"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl transition">
            ← Back to Dashboard
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
