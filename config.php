<?php
declare(strict_types=1);

/**
 * Zeytin Ege Restaurant & Meyhane — Yapılandırma
 * MySQL bağlantısı tek yerden ayarlanır.
 * DB_* değişkenleri dolu değilse site "localStorage modunda" çalışır.
 *
 * ============================================================
 * SAGANETWORK / cPanel KURULUMU
 * ============================================================
 * 1) cPanel → MySQL® Databases → veritabanı + kullanıcı oluşturun
 * 2) Kullanıcıyı veritabanına ekleyin (ALL PRIVILEGES)
 * 3) Aşağıdaki değerleri cPanel'de gördüğünüz TAM adlarla doldurun:
 *
 *    DB_HOST  →  her zaman 'localhost'
 *    DB_NAME  →  kullaniciadi_zeytin_db      (cPanel ön ekli TAM ad)
 *    DB_USER  →  kullaniciadi_zeytin_user    (cPanel ön ekli TAM ad)
 *    DB_PASS  →  oluşturduğunuz kullanıcı şifresi
 *
 *    Örnek: cPanel kullanıcı adınız "zeytin45" ise:
 *    define('DB_NAME', 'zeytin45_zeytin_db');
 *    define('DB_USER', 'zeytin45_zeytin_user');
 *
 * 4) PHP sürümünü cPanel → Select PHP Version → PHP 8.0+ yapın
 * 5) Tablolar ilk açılışta OTOMATİK oluşturulur, SQL çalıştırmaya gerek yok
 * ============================================================
 */

// ---- Veritabanı (MySQL) ----
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: '');
define('DB_USER', getenv('DB_USER') ?: '');
define('DB_PASS', getenv('DB_PASS') ?: '');

// ---- Yönetici ----
// DB yokken kullanılan varsayılan şifre; DB modunda zeytin_settings tablosundan okunur
define('ADMIN_PASSWORD', getenv('ADMIN_PASSWORD') ?: '4884');
// Acil şifre sıfırlama gizli kodu (admin/?action=reset)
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
// Yayına aldıktan sonra aşağıdaki satırları kapatabilirsiniz:
error_reporting(E_ALL);
ini_set('display_errors', '1');
