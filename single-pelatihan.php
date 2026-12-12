<?php
/**
 * Halaman detail pelatihan.
 *
 * Layout: hero (judul + badge + foto), strip info (tanggal/metode/kota),
 * tab navigasi anchor, konten kiri (tentang, modul accordion, persyaratan,
 * fasilitas, training method, jadwal) dan form pendaftaran sticky di kanan.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $post_id = get_the_ID();

    $tanggal      = get_post_meta($post_id, '_fc_tanggal', true);
    $kota         = get_post_meta($post_id, '_fc_kota', true);
    $metode_label = get_post_meta($post_id, '_fc_metode_label', true);
    $badge        = get_post_meta($post_id, '_fc_badge', true);
    $modul        = fc_parse_modul(get_post_meta($post_id, '_fc_modul', true));
    $persyaratan  = fc_lines_to_array(get_post_meta($post_id, '_fc_persyaratan', true));
    $fasilitas    = fc_lines_to_array(get_post_meta($post_id, '_fc_fasilitas', true));
    $method       = fc_lines_to_array(get_post_meta($post_id, '_fc_method', true));
    $jadwal       = fc_parse_jadwal(get_post_meta($post_id, '_fc_jadwal', true));

    $check_icon = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>';
    ?>

    <main>
        <section class="detail-hero">
            <div class="container">
                <a class="back-link" href="<?php echo esc_url(home_url('/#sertifikasi')); ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                    <?php esc_html_e('Kembali ke Program Pelatihan', 'fresh-consultant'); ?>
                </a>
            </div>
            <div class="container detail-hero-grid">
                <div class="detail-hero-text">
                    <h1 class="detail-title reveal"><?php the_title(); ?></h1>
                    <?php if ($badge) : ?>
                        <p class="detail-badge reveal">
                            <?php echo $check_icon; // phpcs:ignore WordPress.Security.EscapeOutput -- ikon SVG statis ?>
                            <span><?php echo esc_html($badge); ?></span>
                        </p>
                    <?php endif; ?>
                    <a href="#form-pendaftaran" class="btn btn-primary reveal"><?php esc_html_e('Daftar Pelatihan Sekarang', 'fresh-consultant'); ?></a>
                </div>
                <div class="detail-hero-media reveal">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('fc-hero', ['alt' => get_the_title()]); ?>
                    <?php else : ?>
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/detail-hero.jpg'); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="detail-strip">
            <div class="container detail-strip-grid">
                <div class="strip-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <span><?php echo esc_html($tanggal ?: '-'); ?></span>
                </div>
                <div class="strip-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                    <span><?php echo esc_html($metode_label ?: fc_first_term_name($post_id, 'metode_pelatihan', '-')); ?></span>
                </div>
                <div class="strip-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    <span><?php echo esc_html($kota ?: fc_first_term_name($post_id, 'lokasi_pelatihan', '-')); ?></span>
                </div>
            </div>
        </section>

        <nav class="detail-tabs" id="detailTabs" aria-label="<?php esc_attr_e('Navigasi detail pelatihan', 'fresh-consultant'); ?>">
            <div class="container detail-tabs-inner">
                <a href="#overview" class="is-active"><?php esc_html_e('Overview', 'fresh-consultant'); ?></a>
                <?php if ($modul) : ?><a href="#kurikulum"><?php esc_html_e('Kurikulum', 'fresh-consultant'); ?></a><?php endif; ?>
                <?php if ($persyaratan) : ?><a href="#persyaratan"><?php esc_html_e('Persyaratan', 'fresh-consultant'); ?></a><?php endif; ?>
                <?php if ($fasilitas) : ?><a href="#fasilitas"><?php esc_html_e('Fasilitas', 'fresh-consultant'); ?></a><?php endif; ?>
                <?php if ($method) : ?><a href="#training-method"><?php esc_html_e('Training Method', 'fresh-consultant'); ?></a><?php endif; ?>
                <?php if ($jadwal) : ?><a href="#jadwal"><?php esc_html_e('Jadwal', 'fresh-consultant'); ?></a><?php endif; ?>
            </div>
        </nav>

        <section class="detail-body">
            <div class="container detail-grid">
                <div class="detail-content">
                    <div class="detail-section" id="overview">
                        <h2><?php esc_html_e('Tentang Pelatihan', 'fresh-consultant'); ?></h2>
                        <div class="detail-text">
                            <?php the_content(); ?>
                        </div>
                    </div>

                    <?php if ($modul) : ?>
                        <div class="detail-section" id="kurikulum">
                            <h2><?php esc_html_e('Modul yang Dipelajari', 'fresh-consultant'); ?></h2>
                            <div class="accordion">
                                <?php foreach ($modul as $index => $group) : ?>
                                    <div class="accordion-item<?php echo $index === 0 ? ' is-open' : ''; ?>">
                                        <button class="accordion-head" type="button" aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                                            <span><?php echo esc_html($group['title']); ?></span>
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                        </button>
                                        <div class="accordion-panel">
                                            <ul class="check-list">
                                                <?php foreach ($group['items'] as $item) : ?>
                                                    <li><?php echo $check_icon; ?><span><?php echo esc_html($item); ?></span></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                    $list_sections = [
                        'persyaratan'     => [__('Persyaratan Peserta', 'fresh-consultant'), $persyaratan],
                        'fasilitas'       => [__('Fasilitas', 'fresh-consultant'), $fasilitas],
                        'training-method' => [__('Training Method', 'fresh-consultant'), $method],
                    ];
                    foreach ($list_sections as $id => $section) :
                        [$heading, $items] = $section;
                        if (!$items) {
                            continue;
                        }
                        ?>
                        <div class="detail-section" id="<?php echo esc_attr($id); ?>">
                            <h2><?php echo esc_html($heading); ?></h2>
                            <div class="info-card">
                                <ul class="check-list">
                                    <?php foreach ($items as $item) : ?>
                                        <li><?php echo $check_icon; ?><span><?php echo esc_html($item); ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if ($jadwal) : ?>
                        <div class="detail-section" id="jadwal">
                            <h2><?php esc_html_e('Jadwal Pelatihan Tersedia', 'fresh-consultant'); ?></h2>
                            <div class="schedule-table-wrap">
                                <table class="schedule-table">
                                    <thead>
                                        <tr>
                                            <th><?php esc_html_e('Tanggal', 'fresh-consultant'); ?></th>
                                            <th><?php esc_html_e('Tempat', 'fresh-consultant'); ?></th>
                                            <th><?php esc_html_e('Kota', 'fresh-consultant'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($jadwal as $row) : ?>
                                            <tr>
                                                <td><strong><?php echo esc_html($row['tanggal']); ?></strong></td>
                                                <td><?php echo esc_html($row['tempat']); ?></td>
                                                <td><?php echo esc_html($row['kota']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <aside class="detail-aside">
                    <form class="register-card" id="form-pendaftaran" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" novalidate>
                        <input type="hidden" name="action" value="fc_daftar">
                        <input type="hidden" name="sumber" value="Form Detail Pelatihan">
                        <?php wp_nonce_field('fc_daftar', 'fc_nonce'); ?>
                        <input type="text" name="fc_website" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

                        <div class="form-field">
                            <label for="nama_lengkap"><?php esc_html_e('Nama Lengkap', 'fresh-consultant'); ?> <span class="required">*</span></label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="<?php esc_attr_e('Masukkan nama lengkap Anda', 'fresh-consultant'); ?>" required>
                            <small class="field-error"></small>
                        </div>
                        <div class="form-field">
                            <label for="nama_perusahaan"><?php esc_html_e('Nama Perusahaan', 'fresh-consultant'); ?></label>
                            <input type="text" id="nama_perusahaan" name="nama_perusahaan" placeholder="<?php esc_attr_e('Masukkan nama perusahaan', 'fresh-consultant'); ?>">
                            <small class="field-error"></small>
                        </div>
                        <div class="form-field">
                            <label for="email"><?php esc_html_e('Email', 'fresh-consultant'); ?> <span class="required">*</span></label>
                            <input type="email" id="email" name="email" placeholder="<?php esc_attr_e('Masukkan email Anda', 'fresh-consultant'); ?>" required>
                            <small class="field-error"></small>
                        </div>
                        <div class="form-field">
                            <label for="no_hp"><?php esc_html_e('No Hp', 'fresh-consultant'); ?> <span class="required">*</span></label>
                            <input type="tel" id="no_hp" name="no_hp" placeholder="<?php esc_attr_e('Masukkan nomor HP Anda', 'fresh-consultant'); ?>" required>
                            <small class="field-error"></small>
                        </div>
                        <div class="form-field">
                            <label for="judul_pelatihan"><?php esc_html_e('Judul Pelatihan', 'fresh-consultant'); ?> <span class="required">*</span></label>
                            <input type="text" id="judul_pelatihan" name="judul_pelatihan" value="<?php echo esc_attr(get_the_title()); ?>" placeholder="<?php esc_attr_e('Masukkan judul pelatihan', 'fresh-consultant'); ?>" required>
                            <small class="field-error"></small>
                        </div>
                        <div class="form-field">
                            <label for="pesan"><?php esc_html_e('Pesan', 'fresh-consultant'); ?> <span class="required">*</span></label>
                            <input type="text" id="pesan" name="pesan" placeholder="<?php esc_attr_e('Tulis pesan Anda', 'fresh-consultant'); ?>" required>
                            <small class="field-error"></small>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block"><?php esc_html_e('Daftar Pelatihan Sekarang', 'fresh-consultant'); ?></button>
                    </form>
                </aside>
            </div>
        </section>

        <?php
        $related = new WP_Query([
            'post_type'      => 'pelatihan',
            'post_status'    => 'publish',
            'posts_per_page' => 3,
            'post__not_in'   => [$post_id],
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
        if ($related->have_posts()) :
            ?>
            <section class="related-section">
                <div class="container">
                    <h2 class="section-title reveal"><?php esc_html_e('Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant'); ?></h2>
                    <div class="training-grid">
                        <?php
                        while ($related->have_posts()) {
                            $related->the_post();
                            get_template_part('template-parts/card', 'pelatihan');
                        }
                        wp_reset_postdata();
                        ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <?php
endwhile;

get_footer();
