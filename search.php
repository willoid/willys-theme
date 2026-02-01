<?php
/**
 * The template for displaying search results
 *
 * @package Developer_Theme
 */

get_header();
?>

<div class="content-wrapper <?php echo willys_theme_has_sidebar() ? '' : 'no-sidebar'; ?>">
    <div class="main-content">
        <header class="page-header">
            <h1 class="page-title">
                <?php
                printf(
                    /* translators: %s: search query */
                    esc_html__('Search Results for: %s', 'willys-theme'),
                    '<span>' . get_search_query() . '</span>'
                );
                ?>
            </h1>
        </header>

        <?php if (have_posts()) : ?>
            
            <?php while (have_posts()) : the_post(); ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('post'); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('developer-theme-thumbnail'); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="post-content">
                        <header class="entry-header">
                            <div class="entry-meta">
                                <span class="post-type"><?php echo get_post_type_object(get_post_type())->labels->singular_name; ?></span>
                                <?php willys_theme_posted_on(); ?>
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
            the_posts_pagination([
                'mid_size'  => 2,
                'prev_text' => '←',
                'next_text' => '→',
            ]);
            ?>

        <?php else : ?>
            
            <div class="no-results post">
                <div class="post-content">
                    <h2><?php esc_html_e('No Results Found', 'willys-theme'); ?></h2>
                    <p><?php esc_html_e('Sorry, no posts matched your search. Try different keywords.', 'willys-theme'); ?></p>
                    <?php get_search_form(); ?>
                </div>
            </div>

        <?php endif; ?>
    </div>

    <?php if (willys_theme_has_sidebar()) : ?>
        <?php get_sidebar(); ?>
    <?php endif; ?>
</div>

<?php
get_footer();
