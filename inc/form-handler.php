<?php
/**
 * Proses submit form pendaftaran (form di halaman detail pelatihan
 * dan form multi-step di halaman Pendaftaran).
 *
 * Alur: form POST ke admin-post.php -> validasi server -> simpan sebagai
 * post type "pendaftaran" -> redirect kembali dengan ?status=sukses|gagal
 * yang dibaca JavaScript untuk menampilkan notifikasi toast.
 */

if (!defined('ABSPATH')) {
    exit;
}

function fc_handle_pendaftaran()
{
    $redirect = wp_get_referer() ? wp_get_referer() : home_url('/');

    // Nonce check.
    if (!isset($_POST['fc_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fc_nonce'])), 'fc_daftar')) {
        wp_safe_redirect(add_query_arg('status', 'gagal', $redirect));
        exit;
    }

    // Honeypot anti-spam: field tersembunyi harus kosong.
    if (!empty($_POST['fc_website'])) {
        wp_safe_redirect(add_query_arg('status', 'gagal', $redirect));
        exit;
    }

    $data = [
        'nama_lengkap'    => sanitize_text_field(wp_unslash($_POST['nama_lengkap'] ?? '')),
        'nama_perusahaan' => sanitize_text_field(wp_unslash($_POST['nama_perusahaan'] ?? '')),
        'email'           => sanitize_email(wp_unslash($_POST['email'] ?? '')),
        'no_hp'           => sanitize_text_field(wp_unslash($_POST['no_hp'] ?? '')),
        'judul_pelatihan' => sanitize_text_field(wp_unslash($_POST['judul_pelatihan'] ?? '')),
        'jumlah_peserta'  => sanitize_text_field(wp_unslash($_POST['jumlah_peserta'] ?? '')),
        'jabatan'         => sanitize_text_field(wp_unslash($_POST['jabatan'] ?? '')),
        'tanggal'         => sanitize_text_field(wp_unslash($_POST['tanggal'] ?? '')),
        'metode'          => sanitize_text_field(wp_unslash($_POST['metode'] ?? '')),
        'pesan'           => sanitize_textarea_field(wp_unslash($_POST['pesan'] ?? '')),
        'sumber'          => sanitize_text_field(wp_unslash($_POST['sumber'] ?? '')),
    ];

    // Validasi wajib di sisi server (validasi JS hanya untuk kenyamanan).
    // Nomor HP dicek dari jumlah digitnya saja, jadi format 0812-3456-7890,
    // +62 812 3456 7890, maupun 081234567890 semuanya diterima.
    $phone_digits = preg_replace('/\D+/', '', $data['no_hp']);
    $valid = $data['nama_lengkap'] !== ''
        && $data['judul_pelatihan'] !== ''
        && is_email($data['email'])
        && strlen($phone_digits) >= 9
        && strlen($phone_digits) <= 15;

    if (!$valid) {
        wp_safe_redirect(add_query_arg('status', 'gagal', $redirect));
        exit;
    }

    $post_id = wp_insert_post([
        'post_type'   => 'pendaftaran',
        'post_status' => 'publish',
        'post_title'  => sprintf(
            '%s — %s (%s)',
            $data['nama_lengkap'],
            $data['judul_pelatihan'],
            date_i18n('d M Y H:i')
        ),
    ]);

    if (is_wp_error($post_id) || !$post_id) {
        wp_safe_redirect(add_query_arg('status', 'gagal', $redirect));
        exit;
    }

    foreach ($data as $key => $value) {
        update_post_meta($post_id, '_fc_' . $key, $value);
    }

    wp_safe_redirect(add_query_arg('status', 'sukses', $redirect));
    exit;
}
add_action('admin_post_fc_daftar', 'fc_handle_pendaftaran');
add_action('admin_post_nopriv_fc_daftar', 'fc_handle_pendaftaran');

/**
 * Tampilkan detail pendaftaran di layar edit WP Admin (read-only ringkasan).
 */
function fc_pendaftaran_meta_box()
{
    add_meta_box(
        'fc_pendaftaran_detail',
        __('Detail Pendaftaran', 'fresh-consultant'),
        'fc_render_pendaftaran_detail',
        'pendaftaran',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fc_pendaftaran_meta_box');

function fc_render_pendaftaran_detail($post)
{
    $labels = [
        'nama_lengkap'    => 'Nama Lengkap',
        'nama_perusahaan' => 'Nama Perusahaan',
        'email'           => 'Email',
        'no_hp'           => 'No HP',
        'judul_pelatihan' => 'Judul Pelatihan',
        'jumlah_peserta'  => 'Jumlah Peserta',
        'jabatan'         => 'Jabatan',
        'tanggal'         => 'Tanggal yang Diinginkan',
        'metode'          => 'Metode Pelaksanaan',
        'pesan'           => 'Pesan',
        'sumber'          => 'Sumber Form',
    ];

    echo '<table class="widefat striped"><tbody>';
    foreach ($labels as $key => $label) {
        $value = get_post_meta($post->ID, '_fc_' . $key, true);
        if ($value === '') {
            continue;
        }
        echo '<tr><th style="width:220px;text-align:left">' . esc_html($label) . '</th><td>' . esc_html($value) . '</td></tr>';
    }
    echo '</tbody></table>';
}
