<?php
/**
 * Footer situs: identitas perusahaan, navigasi, kontak, dan media sosial.
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<footer class="site-footer" id="kontak">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="footer-logo" href="<?php echo esc_url(home_url('/')); ?>">
                <img src="<?php echo esc_url(fc_logo_url()); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
            </a>
            <p class="footer-company">PT FRESH GALANG MANDIRI</p>
            <p class="footer-address">
                No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan,
                Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
            </p>
            <div class="footer-badges">
                <div>
                    <span class="footer-badge-label"><?php esc_html_e('Terdaftar di', 'fresh-consultant'); ?></span>
                    <span class="badge-pill badge-alpk3">ALPK3 <strong>INDONESIA</strong></span>
                </div>
                <div>
                    <span class="footer-badge-label"><?php esc_html_e('Tersertifikasi', 'fresh-consultant'); ?></span>
                    <span class="badge-iso">ISO<br>9001:2015</span>
                    <span class="badge-iso">ISO<br>45001:2018</span>
                </div>
            </div>
        </div>

        <div class="footer-nav">
            <h3><?php esc_html_e('Navigasi', 'fresh-consultant'); ?></h3>
            <?php
            if (has_nav_menu('footer')) {
                wp_nav_menu([
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'footer-menu',
                    'depth'          => 1,
                ]);
            } else {
                ?>
                <ul class="footer-menu">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/tentang-kami/')); ?>"><?php esc_html_e('Tentang Kami', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/kontak/')); ?>"><?php esc_html_e('Kontak', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/artikel/')); ?>"><?php esc_html_e('Artikel', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/aktivitas/')); ?>"><?php esc_html_e('Aktivitas', 'fresh-consultant'); ?></a></li>
                </ul>
                <?php
            }
            ?>
        </div>

        <div class="footer-contact">
            <h3><?php esc_html_e('Butuh bantuan?', 'fresh-consultant'); ?></h3>
            <a class="contact-item" href="tel:+622744221986">
                <span class="contact-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                </span>
                <span>
                    <strong><?php esc_html_e('Kontak', 'fresh-consultant'); ?></strong>
                    <small>(0274) 422-1986</small>
                </span>
            </a>
            <a class="contact-item" href="mailto:fresh_consultant@yahoo.com">
                <span class="contact-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                </span>
                <span>
                    <strong><?php esc_html_e('Email', 'fresh-consultant'); ?></strong>
                    <small>fresh_consultant@yahoo.com</small>
                </span>
            </a>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>Copyright <?php echo esc_html(date_i18n('Y')); ?>. PT FRESH GALANG MANDIRI</p>
        <div class="social-links">
            <a href="#" aria-label="LinkedIn"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.56V9h3.56v11.45z"/></svg></a>
            <a href="#" aria-label="Instagram"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"></circle></svg></a>
            <a href="#" aria-label="Facebook"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
            <a href="#" aria-label="YouTube"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23 12s0-3.85-.46-5.58a2.9 2.9 0 0 0-2-2C18.75 4 12 4 12 4s-6.75 0-8.54.42a2.9 2.9 0 0 0-2 2C1 8.15 1 12 1 12s0 3.85.46 5.58a2.9 2.9 0 0 0 2 2C5.25 20 12 20 12 20s6.75 0 8.54-.42a2.9 2.9 0 0 0 2-2C23 15.85 23 12 23 12zM9.75 15.5v-7L15.5 12l-5.75 3.5z"/></svg></a>
            <a href="#" aria-label="TikTok"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.3-.05.6-.03.88.05V9.4a6.33 6.33 0 0 0-1-.05A6.34 6.34 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg></a>
        </div>
    </div>
</footer>

<!-- Bottom tab bar khusus mobile -->
<nav class="bottom-tabbar" aria-label="<?php esc_attr_e('Navigasi mobile', 'fresh-consultant'); ?>">
    <a class="tab-item<?php echo is_front_page() ? ' is-active' : ''; ?>" href="<?php echo esc_url(home_url('/')); ?>">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"></path><path d="M5 9.5V21h14V9.5"></path><path d="M9.5 21v-6h5v6"></path></svg>
        <span><?php esc_html_e('Beranda', 'fresh-consultant'); ?></span>
    </a>
    <a class="tab-item<?php echo is_singular('pelatihan') ? ' is-active' : ''; ?>" href="<?php echo esc_url(home_url('/#sertifikasi')); ?>">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
        <span><?php esc_html_e('Pelatihan', 'fresh-consultant'); ?></span>
    </a>
    <button type="button" class="tab-item tab-search cp-trigger" aria-label="<?php esc_attr_e('Buka pencarian cepat', 'fresh-consultant'); ?>">
        <span class="tab-search-circle">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.5" y2="16.5"></line></svg>
        </span>
        <span><?php esc_html_e('Cari', 'fresh-consultant'); ?></span>
    </button>
    <a class="tab-item<?php echo is_page('pendaftaran') ? ' is-active' : ''; ?>" href="<?php echo esc_url(home_url('/pendaftaran/')); ?>">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
        <span><?php esc_html_e('Daftar', 'fresh-consultant'); ?></span>
    </a>
    <a class="tab-item<?php echo is_page('kontak') ? ' is-active' : ''; ?>" href="<?php echo esc_url(home_url('/kontak/')); ?>">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.13.96.36 1.9.7 2.8a2 2 0 0 1-.45 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.45c.9.34 1.84.57 2.8.7A2 2 0 0 1 22 16.9z"></path></svg>
        <span><?php esc_html_e('Kontak', 'fresh-consultant'); ?></span>
    </a>
</nav>

<div class="toast" id="fcToast" role="status" aria-live="polite"></div>

<!-- Command palette: pencarian cepat Ctrl+K -->
<div class="command-palette" id="commandPalette" hidden>
    <div class="cp-backdrop" data-cp-close></div>
    <div class="cp-panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Pencarian cepat', 'fresh-consultant'); ?>">
        <div class="cp-input-row">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.5" y2="16.5"></line></svg>
            <input type="text" id="cpInput" placeholder="<?php esc_attr_e('Cari pelatihan, halaman, atau perintah...', 'fresh-consultant'); ?>" autocomplete="off" spellcheck="false">
            <kbd>ESC</kbd>
        </div>
        <ul class="cp-list" id="cpList" role="listbox"></ul>
        <div class="cp-footer">
            <span><kbd>&uarr;</kbd><kbd>&darr;</kbd> <?php esc_html_e('navigasi', 'fresh-consultant'); ?></span>
            <span><kbd>Enter</kbd> <?php esc_html_e('buka', 'fresh-consultant'); ?></span>
            <span><kbd>Ctrl K</kbd> <?php esc_html_e('pencarian cepat', 'fresh-consultant'); ?></span>
        </div>
    </div>
</div>
<script>window.FC_PALETTE_ITEMS = <?php echo wp_json_encode(fc_command_palette_items()); ?>;</script>

<?php wp_footer(); ?>
</body>
</html>
