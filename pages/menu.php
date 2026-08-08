<?php $meta_title = t('menu_page_title') . ' | ' . SITE_NAME; $meta_desc = t('menu_page_sub'); ?>
<!-- SAYFA BAŞLIĞI -->
<section class="page-hero">
    <div class="page-hero__bg" style="background-image:url('/foto/izgara.jpg')"></div>
    <div class="page-hero__overlay"></div>
    <div class="container page-hero__content">
        <p class="hero__welcome"><?= esc(t('menu_page_kicker')) ?></p>
        <h1 class="page-hero__title"><?= esc(t('menu_page_title')) ?></h1>
        <p class="page-hero__sub"><?= esc(t('menu_page_sub')) ?></p>
        <div class="menu-search">
            <svg class="menu-search__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
            <input type="search" id="menuSearch" class="menu-search__input" data-i18n-ph="menu_search" placeholder="<?= esc(t('menu_search')) ?>">
        </div>
    </div>
</section>

<!-- MENÜ -->
<section class="section menu">
    <div class="container">
        <div class="menu-tabs" id="menuTabs" role="tablist"></div>
        <div class="menu-content" id="menuContent"></div>
        <p class="menu-note"><?= esc(t('menu_page_kicker')) ?> — <a href="tel:<?= esc(preg_replace('/\s+/', '', $data['phone'])) ?>"><?= esc($data['phone']) ?></a></p>
    </div>
</section>
