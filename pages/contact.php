<?php $meta_title = t('contact_title') . ' | ' . SITE_NAME; $meta_desc = t('contact_sub'); ?>
<!-- SAYFA BAŞLIĞI -->
<section class="page-hero">
    <div class="page-hero__bg" style="background-image:url('/foto/mekan.jpg')"></div>
    <div class="page-hero__overlay"></div>
    <div class="container page-hero__content">
        <p class="hero__welcome"><?= esc(t('contact_kicker')) ?></p>
        <h1 class="page-hero__title"><?= esc(t('contact_title')) ?></h1>
        <p class="page-hero__sub"><?= esc(t('contact_sub')) ?></p>
    </div>
</section>

<!-- İLETİŞİM -->
<section class="section">
    <div class="container contact">
        <div class="contact__info">
            <div class="info-card">
                <span class="info-card__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2l2 5-2 1a1 1 0 00-.5.7 16 16 0 005.8 5.8 1 1 0 00.7-.5l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z"/></svg>
                </span>
                <div>
                    <p class="info-card__label"><?= esc(t('contact_phone')) ?></p>
                    <a href="tel:<?= esc(preg_replace('/\s+/', '', $data['phone'])) ?>" class="info-card__value"><?= esc($data['phone']) ?></a>
                </div>
            </div>
            <div class="info-card">
                <span class="info-card__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20s-7-5.5-7-10a7 7 0 1114 0c0 4.5-7 10-7 10zm0-7a3 3 0 100-6 3 3 0 000 6z"/></svg>
                </span>
                <div>
                    <p class="info-card__label"><?= esc(t('contact_address')) ?></p>
                    <p class="info-card__value"><?= esc($data['address']) ?></p>
                </div>
            </div>
            <div class="info-card">
                <span class="info-card__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <div>
                    <p class="info-card__label"><?= esc(t('contact_hours')) ?></p>
                    <p class="info-card__value"><?= esc(t('contact_weekdays')) ?>: <?= esc($data['hoursWeekdays']) ?> · <?= esc(t('contact_sunday')) ?>: <?= esc($data['hoursSunday']) ?></p>
                </div>
            </div>

            <!-- HARİTA -->
            <div class="contact__map">
                <iframe title="<?= esc(t('contact_location')) ?>" src="https://maps.google.com/maps?q=<?= esc(urlencode($data['mapsQuery'])) ?>&z=15&output=embed" loading="lazy" allowfullscreen></iframe>
            </div>
        </div>

        <!-- WHATSAPP REZERVASYON -->
        <div class="contact__wa">
            <div class="wa-card">
                <h2 class="wa-card__title"><?= esc(t('contact_wa_title')) ?></h2>
                <p class="wa-card__desc"><?= esc(t('contact_wa_desc')) ?></p>
                <form id="waForm" class="wa-form">
                    <div class="wa-form__field wa-form__field--full">
                        <label for="waName"><?= esc(t('contact_wa_name')) ?></label>
                        <input type="text" id="waName" class="input">
                    </div>
                    <div class="wa-form__field">
                        <label for="waDate"><?= esc(t('contact_wa_date')) ?></label>
                        <input type="date" id="waDate" class="input">
                    </div>
                    <div class="wa-form__field">
                        <label for="waTime"><?= esc(t('contact_wa_time')) ?></label>
                        <input type="time" id="waTime" class="input">
                    </div>
                    <div class="wa-form__field">
                        <label for="waGuests"><?= esc(t('contact_wa_guests')) ?></label>
                        <input type="number" id="waGuests" class="input" min="1" max="50" value="2">
                    </div>
                    <div class="wa-form__field wa-form__field--full">
                        <label for="waNote"><?= esc(t('contact_wa_note')) ?></label>
                        <textarea id="waNote" class="input" rows="2"></textarea>
                    </div>
                    <p class="form-error" id="waError" hidden></p>
                    <button type="submit" class="btn btn-wa btn-lg wa-form__full"><?= esc(t('contact_wa_send')) ?></button>
                </form>
            </div>
        </div>
    </div>
</section>
