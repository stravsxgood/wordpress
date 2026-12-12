<?php
/**
 * Template halaman statis (Tentang Kami, Kontak, dll).
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="page-wrap">
    <div class="container page-container">
        <?php
        while (have_posts()) :
            the_post();
            ?>
            <h1 class="page-title reveal"><?php the_title(); ?></h1>
            <?php if (has_post_thumbnail()) : ?>
                <div class="page-thumbnail reveal"><?php the_post_thumbnail('fc-hero'); ?></div>
            <?php endif; ?>
            <div class="page-content">
                <?php the_content(); ?>
            </div>
            <?php
        endwhile;
        ?>
    </div>
</main>

<?php
get_footer();
