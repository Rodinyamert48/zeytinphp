<?php
declare(strict_types=1);

/**
 * Yardımcı fonksiyonlar + varsayılan site verisi (localStorage fallback için).
 */

function default_site_data(): array {
    return [
        'phone' => SITE_PHONE,
        'address' => SITE_ADDRESS,
        'mapsQuery' => SITE_MAPS_QUERY,
        'hoursWeekdays' => '12:00 - 00:00',
        'hoursSunday' => 'Kapalı',
        'sundayClosed' => true,
        'promoBanner' => ['text' => '', 'enabled' => false],
        'categories' => [
            [
                'id' => 'izgara',
                'title' => 'Izgara Çeşitleri',
                'titleEn' => 'Grill Selection',
                'titleDe' => 'Grillauswahl',
                'kicker' => 'Közde Ustalık',
                'image' => 'foto/izgara.jpg',
                'items' => [
                    ['name' => 'Antrikot', 'nameEn' => 'Sirloin Steak', 'nameDe' => 'Entrecôte', 'desc' => 'Kömür ateşinde, isteğe göre pişmiş', 'descEn' => 'Cooked over charcoal, to your liking', 'descDe' => 'Über Holzkohle, nach Wunsch', 'price' => ''],
                    ['name' => 'Bonfile', 'nameEn' => 'Tenderloin', 'nameDe' => 'Filetsteak', 'desc' => '', 'price' => ''],
                    ['name' => 'Kuzu Pirzola', 'nameEn' => 'Lamb Chops', 'nameDe' => 'Lammkoteletts', 'desc' => '', 'price' => ''],
                    ['name' => 'Kuzu Kaburga', 'nameEn' => 'Lamb Ribs', 'nameDe' => 'Lammrippchen', 'desc' => '', 'price' => ''],
                    ['name' => 'Beyti', 'nameEn' => 'Beyti Kebab', 'nameDe' => 'Beyti Kebab', 'desc' => '', 'price' => ''],
                    ['name' => 'Köfte', 'nameEn' => 'Meatballs', 'nameDe' => 'Frikadellen', 'desc' => '', 'price' => ''],
                    ['name' => 'Tavuk İncik', 'nameEn' => 'Chicken Drumstick', 'nameDe' => 'Hähnchenkeule', 'desc' => '', 'price' => ''],
                    ['name' => 'Tavuk Kanat', 'nameEn' => 'Chicken Wings', 'nameDe' => 'Hähnchenflügel', 'desc' => '', 'price' => ''],
                    ['name' => 'Ciğer', 'nameEn' => 'Liver', 'nameDe' => 'Leber', 'desc' => '', 'price' => ''],
                    ['name' => 'Böbrek', 'nameEn' => 'Kidney', 'nameDe' => 'Niere', 'desc' => '', 'price' => ''],
                    ['name' => 'Çipura', 'nameEn' => 'Sea Bream', 'nameDe' => 'Goldbrasse', 'desc' => '', 'price' => ''],
                    ['name' => 'Levrek', 'nameEn' => 'Sea Bass', 'nameDe' => 'Wolfsbarsch', 'desc' => '', 'price' => ''],
                    ['name' => 'Tavuk Şiş', 'nameEn' => 'Chicken Shish', 'nameDe' => 'Hähnchenspieß', 'desc' => '', 'price' => ''],
                    ['name' => 'Kuzu Şiş', 'nameEn' => 'Lamb Shish', 'nameDe' => 'Lammspieß', 'desc' => '', 'price' => ''],
                ],
            ],
            [
                'id' => 'alkol',
                'title' => 'Alkol Çeşitleri',
                'titleEn' => 'Alcohol Selection',
                'titleDe' => 'Alkoholauswahl',
                'kicker' => 'Sofranın Yıldızı',
                'image' => 'foto/raki.jpg',
                'items' => [
                    ['name' => 'Tekirdağ Göbek 20', 'desc' => '', 'price' => ''],
                    ['name' => 'Tekirdağ Göbek 35', 'desc' => '', 'price' => ''],
                    ['name' => 'Tekirdağ Göbek 50', 'desc' => '', 'price' => ''],
                    ['name' => 'Tekirdağ Göbek 70', 'desc' => '', 'price' => ''],
                    ['name' => 'Tekirdağ Göbek 100', 'desc' => '', 'price' => ''],
                    ['name' => 'Ala 35', 'desc' => '', 'price' => ''],
                    ['name' => 'Ala 70', 'desc' => '', 'price' => ''],
                    ['name' => 'Ustaların Karışımı 35', 'desc' => '', 'price' => ''],
                    ['name' => 'Ustaların Karışımı 70', 'desc' => '', 'price' => ''],
                    ['name' => 'Kulüp 35', 'desc' => '', 'price' => ''],
                    ['name' => 'Kulüp 70', 'desc' => '', 'price' => ''],
                    ['name' => 'Efe Gold 20', 'desc' => '', 'price' => ''],
                    ['name' => 'Efe Gold 35', 'desc' => '', 'price' => ''],
                    ['name' => 'Efe Gold 50', 'desc' => '', 'price' => ''],
                    ['name' => 'Efe Gold 70', 'desc' => '', 'price' => ''],
                    ['name' => 'Efe Gold 100', 'desc' => '', 'price' => ''],
                ],
            ],
            [
                'id' => 'meze',
                'title' => 'Mezeler',
                'titleEn' => 'Meze / Appetizers',
                'titleDe' => 'Meze / Vorspeisen',
                'kicker' => 'Sofranın Baş Tacı',
                'image' => 'foto/mekan.jpg',
                'items' => [
                    ['name' => 'Haydari', 'desc' => '', 'price' => ''],
                    ['name' => 'Acılı Ezme', 'desc' => '', 'price' => ''],
                    ['name' => 'Atom', 'desc' => '', 'price' => ''],
                    ['name' => 'Humus', 'desc' => '', 'price' => ''],
                    ['name' => 'Fava', 'desc' => '', 'price' => ''],
                    ['name' => 'Patlıcan Salatası', 'desc' => '', 'price' => ''],
                    ['name' => 'Cacık', 'desc' => '', 'price' => ''],
                    ['name' => 'Zeytinyağlı Yaprak Sarma', 'desc' => '', 'price' => ''],
                    ['name' => 'Beyaz Peynir', 'desc' => '', 'price' => ''],
                    ['name' => 'Kavun', 'desc' => '', 'price' => ''],
                    ['name' => 'Mevsim Salatası', 'desc' => '', 'price' => ''],
                    ['name' => 'Kalamar Tava', 'desc' => '', 'price' => ''],
                    ['name' => 'Karides Güveç', 'desc' => '', 'price' => ''],
                    ['name' => 'Midye Tava', 'desc' => '', 'price' => ''],
                    ['name' => 'Arnavut Ciğeri', 'desc' => '', 'price' => ''],
                ],
            ],
            [
                'id' => 'tatli',
                'title' => 'Tatlılar',
                'titleEn' => 'Desserts',
                'titleDe' => 'Nachspeisen',
                'kicker' => 'Tatlı Son',
                'image' => 'foto/tatli.jpg',
                'items' => [
                    ['name' => 'Baklava', 'desc' => '', 'price' => ''],
                    ['name' => 'Ekmek Kadayıfı', 'desc' => '', 'price' => ''],
                    ['name' => 'Güveç Helva', 'desc' => '', 'price' => ''],
                    ['name' => 'Kabak Tatlısı', 'desc' => '', 'price' => ''],
                    ['name' => 'Meyve', 'desc' => '', 'price' => ''],
                ],
            ],
        ],
    ];
}

function site_data(): array {
    if (db_available()) {
        db_ensure_tables();
        $data = db_load_site_data();
        if ($data) {
            return array_merge(default_site_data(), $data);
        }
    }
    return default_site_data();
}

function esc(?string $s): string {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function format_price(string $price): string {
    $p = trim($price);
    if ($p === '') return '';
    if (str_contains($p, '₺') || str_contains($p, 'TL') || str_contains($p, '€') || str_contains($p, '$')) {
        return $p;
    }
    $num = (float) str_replace(',', '.', $p);
    if (is_finite($num)) {
        return $p . ' ₺';
    }
    return $p;
}

function wa_number(string $phone): string {
    $digits = preg_replace('/\D/', '', $phone);
    if ($digits === '') return '905073752008';
    if (str_starts_with($digits, '0')) return '90' . substr($digits, 1);
    if (str_starts_with($digits, '90')) return $digits;
    return '90' . $digits;
}

function json_response(array $payload, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function read_json_body(): array {
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}
