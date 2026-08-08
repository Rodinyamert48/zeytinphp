# Zeytin Ege Restaurant & Meyhane

Ege'nin lezzeti, mangalın közü ve rakının sohbeti bir arada.

## Teknolojiler

- **PHP 8+** (saf PHP, PDO — framework yok, Composer paketi yok)
- **HTML5** + **düz CSS** (framework yok, CSS değişkenleri + media query)
- **Vanilla JavaScript**
- **MySQL** (isteğe bağlı — bağlantı yoksa localStorage modunda çalışır)

## Çalıştırma

```bash
php -S localhost:8000
```

Tarayıcıda açın: `http://localhost:8000`

## Sayfalar

| Sayfa | URL |
|---|---|
| Ana Sayfa | `/` |
| Menü | `/?page=menu` veya `/menu` (.htaccess ile) |
| İletişim | `/?page=contact` veya `/iletisim` |
| Admin Paneli | `/admin/` |

## Yönetici Paneli

- URL: `/admin/` — veya sitede footer'daki **kilit ikonu**
- Varsayılan şifre: `4884` (panelden değiştirilebilir)
- Telefon, adres, konum, çalışma saatleri ve menü yönetimi
- Görseller "Fotoğraf Seç" ile yüklenir, tarayıcıda otomatik küçültülür (max 900px)
- Yedek al / JSON'dan geri yükle
- Şifre unutulursa: sunucuda `ADMIN_RESET_SECRET` ortam değişkeni tanımlayın ve POST `/admin/?action=reset` çağırın (`{"secret": "...", "newPassword": "..."}`)

## Veritabanı (MySQL)

Tablolar otomatik oluşturulur:

- `zeytin_site_data` — site verileri (JSON)
- `zeytin_settings` — şifre, ziyaretçi sayacı

`config.php` içinden ayarlayın:

```php
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'zeytinege');
define('DB_USER', 'root');
define('DB_PASS', '');
```

DB bağlantısı yoksa site **localStorage modunda** çalışır — değişiklikler tarayıcıda tutulur (geliştirme için).

## Dil Desteği

TR / EN / DE — navbar'daki dil seçici, `?lang=tr|en|de` parametresi ile session'da kalıcıdır.

## Özellikler

- Koyu meyhane teması, altın vurgular, Ege taş dokusu
- Playfair Display + Inter fontları
- Full-screen hero, scroll reveal animasyonları, hover efektleri
- Menü: kategori sekmeli sistem + arama (tüm dillerde)
- WhatsApp rezervasyon formu (wa.me linki)
- Google Maps embed
- Ziyaretçi yorumları, galeri, öne çıkan yemekler
- PWA (manifest + service worker — ana ekrana eklenebilir)
- SEO: sitemap.xml, robots.txt, Restaurant JSON-LD, Open Graph
- Responsive (masaüstü + mobil)

## Dosya Yapısı

```
config.php          — yapılandırma (DB, şifre, site)
index.php           — router
includes/
  db.php            — PDO + tablolar
  functions.php     — varsayılan veri + yardımcılar
  lang.php          — TR/EN/DE çeviriler
  header.php        — navbar, saat bandı, dil seçici
  footer.php        — footer, modal, çerez banner, PWA
pages/
  home.php          — ana sayfa
  menu.php          — menü
  contact.php       — iletişim + WhatsApp
admin/
  index.php         — yönetici paneli
assets/
  css/main.css      — site stilleri
  css/admin.css     — panel stilleri
  js/main.js        — site etkileşimleri
  js/admin.js       — panel mantığı
foto/               — görseller
```

## Lisans

Özel proje — telif hakları saklıdır.
