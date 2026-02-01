<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Developer_Theme
 */

get_header();
?>

<div class="content-wrapper no-sidebar">
    <div class="main-content">
        <section class="error-404 not-found">
            <h1>404</h1>
            <h2><?php esc_html_e('Page Not Found', 'willys-theme'); ?></h2>
            <p><?php esc_html_e('The page you\'re looking for doesn\'t exist or has been moved.', 'willys-theme'); ?></p>
            
            <div class="error-actions">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="button">
                    <?php esc_html_e('Back to Home', 'willys-theme'); ?>
                </a>
            </div>

            <div class="error-search">
                <p><?php esc_html_e('Or try searching:', 'willys-theme'); ?></p>
                <?php get_search_form(); ?>
            </div>
        </section>
    </div>
</div>

<?php
get_footer();
