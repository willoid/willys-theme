<?php
/**
 * The template for displaying single posts
 *
 * @package Developer_Theme
 */

get_header();
?>

<div class="content-wrapper <?php echo willys_theme_has_sidebar() ? '' : 'no-sidebar'; ?>">
    <div class="main-content">
        <?php while (have_posts()) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('post'); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="post-content">
                    <header class="entry-header">
                        <div class="entry-meta">
                            <?php willys_theme_posted_on(); ?>
                            <?php willys_theme_posted_by(); ?>
                            <?php willys_theme_categories(); ?>
                            <?php willys_theme_comment_count(); ?>
                        </div>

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

                    <footer class="entry-footer">
                        <?php
                        // Tags
                        $tags_list = get_the_tag_list('', ', ');
                        if ($tags_list) {
                            printf(
                                '<div class="tags-links"><strong>%1$s</strong> %2$s</div>',
                                esc_html__('Tags:', 'willys-theme'),
                                $tags_list
                            );
                        }
                        ?>
                    </footer>
                </div>
            </article>

            <?php
            // Author Bio
            if (get_theme_mod('show_author_bio', true)) :
            ?>
                <div class="author-bio post">
                    <div class="post-content">
                        <div class="author-avatar">
                            <?php echo get_avatar(get_the_author_meta('ID'), 80); ?>
                        </div>
                        <div class="author-info">
                            <h3 class="author-name">
                                <?php
                                printf(
                                    /* translators: %s: author name */
                                    esc_html__('Written by %s', 'willys-theme'),
                                    '<a href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . get_the_author() . '</a>'
                                );
                                ?>
                            </h3>
                            <p class="author-description"><?php echo get_the_author_meta('description'); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php
            // Post Navigation
            the_post_navigation([
                'prev_text' => '<div class="nav-label">' . esc_html__('Previous', 'willys-theme') . '</div><div class="nav-title">%title</div>',
                'next_text' => '<div class="nav-label">' . esc_html__('Next', 'willys-theme') . '</div><div class="nav-title">%title</div>',
            ]);
            ?>

            <?php
            // Comments
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            ?>

        <?php endwhile; ?>
    </div>

    <?php if (willys_theme_has_sidebar()) : ?>
        <?php get_sidebar(); ?>
    <?php endif; ?>
</div>

<?php
get_footer();
