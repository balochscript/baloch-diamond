<?php
/**
 * Comments Template
 *
 * @package Baloch_Diamond
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Don't load if comments are closed and no existing comments
if ( post_password_required() ) {
    return;
}

$commenter = wp_get_current_commenter();
?>

<div id="comments" class="comments-area" style="margin-top:48px">

    <?php if ( have_comments() ) : ?>

        <!-- Comments Title -->
        <h3 style="font-family:var(--font-heading);font-size:1.4rem;margin-bottom:24px">
            <?php
            printf(
                /* translators: %s: Number of comments */
                esc_html( _n( 'Comments (%s)', 'Comments (%s)', get_comments_number(), 'baloch-diamond' ) ),
                number_format_i18n( get_comments_number() )
            );
            ?>
        </h3>

        <!-- Comments List -->
        <div style="display:flex;flex-direction:column;gap:20px;margin-bottom:32px">
            <?php
            wp_list_comments( array(
                'style'       => 'div',
                'short_ping'  => true,
                'avatar_size' => 44,
                'callback'    => 'bd_comment_callback',
                'max_depth'   => 3,
            ) );
            ?>
        </div>

        <!-- Comment Pagination -->
        <?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
            <div class="pagination" style="margin-bottom:32px">
                <?php
                paginate_comments_links( array(
                    'prev_text' => bd_icon( 'arrow-left', 16, 16 ),
                    'next_text' => bd_icon( 'arrow-right-small', 16, 16 ),
                ) );
                ?>
            </div>
        <?php endif; ?>

    <?php endif; ?>

    <?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
        <p style="color:var(--text-muted);text-align:center;padding:20px;background:var(--bg-alt);border-radius:12px;font-size:0.9rem">
            <?php esc_html_e( 'Comments are closed.', 'baloch-diamond' ); ?>
        </p>
    <?php endif; ?>

    <?php if ( comments_open() ) : ?>

        <!-- Comment Form (standard comment_form() so plugins can hook in) -->
        <div class="comment-form-wrapper">
            <?php
            $bd_form_title = get_comments_number() > 0
                ? esc_html__( 'Leave a Comment', 'baloch-diamond' )
                : esc_html__( 'Be the First to Comment', 'baloch-diamond' );

            comment_form( array(
                'title_reply'          => $bd_form_title,
                'title_reply_before'   => '<h4 id="reply-title" class="comment-reply-title">',
                'title_reply_after'    => '</h4>',
                'cancel_reply_before'  => ' <small id="cancel-comment-reply-link-wrapper" style="display:block;margin-bottom:12px">',
                'cancel_reply_after'   => '</small>',
                'cancel_reply_link'    => esc_html__( '← Cancel Reply', 'baloch-diamond' ),
                'class_form'           => 'comment-form',
                'comment_notes_before' => '',
                'comment_notes_after'  => '',
                'fields'               => array(
                    'author' => '<div class="comment-form-fields">'
                        . '<input type="text" name="author" id="author" placeholder="' . esc_attr__( 'Your Name *', 'baloch-diamond' ) . '" value="' . esc_attr( $commenter['comment_author'] ?? '' ) . '" required>',
                    'email'  => '<input type="email" name="email" id="email" placeholder="' . esc_attr__( 'Your Email *', 'baloch-diamond' ) . '" value="' . esc_attr( $commenter['comment_author_email'] ?? '' ) . '" required>'
                        . '</div>',
                    'url'    => '<input type="url" name="url" id="url" placeholder="' . esc_attr__( 'Website (optional)', 'baloch-diamond' ) . '" value="' . esc_attr( $commenter['comment_author_url'] ?? '' ) . '" style="padding:12px 16px;border:1px solid var(--border);border-radius:10px;background:var(--card-bg);color:var(--text);font-family:var(--font-body);outline:none;width:100%;margin-bottom:12px">',
                ),
                'comment_field'        => '<textarea name="comment" id="comment" rows="4" placeholder="' . esc_attr__( 'Write your comment...', 'baloch-diamond' ) . '" required></textarea>',
                'logged_in_as'         => sprintf(
                    '<p style="margin-bottom:12px;font-size:0.9rem;color:var(--text-muted)">%s <a href="%s" style="color:var(--color-primary);text-decoration:none">%s</a></p>',
                    sprintf(
                        /* translators: %s: User display name */
                        esc_html__( 'Logged in as %s.', 'baloch-diamond' ),
                        '<strong>' . esc_html( wp_get_current_user()->display_name ) . '</strong>'
                    ),
                    esc_url( wp_logout_url( get_permalink() ) ),
                    esc_html__( 'Log out?', 'baloch-diamond' )
                ),
                'must_log_in'          => sprintf(
                    '<p class="must-log-in" style="margin-bottom:12px;font-size:0.9rem;color:var(--text-muted)">%s</p>',
                    sprintf(
                        /* translators: %s: login URL */
                        wp_kses(
                            __( 'You must be <a href="%s" style="color:var(--color-primary);text-decoration:none;font-weight:600">logged in</a> to post a comment.', 'baloch-diamond' ),
                            array( 'a' => array( 'href' => array(), 'style' => array() ) )
                        ),
                        esc_url( wp_login_url( get_permalink() ) )
                    )
                ),
                'submit_button'        => '<button type="submit" id="%2$s" class="btn-gradient %3$s">' . bd_icon( 'send', 16, 16 ) . ' %4$s</button>',
                'label_submit'         => esc_html__( 'Post Comment', 'baloch-diamond' ),
            ) );
            ?>
        </div>

    <?php endif; ?>

</div>