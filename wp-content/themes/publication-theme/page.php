<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main site-container page-main">

	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'publication-page-entry' ); ?>>
			<header class="page-header article-header">
				<h1 class="entry-title"><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="article-featured-media-container">
					<?php publication_theme_post_thumbnail( 'publication-lead' ); ?>
				</div>
			<?php endif; ?>

			<div class="article-body-container">
				<div class="article-content entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'publication-theme' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>
			</div>
		</article>
		<?php
	endwhile;
	?>

</main><!-- #primary -->

<?php
get_footer();
