<?php
/**
 * Template fallback (arsip artikel, pencarian bawaan WordPress, dll).
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="page-wrap">
    <div class="container page-container">
        <?php if (is_search()) : ?>
            <h1 class="page-title">
                <?php
                printf(
                    /* translators: %s: kata kunci pencarian */
                    esc_html__('Hasil pencarian: %s', 'fresh-consultant'),
                    '<span>' . esc_html(get_search_query()) . '</span>'
                );
                ?>
            </h1>
        <?php elseif (is_archive()) : ?>
            <h1 class="page-title"><?php the_archive_title(); ?></h1>
        <?php endif; ?>

        <?php if (have_posts()) : ?>
            <div class="post-list">
                <?php
                while (have_posts()) :
                    the_post();
                    ?>
                    <article class="post-item reveal">
                        <?php if (has_post_thumbnail()) : ?>
                            <a class="post-item-thumb" href="<?php the_permalink(); ?>"><?php the_post_thumbnail('fc-card'); ?></a>
                        <?php endif; ?>
                        <div class="post-item-body">
                            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <p class="post-item-date"><?php echo esc_html(get_the_date()); ?></p>
                            <div class="post-item-excerpt"><?php the_excerpt(); ?></div>
                            <a class="post-item-more" href="<?php the_permalink(); ?>"><?php esc_html_e('Baca selengkapnya', 'fresh-consultant'); ?> &rsaquo;</a>
                        </div>
                    </article>
                    <?php
                endwhile;
                ?>
            </div>
            <nav class="pagination">
                <?php
                echo paginate_links([
                    'prev_text' => '&lsaquo;',
                    'next_text' => '&rsaquo;',
                ]);
                ?>
            </nav>
        <?php else : ?>
            <p class="empty-state"><?php esc_html_e('Tidak ada konten yang ditemukan.', 'fresh-consultant'); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
