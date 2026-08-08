# Zeytin Ege — Saganetwork cPanel ile Yayınlama Rehberi

Bu rehber, sitenizi **Saganetwork** hostinginde **cPanel** üzerinden nasıl yayınlayacağınızı ve **MySQL veritabanı** bağlantısını nasıl kuracağınızı adım adım anlatır.

---

## 1. Hosting & Domain

1. [Saganetwork](https://www.saganetwork.com) sitesinden hosting paketi satın alın (PHP 8 destekleyen paket seçin).
2. Domaininizi hostinginize bağlayın (DNS ayarları Saganetwork panelinden yapılır).
3. Saganetwork panelinde **"cPanel"** butonuna tıklayarak kontrol paneline girin.

---

## 2. MySQL Veritabanı Oluşturma (cPanel)

cPanel ana sayfasında:

1. **"MySQL® Databases"** bölümüne tıklayın.
2. **"Create New Database"** alanına veritabanı adını yazın, örneğin:
   - Veritabanı adı: `zeytin_db`
   - cPanel otomatik olarak ön ek ekler: `kullaniciadi_zeytin_db`
3. **"Create Database"** butonuna basın.
4. Sayfadaki **"Add New User"** alanına kullanıcı bilgilerini girin:
   - Kullanıcı adı: `zeytin_user` (cPanel ön ek ekler: `kullaniciadi_zeytin_user`)
   - Şifre: Güçlü bir şifre belirleyin (ör. `Zeytin2026!xK9`)
   - **"Create User"** butonuna basın.
5. Sayfadaki **"Add User To Database"** bölümünde:
   - Kullanıcıyı seçin, veritabanını seçin.
   - **"ALL PRIVILEGES"** kutusunu işaretleyin.
   - **"Make Changes"** butonuna basın.

✅ Veritabanınız hazır. **Üç bilgiyi not edin:**
- Veritabanı adı: `kullaniciadi_zeytin_db`
- Kullanıcı adı: `kullaniciadi_zeytin_user`
- Kullanıcı şifresi: `Zeytin2026!xK9` (sizin belirlediğiniz)

---

## 3. Site Dosyalarını Yükleme

### Yöntem A: cPanel Dosya Yöneticisi (File Manager)

1. cPanel ana sayfasında **"File Manager"** bölümüne tıklayın.
2. `public_html` klasörünün içine girin.
3. **"Upload"** butonuna tıklayın ve proje dosyalarınızı seçin:
   - `admin/`, `assets/`, `foto/`, `includes/`, `pages/`
   - `config.php`, `index.php`, `.htaccess`, `manifest.json`, `robots.txt`, `sitemap.xml`, `sw.js`
4. Zip olarak yükleyip **"Extract"** ile açabilirsiniz:
   - Önce zip'i `public_html` içine yükleyin
   - Zip dosyasına sağ tıklayın → **"Extract"** → **"Extract File(s)"**

### Yöntem B: FTP (FileZilla)

1. cPanel'de **"FTP Accounts"** bölümüne girin → FTP kullanıcısı ve şifresi oluşturun.
2. [FileZilla](https://filezilla-project.org) programını açın:
   - Sunucu: `ftp.senin-domainin.com`
   - Kullanıcı adı: cPanel kullanıcı adı
   - Şifre: FTP şifresi
3. Sağ panelde `public_html` klasörüne girin.
4. Sol panelde proje klasörünüzdeki tüm dosyaları seçip **sürükleyip bırakın**.

---

## 4. Veritabanı Bağlantısını Ayarlama (config.php)

Yükledikten sonra `config.php` dosyasını düzenleyin:

1. cPanel **File Manager** → `public_html` → `config.php` dosyasına sağ tıklayın → **"Edit"**.
2. Aşağıdaki bölümü kendi bilgilerinizle değiştirin:

```php
// ---- Veritabanı (MySQL) ----
define('DB_HOST', 'localhost');          // cPanel'de her zaman localhost
define('DB_PORT', '3306');               // varsayılan port
define('DB_NAME', 'kullaniciadi_zeytin_db');   // cPanel'deki TAM ad (ön ekli)
define('DB_USER', 'kullaniciadi_zeytin_user'); // cPanel'deki TAM kullanıcı (ön ekli)
define('DB_PASS', 'Zeytin2026!xK9');           // veritabanı kullanıcı şifresi
```

3. **"Save Changes"** butonuna basın.

### Önemli Notlar

- `DB_HOST` cPanel paylaşımlı hostingde **her zaman `localhost`**'tur.
- `DB_NAME` ve `DB_USER` alanlarına **cPanel'in eklediği ön eki** dahil yazmalısınız. Örnek: cPanel kullanıcı adınız `zeytin45` ise:
  - `DB_NAME` = `zeytin45_zeytin_db`
  - `DB_USER` = `zeytin45_zeytin_user`

### Veritabanı bağlantısını test etme

Tarayıcıda sitenizi açın. Site açılıyorsa bağlantı kurulmuştur. Kontrol için şu adresi açın:

```
https://senin-domainin.com/?page=menu
```

Eğer bağlantı hatası varsa `includes/db.php` otomatik olarak **localStorage moduna** geçer (site yine çalışır ama veriler tarayıcıda tutulur). Doğrulamak için admin paneline girip **"MySQL"** rozetini görüp görmediğinize bakın:

```
https://senin-domainin.com/admin/
```

Panelde yeşil **"MySQL"** rozeti görünüyorsa veritabanı bağlantısı aktif demektir.

---

## 5. PHP Sürümünü Ayarlama

1. cPanel ana sayfasında **"Select PHP Version"** (MultiPHP Manager) bölümüne tıklayın.
2. `public_html` klasörünü seçin.
3. **PHP 8.0 veya üzeri** bir sürümü seçin (önerilen: PHP 8.2+).
4. **"Apply"** butonuna basın.

---

## 6. Domain & SSL

1. **"Domains"** bölümünden domaininizin `public_html`'e yönlendiğini doğrulayın.
2. **"SSL/TLS Status"** bölümüne girin → **"Run AutoSSL"** butonuna basın (ücretsiz SSL).
3. SSL aktif olduktan sonra siteye `https://` ile erişebilirsiniz.

---

## 7. İlk Açılış Kontrol Listesi

Açılışta tablolar **otomatik oluşturulur** (el ile SQL çalıştırmanız gerekmez):

1. `https://senin-domainin.com/` → Ana sayfa açılıyor mu?
2. `https://senin-domainin.com/?page=menu` → Menü sayfası açılıyor mu?
3. `https://senin-domainin.com/admin/` → Admin girişi (şifre: `4884`) çalışıyor mu?
4. Admin panelde **"MySQL"** rozeti görünüyor mu? (Veritabanı bağlantısı başarılı)
5. Admin'den telefonu değiştirip kaydedin → ana sayfada değişti mi? (Veritabanı yazma testi)

---

## 8. Sorun Giderme

| Sorun | Çözüm |
|---|---|
| Site açılmıyor / beyaz ekran | PHP sürümünü kontrol edin (8+ olmalı). `config.php` sözdizimini kontrol edin. |
| "headers already sent" hatası | `config.php` ve dosyalarda `<?php` etiketinden önce boşluk/karakter olmamalı. |
| Admin şifresi unutuldu | cPanel File Manager → `config.php` → `ADMIN_PASSWORD` değerini `4884` yapın. Ya da MySQL'de: `UPDATE zeytin_settings SET v='4884' WHERE k='admin_password';` |
| Veritabanı bağlantı hatası | `DB_NAME`, `DB_USER`, `DB_PASS` değerlerinin cPanel'deki **ön ekli** adlarla birebir aynı olduğunu kontrol edin. |
| Site 403 veriyor | `public_html` içine yüklediğinizden emin olun (site dosyaları doğrudan `public_html`'de olmalı, alt klasörde değil). |
| Görseller görünmüyor | `foto/` klasörü `public_html` içinde olmalı. |

---

## 9. Güncelleme (Yeni Sürüm Yükleme)

1. Yeni dosyaları yerel bilgisayarınızda hazırlayın (git pull veya zip).
2. cPanel File Manager → `public_html` içindeki **eski dosyaları silin** (önemli: `foto/` klasöründe yüklediğiniz özel görseller varsa onları silmeyin!).
3. Yeni dosyaları yükleyin.
4. Veritabanınız korunur — tabloları silmeyin.

---

## 10. Sitemap & SEO (son adım)

Yayınladıktan sonra `sitemap.xml` ve `robots.txt` içindeki `zeytinege.com` adreslerini **kendi domaininizle** değiştirin:

1. File Manager → `sitemap.xml` → Edit → `https://zeytinege.com` yerine `https://senin-domainin.com` yazın → Save.
2. `robots.txt` içinde aynı değişikliği yapın.
3. Google Search Console'a sitenizi ekleyip sitemap'inizi gönderin.
