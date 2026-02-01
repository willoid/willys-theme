<?php
/**
 * The sidebar containing the main widget area
 *
 * @package Developer_Theme
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside class="sidebar" role="complementary">
    <?php dynamic_sidebar('sidebar-1'); ?>
</aside>
