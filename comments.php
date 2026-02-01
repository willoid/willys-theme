<?php
/**
 * The template for displaying comments
 *
 * @package Developer_Theme
 */

// Don't load if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// If password required and not entered
if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <h2 class="comments-title">
            <?php
            $comment_count = get_comments_number();
            printf(
                /* translators: 1: number of comments, 2: post title */
                esc_html(_n('%1$s Comment', '%1$s Comments', $comment_count, 'willys-theme')),
                number_format_i18n($comment_count)
            );
            ?>
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments([
                'style'      => 'ol',
                'short_ping' => true,
                'avatar_size' => 50,
            ]);
            ?>
        </ol>

        <?php
        // Comment pagination
        the_comments_pagination([
            'prev_text' => '← ' . esc_html__('Older Comments', 'willys-theme'),
            'next_text' => esc_html__('Newer Comments', 'willys-theme') . ' →',
        ]);
        ?>

    <?php endif; ?>

    <?php
    // If comments are closed but there are comments, show notice
    if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) :
    ?>
        <p class="no-comments"><?php esc_html_e('Comments are closed.', 'willys-theme'); ?></p>
    <?php endif; ?>

    <?php
    // Comment form
    comment_form([
        'title_reply'        => esc_html__('Leave a Comment', 'willys-theme'),
        'title_reply_to'     => esc_html__('Reply to %s', 'willys-theme'),
        'cancel_reply_link'  => esc_html__('Cancel Reply', 'willys-theme'),
        'label_submit'       => esc_html__('Post Comment', 'willys-theme'),
    ]);
    ?>
</div>
