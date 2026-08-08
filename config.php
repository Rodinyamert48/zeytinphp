<?php
declare(strict_types=1);

/**
 * Zeytin Ege Restaurant & Meyhane — Yapılandırma
 * MySQL bağlantısı tek yerden ayarlanır.
 * DB_* değişkenleri tanımlı değilse site "localStorage modunda" çalışır.
 */

// ---- Veritabanı (MySQL) ----
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'zeytinege');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

// ---- Yönetici ----
// DB yokken kullanılan varsayılan şifre; DB modunda zeytin_settings tablosundan okunur
define('ADMIN_PASSWORD', getenv('ADMIN_PASSWORD') ?: '4884');
// Acil şifre sıfırlama gizli kodu (api/admin-reset.php)
define('ADMIN_RESET_SECRET', getenv('ADMIN_RESET_SECRET') ?: '');

// ---- Site ----
define('SITE_NAME', 'Zeytin Ege Restaurant & Meyhane');
define('SITE_TAGLINE', 'Ege\'nin lezzeti, mangalın közü ve rakının sohbeti bir arada.');
define('SITE_URL', getenv('SITE_URL') ?: 'http://localhost:8000');
define('SITE_PHONE', getenv('SITE_PHONE') ?: '0 507 375 20 08');
define('SITE_ADDRESS', getenv('SITE_ADDRESS') ?: 'Mehmet Akif Ersoy 2. Sk. No:19, Ege, 48770 Dalaman/Muğla');
define('SITE_MAPS_QUERY', getenv('SITE_MAPS_QUERY') ?: 'Mehmet Akif Ersoy 2. Sk. No:19, Dalaman/Muğla');

// ---- Oturum ----
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- Hata gösterimi (geliştirme) ----
error_reporting(E_ALL);
ini_set('display_errors', '1');
