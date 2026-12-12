<?php
/**
 * Kartu pelatihan (dipakai di halaman Program Pelatihan dan
 * section "Pelatihan yang Mungkin Anda Butuhkan").
 */

if (!defined('ABSPATH')) {
    exit;
}

$post_id  = get_the_ID();
$metode   = fc_first_term_name($post_id, 'metode_pelatihan', 'Online');
$kategori = fc_first_term_name($post_id, 'kategori_pelatihan', 'K3 & Safety');
$kota     = get_post_meta($post_id, '_fc_kota', true);
if (!$kota) {
    $kota = fc_first_term_name($post_id, 'lokasi_pelatihan', 'Yogyakarta');
}
$tanggal = get_post_meta($post_id, '_fc_tanggal', true);
?>
<article class="training-card reveal">
    <a class="training-card-thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('fc-card', ['alt' => get_the_title()]); ?>
        <?php else : ?>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/detail-hero.jpg'); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
        <?php endif; ?>
        <span class="training-card-badge"><?php echo esc_html($metode); ?></span>
    </a>
    <div class="training-card-body">
        <h3 class="training-card-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>
        <p class="training-card-meta"><?php echo esc_html($kategori); ?> &nbsp;|&nbsp; <?php echo esc_html($kota); ?></p>
        <?php if ($tanggal) : ?>
            <p class="training-card-date">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <?php echo esc_html($tanggal); ?>
            </p>
        <?php endif; ?>
    </div>
</article>
