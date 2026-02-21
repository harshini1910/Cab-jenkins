<?php
/**
 * The template for displaying comments
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nova_Business
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php
	// You can start editing here -- including this comment!
	if ( have_comments() ) :
		?>
		<h2 class="comments-title">
			<?php
			$nova_business_comment_count = get_comments_number();
			if ( '1' === $nova_business_comment_count ) {
				printf(
					/* translators: 1: title. */
					esc_html__( 'One thought on &ldquo;%1$s&rdquo;', 'nova-business' ),
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			} else {
				printf( 
					/* translators: 1: comment count number, 2: title. */
					esc_html( _nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $nova_business_comment_count, 'comments title', 'nova-business' ) ),
					number_format_i18n( $nova_business_comment_count ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			}
			?>
		</h2><!-- .comments-title -->

		<?php the_comments_navigation(); ?>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
				)
			);
			?>
		</ol><!-- .comment-list -->

		<?php
		the_comments_navigation();

		// If comments are closed and there are comments, let's leave a little note, shall we?
		if ( ! comments_open() ) :
			?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'nova-business' ); ?></p>
			<?php
		endif;

	endif; // Check for have_comments().

	comment_form( array(
		'logged_in_as' => sprintf(
			'<p class="logged-in-as">%s</p><p class="required-note">%s</p>',
			sprintf(
				/* translators: 1: User name, 2: Edit profile link, 3: Logout link */
				__( 'Logged in as %1$s. %2$s | %3$s', 'nova-business' ),
				'<a href="' . esc_url( get_edit_user_link() ) . '">' . esc_html( wp_get_current_user()->display_name ) . '</a>',
				'<a href="' . esc_url( get_edit_user_link() ) . '">' . esc_html__( 'Edit your profile', 'nova-business' ) . '</a>',
				'<a href="' . esc_url( wp_logout_url( apply_filters( 'the_permalink', get_permalink() ) ) ) . '">' . esc_html__( 'Log out', 'nova-business' ) . '</a>'
			),
			esc_html__( 'Required fields are marked *', 'nova-business' )
		),
	) );
	?>

</div><!-- #comments -->
