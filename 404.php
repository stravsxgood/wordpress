<?php
/**
 * Halaman 404.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="page-wrap">
    <div class="container page-container not-found">
        <p class="not-found-code">404</p>
        <h1 class="page-title"><?php esc_html_e('Halaman tidak ditemukan', 'fresh-consultant'); ?></h1>
        <p><?php esc_html_e('Halaman yang Anda cari mungkin sudah dipindahkan atau tidak tersedia.', 'fresh-consultant'); ?></p>
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Kembali ke Beranda', 'fresh-consultant'); ?></a>
    </div>
</main>

<?php
get_footer();
