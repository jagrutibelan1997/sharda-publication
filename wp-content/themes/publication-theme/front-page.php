<?php
/**
 * The template for displaying the publication homepage.
 *
 * Implements a high-traffic magazine layout with featured lead stories,
 * latest news grid, trending sidebar list, category spotlights,
 * and editorial newsletter callout.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main site-container homepage-main">

	<!-- Top Leaderboard Ad Unit (IAB 728x90 / 970x90 / 970x250) -->
	<?php publication_theme_ad_slot( 'top_leaderboard' ); ?>

	<!-- 1. Hero / Featured Editorial Story -->
	<?php get_template_part( 'template-parts/sections/hero-lead' ); ?>

	<!-- 2. Trending Topics & Beats Bar -->
	<?php get_template_part( 'template-parts/sections/topics-bar' ); ?>

	<!-- 3. Split Magazine Layout: Latest Stories (2/3) + Trending & Ad (1/3) -->
	<div class="magazine-split-layout">
		<div class="magazine-primary-column">
			<?php get_template_part( 'template-parts/sections/latest-stories' ); ?>
		</div>

		<div class="magazine-sidebar-column">
			<?php get_template_part( 'template-parts/sections/trending-stories' ); ?>
			<?php publication_theme_ad_slot( 'sidebar_mpu' ); ?>
		</div>
	</div>

	<!-- Mid-Feed Billboard Ad Unit (IAB 728x90 / 970x250) -->
	<?php publication_theme_ad_slot( 'mid_feed_billboard' ); ?>

	<!-- 4. Mobile Comparisons & Flagship Showdown -->
	<?php get_template_part( 'template-parts/sections/mobile-comparisons' ); ?>

	<!-- 5. Editors' Picks & In-Depth Investigations -->
	<?php get_template_part( 'template-parts/sections/editors-picks' ); ?>

	<!-- 6. Trending Video Journalism & Hardware Breakdowns -->
	<?php get_template_part( 'template-parts/sections/trending-videos' ); ?>

	<!-- 7. Politics, Governance & Geopolitical Technology Policy -->
	<?php get_template_part( 'template-parts/sections/politics-policy' ); ?>

	<!-- 8. Newsletter Briefing Callout -->
	<?php get_template_part( 'template-parts/sections/newsletter-callout' ); ?>

	<!-- 9. Executive Audio Briefings & Visual Journalism -->
	<?php get_template_part( 'template-parts/sections/multimedia-showcase' ); ?>

	<!-- 10. Category Highlight Beats (Prioritizing Gadgets & Tech) -->
	<?php get_template_part( 'template-parts/sections/category-highlight' ); ?>

</main><!-- #primary -->

<?php
get_footer();
