<?php
/**
 * Konten demo otomatis.
 *
 * Saat tema pertama kali diaktifkan, file ini membuat:
 * - term taksonomi (jenis, kategori, metode, lokasi)
 * - contoh data pelatihan (sertifikasi & non-sertifikasi)
 * - halaman Tentang Kami, Artikel, Aktivitas, Kontak, Pendaftaran
 * - menu utama & menu footer
 *
 * Hanya berjalan sekali (ditandai option "fc_demo_seeded") dan tidak
 * menimpa konten yang sudah ada. Hapus option tersebut di database
 * jika ingin menjalankan ulang seeding.
 */

if (!defined('ABSPATH')) {
    exit;
}

function fc_seed_demo_content()
{
    if (get_option('fc_demo_seeded')) {
        return;
    }

    // --- Term taksonomi ---
    $terms = [
        'jenis_pelatihan'    => ['Sertifikasi', 'Non Sertifikasi'],
        'kategori_pelatihan' => ['K3 & Safety'],
        'metode_pelatihan'   => ['Online', 'Offline'],
        'lokasi_pelatihan'   => ['Yogyakarta'],
    ];
    foreach ($terms as $taxonomy => $names) {
        foreach ($names as $name) {
            if (!term_exists($name, $taxonomy)) {
                wp_insert_term($name, $taxonomy);
            }
        }
    }

    // --- Gambar unggulan contoh dari aset tema ---
    $attachment_id = fc_seed_attachment();

    // --- Data pelatihan sertifikasi ---
    $sertifikasi = [
        'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
        'Pelatihan Ahli K3 Umum',
        'Pelatihan Ahli K3 Listrik',
        'Pelatihan Operator Crane Kelas III',
        'Pelatihan Petugas P3K di Tempat Kerja',
        'Pelatihan Ahli K3 Kimia',
        'Pelatihan Teknisi K3 Perancah',
        'Pelatihan Auditor SMK3',
        'Pelatihan Ahli K3 Kebakaran',
        'Pelatihan Operator Forklift',
        'Pelatihan Ahli K3 Konstruksi',
        'Pelatihan Petugas Peran Kebakaran Kelas D',
    ];

    $non_sertifikasi = [
        'Awareness ISO 45001:2018',
        'Defensive Driving Training',
        'Basic Safety Training',
        'Lockout Tagout (LOTO) Training',
        'Working at Height Awareness',
        'Confined Space Entry Training',
        'HSE Induction',
        'First Aid Dasar',
        'Safety Leadership Training',
    ];

    foreach ($sertifikasi as $index => $title) {
        fc_seed_pelatihan($title, 'Sertifikasi', $attachment_id, $index === 0);
    }
    foreach ($non_sertifikasi as $title) {
        fc_seed_pelatihan($title, 'Non Sertifikasi', $attachment_id, false);
    }

    // --- Halaman statis ---
    $pages = [
        'tentang-kami' => [
            'Tentang Kami',
            '<p>FRESH Consultant (PT Fresh Galang Mandiri) adalah lembaga pelatihan dan konsultasi Keselamatan dan Kesehatan Kerja (K3) yang terdaftar di ALPK3 Indonesia dan tersertifikasi ISO. Kami menyelenggarakan pelatihan sertifikasi KEMNAKER RI dan pelatihan non-sertifikasi untuk perusahaan di seluruh Indonesia.</p><p>Berbasis di Yogyakarta, kami membantu perusahaan membangun budaya kerja yang aman melalui pelatihan yang praktis, instruktur berpengalaman, dan kurikulum yang sesuai regulasi.</p>',
            '',
        ],
        'artikel' => [
            'Artikel',
            '<p>Kumpulan artikel seputar keselamatan dan kesehatan kerja, regulasi K3 terbaru, dan tips membangun budaya safety di perusahaan Anda.</p>',
            '',
        ],
        'aktivitas' => [
            'Aktivitas',
            '<p>Dokumentasi kegiatan pelatihan, seminar, dan pendampingan K3 yang telah kami selenggarakan bersama klien dari berbagai industri.</p>',
            '',
        ],
        'kontak' => [
            'Kontak',
            '<p><strong>PT FRESH GALANG MANDIRI</strong></p><p>No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162</p><p>Telepon: (0274) 422-1986<br>Email: fresh_consultant@yahoo.com</p><p>Untuk pendaftaran pelatihan, silakan gunakan halaman <a href="' . esc_url(home_url('/pendaftaran/')) . '">Pendaftaran Pelatihan</a>.</p>',
            '',
        ],
        'pendaftaran' => [
            'Pendaftaran Pelatihan',
            '',
            'page-pendaftaran.php',
        ],
    ];

    $page_ids = [];
    foreach ($pages as $slug => $page) {
        [$title, $content, $template] = $page;
        $existing = get_page_by_path($slug);
        if ($existing) {
            $page_ids[$slug] = $existing->ID;
            continue;
        }
        $page_id = wp_insert_post([
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_content' => $content,
        ]);
        if ($page_id && !is_wp_error($page_id)) {
            $page_ids[$slug] = $page_id;
            if ($template) {
                update_post_meta($page_id, '_wp_page_template', $template);
            }
        }
    }

    fc_seed_menus($page_ids);

    update_option('fc_demo_seeded', 1);
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'fc_seed_demo_content');

/**
 * Salin gambar contoh dari folder tema ke Media Library.
 */
function fc_seed_attachment()
{
    $file = get_template_directory() . '/assets/img/detail-hero.jpg';
    if (!file_exists($file)) {
        return 0;
    }

    $upload = wp_upload_bits('detail-hero.jpg', null, file_get_contents($file)); // phpcs:ignore WordPress.WP.AlternativeFunctions -- membaca aset tema lokal
    if (!empty($upload['error'])) {
        return 0;
    }

    $attachment_id = wp_insert_attachment([
        'post_mime_type' => 'image/jpeg',
        'post_title'     => 'Pelatihan K3 FRESH Consultant',
        'post_status'    => 'inherit',
    ], $upload['file']);

    if (!$attachment_id || is_wp_error($attachment_id)) {
        return 0;
    }

    require_once ABSPATH . 'wp-admin/includes/image.php';
    wp_update_attachment_metadata($attachment_id, wp_generate_attachment_metadata($attachment_id, $upload['file']));

    return $attachment_id;
}

/**
 * Buat satu post pelatihan contoh beserta term dan meta-nya.
 * Post pertama (TKBT) diisi data lengkap sesuai desain.
 */
function fc_seed_pelatihan($title, $jenis, $attachment_id, $is_featured_detail)
{
    if (get_page_by_path(sanitize_title($title), OBJECT, 'pelatihan')) {
        return;
    }

    if ($is_featured_detail) {
        $content = '<p>Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja dari tangga, perancah dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan yang lebih di mana orang dituntut untuk bekerja di ketinggian. Contohnya termasuk bekerja pada atap dan di atas tangki, lubang dan struktur. Bahkan mengubah lampu langit-langit di kantor melibatkan bekerja di ketinggian. Pelatihan Kesadaran &ldquo;Bekerja di Ketinggian&rdquo; dirancang untuk menyediakan personil dengan kemampuan untuk mengenali potensi cedera serius saat bekerja di ketinggian dan menentukan metode yang aman yang tersedia untuk meminimalkan risiko. Mengurangi kecelakaan di tempat kerja adalah praktik manajemen yang baik. Bukan hanya tidak membuat tenaga kerja Anda bahagia, tetapi Anda akan menghemat uang melalui meningkatkan output dan mengurangi risiko denda dan klaim kompensasi. Aktivitas kerja banyak yang melibatkan bekerja di ketinggian. Pelatihan ini dirancang untuk membekali pekerja dengan pengetahuan dan keterampilan untuk bekerja dengan aman dalam setiap situasi ketinggian.</p>';
    } else {
        $content = '<p>Pelatihan ' . esc_html($title) . ' dirancang untuk membekali peserta dengan pengetahuan dan keterampilan praktis sesuai regulasi K3 yang berlaku. Materi disampaikan oleh instruktur berpengalaman dengan kombinasi teori, diskusi, dan studi kasus dari lapangan.</p><p>Peserta yang lulus evaluasi akan mendapatkan sertifikat resmi. Hubungi kami untuk jadwal dan penawaran in-house training bagi perusahaan Anda.</p>';
    }

    $post_id = wp_insert_post([
        'post_type'    => 'pelatihan',
        'post_status'  => 'publish',
        'post_title'   => $title,
        'post_content' => $content,
    ]);

    if (!$post_id || is_wp_error($post_id)) {
        return;
    }

    wp_set_object_terms($post_id, $jenis, 'jenis_pelatihan');
    wp_set_object_terms($post_id, 'K3 & Safety', 'kategori_pelatihan');
    wp_set_object_terms($post_id, $is_featured_detail ? 'Offline' : 'Online', 'metode_pelatihan');
    wp_set_object_terms($post_id, 'Yogyakarta', 'lokasi_pelatihan');

    if ($attachment_id) {
        set_post_thumbnail($post_id, $attachment_id);
    }

    if ($is_featured_detail) {
        $meta = [
            '_fc_tanggal'      => '2 - 4 September 2026',
            '_fc_kota'         => 'Yogyakarta',
            '_fc_metode_label' => 'Tatap Muka (Offline)',
            '_fc_badge'        => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
            '_fc_modul'        => "# Kelompok Dasar\nPeraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)\n# Kelompok Inti\nKarakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)\nAlat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)\nPrinsip Penerapan Faktor Jatuh (1JP)\nTeori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)\nTeori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring (1JP)\nTeori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)\n# Kelompok Penunjang\nTeori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)",
            '_fc_persyaratan'  => "Berpendidikan sekurang-kurangnya berpendidikan SD\nBerbadan sehat\nBerkelakuan baik\nBekerja penuh di instansi yang bersangkutan",
            '_fc_fasilitas'    => "Training Kit\nHandout\nSertifikat\n1x Makan Siang & 2x Coffee Break\nSouvenir",
            '_fc_method'       => "Pre Test\nPresentation\nDiscussion\nCase Study\nPost Test\nEvaluation",
            '_fc_jadwal'       => '12 - 16 Agustus 2026 | - | Yogyakarta',
        ];
    } else {
        $meta = [
            '_fc_tanggal'      => '12 September 2026',
            '_fc_kota'         => 'Yogyakarta',
            '_fc_metode_label' => 'Online',
            '_fc_badge'        => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
            '_fc_modul'        => "# Kelompok Dasar\nPeraturan Perundang-Undangan K3 (2JP)\n# Kelompok Inti\nMateri Inti Pelatihan (4JP)\nPraktik dan Studi Kasus (2JP)",
            '_fc_persyaratan'  => "Berbadan sehat\nBerkelakuan baik\nBekerja penuh di instansi yang bersangkutan",
            '_fc_fasilitas'    => "Training Kit\nHandout\nSertifikat\nSouvenir",
            '_fc_method'       => "Pre Test\nPresentation\nDiscussion\nPost Test\nEvaluation",
            '_fc_jadwal'       => '12 September 2026 | Online | Yogyakarta',
        ];
    }

    foreach ($meta as $key => $value) {
        update_post_meta($post_id, $key, $value);
    }
}

/**
 * Buat menu utama & footer lalu pasang ke lokasi menu tema.
 */
function fc_seed_menus($page_ids)
{
    $locations = get_theme_mod('nav_menu_locations', []);

    // Menu utama.
    $menu_name = 'Menu Utama';
    $menu = wp_get_nav_menu_object($menu_name);
    if (!$menu) {
        $menu_id = wp_create_nav_menu($menu_name);
        if (!is_wp_error($menu_id)) {
            wp_update_nav_menu_item($menu_id, 0, [
                'menu-item-title'  => 'Beranda',
                'menu-item-url'    => home_url('/'),
                'menu-item-status' => 'publish',
            ]);
            if (!empty($page_ids['tentang-kami'])) {
                wp_update_nav_menu_item($menu_id, 0, [
                    'menu-item-title'     => 'Tentang Kami',
                    'menu-item-object'    => 'page',
                    'menu-item-object-id' => $page_ids['tentang-kami'],
                    'menu-item-type'      => 'post_type',
                    'menu-item-status'    => 'publish',
                ]);
            }
            $pelatihan_item = wp_update_nav_menu_item($menu_id, 0, [
                'menu-item-title'  => 'Pelatihan',
                'menu-item-url'    => home_url('/#sertifikasi'),
                'menu-item-status' => 'publish',
            ]);
            wp_update_nav_menu_item($menu_id, 0, [
                'menu-item-title'     => 'Sertifikasi',
                'menu-item-url'       => home_url('/#sertifikasi'),
                'menu-item-status'    => 'publish',
                'menu-item-parent-id' => $pelatihan_item,
            ]);
            wp_update_nav_menu_item($menu_id, 0, [
                'menu-item-title'     => 'Non Sertifikasi',
                'menu-item-url'       => home_url('/#non-sertifikasi'),
                'menu-item-status'    => 'publish',
                'menu-item-parent-id' => $pelatihan_item,
            ]);
            if (!empty($page_ids['pendaftaran'])) {
                wp_update_nav_menu_item($menu_id, 0, [
                    'menu-item-title'     => 'Pendaftaran Pelatihan',
                    'menu-item-object'    => 'page',
                    'menu-item-object-id' => $page_ids['pendaftaran'],
                    'menu-item-type'      => 'post_type',
                    'menu-item-status'    => 'publish',
                    'menu-item-parent-id' => $pelatihan_item,
                ]);
            }
            foreach (['artikel' => 'Artikel', 'aktivitas' => 'Aktivitas', 'kontak' => 'Kontak'] as $slug => $label) {
                if (!empty($page_ids[$slug])) {
                    wp_update_nav_menu_item($menu_id, 0, [
                        'menu-item-title'     => $label,
                        'menu-item-object'    => 'page',
                        'menu-item-object-id' => $page_ids[$slug],
                        'menu-item-type'      => 'post_type',
                        'menu-item-status'    => 'publish',
                    ]);
                }
            }
            $locations['primary'] = $menu_id;
        }
    }

    // Menu footer.
    $footer_name = 'Menu Footer';
    $footer_menu = wp_get_nav_menu_object($footer_name);
    if (!$footer_menu) {
        $footer_id = wp_create_nav_menu($footer_name);
        if (!is_wp_error($footer_id)) {
            wp_update_nav_menu_item($footer_id, 0, [
                'menu-item-title'  => 'Beranda',
                'menu-item-url'    => home_url('/'),
                'menu-item-status' => 'publish',
            ]);
            foreach (['tentang-kami' => 'Tentang Kami', 'kontak' => 'Kontak', 'artikel' => 'Artikel', 'aktivitas' => 'Aktivitas'] as $slug => $label) {
                if (!empty($page_ids[$slug])) {
                    wp_update_nav_menu_item($footer_id, 0, [
                        'menu-item-title'     => $label,
                        'menu-item-object'    => 'page',
                        'menu-item-object-id' => $page_ids[$slug],
                        'menu-item-type'      => 'post_type',
                        'menu-item-status'    => 'publish',
                    ]);
                }
            }
            $locations['footer'] = $footer_id;
        }
    }

    set_theme_mod('nav_menu_locations', $locations);
}
