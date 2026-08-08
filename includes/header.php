<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/lang.php';

$data = site_data();
$lang = current_lang();
$page = $page ?? 'home';
$meta_title = $meta_title ?? SITE_NAME;
$meta_desc = $meta_desc ?? SITE_TAGLINE;
$active = fn(string $p): string => $page === $p ? ' active' : '';
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($meta_title) ?></title>
    <meta name="description" content="<?= esc($meta_desc) ?>">
    <meta name="keywords" content="Zeytin Ege, Dalaman restaurant, Dalaman meyhane, Muğla meyhane, Dalaman ızgara, meyhane, rakı">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= esc(SITE_NAME) ?>">
    <meta property="og:title" content="<?= esc($meta_title) ?>">
    <meta property="og:description" content="<?= esc($meta_desc) ?>">
    <meta property="og:url" content="<?= esc(SITE_URL . $_SERVER['REQUEST_URI']) ?>">
    <meta property="og:image" content="<?= esc(SITE_URL . '/foto/mekan.jpg') ?>">

    <!-- PWA -->
    <meta name="theme-color" content="#0e211a">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/svg+xml" href="/foto/zeytin.svg">
    <link rel="apple-touch-icon" href="/foto/zeytin.svg">

    <!-- Restaurant JSON-LD -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Restaurant",
        "name": "<?= esc(SITE_NAME) ?>",
        "image": "<?= esc(SITE_URL . '/foto/mekan.jpg') ?>",
        "telephone": "+90 507 375 20 08",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Mehmet Akif Ersoy 2. Sk. No:19",
            "addressLocality": "Dalaman",
            "addressRegion": "Muğla",
            "postalCode": "48770",
            "addressCountry": "TR"
        },
        "servesCuisine": ["Türk Mutfağı", "Izgara", "Meyhane"],
        "openingHours": ["Mo-Sa 12:00-00:00"],
        "priceRange": "₺₺"
    }
    </script>

    <!-- Fontlar -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,600&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <!-- Saat bandı -->
    <div class="hours-bar">
        <div class="container hours-bar__inner">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="hours-bar__label"><?= esc(t('hours_open')) ?></span> <?= esc($data['hoursWeekdays']) ?>
            <span class="hours-bar__sep">•</span>
            <span class="hours-bar__label"><?= esc(t('hours_closed')) ?></span> <?= esc($data['hoursSunday']) ?>
        </div>
    </div>

    <!-- Kampanya şeridi (saat bandının altında, altın zemin siyah yazı) -->
    <?php if (!empty($data['promoBanner']['enabled']) && !empty($data['promoBanner']['text'])): ?>
    <div class="promo-bar" id="promoBar">
        <div class="container promo-bar__inner">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l2.4 4.9 5.6.8-4 3.9.9 5.5-4.9-2.6-4.9 2.6.9-5.5-4-3.9 5.6-.8L12 2z"/></svg>
            <span id="promoBarText"><?= esc($data['promoBanner']['text']) ?></span>
        </div>
    </div>
    <?php else: ?>
    <div class="promo-bar" id="promoBar" hidden>
        <div class="container promo-bar__inner">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l2.4 4.9 5.6.8-4 3.9.9 5.5-4.9-2.6-4.9 2.6.9-5.5-4-3.9 5.6-.8L12 2z"/></svg>
            <span id="promoBarText"></span>
        </div>
    </div>
    <?php endif; ?>

    <!-- Navbar -->
    <header class="navbar">
        <nav class="container navbar__inner">
            <a href="<?= esc(page_url('home')) ?>" class="navbar__brand">
                <span class="navbar__logo">Z</span>
                <span class="navbar__brand-text">
                    <span class="navbar__brand-name">Zeytin Ege</span>
                    <span class="navbar__brand-sub"><?= esc(t('brand_sub')) ?></span>
                </span>
            </a>

            <div class="navbar__right">
                <div class="lang-switcher">
                    <?php foreach (['tr', 'en', 'de'] as $code): ?>
                    <a href="<?= esc(lang_url($code)) ?>" class="lang-switcher__btn<?= $lang === $code ? ' is-active' : '' ?>" data-lang="<?= $code ?>"><?= strtoupper($code) ?></a>
                    <?php endforeach; ?>
                </div>

                <div class="navbar__links">
                    <a href="<?= esc(page_url('home')) ?>" class="navbar__link<?= $active('home') ?>"><?= esc(t('nav_home')) ?></a>
                    <a href="<?= esc(page_url('menu')) ?>" class="navbar__link<?= $active('menu') ?>"><?= esc(t('nav_menu')) ?></a>
                    <a href="<?= esc(page_url('contact')) ?>" class="navbar__link<?= $active('contact') ?>"><?= esc(t('nav_contact')) ?></a>
                </div>

                <button class="navbar__burger" id="navbarBurger" aria-label="menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </nav>
        <div class="navbar__mobile" id="navbarMobile">
            <div class="container">
                <a href="<?= esc(page_url('home')) ?>" class="navbar__mobile-link<?= $active('home') ?>"><?= esc(t('nav_home')) ?></a>
                <a href="<?= esc(page_url('menu')) ?>" class="navbar__mobile-link<?= $active('menu') ?>"><?= esc(t('nav_menu')) ?></a>
                <a href="<?= esc(page_url('contact')) ?>" class="navbar__mobile-link<?= $active('contact') ?>"><?= esc(t('nav_contact')) ?></a>
            </div>
        </div>
    </header>

    <main>
