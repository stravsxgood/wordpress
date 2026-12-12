<?php
/**
 * Template Name: Pendaftaran Pelatihan
 *
 * Halaman pendaftaran multi-step (3 langkah):
 * 1. Informasi Pelatihan  2. Data Penanggung Jawab  3. Konfirmasi
 * Navigasi langkah + validasi per langkah diatur di assets/js/main.js,
 * submit akhir diproses inc/form-handler.php.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="register-page">
    <div class="container">
        <a class="back-link" href="<?php echo esc_url(home_url('/')); ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <?php esc_html_e('Kembali ke Beranda', 'fresh-consultant'); ?>
        </a>
        <div class="register-layout reveal">
            <aside class="register-panel">
                <div class="register-panel-text">
                    <h1><?php esc_html_e('Pendaftaran Pelatihan', 'fresh-consultant'); ?></h1>
                    <p><?php esc_html_e('Lengkapi data secara bertahap', 'fresh-consultant'); ?></p>
                </div>
                <img class="register-panel-img" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/pendaftaran-person.jpg'); ?>" alt="<?php esc_attr_e('Peserta pelatihan K3', 'fresh-consultant'); ?>">
            </aside>

            <section class="register-form-wrap">
                <h2><?php esc_html_e('Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant'); ?></h2>

                <div class="step-progress" aria-hidden="true">
                    <span class="step-bar is-active"></span>
                    <span class="step-bar"></span>
                    <span class="step-bar"></span>
                </div>
                <div class="step-meta">
                    <span id="stepCounter"><?php esc_html_e('Langkah 1 dari 3', 'fresh-consultant'); ?></span>
                    <span id="stepLabel"><?php esc_html_e('Kebutuhan Pelatihan', 'fresh-consultant'); ?></span>
                </div>

                <form id="multiStepForm" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" novalidate>
                    <input type="hidden" name="action" value="fc_daftar">
                    <input type="hidden" name="sumber" value="Form Pendaftaran Multi-step">
                    <?php wp_nonce_field('fc_daftar', 'fc_nonce'); ?>
                    <input type="text" name="fc_website" class="honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

                    <!-- Langkah 1: Informasi Pelatihan -->
                    <fieldset class="form-step is-active" data-step="1">
                        <legend class="form-step-title"><?php esc_html_e('Informasi Pelatihan', 'fresh-consultant'); ?></legend>
                        <div class="form-grid-2">
                            <div class="form-field">
                                <label for="judul_pelatihan"><?php esc_html_e('Judul Pelatihan', 'fresh-consultant'); ?> <span class="required">*</span></label>
                                <input type="text" id="judul_pelatihan" name="judul_pelatihan" placeholder="<?php esc_attr_e('Masukkan judul pelatihan', 'fresh-consultant'); ?>" required>
                                <small class="field-error"></small>
                            </div>
                            <div class="form-field">
                                <label for="jumlah_peserta"><?php esc_html_e('Jumlah Peserta', 'fresh-consultant'); ?></label>
                                <input type="text" id="jumlah_peserta" name="jumlah_peserta" placeholder="<?php esc_attr_e('Contoh : 10 Peserta', 'fresh-consultant'); ?>">
                                <small class="field-error"></small>
                            </div>
                        </div>
                        <div class="form-field">
                            <label for="nama_perusahaan"><?php esc_html_e('Nama Perusahaan', 'fresh-consultant'); ?> <span class="required">*</span></label>
                            <input type="text" id="nama_perusahaan" name="nama_perusahaan" placeholder="<?php esc_attr_e('Masukkan nama perusahaan', 'fresh-consultant'); ?>" required>
                            <small class="field-error"></small>
                        </div>
                    </fieldset>

                    <!-- Langkah 2: Data Penanggung Jawab -->
                    <fieldset class="form-step" data-step="2">
                        <legend class="form-step-title"><?php esc_html_e('Data Penanggung Jawab', 'fresh-consultant'); ?></legend>
                        <div class="form-grid-2">
                            <div class="form-field">
                                <label for="nama_lengkap"><?php esc_html_e('Nama Lengkap', 'fresh-consultant'); ?> <span class="required">*</span></label>
                                <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="<?php esc_attr_e('Masukkan nama lengkap Anda', 'fresh-consultant'); ?>" required>
                                <small class="field-error"></small>
                            </div>
                            <div class="form-field">
                                <label for="jabatan"><?php esc_html_e('Jabatan', 'fresh-consultant'); ?></label>
                                <input type="text" id="jabatan" name="jabatan" placeholder="<?php esc_attr_e('Contoh : HRD / HSE Officer', 'fresh-consultant'); ?>">
                                <small class="field-error"></small>
                            </div>
                        </div>
                        <div class="form-grid-2">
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
                        </div>
                    </fieldset>

                    <!-- Langkah 3: Konfirmasi -->
                    <fieldset class="form-step" data-step="3">
                        <legend class="form-step-title"><?php esc_html_e('Konfirmasi & Detail Tambahan', 'fresh-consultant'); ?></legend>
                        <div class="form-grid-2">
                            <div class="form-field">
                                <label for="tanggal"><?php esc_html_e('Tanggal yang Diinginkan', 'fresh-consultant'); ?></label>
                                <input type="text" id="tanggal" name="tanggal" placeholder="<?php esc_attr_e('Contoh : 12 - 16 Agustus 2026', 'fresh-consultant'); ?>">
                                <small class="field-error"></small>
                            </div>
                            <div class="form-field">
                                <label for="metode"><?php esc_html_e('Metode Pelaksanaan', 'fresh-consultant'); ?></label>
                                <select id="metode" name="metode">
                                    <option value="Tatap Muka (Offline)"><?php esc_html_e('Tatap Muka (Offline)', 'fresh-consultant'); ?></option>
                                    <option value="Online"><?php esc_html_e('Online', 'fresh-consultant'); ?></option>
                                    <option value="In House Training"><?php esc_html_e('In House Training', 'fresh-consultant'); ?></option>
                                </select>
                                <small class="field-error"></small>
                            </div>
                        </div>
                        <div class="form-field">
                            <label for="pesan"><?php esc_html_e('Catatan / Pesan', 'fresh-consultant'); ?></label>
                            <textarea id="pesan" name="pesan" rows="3" placeholder="<?php esc_attr_e('Tulis kebutuhan khusus Anda (opsional)', 'fresh-consultant'); ?>"></textarea>
                            <small class="field-error"></small>
                        </div>
                        <div class="summary-box" id="summaryBox" aria-live="polite"></div>
                    </fieldset>

                    <div class="form-nav">
                        <button type="button" class="btn btn-outline" id="btnPrev" hidden>
                            &lsaquo; <?php esc_html_e('Sebelumnya', 'fresh-consultant'); ?>
                        </button>
                        <button type="button" class="btn btn-primary" id="btnNext">
                            <?php esc_html_e('Selanjutnya', 'fresh-consultant'); ?> &rsaquo;
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnSubmit" hidden>
                            <?php esc_html_e('Kirim Pendaftaran', 'fresh-consultant'); ?>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</main>

<?php
get_footer();
