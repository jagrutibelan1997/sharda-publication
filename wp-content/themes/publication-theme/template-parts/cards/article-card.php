<?php
/**
 * Template part for displaying a reusable editorial article card.
 *
 * Can receive custom parameters through $args:
 * - show_excerpt (bool): Whether to show the excerpt (default true).
 * - image_size (string): Custom image size (default 'publication-card').
 * - card_class (string): Additional CSS classes (e.g. 'article-card-lead').
 * - heading_tag (string): Semantic heading tag (default 'h3').
 * - is_flip (bool): Enable 3D interactive flip card (default false).
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$show_excerpt = isset( $args['show_excerpt'] ) ? (bool) $args['show_excerpt'] : true;
$image_size   = isset( $args['image_size'] ) ? sanitize_key( $args['image_size'] ) : 'publication-card';
$card_class   = isset( $args['card_class'] ) ? sanitize_html_class( $args['card_class'] ) : '';
$allowed_headings = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' );
$heading_tag      = isset( $args['heading_tag'] ) && in_array( $args['heading_tag'], $allowed_headings, true ) ? $args['heading_tag'] : 'h3';
$is_flip          = ! empty( $args['is_flip'] );

if ( $is_flip ) {
	$card_class .= ' is-flip-card';
}

$is_lead_card = false !== strpos( $card_class, 'article-card-lead' );
$thumb_attrs  = array(
	'class'   => 'card-thumbnail-image',
	'loading' => $is_lead_card ? 'eager' : 'lazy',
	'alt'     => the_title_attribute( array( 'echo' => false ) ),
);
if ( $is_lead_card ) {
	$thumb_attrs['fetchpriority'] = 'high';
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'article-card ' . $card_class ); ?>>
	<?php if ( $is_flip ) : ?>
		<div class="card-flip-inner">
			<!-- FRONT SIDE -->
			<div class="card-flip-face card-front">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="card-media">
						<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
							<?php the_post_thumbnail( $image_size, $thumb_attrs ); ?>
						</a>
						<button type="button" class="card-flip-toggle-btn" aria-expanded="false" aria-label="<?php esc_attr_e( 'Flip to read quick summary', 'publication-theme' ); ?>" title="<?php esc_attr_e( 'Flip for summary', 'publication-theme' ); ?>">
							<span class="flip-icon" aria-hidden="true">&#x21bb;</span>
							<span class="flip-text"><?php esc_html_e( 'Flip', 'publication-theme' ); ?></span>
						</button>
					</div>
				<?php endif; ?>

				<div class="card-body">
					<?php publication_theme_category_badge( get_the_ID(), 1 ); ?>

					<<?php echo $heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="card-title">
						<a href="<?php the_permalink(); ?>" rel="bookmark">
							<?php the_title(); ?>
						</a>
					</<?php echo $heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

					<?php if ( $show_excerpt ) : ?>
						<div class="card-excerpt">
							<?php the_excerpt(); ?>
						</div>
					<?php endif; ?>

					<div class="card-meta">
						<?php publication_theme_posted_by( false ); ?>
						<span class="meta-sep" aria-hidden="true">&bull;</span>
						<?php publication_theme_posted_on(); ?>
						<span class="meta-sep" aria-hidden="true">&bull;</span>
						<span class="reading-time" aria-label="<?php esc_attr_e( 'Reading time', 'publication-theme' ); ?>">
							<?php echo esc_html( publication_theme_reading_time( get_the_ID() ) ); ?>
						</span>
					</div>
				</div>
			</div>

			<!-- BACK SIDE (REVEALED ON FLIP) -->
			<div class="card-flip-face card-back" aria-hidden="true">
				<div class="card-back-body">
					<div class="card-back-header">
						<?php publication_theme_category_badge( get_the_ID(), 1 ); ?>
						<button type="button" class="card-flip-back-btn" aria-label="<?php esc_attr_e( 'Flip back to article cover', 'publication-theme' ); ?>">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>

					<h4 class="card-back-title">
						<a href="<?php the_permalink(); ?>">
							<?php the_title(); ?>
						</a>
					</h4>

					<div class="card-back-excerpt">
						<?php the_excerpt(); ?>
					</div>

					<div class="card-back-meta">
						<span class="reading-time">
							<?php echo esc_html( publication_theme_reading_time( get_the_ID() ) ); ?>
						</span>
						<span class="meta-sep" aria-hidden="true">&bull;</span>
						<?php publication_theme_posted_on(); ?>
					</div>

					<div class="card-back-action">
						<a href="<?php the_permalink(); ?>" class="card-back-read-link">
							<?php esc_html_e( 'Read Full Article', 'publication-theme' ); ?> &rarr;
						</a>
					</div>
				</div>
			</div>
		</div>
	<?php else : ?>
		<!-- STANDARD CARD (Non-flip fallback for standard archives) -->
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="card-media">
				<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
					<?php the_post_thumbnail( $image_size, $thumb_attrs ); ?>
				</a>
			</div>
		<?php endif; ?>

		<div class="card-body">
			<?php publication_theme_category_badge( get_the_ID(), 1 ); ?>

			<<?php echo $heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="card-title">
				<a href="<?php the_permalink(); ?>" rel="bookmark">
					<?php the_title(); ?>
				</a>
			</<?php echo $heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

			<?php if ( $show_excerpt ) : ?>
				<div class="card-excerpt">
					<?php the_excerpt(); ?>
				</div>
			<?php endif; ?>

			<div class="card-meta">
				<?php publication_theme_posted_by( false ); ?>
				<span class="meta-sep" aria-hidden="true">&bull;</span>
				<?php publication_theme_posted_on(); ?>
				<span class="meta-sep" aria-hidden="true">&bull;</span>
				<span class="reading-time" aria-label="<?php esc_attr_e( 'Reading time', 'publication-theme' ); ?>">
					<?php echo esc_html( publication_theme_reading_time( get_the_ID() ) ); ?>
				</span>
			</div>
		</div>
	<?php endif; ?>
</article>
