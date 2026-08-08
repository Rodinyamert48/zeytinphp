    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer__grid">
            <div class="footer__col">
                <div class="footer__brand">
                    <span class="footer__logo">Z</span>
                    <div>
                        <p class="footer__name">Zeytin Ege</p>
                        <p class="footer__sub"><?= esc(t('brand_sub')) ?></p>
                    </div>
                </div>
                <p class="footer__desc"><?= esc(t('footer_desc')) ?></p>
                <button class="footer__lock" id="footerLockBtn" aria-label="<?= esc(t('admin_login_title')) ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </button>
            </div>
            <div class="footer__col">
                <h4 class="footer__heading"><?= esc(t('footer_quick')) ?></h4>
                <ul class="footer__links">
                    <li><a href="<?= esc(page_url('home')) ?>"><?= esc(t('nav_home')) ?></a></li>
                    <li><a href="<?= esc(page_url('menu')) ?>"><?= esc(t('nav_menu')) ?></a></li>
                    <li><a href="<?= esc(page_url('contact')) ?>"><?= esc(t('nav_contact')) ?></a></li>
                </ul>
            </div>
            <div class="footer__col">
                <h4 class="footer__heading"><?= esc(t('footer_contact')) ?></h4>
                <ul class="footer__links">
                    <li><a href="tel:<?= esc(preg_replace('/\s+/', '', $data['phone'])) ?>"><?= esc($data['phone']) ?></a></li>
                    <li><?= esc($data['address']) ?></li>
                    <li><?= esc(t('contact_weekdays')) ?>: <?= esc($data['hoursWeekdays']) ?></li>
                </ul>
            </div>
        </div>
        <div class="footer__bottom">
            © <?= date('Y') ?> Zeytin Ege <?= esc(t('brand_sub')) ?>. <?= esc(t('footer_rights')) ?>
        </div>

        <!-- Kilit / Yönetici modalı -->
        <div class="modal" id="adminModal" hidden>
            <div class="modal__backdrop" data-close-modal></div>
            <div class="modal__card">
                <div class="modal__icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <h3 class="modal__title" data-i18n="admin_login_title"><?= esc(t('admin_login_title')) ?></h3>
                <p class="modal__desc" data-i18n="admin_login_desc"><?= esc(t('admin_login_desc')) ?></p>
                <form id="adminLockForm">
                    <input type="password" id="adminLockPass" class="input" data-i18n-ph="admin_password" placeholder="<?= esc(t('admin_password')) ?>" autofocus>
                    <p class="form-error" id="adminLockError" hidden></p>
                    <button type="submit" class="btn btn-primary btn-block" id="adminLockBtn"><?= esc(t('admin_login')) ?></button>
                </form>
                <button class="modal__cancel" data-close-modal><?= esc(t('admin_cancel')) ?></button>
            </div>
        </div>
    </footer>

    <!-- KVKK Çerez Banner -->
    <div class="cookie-banner" id="cookieBanner" hidden>
        <div class="cookie-banner__icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-5a5 5 0 000 10 5 5 0 000-10z"/></svg>
        </div>
        <div>
            <p class="cookie-banner__title" data-i18n="cookie_title"><?= esc(t('cookie_title')) ?></p>
            <p class="cookie-banner__desc" data-i18n="cookie_desc"><?= esc(t('cookie_desc')) ?></p>
            <button class="btn btn-primary btn-sm" id="cookieAccept" data-i18n="cookie_accept"><?= esc(t('cookie_accept')) ?></button>
        </div>
    </div>

    <script>
        window.__SITE_DATA__ = <?= json_encode($data, JSON_UNESCAPED_UNICODE) ?>;
        window.__LANG__ = '<?= esc($lang) ?>';
        window.__T__ = <?= json_encode($GLOBALS['LANG'][$lang], JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="/assets/js/main.js" defer></script>
</body>
</html>
