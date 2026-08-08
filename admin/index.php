<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/lang.php';

apply_lang_cookie();

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$authed = ($_SESSION['admin_authed'] ?? false) === true;

// ---- İşlemler ----
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass = $_POST['password'] ?? '';
    $stored = db_get_admin_password();
    if (hash_equals($stored, $pass)) {
        $_SESSION['admin_authed'] = true;
        header('Location: /admin/');
        exit;
    }
    $loginError = t('admin_wrong');
}

if ($action === 'logout') {
    $_SESSION['admin_authed'] = false;
    header('Location: /admin/');
    exit;
}

if ($action === 'save' && $authed && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = read_json_body();
    if (db_available()) {
        db_ensure_tables();
        $full = array_merge(default_site_data(), $payload);
        db_save_site_data($full);
        json_response(['ok' => true, 'mode' => 'db']);
    } else {
        json_response(['ok' => true, 'mode' => 'local']);
    }
}

if ($action === 'change-password' && $authed && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = read_json_body();
    $current = $payload['currentPassword'] ?? '';
    $next = $payload['newPassword'] ?? '';
    if (strlen($next) < 4) {
        json_response(['ok' => false, 'error' => 'Kısa'], 400);
    }
    if (!hash_equals(db_get_admin_password(), $current)) {
        json_response(['ok' => false, 'error' => 'Mevcut şifre hatalı'], 401);
    }
    db_set_admin_password($next);
    json_response(['ok' => true]);
}

if ($action === 'reset' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = read_json_body();
    if (ADMIN_RESET_SECRET === '' || !hash_equals(ADMIN_RESET_SECRET, $payload['secret'] ?? '')) {
        json_response(['ok' => false, 'error' => 'Gizli kod hatalı veya ayarlanmamış'], 401);
    }
    $new = $payload['newPassword'] ?? '4884';
    if (strlen($new) < 4) $new = '4884';
    db_set_admin_password($new);
    json_response(['ok' => true, 'newPassword' => $new]);
}

// Görsel yükleme: base64 → dosya
if ($action === 'upload' && $authed && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = read_json_body();
    $b64 = $payload['file'] ?? '';
    if ($b64 === '') json_response(['ok' => false, 'error' => 'Dosya yok'], 400);
    $parts = explode(',', $b64, 2);
    $mime = '';
    if (count($parts) === 2) {
        $mime = $parts[0];
        $b64 = $parts[1];
    }
    $bin = base64_decode($b64, true);
    if ($bin === false || $bin === '') json_response(['ok' => false, 'error' => 'Geçersiz dosya'], 400);
    $ext = 'jpg';
    if (str_contains($mime, 'png')) $ext = 'png';
    if (str_contains($mime, 'webp')) $ext = 'webp';
    if (str_contains($mime, 'svg')) $ext = 'svg';
    $dir = __DIR__ . '/../foto';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $name = 'up_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    file_put_contents($dir . '/' . $name, $bin);
    json_response(['ok' => true, 'path' => 'foto/' . $name]);
}

$data = site_data();
$lang = current_lang();
$isLocal = !db_available();
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Yönetici Paneli | Zeytin Ege</title>
    <link rel="icon" type="image/svg+xml" href="/foto/zeytin.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-wrap">
<?php if (!$authed): ?>
    <!-- LOGIN -->
    <form class="admin-login" method="post" action="/admin/?action=login">
        <div class="admin-login__icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <h1><?= esc(t('admin_login_title')) ?></h1>
        <p><?= esc(t('admin_login_desc')) ?></p>
        <input type="password" name="password" class="admin-input" placeholder="<?= esc(t('admin_password')) ?>" autofocus required>
        <?php if (!empty($loginError)): ?><p class="admin-error"><?= esc($loginError) ?></p><?php endif; ?>
        <button class="admin-btn"><?= esc(t('admin_login')) ?></button>
        <a href="/" class="admin-back">← <?= esc(t('nav_home')) ?></a>
    </form>
<?php else: ?>
    <!-- PANEL -->
    <header class="admin-header">
        <h1>Admin Panel</h1>
        <div class="admin-header__actions">
            <?php if ($isLocal): ?><span class="admin-badge">LocalStorage modu</span><?php else: ?><span class="admin-badge admin-badge--db">MySQL</span><?php endif; ?>
            <button class="admin-btn" onclick="saveAll()">Ayarları Kaydet</button>
            <a class="admin-btn admin-btn--outline" href="/">Siteyi Görüntüle</a>
            <a class="admin-btn admin-btn--danger" href="/admin/?action=logout">Çıkış Yap</a>
        </div>
    </header>
    <p class="admin-msg" id="saveAllMsg"></p>

    <div class="admin-grid">
        <!-- İLETİŞİM -->
        <section class="admin-card">
            <h2>İletişim Bilgileri</h2>
            <label>Telefon<input id="aPhone" class="admin-input" value="<?= esc($data['phone']) ?>"></label>
            <label>Konum (harita)<input id="aMaps" class="admin-input" value="<?= esc($data['mapsQuery']) ?>"></label>
            <label>Adres<input id="aAddress" class="admin-input" value="<?= esc($data['address']) ?>"></label>
            <div class="admin-row">
                <label>Pzt-Cmt<input id="aHoursW" class="admin-input" value="<?= esc($data['hoursWeekdays']) ?>"></label>
                <label>Pazar<input id="aHoursS" class="admin-input" value="<?= esc($data['hoursSunday']) ?>"></label>
            </div>
            <label class="admin-check"><input type="checkbox" id="aPromoOn" <?= !empty($data['promoBanner']['enabled']) ? 'checked' : '' ?>> Kampanya şeridini göster</label>
            <label>Kampanya metni<input id="aPromoText" class="admin-input" value="<?= esc($data['promoBanner']['text'] ?? '') ?>"></label>
            <button class="admin-btn" onclick="saveInfo()">Kaydet</button>
        </section>

        <!-- MENÜ -->
        <section class="admin-card admin-card--wide">
            <h2>Menü Yönetimi</h2>
            <div class="admin-newcat">
                <input id="ncTitle" class="admin-input" placeholder="Yeni kategori adı">
                <input id="ncImage" class="admin-input" placeholder="Görsel yolu (ops.)">
                <button class="admin-btn" onclick="addCategory()">+ Kategori</button>
            </div>
            <div id="menuEditor"></div>
        </section>

        <!-- ŞİFRE -->
        <section class="admin-card">
            <h2>Şifre Değiştir</h2>
            <?php if ($isLocal): ?>
                <p class="admin-note">LocalStorage modunda şifre sabittir (4884). Şifre değiştirmek için MySQL bağlantısı gerekir.</p>
            <?php else: ?>
                <label>Mevcut<input id="pwCur" class="admin-input" type="password"></label>
                <label>Yeni<input id="pwNew" class="admin-input" type="password"></label>
                <label>Yeni (tekrar)<input id="pwNew2" class="admin-input" type="password"></label>
                <button class="admin-btn" onclick="changePassword()">Güncelle</button>
                <p class="admin-msg" id="pwMsg"></p>
            <?php endif; ?>
        </section>

        <!-- YEDEK -->
        <section class="admin-card">
            <h2>Yedekleme</h2>
            <button class="admin-btn" onclick="backupData()">Yedek Al (JSON)</button>
            <label class="admin-file">Yedekten Geri Yükle<input type="file" id="restoreFile" accept=".json"></label>
            <p class="admin-msg" id="bkMsg"></p>
        </section>
    </div>
<?php endif; ?>
</div>
<script>
window.__ADMIN_DATA__ = <?= json_encode($data, JSON_UNESCAPED_UNICODE) ?>;
window.__ADMIN_MODE__ = <?= $isLocal ? '"local"' : '"db"' ?>;
</script>
<script src="/assets/js/admin.js" defer></script>
</body>
</html>
