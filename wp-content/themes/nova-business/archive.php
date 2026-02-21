<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nova_Business
 */

get_header();
?>

	<main id="primary" class="site-main archive-page">

		<div class="archive-container">
			<?php if ( have_posts() ) : ?>

				<header class="archive-header">
					<?php
					the_archive_title( '<h1 class="archive-title">', '</h1>' );
					the_archive_description( '<div class="archive-description">', '</div>' );
					?>
				</header><!-- .archive-header -->

				<div class="posts-grid">
					<?php
					/* Start the Loop */
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
							<div class="post-card-image<?php echo ! has_post_thumbnail() ? ' no-thumbnail' : ''; ?>">
								<a href="<?php the_permalink(); ?>">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'medium_large' ); ?>
									<?php endif; ?>
								</a>
							</div>
							<div class="post-card-content">
								<div class="post-card-meta">
									<?php echo esc_html( get_the_date() ); ?>
								</div>
								<?php the_title( '<h2 class="post-card-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
								<div class="post-card-excerpt">
									<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
								</div>
								<a href="<?php the_permalink(); ?>" class="post-card-link">
									<?php esc_html_e( 'Read More', 'nova-business' ); ?>
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
										<path d="M5 12h14M12 5l7 7-7 7"/>
									</svg>
								</a>
							</div>
						</article>
						<?php
					endwhile;
					?>
				</div>

				<div class="archive-navigation">
					<?php the_posts_navigation( array(
						'prev_text' => __( 'Older Posts', 'nova-business' ),
						'next_text' => __( 'Newer Posts', 'nova-business' ),
					) ); ?>
				</div>

			<?php else : ?>

				<div class="no-posts">
					<h2><?php esc_html_e( 'No Posts Found', 'nova-business' ); ?></h2>
					<p><?php esc_html_e( 'There are no posts in this category yet.', 'nova-business' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="error-404-button">
						<?php esc_html_e( 'Back to Home', 'nova-business' ); ?>
					</a>
				</div>

			<?php endif; ?>
		</div>

	</main><!-- #main -->

<?php
get_footer();
