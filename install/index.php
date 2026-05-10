<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management — Installer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; }
        .step-active { background: #2563eb; color: #fff; }
        .step-done   { background: #16a34a; color: #fff; }
        .step-wait   { background: #e5e7eb; color: #6b7280; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center py-12 px-4">

<?php
// Guard: already installed
$lockFile = __DIR__ . '/../config/installed.lock';
if (file_exists($lockFile)) {
    echo '<div class="bg-white rounded-2xl shadow p-8 max-w-md w-full text-center">
        <div class="text-5xl mb-4">🔒</div>
        <h2 class="text-xl font-bold text-gray-800 mb-2">Already Installed</h2>
        <p class="text-gray-500 mb-6">The system is already installed. Delete <code class="bg-gray-100 px-1 rounded">config/installed.lock</code> to reinstall.</p>
        <a href="../index.php?page=login" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">Go to Login</a>
    </div>';
    exit;
}

$errors  = [];
$success = false;
$step    = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $step = 2;

    $dbHost    = trim($_POST['db_host']    ?? 'localhost');
    $dbName    = trim($_POST['db_name']    ?? 'task_management');
    $dbUser    = trim($_POST['db_user']    ?? 'root');
    $dbPass    = $_POST['db_pass']         ?? '';
    $adminName = trim($_POST['admin_name'] ?? 'Administrator');
    $adminEmail= trim($_POST['admin_email']?? 'admin@taskmanagement.com');
    $adminPw   = $_POST['admin_password']  ?? '';

    // Validate
    if (empty($dbHost))     $errors[] = 'Database host is required.';
    if (empty($dbName))     $errors[] = 'Database name is required.';
    if (empty($dbUser))     $errors[] = 'Database user is required.';
    if (empty($adminName))  $errors[] = 'Admin name is required.';
    if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid admin email required.';
    if (strlen($adminPw) < 8) $errors[] = 'Admin password must be at least 8 characters.';

    if (empty($errors)) {
        try {
            // Test connection (create DB if not exists)
            $pdo = new PDO(
                'mysql:host=' . $dbHost . ';charset=utf8mb4',
                $dbUser, $dbPass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            // Create database
            $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '', $dbName) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $pdo->exec('USE `' . str_replace('`', '', $dbName) . '`');

            // Run schema
            $sql = file_get_contents(__DIR__ . '/schema.sql');
            $pdo->exec($sql);

            // Insert admin user
            $hashed = password_hash($adminPw, PASSWORD_BCRYPT, ['cost' => 12]);
            $stmt = $pdo->prepare(
                'INSERT INTO users (name, email, password, whatsapp, role, language)
                 VALUES (?, ?, ?, ?, \'admin\', \'en\')
                 ON DUPLICATE KEY UPDATE password = VALUES(password), role = \'admin\', name = VALUES(name)'
            );
            $stmt->execute([$adminName, $adminEmail, $hashed, '+601154272790']);

            // Detect base URL
            $scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $script   = dirname(dirname($_SERVER['SCRIPT_NAME']));
            $baseUrl  = $scheme . '://' . $host . rtrim($script, '/') . '/';

            // Write config/config.php
            $configContent = '<?php' . "\n" .
                "define('SITE_NAME',     'Task Management');\n" .
                "define('DB_HOST',       '" . addslashes($dbHost) . "');\n" .
                "define('DB_NAME',       '" . addslashes($dbName) . "');\n" .
                "define('DB_USER',       '" . addslashes($dbUser) . "');\n" .
                "define('DB_PASS',       '" . addslashes($dbPass) . "');\n" .
                "define('DB_CHARSET',    'utf8mb4');\n" .
                "define('UPLOAD_DIR',    __DIR__ . '/../uploads/');\n" .
                "define('UPLOAD_URL',    'uploads/');\n" .
                "define('BASE_URL',      '" . addslashes($baseUrl) . "');\n" .
                "define('CONTACT_WA',    '+601154272790');\n" .
                "define('CONTACT_EMAIL', 'sifuimmarketing@gmail.com');\n" .
                "define('APP_VERSION',   '1.0.0');\n";

            file_put_contents(__DIR__ . '/../config/config.php', $configContent);

            // Write lock file
            file_put_contents($lockFile, date('c') . "\n" . $adminEmail);

            $success = true;
            $step = 3;

        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . htmlspecialchars($e->getMessage());
        } catch (Exception $e) {
            $errors[] = 'Error: ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>

<div class="bg-white rounded-2xl shadow-xl w-full max-w-lg">
    <!-- Header -->
    <div class="bg-blue-600 rounded-t-2xl p-6 text-white">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center text-xl">✅</div>
            <div>
                <h1 class="text-xl font-bold">Task Management</h1>
                <p class="text-blue-200 text-sm">System Installer</p>
            </div>
        </div>
    </div>

    <!-- Steps indicator -->
    <div class="flex border-b border-gray-100">
        <div class="flex-1 py-3 px-4 text-center text-xs font-semibold <?= $step >= 1 ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-400' ?>">
            1. Database
        </div>
        <div class="flex-1 py-3 px-4 text-center text-xs font-semibold <?= $step >= 2 ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-400' ?>">
            2. Installing
        </div>
        <div class="flex-1 py-3 px-4 text-center text-xs font-semibold <?= $step >= 3 ? 'text-green-600 border-b-2 border-green-600' : 'text-gray-400' ?>">
            3. Complete
        </div>
    </div>

    <div class="p-8">

        <?php if ($success): ?>
        <!-- Step 3: Success -->
        <div class="text-center">
            <div class="text-6xl mb-4">🎉</div>
            <h2 class="text-2xl font-bold text-green-600 mb-2">Installation Complete!</h2>
            <p class="text-gray-500 mb-6">Your Task Management system is ready to use.</p>
            <div class="bg-gray-50 rounded-xl p-4 text-left text-sm mb-6 space-y-2">
                <p><span class="text-gray-500">Admin Email:</span> <strong><?= htmlspecialchars($adminEmail) ?></strong></p>
                <p><span class="text-gray-500">Admin Password:</span> <strong><?= htmlspecialchars($adminPw) ?></strong></p>
                <p><span class="text-gray-500">Database:</span> <strong><?= htmlspecialchars($dbName) ?></strong></p>
            </div>
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 text-sm text-yellow-800 mb-6">
                ⚠️ <strong>Security:</strong> Delete or restrict access to the <code>/install</code> folder on your hosting.
            </div>
            <a href="../index.php?page=login"
               class="inline-block w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition text-center">
                Go to Login →
            </a>
        </div>

        <?php else: ?>
        <!-- Step 1: Form -->
        <h2 class="text-lg font-semibold text-gray-800 mb-6">Database Configuration</h2>

        <?php if (!empty($errors)): ?>
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <p class="text-red-700 font-semibold text-sm mb-1">Please fix the following errors:</p>
            <ul class="list-disc list-inside text-red-600 text-sm space-y-1">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="index.php" class="space-y-4">

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">DB Host</label>
                    <input type="text" name="db_host" value="<?= htmlspecialchars($_POST['db_host'] ?? 'localhost') ?>"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">DB Name</label>
                    <input type="text" name="db_name" value="<?= htmlspecialchars($_POST['db_name'] ?? 'task_management') ?>"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">DB Username</label>
                    <input type="text" name="db_user" value="<?= htmlspecialchars($_POST['db_user'] ?? 'root') ?>"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">DB Password</label>
                    <input type="password" name="db_pass" value=""
                           placeholder="Leave blank if none"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <hr class="border-gray-100 my-2">
            <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Admin Account</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Admin Name</label>
                <input type="text" name="admin_name" value="<?= htmlspecialchars($_POST['admin_name'] ?? 'Administrator') ?>"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Admin Email</label>
                <input type="email" name="admin_email" value="<?= htmlspecialchars($_POST['admin_email'] ?? 'admin@taskmanagement.com') ?>"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Admin Password <span class="text-gray-400">(min 8 chars)</span></label>
                <input type="password" name="admin_password" value="" placeholder="Admin123!"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition mt-4">
                Install Now →
            </button>
        </form>
        <?php endif; ?>

    </div><!-- /p-8 -->

    <!-- Footer -->
    <div class="border-t border-gray-100 px-8 py-4 text-center text-xs text-gray-400 rounded-b-2xl">
        Task Management v1.0.0 &nbsp;|&nbsp;
        <a href="https://wa.me/601154272790" class="text-green-500 hover:underline">+601154272790</a> &nbsp;|&nbsp;
        <a href="mailto:sifuimmarketing@gmail.com" class="text-blue-500 hover:underline">sifuimmarketing@gmail.com</a>
    </div>
</div>

</body>
</html>
