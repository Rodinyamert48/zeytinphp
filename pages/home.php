<?php
$featured = [];
foreach ($data['categories'] as $cat) {
    foreach ($cat['items'] as $item) {
        if (count($featured) < 3) {
            $item['catId'] = $cat['id'];
            $item['catTitle'] = $cat['title'];
            $item['catTitleEn'] = $cat['titleEn'] ?? '';
            $item['catTitleDe'] = $cat['titleDe'] ?? '';
            $featured[] = $item;
        }
    }
}
?>

<!-- HERO -->
<section class="hero">
    <div class="hero__bg" style="background-image:url('/foto/hero.jpg')"></div>
    <div class="hero__overlay"></div>
    <div class="container hero__content">
        <p class="hero__welcome"><?= esc(t('hero_welcome')) ?></p>
        <h1 class="hero__title">
            Zeytin Ege
            <span class="hero__tagline"><?= esc(t('hero_tagline')) ?></span>
        </h1>
        <p class="hero__desc"><?= esc(t('hero_desc')) ?></p>
        <div class="hero__actions">
            <a href="/?page=menu" class="btn btn-gold btn-lg"><?= esc(t('hero_menu_cta')) ?></a>
            <a href="/?page=contact" class="btn btn-outline btn-lg"><?= esc(t('hero_reserve_cta')) ?></a>
        </div>
    </div>
    <a href="#about" class="hero__scroll" aria-label="scroll">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7-7-7m14-8l-7 7-7-7"/></svg>
    </a>
</section>

<!-- HAKKIMIZDA -->
<section class="section" id="about">
    <div class="container about">
        <div class="about__media reveal">
            <div class="about__frame"></div>
            <img src="/foto/mekan.jpg" alt="Zeytin Ege" class="about__img">
            <div class="about__badge">
                <span class="about__badge-num">10+</span>
                <span class="about__badge-text"><?= esc(t('about_years')) ?></span>
            </div>
        </div>
        <div class="about__body reveal">
            <p class="section-kicker"><?= esc(t('about_kicker')) ?></p>
            <h2 class="section-title"><?= esc(t('about_title_a')) ?> <em><?= esc(t('about_title_b')) ?></em> <?= esc(t('about_title_c')) ?></h2>
            <p class="about__p"><?= esc(t('about_p1')) ?></p>
            <p class="about__p"><?= esc(t('about_p2')) ?></p>
            <ul class="about__values">
                <li class="about__value">
                    <span class="about__value-icon">🔥</span>
                    <div><strong><?= esc(t('value_1_t')) ?></strong><p><?= esc(t('value_1_d')) ?></p></div>
                </li>
                <li class="about__value">
                    <span class="about__value-icon">🥂</span>
                    <div><strong><?= esc(t('value_2_t')) ?></strong><p><?= esc(t('value_2_d')) ?></p></div>
                </li>
                <li class="about__value">
                    <span class="about__value-icon">🕰️</span>
                    <div><strong><?= esc(t('value_3_t')) ?></strong><p><?= esc(t('value_3_d')) ?></p></div>
                </li>
            </ul>
        </div>
    </div>
</section>

<!-- ÖNE ÇIKAN YEMEKLER -->
<section class="section section--dark" id="featured">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="section-kicker section-kicker--gold"><?= esc(t('featured_kicker')) ?></p>
                <h2 class="section-title section-title--light"><?= esc(t('featured_title')) ?></h2>
            </div>
            <a href="/?page=menu" class="btn btn-outline-gold"><?= esc(t('menu_all')) ?> →</a>
        </div>
        <div class="featured-grid">
            <?php foreach ($featured as $f): ?>
            <a href="/?page=menu#<?= esc($f['catId']) ?>" class="featured-card reveal">
                <div class="featured-card__img-wrap">
                    <img src="<?= esc($f['image'] ?: '/foto/izgara.jpg') ?>" alt="<?= esc($f['name']) ?>" class="featured-card__img" loading="lazy">
                </div>
                <div class="featured-card__body">
                    <p class="featured-card__cat"><?= esc($f['catTitle']) ?></p>
                    <h3 class="featured-card__name"><?= esc($f['name']) ?></h3>
                    <?php if ($f['desc'] !== ''): ?><p class="featured-card__desc"><?= esc($f['desc']) ?></p><?php endif; ?>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- GALERİ -->
<section class="section" id="gallery">
    <div class="container">
        <div class="section-head section-head--center">
            <p class="section-kicker"><?= esc(t('gallery_kicker')) ?></p>
            <h2 class="section-title"><?= esc(t('gallery_title')) ?></h2>
        </div>
        <div class="gallery">
            <figure class="gallery__item reveal"><img src="/foto/izgara.jpg" alt="Izgara" loading="lazy"></figure>
            <figure class="gallery__item reveal"><img src="/foto/raki.jpg" alt="Rakı" loading="lazy"></figure>
            <figure class="gallery__item reveal"><img src="/foto/mekan.jpg" alt="Mekan" loading="lazy"></figure>
            <figure class="gallery__item reveal"><img src="/foto/tatli.jpg" alt="Tatlı" loading="lazy"></figure>
        </div>
    </div>
</section>

<!-- YORUMLAR -->
<section class="section section--dark" id="reviews">
    <div class="container">
        <div class="section-head section-head--center">
            <p class="section-kicker section-kicker--gold"><?= esc(t('reviews_kicker')) ?></p>
            <h2 class="section-title section-title--light"><?= esc(t('reviews_title')) ?></h2>
        </div>
        <div class="reviews">
            <?php for ($i = 1; $i <= 3; $i++): ?>
            <figure class="review reveal">
                <div class="review__stars" aria-label="5 yıldız">
                    <?php for ($s = 0; $s < 5; $s++): ?><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.3 6.9.8-5.1 4.7 1.4 6.8L12 17.2l-6.1 3.4 1.4-6.8L2.2 9.1l6.9-.8L12 2z"/></svg><?php endfor; ?>
                </div>
                <blockquote class="review__text"><?= esc(t('review_' . $i)) ?></blockquote>
                <figcaption class="review__name">— <?= esc(t('review_' . $i . '_name')) ?></figcaption>
            </figure>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- REZERVASYON CTA -->
<section class="cta">
    <div class="cta__bg" style="background-image:url('/foto/raki.jpg')"></div>
    <div class="cta__overlay"></div>
    <div class="container cta__content">
        <p class="section-kicker section-kicker--gold"><?= esc(t('cta_kicker')) ?></p>
        <h2 class="cta__title"><?= esc(t('cta_title_a')) ?> <em><?= esc(t('cta_title_b')) ?></em></h2>
        <p class="cta__desc"><?= esc(t('cta_desc')) ?></p>
        <div class="cta__actions">
            <a href="/?page=contact" class="btn btn-gold btn-lg"><?= esc(t('cta_reserve')) ?></a>
            <a href="tel:<?= esc(preg_replace('/\s+/', '', $data['phone'])) ?>" class="btn btn-outline btn-lg"><?= esc($data['phone']) ?></a>
        </div>
    </div>
</section>
