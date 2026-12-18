<?php
/**
 * Template part for displaying the Hero / Featured stories section on the homepage.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Always feature the latest published article in the hero heading section.
$lead_args = array(
	'posts_per_page'         => 1,
	'post_status'            => 'publish',
	'orderby'                => 'date',
	'order'                  => 'DESC',
	'ignore_sticky_posts'    => 1,
	'no_found_rows'          => true,
	'update_post_meta_cache' => true,
	'update_post_term_cache' => true,
);

$lead_query = new WP_Query( $lead_args );

if ( ! $lead_query->have_posts() ) {
	return;
}

global $publication_featured_ids;
if ( ! is_array( $publication_featured_ids ) ) {
	$publication_featured_ids = array();
}
?>

<section class="home-hero-section" aria-label="<?php esc_attr_e( 'Featured Story', 'publication-theme' ); ?>">
	<?php
	while ( $lead_query->have_posts() ) :
		$lead_query->the_post();
		$publication_featured_ids[] = get_the_ID();

		get_template_part(
			'template-parts/cards/article-card',
			null,
			array(
				'show_excerpt' => true,
				'image_size'   => 'publication-lead',
				'card_class'   => 'article-card-lead',
				'heading_tag'  => 'h2',
			)
		);
	endwhile;
	wp_reset_postdata();
	?>
</section>
