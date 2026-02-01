        </div><!-- .container -->
    </main><!-- .content-area -->

    <footer class="site-footer">
        <div class="container">
            <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3')) : ?>
                <div class="footer-widgets">
                    <?php if (is_active_sidebar('footer-1')) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar('footer-1'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (is_active_sidebar('footer-2')) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar('footer-2'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (is_active_sidebar('footer-3')) : ?>
                        <div class="footer-widget-area">
                            <?php dynamic_sidebar('footer-3'); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="site-info">
                <?php
                $footer_copyright = get_theme_mod('footer_copyright');
                if ($footer_copyright) {
                    echo wp_kses_post($footer_copyright);
                } else {
                    printf(
                        /* translators: %1$s: current year, %2$s: site name */
                        esc_html__('© %1$s %2$s. All rights reserved.', 'willys-theme'),
                        date('Y'),
                        get_bloginfo('name')
                    );
                }
                ?>
                <span class="theme-credit">
                    <?php
                    printf(
                        /* translators: %s: theme name */
                        esc_html__('Built with %s', 'willys-theme'),
                        '<a href="https://github.com/Willoid">Willy\'s Theme</a>'
                    );
                    ?>
                </span>
            </div>
        </div>
    </footer>
</div><!-- .site-container -->

<?php wp_footer(); ?>
</body>
</html>
