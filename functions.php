<?php
/**
 * Developer Theme functions and definitions
 *
 * @package Willys_Theme
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme constants
define('WILLYS_THEME_VERSION', '1.0.0');
define('WILLYS_THEME_DIR', get_template_directory());
define('WILLYS_THEME_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function willys_theme_setup() {
    // Make theme available for translation
    load_theme_textdomain('willys-theme', WILLYS_THEME_DIR . '/languages');

    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(1200, 675, true);

    // Add custom image sizes
    add_image_size('developer-theme-featured', 800, 450, true);
    add_image_size('developer-theme-thumbnail', 400, 225, true);

    // Register navigation menus
    register_nav_menus([
        'primary' => __('Primary Menu', 'willys-theme'),
        'footer'  => __('Footer Menu', 'willys-theme'),
    ]);

    // Switch default core markup to HTML5
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    // Add support for custom logo
    add_theme_support('custom-logo', [
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    // Add support for custom background
    add_theme_support('custom-background', [
        'default-color' => 'f9fafb',
    ]);

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');

    // Add support for full and wide align blocks
    add_theme_support('align-wide');

    // Add support for editor styles
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');

    // Add support for Block Styles
    add_theme_support('wp-block-styles');
}
add_action('after_setup_theme', 'willys_theme_setup');

/**
 * Set the content width
 */
function willys_theme_content_width() {
    $GLOBALS['content_width'] = apply_filters('willys_theme_content_width', 800);
}
add_action('after_setup_theme', 'willys_theme_content_width', 0);

/**
 * Register widget areas
 */
function willys_theme_widgets_init() {
    // Sidebar
    register_sidebar([
        'name'          => __('Sidebar', 'willys-theme'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'willys-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);

    // Footer Widget Areas
    for ($i = 1; $i <= 3; $i++) {
        register_sidebar([
            'name'          => sprintf(__('Footer %d', 'willys-theme'), $i),
            'id'            => 'footer-' . $i,
            'description'   => sprintf(__('Add widgets here to appear in footer column %d.', 'willys-theme'), $i),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ]);
    }
}
add_action('widgets_init', 'willys_theme_widgets_init');

/**
 * Enqueue scripts and styles
 */
function willys_theme_scripts() {
    // Main stylesheet
    wp_enqueue_style(
        'developer-theme-style',
        get_stylesheet_uri(),
        [],
        WILLYS_THEME_VERSION
    );

    // Google Fonts (optional)
    wp_enqueue_style(
        'developer-theme-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
        [],
        null
    );

    // Main JavaScript
    wp_enqueue_script(
        'developer-theme-script',
        WILLYS_THEME_URI . '/assets/js/main.js',
        [],
        WILLYS_THEME_VERSION,
        true
    );

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'willys_theme_scripts');

/**
 * Custom excerpt length
 */
function willys_theme_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'willys_theme_excerpt_length');

/**
 * Custom excerpt more
 */
function willys_theme_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'willys_theme_excerpt_more');

/**
 * Add custom body classes
 */
function willys_theme_body_classes($classes) {
    // Add class if sidebar is active
    if (is_active_sidebar('sidebar-1') && !is_page()) {
        $classes[] = 'has-sidebar';
    } else {
        $classes[] = 'no-sidebar';
    }

    // Add class for singular pages
    if (is_singular()) {
        $classes[] = 'singular';
    }

    return $classes;
}
add_filter('body_class', 'willys_theme_body_classes');

/**
 * Customizer additions
 */
function willys_theme_customize_register($wp_customize) {
    // Add Theme Options Section
    $wp_customize->add_section('willys_theme_options', [
        'title'    => __('Theme Options', 'willys-theme'),
        'priority' => 30,
    ]);

    // Primary Color
    $wp_customize->add_setting('primary_color', [
        'default'           => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ]);

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', [
        'label'   => __('Primary Color', 'willys-theme'),
        'section' => 'colors',
    ]));

    // Footer Copyright Text
    $wp_customize->add_setting('footer_copyright', [
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
    ]);

    $wp_customize->add_control('footer_copyright', [
        'label'   => __('Footer Copyright Text', 'willys-theme'),
        'section' => 'willys_theme_options',
        'type'    => 'textarea',
    ]);

    // Show/Hide Sidebar on Posts
    $wp_customize->add_setting('show_sidebar_posts', [
        'default'           => true,
        'sanitize_callback' => 'willys_theme_sanitize_checkbox',
    ]);

    $wp_customize->add_control('show_sidebar_posts', [
        'label'   => __('Show Sidebar on Posts', 'willys-theme'),
        'section' => 'willys_theme_options',
        'type'    => 'checkbox',
    ]);

    // Show/Hide Author Bio
    $wp_customize->add_setting('show_author_bio', [
        'default'           => true,
        'sanitize_callback' => 'willys_theme_sanitize_checkbox',
    ]);

    $wp_customize->add_control('show_author_bio', [
        'label'   => __('Show Author Bio on Posts', 'willys-theme'),
        'section' => 'willys_theme_options',
        'type'    => 'checkbox',
    ]);
}
add_action('customize_register', 'willys_theme_customize_register');

/**
 * Sanitize checkbox
 */
function willys_theme_sanitize_checkbox($checked) {
    return ((isset($checked) && true == $checked) ? true : false);
}

/**
 * Output customizer CSS
 */
function willys_theme_customizer_css() {
    $primary_color = get_theme_mod('primary_color', '#2563eb');
    
    if ($primary_color !== '#2563eb') {
        ?>
        <style type="text/css">
            :root {
                --dt-primary: <?php echo esc_attr($primary_color); ?>;
            }
        </style>
        <?php
    }
}
add_action('wp_head', 'willys_theme_customizer_css');

/**
 * Custom template tags
 */

/**
 * Print posted on information
 */
function willys_theme_posted_on() {
    $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
    
    $time_string = sprintf(
        $time_string,
        esc_attr(get_the_date(DATE_W3C)),
        esc_html(get_the_date())
    );

    echo '<span class="posted-on">' . $time_string . '</span>';
}

/**
 * Print posted by information
 */
function willys_theme_posted_by() {
    echo '<span class="byline"><a href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a></span>';
}

/**
 * Print categories
 */
function willys_theme_categories() {
    if ('post' === get_post_type()) {
        $categories_list = get_the_category_list(', ');
        if ($categories_list) {
            echo '<span class="cat-links">' . $categories_list . '</span>';
        }
    }
}

/**
 * Print comment count
 */
function willys_theme_comment_count() {
    if (!post_password_required() && (comments_open() || get_comments_number())) {
        echo '<span class="comments-link">';
        comments_popup_link(
            __('Leave a comment', 'willys-theme'),
            __('1 Comment', 'willys-theme'),
            __('% Comments', 'willys-theme')
        );
        echo '</span>';
    }
}

/**
 * Check if sidebar should be displayed
 */
function willys_theme_has_sidebar() {
    if (is_page()) {
        return false;
    }
    
    if (is_single() && !get_theme_mod('show_sidebar_posts', true)) {
        return false;
    }
    
    return is_active_sidebar('sidebar-1');
}
