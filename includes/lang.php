<?php
$langCode = $_SESSION['lang'] ?? 'en';
$langFile = __DIR__ . '/../languages/' . $langCode . '.php';

if (!file_exists($langFile)) {
    $langFile = __DIR__ . '/../languages/en.php';
}

$lang = require $langFile;
