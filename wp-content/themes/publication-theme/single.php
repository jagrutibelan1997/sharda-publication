<?php
/**
 * The template for displaying all single posts
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main site-container single-article-main">

	<!-- Top Article Leaderboard Ad Unit (IAB 728x90 / 970x90 / 970x250) -->
	<?php publication_theme_ad_slot( 'top_leaderboard' ); ?>

	<?php
	while ( have_posts() ) :
		the_post();

		get_template_part( 'template-parts/article/content-single' );

		// If comments are open or we have at least one comment, load up the comment template.
		if ( comments_open() || get_comments_number() ) :
			?>
			<div class="article-body-container">
				<?php comments_template(); ?>
			</div>
			<?php
		endif;

	endwhile; // End of the loop.
	?>

	<!-- Related Stories Section -->
	<?php get_template_part( 'template-parts/article/related-posts' ); ?>

</main><!-- #primary -->

<?php
get_footer();
