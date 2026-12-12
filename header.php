<?php
/**
 * Header situs.
 * Di halaman depan header transparan menimpa hero, di halaman lain
 * header putih solid. Saat di-scroll, header transparan berubah solid
 * (diatur di assets/js/main.js).
 */

if (!defined('ABSPATH')) {
    exit;
}

$is_transparent = is_front_page();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class($is_transparent ? 'has-transparent-header' : ''); ?>>
<?php wp_body_open(); ?>

<header class="site-header<?php echo $is_transparent ? ' site-header--transparent' : ''; ?>" id="siteHeader">
    <div class="container header-inner">
        <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
            <img src="<?php echo esc_url(fc_logo_url()); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="<?php esc_attr_e('Buka menu', 'fresh-consultant'); ?>" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" id="mainNav" aria-label="<?php esc_attr_e('Navigasi utama', 'fresh-consultant'); ?>">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'nav-list',
                    'depth'          => 2,
                ]);
            } else {
                // Menu bawaan jika admin belum mengatur menu di WP Admin.
                ?>
                <ul class="nav-list">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/tentang-kami/')); ?>"><?php esc_html_e('Tentang Kami', 'fresh-consultant'); ?></a></li>
                    <li class="menu-item-has-children">
                        <a href="<?php echo esc_url(home_url('/#sertifikasi')); ?>"><?php esc_html_e('Pelatihan', 'fresh-consultant'); ?></a>
                        <ul class="sub-menu">
                            <li><a href="<?php echo esc_url(home_url('/#sertifikasi')); ?>"><?php esc_html_e('Sertifikasi', 'fresh-consultant'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/#non-sertifikasi')); ?>"><?php esc_html_e('Non Sertifikasi', 'fresh-consultant'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/pendaftaran/')); ?>"><?php esc_html_e('Pendaftaran Pelatihan', 'fresh-consultant'); ?></a></li>
                        </ul>
                    </li>
                    <li><a href="<?php echo esc_url(home_url('/artikel/')); ?>"><?php esc_html_e('Artikel', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/aktivitas/')); ?>"><?php esc_html_e('Aktivitas', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/kontak/')); ?>"><?php esc_html_e('Kontak', 'fresh-consultant'); ?></a></li>
                </ul>
                <?php
            }
            ?>
        </nav>

        <div class="header-actions">
            <button class="search-toggle cp-trigger" type="button" aria-label="<?php esc_attr_e('Buka pencarian cepat (Ctrl+K)', 'fresh-consultant'); ?>" title="Ctrl+K">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.5" y2="16.5"></line></svg>
            </button>
            <a class="btn btn-primary btn-header" href="<?php echo esc_url(home_url('/kontak/')); ?>"><?php esc_html_e('Hubungi Kami', 'fresh-consultant'); ?></a>
        </div>
    </div>

</header>
