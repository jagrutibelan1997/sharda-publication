<?php
/**
 * Template part for displaying author bio box below an article.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$author_id  = get_the_author_meta( 'ID' );
$author_bio = get_the_author_meta( 'description' );
?>

<div class="author-bio-box" aria-labelledby="author-bio-name">
	<div class="author-bio-avatar">
		<?php echo get_avatar( $author_id, 72, '', esc_attr( get_the_author() ) ); ?>
	</div>

	<div class="author-bio-details">
		<span class="category-badge"><?php esc_html_e( 'Written by', 'publication-theme' ); ?></span>
		<h3 id="author-bio-name" class="author-bio-title"><?php the_author(); ?></h3>
		
		<?php if ( $author_bio ) : ?>
			<p class="author-bio-desc"><?php echo esc_html( $author_bio ); ?></p>
		<?php else : ?>
			<p class="author-bio-desc"><?php esc_html_e( 'Contributing staff writer and investigative journalist covering key editorial developments.', 'publication-theme' ); ?></p>
		<?php endif; ?>

		<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" class="author-bio-link">
			<?php
			/* translators: %s: Author name */
			printf( esc_html__( 'Read more from %s &rarr;', 'publication-theme' ), esc_html( get_the_author() ) );
			?>
		</a>
	</div>
</div>
