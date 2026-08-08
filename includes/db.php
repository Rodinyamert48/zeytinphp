<?php
declare(strict_types=1);

/**
 * Veri katmanı: MySQL (PDO) + localStorage fallback.
 * db_available() false dönerse site varsayılan verilerle çalışır,
 * değişiklikler tarayıcı localStorage'ında tutulur.
 */

require_once __DIR__ . '/../config.php';

function db_available(): bool {
    static $checked = null;
    if ($checked !== null) return $checked;
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $checked = true;
        return true;
    } catch (PDOException $e) {
        $checked = false;
        return false;
    }
}

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
    return $pdo;
}

function db_ensure_tables(): void {
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS zeytin_site_data (
        id INT PRIMARY KEY,
        data JSON NOT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS zeytin_settings (
        k VARCHAR(50) PRIMARY KEY,
        v VARCHAR(255) NOT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function db_load_site_data(): ?array {
    $stmt = db()->prepare('SELECT data FROM zeytin_site_data WHERE id = 1');
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) return null;
    $data = json_decode($row['data'], true);
    return is_array($data) ? $data : null;
}

function db_save_site_data(array $data): void {
    $stmt = db()->prepare(
        'INSERT INTO zeytin_site_data (id, data) VALUES (1, ?) ON DUPLICATE KEY UPDATE data = VALUES(data)'
    );
    $stmt->execute([json_encode($data, JSON_UNESCAPED_UNICODE)]);
}

function db_get_setting(string $key): ?string {
    $stmt = db()->prepare('SELECT v FROM zeytin_settings WHERE k = ?');
    $stmt->execute([$key]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['v'] : null;
}

function db_set_setting(string $key, string $value): void {
    $stmt = db()->prepare(
        'INSERT INTO zeytin_settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)'
    );
    $stmt->execute([$key, $value]);
}

function db_get_admin_password(): string {
    if (!db_available()) return ADMIN_PASSWORD;
    db_ensure_tables();
    $v = db_get_setting('admin_password');
    if ($v !== null && $v !== '') return $v;
    db_set_setting('admin_password', ADMIN_PASSWORD);
    return ADMIN_PASSWORD;
}

function db_set_admin_password(string $new): void {
    db_ensure_tables();
    db_set_setting('admin_password', $new);
}

function db_increment_visits(): int {
    db_ensure_tables();
    $v = (int) (db_get_setting('visit_count') ?? 0);
    $v++;
    db_set_setting('visit_count', (string) $v);
    return $v;
}

function db_get_visits(): int {
    if (!db_available()) return 0;
    return (int) (db_get_setting('visit_count') ?? 0);
}
