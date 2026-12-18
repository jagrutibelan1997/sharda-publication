<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content up to </body>
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

	</div><!-- #content -->

	<footer id="colophon" class="site-footer" role="contentinfo">
		<?php get_template_part( 'template-parts/footer/footer-opinions' ); ?>
		<?php get_template_part( 'template-parts/footer/footer-seo-hub' ); ?>
		<?php get_template_part( 'template-parts/footer/footer-widgets' ); ?>
		<?php get_template_part( 'template-parts/footer/site-info' ); ?>
	</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
