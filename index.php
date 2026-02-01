<?php
/**
 * The main template file
 *
 * @package Developer_Theme
 */

get_header();
?>

<div class="content-wrapper <?php echo willys_theme_has_sidebar() ? '' : 'no-sidebar'; ?>">
    <div class="main-content">
        <?php if (is_home() && !is_front_page()) : ?>
            <header class="page-header">
                <h1 class="page-title"><?php single_post_title(); ?></h1>
            </header>
        <?php endif; ?>

        <?php if (have_posts()) : ?>
            
            <?php while (have_posts()) : the_post(); ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('post'); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('developer-theme-featured'); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="post-content">
                        <header class="entry-header">
                            <div class="entry-meta">
                                <?php willys_theme_posted_on(); ?>
                                <?php willys_theme_posted_by(); ?>
                                <?php willys_theme_categories(); ?>
                            </div>

                            <h2 class="entry-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                        </header>

                        <div class="entry-content">
                            <?php the_excerpt(); ?>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="read-more">
                            <?php esc_html_e('Read More', 'willys-theme'); ?>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>

            <?php endwhile; ?>

            <?php
            // Pagination
            the_posts_pagination([
                'mid_size'  => 2,
                'prev_text' => '←',
                'next_text' => '→',
            ]);
            ?>

        <?php else : ?>
            
            <div class="no-results">
                <h2><?php esc_html_e('Nothing Found', 'willys-theme'); ?></h2>
                <p><?php esc_html_e('It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'willys-theme'); ?></p>
                <?php get_search_form(); ?>
            </div>

        <?php endif; ?>
    </div>

    <?php if (willys_theme_has_sidebar()) : ?>
        <?php get_sidebar(); ?>
    <?php endif; ?>
</div>

<?php
get_footer();
