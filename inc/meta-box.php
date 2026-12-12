<?php
/**
 * Meta box "Detail Pelatihan" di editor post type Pelatihan.
 *
 * Field yang disediakan:
 * - Tanggal tampil, kota, label metode, teks badge sertifikat
 * - Modul yang dipelajari (format: baris diawali "#" = judul kelompok,
 *   baris lain = item modul)
 * - Persyaratan peserta, fasilitas, training method (satu item per baris)
 * - Jadwal tersedia (format per baris: Tanggal | Tempat | Kota)
 */

if (!defined('ABSPATH')) {
    exit;
}

function fc_add_meta_box()
{
    add_meta_box(
        'fc_detail_pelatihan',
        __('Detail Pelatihan', 'fresh-consultant'),
        'fc_render_meta_box',
        'pelatihan',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fc_add_meta_box');

function fc_render_meta_box($post)
{
    wp_nonce_field('fc_save_meta', 'fc_meta_nonce');

    $fields = [
        '_fc_tanggal'     => ['Tanggal tampil', 'Contoh: 2 - 4 September 2026', 'text'],
        '_fc_kota'        => ['Kota', 'Contoh: Yogyakarta', 'text'],
        '_fc_metode_label' => ['Label metode', 'Contoh: Tatap Muka (Offline)', 'text'],
        '_fc_badge'       => ['Teks badge sertifikat', 'Contoh: Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)', 'text'],
        '_fc_modul'       => ['Modul yang dipelajari', "Baris diawali # adalah judul kelompok, baris berikutnya item modul.\nContoh:\n# Kelompok Dasar\nPeraturan Perundang-Undangan K3 (2JP)", 'textarea'],
        '_fc_persyaratan' => ['Persyaratan peserta', 'Satu persyaratan per baris.', 'textarea'],
        '_fc_fasilitas'   => ['Fasilitas', 'Satu fasilitas per baris.', 'textarea'],
        '_fc_method'      => ['Training method', 'Satu metode per baris.', 'textarea'],
        '_fc_jadwal'      => ['Jadwal pelatihan tersedia', "Satu jadwal per baris dengan format: Tanggal | Tempat | Kota\nContoh: 12 - 16 Agustus 2026 | - | Yogyakarta", 'textarea'],
    ];

    foreach ($fields as $key => $field) {
        [$label, $hint, $type] = $field;
        $value = get_post_meta($post->ID, $key, true);
        echo '<p><label for="' . esc_attr($key) . '"><strong>' . esc_html($label) . '</strong></label><br>';
        if ($type === 'textarea') {
            echo '<textarea id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" rows="5" class="widefat">' . esc_textarea($value) . '</textarea>';
        } else {
            echo '<input type="text" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '" class="widefat">';
        }
        echo '<span class="description">' . nl2br(esc_html($hint)) . '</span></p>';
    }
}

function fc_save_meta($post_id)
{
    if (!isset($_POST['fc_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fc_meta_nonce'])), 'fc_save_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $keys = ['_fc_tanggal', '_fc_kota', '_fc_metode_label', '_fc_badge', '_fc_modul', '_fc_persyaratan', '_fc_fasilitas', '_fc_method', '_fc_jadwal'];
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, sanitize_textarea_field(wp_unslash($_POST[$key])));
        }
    }
}
add_action('save_post_pelatihan', 'fc_save_meta');

/**
 * Ubah teks multi-baris menjadi array item (baris kosong dibuang).
 */
function fc_lines_to_array($text)
{
    if (!$text) {
        return [];
    }
    $lines = array_map('trim', explode("\n", $text));
    return array_values(array_filter($lines, function ($line) {
        return $line !== '';
    }));
}

/**
 * Parse field modul menjadi kelompok-kelompok accordion.
 * Baris diawali "#" membuka kelompok baru.
 *
 * @return array<int, array{title:string, items:string[]}>
 */
function fc_parse_modul($text)
{
    $groups = [];
    $current = null;

    foreach (fc_lines_to_array($text) as $line) {
        if (strpos($line, '#') === 0) {
            if ($current !== null) {
                $groups[] = $current;
            }
            $current = ['title' => trim(ltrim($line, '# ')), 'items' => []];
        } else {
            if ($current === null) {
                $current = ['title' => __('Materi Pelatihan', 'fresh-consultant'), 'items' => []];
            }
            $current['items'][] = $line;
        }
    }
    if ($current !== null) {
        $groups[] = $current;
    }
    return $groups;
}

/**
 * Parse field jadwal: "Tanggal | Tempat | Kota" per baris.
 */
function fc_parse_jadwal($text)
{
    $rows = [];
    foreach (fc_lines_to_array($text) as $line) {
        $parts = array_map('trim', explode('|', $line));
        $rows[] = [
            'tanggal' => $parts[0] ?? '',
            'tempat'  => $parts[1] ?? '-',
            'kota'    => $parts[2] ?? '',
        ];
    }
    return $rows;
}
