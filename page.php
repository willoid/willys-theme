<?php
/**
 * The template for displaying pages
 *
 * @package Developer_Theme
 */

get_header();
?>

<div class="content-wrapper no-sidebar">
    <div class="main-content">
        <?php while (have_posts()) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="post-content">
                    <header class="entry-header">
                        <h1 class="entry-title"><?php the_title(); ?></h1>
                    </header>

                    <div class="entry-content">
                        <?php
                        the_content();

                        wp_link_pages([
                            'before' => '<div class="page-links">' . esc_html__('Pages:', 'willys-theme'),
                            'after'  => '</div>',
                        ]);
                        ?>
                    </div>
                </div>
            </article>

            <?php
            // Comments on pages (if enabled)
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            ?>

        <?php endwhile; ?>
    </div>
</div>

<?php
get_footer();
