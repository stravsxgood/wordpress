<?php
/**
 * Halaman depan: Program Pelatihan.
 *
 * Berisi hero, pencarian + filter, lalu dua section daftar pelatihan
 * (Sertifikasi dan Non Sertifikasi) yang diambil dari Custom Post Type
 * "pelatihan" berdasarkan taksonomi jenis_pelatihan.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

// --- Ambil parameter pencarian & filter dari URL ---
$cari        = isset($_GET['cari']) ? sanitize_text_field(wp_unslash($_GET['cari'])) : '';
$f_kategori  = isset($_GET['kategori']) ? sanitize_text_field(wp_unslash($_GET['kategori'])) : '';
$f_metode    = isset($_GET['metode']) ? sanitize_text_field(wp_unslash($_GET['metode'])) : '';
$f_jenis     = isset($_GET['sertifikasi']) ? sanitize_text_field(wp_unslash($_GET['sertifikasi'])) : '';
$f_lokasi    = isset($_GET['lokasi']) ? sanitize_text_field(wp_unslash($_GET['lokasi'])) : '';
$f_urutkan   = isset($_GET['urutkan']) ? sanitize_text_field(wp_unslash($_GET['urutkan'])) : 'terbaru';
$halaman     = isset($_GET['halaman']) ? max(1, absint($_GET['halaman'])) : 1;
$halaman_non = isset($_GET['halaman_non']) ? max(1, absint($_GET['halaman_non'])) : 1;

/**
 * Bangun argumen WP_Query untuk satu section (sertifikasi / non-sertifikasi).
 */
function fc_listing_query_args($jenis_slug, $paged, $cari, $f_kategori, $f_metode, $f_lokasi, $f_urutkan)
{
    $tax_query = [
        [
            'taxonomy' => 'jenis_pelatihan',
            'field'    => 'slug',
            'terms'    => $jenis_slug,
        ],
    ];
    if ($f_kategori) {
        $tax_query[] = ['taxonomy' => 'kategori_pelatihan', 'field' => 'slug', 'terms' => $f_kategori];
    }
    if ($f_metode) {
        $tax_query[] = ['taxonomy' => 'metode_pelatihan', 'field' => 'slug', 'terms' => $f_metode];
    }
    if ($f_lokasi) {
        $tax_query[] = ['taxonomy' => 'lokasi_pelatihan', 'field' => 'slug', 'terms' => $f_lokasi];
    }

    $orderby = 'date';
    $order   = 'DESC';
    if ($f_urutkan === 'terlama') {
        $order = 'ASC';
    } elseif ($f_urutkan === 'judul') {
        $orderby = 'title';
        $order   = 'ASC';
    }

    return [
        'post_type'      => 'pelatihan',
        'post_status'    => 'publish',
        'posts_per_page' => 9,
        'paged'          => $paged,
        's'              => $cari,
        'tax_query'      => $tax_query,
        'orderby'        => $orderby,
        'order'          => $order,
    ];
}

/**
 * Render pagination sederhana yang mempertahankan parameter filter.
 */
function fc_render_pagination($query, $current, $param, $anchor)
{
    $total = (int) $query->max_num_pages;
    if ($total < 2) {
        return;
    }
    $base_params = $_GET;
    echo '<nav class="pagination" aria-label="Navigasi halaman">';
    if ($current > 1) {
        $base_params[$param] = $current - 1;
        echo '<a class="page-btn page-btn--nav" href="' . esc_url(add_query_arg($base_params, home_url('/')) . $anchor) . '" aria-label="Halaman sebelumnya">&lsaquo;</a>';
    }
    for ($i = 1; $i <= $total; $i++) {
        if ($i === $current) {
            echo '<span class="page-btn is-active" aria-current="page">' . esc_html($i) . '</span>';
        } else {
            $base_params[$param] = $i;
            echo '<a class="page-btn" href="' . esc_url(add_query_arg($base_params, home_url('/')) . $anchor) . '">' . esc_html($i) . '</a>';
        }
    }
    if ($current < $total) {
        $base_params[$param] = $current + 1;
        echo '<a class="page-btn page-btn--nav" href="' . esc_url(add_query_arg($base_params, home_url('/')) . $anchor) . '" aria-label="Halaman berikutnya">&rsaquo;</a>';
    }
    echo '</nav>';
}

/**
 * Render satu section daftar pelatihan.
 */
function fc_render_section($title, $jenis_slug, $paged, $param, $anchor, $filters)
{
    $query = new WP_Query(fc_listing_query_args(
        $jenis_slug,
        $paged,
        $filters['cari'],
        $filters['kategori'],
        $filters['metode'],
        $filters['lokasi'],
        $filters['urutkan']
    ));
    ?>
    <div class="container">
        <h2 class="section-title reveal"><?php echo esc_html($title); ?></h2>
        <?php if ($query->have_posts()) : ?>
            <div class="training-grid">
                <?php
                while ($query->have_posts()) {
                    $query->the_post();
                    get_template_part('template-parts/card', 'pelatihan');
                }
                wp_reset_postdata();
                ?>
            </div>
            <?php fc_render_pagination($query, $paged, $param, $anchor); ?>
        <?php else : ?>
            <p class="empty-state"><?php esc_html_e('Belum ada pelatihan yang cocok dengan pencarian/filter Anda. Coba ubah kata kunci atau reset filter.', 'fresh-consultant'); ?></p>
        <?php endif; ?>
    </div>
    <?php
}

$filters = [
    'cari'     => $cari,
    'kategori' => $f_kategori,
    'metode'   => $f_metode,
    'lokasi'   => $f_lokasi,
    'urutkan'  => $f_urutkan,
];

$term_options = function ($taxonomy) {
    return get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false]);
};
?>

<main>
    <section class="hero" id="heroSlider">
        <div class="hero-slides" aria-hidden="true">
            <div class="hero-slide is-active" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/img/hero-listing.jpg'); ?>')"></div>
            <div class="hero-slide" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/img/detail-hero.jpg'); ?>')"></div>
            <div class="hero-slide" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/img/pendaftaran-person.jpg'); ?>')"></div>
        </div>
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <p class="hero-eyebrow reveal"><?php esc_html_e('Program Pelatihan', 'fresh-consultant'); ?></p>
            <h1 class="hero-title reveal">
                <?php esc_html_e('Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant'); ?>
            </h1>
        </div>
        <div class="hero-dots" role="tablist" aria-label="<?php esc_attr_e('Pilih slide hero', 'fresh-consultant'); ?>"></div>
    </section>

    <section class="listing-tools">
        <div class="container">
            <form class="filter-form" action="<?php echo esc_url(home_url('/')); ?>" method="get" role="search">
                <?php if ($cari !== '') : ?>
                    <input type="hidden" name="cari" value="<?php echo esc_attr($cari); ?>">
                <?php endif; ?>
                <div class="filter-row">
                    <select name="kategori" aria-label="<?php esc_attr_e('Kategori', 'fresh-consultant'); ?>">
                        <option value=""><?php esc_html_e('Kategori', 'fresh-consultant'); ?></option>
                        <?php foreach ($term_options('kategori_pelatihan') as $term) : ?>
                            <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($f_kategori, $term->slug); ?>><?php echo esc_html($term->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="metode" aria-label="<?php esc_attr_e('Metode', 'fresh-consultant'); ?>">
                        <option value=""><?php esc_html_e('Metode', 'fresh-consultant'); ?></option>
                        <?php foreach ($term_options('metode_pelatihan') as $term) : ?>
                            <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($f_metode, $term->slug); ?>><?php echo esc_html($term->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="sertifikasi" aria-label="<?php esc_attr_e('Sertifikasi', 'fresh-consultant'); ?>">
                        <option value="" <?php selected($f_jenis, ''); ?>><?php esc_html_e('Semua', 'fresh-consultant'); ?></option>
                        <option value="sertifikasi" <?php selected($f_jenis, 'sertifikasi'); ?>><?php esc_html_e('Sertifikasi', 'fresh-consultant'); ?></option>
                        <option value="non-sertifikasi" <?php selected($f_jenis, 'non-sertifikasi'); ?>><?php esc_html_e('Non Sertifikasi', 'fresh-consultant'); ?></option>
                    </select>
                    <select name="lokasi" aria-label="<?php esc_attr_e('Lokasi', 'fresh-consultant'); ?>">
                        <option value=""><?php esc_html_e('Lokasi', 'fresh-consultant'); ?></option>
                        <?php foreach ($term_options('lokasi_pelatihan') as $term) : ?>
                            <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($f_lokasi, $term->slug); ?>><?php echo esc_html($term->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="urutkan" aria-label="<?php esc_attr_e('Urutkan', 'fresh-consultant'); ?>">
                        <option value="terbaru" <?php selected($f_urutkan, 'terbaru'); ?>><?php esc_html_e('Urutkan: Terbaru', 'fresh-consultant'); ?></option>
                        <option value="terlama" <?php selected($f_urutkan, 'terlama'); ?>><?php esc_html_e('Urutkan: Terlama', 'fresh-consultant'); ?></option>
                        <option value="judul" <?php selected($f_urutkan, 'judul'); ?>><?php esc_html_e('Urutkan: Judul A-Z', 'fresh-consultant'); ?></option>
                    </select>
                    <?php if ($cari || $f_kategori || $f_metode || $f_jenis || $f_lokasi) : ?>
                        <a class="filter-reset" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Reset filter', 'fresh-consultant'); ?></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </section>

    <?php if ($f_jenis !== 'non-sertifikasi') : ?>
        <section class="listing-section" id="sertifikasi">
            <?php fc_render_section(__('Sertifikasi', 'fresh-consultant'), 'sertifikasi', $halaman, 'halaman', '#sertifikasi', $filters); ?>
        </section>
    <?php endif; ?>

    <?php if ($f_jenis !== 'sertifikasi') : ?>
        <section class="listing-section listing-section--alt" id="non-sertifikasi">
            <?php fc_render_section(__('Non Sertifikasi', 'fresh-consultant'), 'non-sertifikasi', $halaman_non, 'halaman_non', '#non-sertifikasi', $filters); ?>
        </section>
    <?php endif; ?>
</main>

<?php
get_footer();
