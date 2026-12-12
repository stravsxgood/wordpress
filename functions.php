<?php
/**
 * Fresh Consultant theme functions.
 *
 * Struktur file:
 * - functions.php        : setup tema, enqueue aset, CPT & taksonomi
 * - inc/meta-box.php     : field tambahan (meta box) untuk post type Pelatihan
 * - inc/form-handler.php : proses submit form pendaftaran -> tersimpan di WP Admin
 * - inc/seed.php         : konten demo otomatis saat tema pertama diaktifkan
 */

if (!defined('ABSPATH')) {
    exit;
}

define('FC_VERSION', '1.0.1');

/**
 * Setup dasar tema.
 */
function fc_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => __('Menu Utama', 'fresh-consultant'),
        'footer'  => __('Menu Footer', 'fresh-consultant'),
    ]);

    // Ukuran gambar kartu pelatihan & hero detail.
    add_image_size('fc-card', 480, 360, true);
    add_image_size('fc-hero', 1200, 900, true);
}
add_action('after_setup_theme', 'fc_setup');

/**
 * Enqueue CSS & JS.
 */
function fc_enqueue_assets()
{
    wp_enqueue_style(
        'fc-fonts',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap',
        [],
        null
    );
    wp_enqueue_style(
        'fc-main',
        get_template_directory_uri() . '/assets/css/main.css',
        ['fc-fonts'],
        FC_VERSION
    );
    wp_enqueue_script(
        'fc-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        FC_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'fc_enqueue_assets');

/**
 * Custom Post Type: Pelatihan.
 */
function fc_register_post_types()
{
    register_post_type('pelatihan', [
        'labels' => [
            'name'          => __('Pelatihan', 'fresh-consultant'),
            'singular_name' => __('Pelatihan', 'fresh-consultant'),
            'add_new_item'  => __('Tambah Pelatihan', 'fresh-consultant'),
            'edit_item'     => __('Edit Pelatihan', 'fresh-consultant'),
        ],
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-welcome-learn-more',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
        'rewrite'      => ['slug' => 'pelatihan'],
        'show_in_rest' => true,
    ]);

    // Pendaftaran yang masuk dari form. Tidak tampil di frontend,
    // hanya bisa dilihat admin di WP Admin > Pendaftaran.
    register_post_type('pendaftaran', [
        'labels' => [
            'name'          => __('Pendaftaran', 'fresh-consultant'),
            'singular_name' => __('Pendaftaran', 'fresh-consultant'),
        ],
        'public'       => false,
        'show_ui'      => true,
        'menu_icon'    => 'dashicons-clipboard',
        'supports'     => ['title'],
        'show_in_rest' => false,
    ]);
}
add_action('init', 'fc_register_post_types');

/**
 * Taksonomi untuk filter pelatihan.
 */
function fc_register_taxonomies()
{
    $taxonomies = [
        'jenis_pelatihan'    => __('Jenis Pelatihan', 'fresh-consultant'),
        'kategori_pelatihan' => __('Kategori Pelatihan', 'fresh-consultant'),
        'metode_pelatihan'   => __('Metode Pelatihan', 'fresh-consultant'),
        'lokasi_pelatihan'   => __('Lokasi Pelatihan', 'fresh-consultant'),
    ];

    foreach ($taxonomies as $slug => $label) {
        register_taxonomy($slug, 'pelatihan', [
            'labels'            => ['name' => $label, 'singular_name' => $label],
            'public'            => true,
            'hierarchical'      => true,
            'show_admin_column' => true,
            'rewrite'           => ['slug' => str_replace('_pelatihan', '', $slug)],
            'show_in_rest'      => true,
        ]);
    }
}
add_action('init', 'fc_register_taxonomies');

/**
 * Ambil label term pertama dari sebuah taksonomi untuk sebuah post.
 */
function fc_first_term_name($post_id, $taxonomy, $fallback = '')
{
    $terms = get_the_terms($post_id, $taxonomy);
    if ($terms && !is_wp_error($terms)) {
        return $terms[0]->name;
    }
    return $fallback;
}

/**
 * URL logo: pakai custom logo jika diatur, kalau tidak pakai logo bawaan tema.
 */
function fc_logo_url()
{
    $custom_logo_id = get_theme_mod('custom_logo');
    if ($custom_logo_id) {
        $src = wp_get_attachment_image_src($custom_logo_id, 'full');
        if ($src) {
            return $src[0];
        }
    }
    return get_template_directory_uri() . '/assets/img/logo.png';
}

require get_template_directory() . '/inc/meta-box.php';
require get_template_directory() . '/inc/form-handler.php';
require get_template_directory() . '/inc/seed.php';

/**
 * Item untuk command palette (pencarian cepat Ctrl+K):
 * semua pelatihan + halaman/aksi cepat.
 */
function fc_command_palette_items()
{
    $items = [];

    $pelatihan = get_posts([
        'post_type'      => 'pelatihan',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ]);
    foreach ($pelatihan as $post) {
        $kategori = get_the_terms($post, 'kategori_pelatihan');
        $jenis    = get_the_terms($post, 'jenis_pelatihan');
        $items[]  = [
            'title' => get_the_title($post),
            'hint'  => trim(($jenis && !is_wp_error($jenis) ? $jenis[0]->name : '') . ' · ' . ($kategori && !is_wp_error($kategori) ? $kategori[0]->name : ''), ' ·'),
            'url'   => get_permalink($post),
            'group' => __('Pelatihan', 'fresh-consultant'),
        ];
    }

    $pages = [
        [__('Beranda', 'fresh-consultant'), home_url('/')],
        [__('Program Pelatihan', 'fresh-consultant'), home_url('/#sertifikasi')],
        [__('Pendaftaran Pelatihan', 'fresh-consultant'), home_url('/pendaftaran/')],
        [__('Tentang Kami', 'fresh-consultant'), home_url('/tentang-kami/')],
        [__('Artikel', 'fresh-consultant'), home_url('/artikel/')],
        [__('Aktivitas', 'fresh-consultant'), home_url('/aktivitas/')],
        [__('Kontak', 'fresh-consultant'), home_url('/kontak/')],
        [__('Lihat pelatihan Sertifikasi', 'fresh-consultant'), home_url('/?sertifikasi=sertifikasi#sertifikasi')],
        [__('Lihat pelatihan Non Sertifikasi', 'fresh-consultant'), home_url('/?sertifikasi=non-sertifikasi#sertifikasi')],
    ];
    foreach ($pages as $page) {
        $items[] = [
            'title' => $page[0],
            'hint'  => __('Halaman', 'fresh-consultant'),
            'url'   => $page[1],
            'group' => __('Navigasi', 'fresh-consultant'),
        ];
    }

    return $items;
}
