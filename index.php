<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/lang.php';

// Dil cookie'sini output başlamadan güncelle (headers already sent hatasını önler)
apply_lang_cookie();

$page = $_GET['page'] ?? 'home';
$allowed = ['home', 'menu', 'contact'];
if (!in_array($page, $allowed, true)) {
    $page = 'home';
}

// Ziyaretçi sayacı (DB modunda)
if (db_available() && $page === 'home') {
    try {
        db_increment_visits();
    } catch (Throwable $e) {
        /* yoksay */
    }
}

require_once __DIR__ . '/includes/header.php';

require __DIR__ . '/pages/' . $page . '.php';

require_once __DIR__ . '/includes/footer.php';
