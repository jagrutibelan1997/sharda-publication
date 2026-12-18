<?php
/**
 * Template part for displaying Mobile Comparisons & Flagship Showdowns.
 *
 * Provides side-by-side spec comparison matrix, camera benchmarks,
 * and smartphone head-to-head showdowns for high-intent tech consumers.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$comp_cat = get_term_by( 'slug', 'mobile-comparisons', 'category' );
$comp_link = $comp_cat ? get_category_link( $comp_cat->term_id ) : home_url( '/category/gadgets/' );

$comp_query = new WP_Query(
	array(
		'category_name'          => 'mobile-comparisons',
		'posts_per_page'         => 3,
		'post_status'            => 'publish',
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'update_post_meta_cache' => true,
		'update_post_term_cache' => true,
	)
);
?>

<section class="section-mobile-comparisons" aria-labelledby="heading-mobile-comparisons">
	<div class="section-header-row">
		<div class="section-title-wrap">
			<span class="section-eyebrow"><?php esc_html_e( 'Specs & Benchmarks', 'publication-theme' ); ?></span>
			<h2 id="heading-mobile-comparisons" class="section-heading">
				<?php esc_html_e( 'Mobile Comparisons & Face-Off', 'publication-theme' ); ?>
			</h2>
			<p class="section-subtext">
				<?php esc_html_e( 'Head-to-head flagship specs, camera benchmarks, silicon efficiency, and battery endurance analysis.', 'publication-theme' ); ?>
			</p>
		</div>
		<div class="section-header-action">
			<a href="<?php echo esc_url( $comp_link ); ?>" class="section-view-all-link">
				<span><?php esc_html_e( 'All Mobile Comparisons', 'publication-theme' ); ?></span>
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
			</a>
		</div>
	</div>

	<!-- 1. Interactive Head-to-Head Flagship Comparison Showcase -->
	<div class="showdown-matrix-card">
		<div class="showdown-matrix-header">
			<span class="showdown-badge"><?php esc_html_e( 'Featured Flagship Showdown 2026', 'publication-theme' ); ?></span>
			<h3 class="showdown-title"><?php esc_html_e( 'Galaxy S26 Ultra vs iPhone 17 Pro Max vs Pixel 10 Pro', 'publication-theme' ); ?></h3>
			<p class="showdown-meta"><?php esc_html_e( 'Tested across 12 lab parameters • 4K video battery drain • Dynamic low-light camera shootout', 'publication-theme' ); ?></p>
		</div>

		<div class="showdown-table-responsive">
			<table class="showdown-spec-table">
				<thead>
					<tr>
						<th scope="col" class="th-spec-name"><?php esc_html_e( 'Parameter', 'publication-theme' ); ?></th>
						<th scope="col" class="th-device device-samsung">
							<span class="device-pill">Samsung</span>
							<strong>Galaxy S26 Ultra</strong>
						</th>
						<th scope="col" class="th-device device-apple">
							<span class="device-pill">Apple</span>
							<strong>iPhone 17 Pro Max</strong>
						</th>
						<th scope="col" class="th-device device-google">
							<span class="device-pill">Google</span>
							<strong>Pixel 10 Pro</strong>
						</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<th scope="row" class="spec-label"><?php esc_html_e( 'Display', 'publication-theme' ); ?></th>
						<td>6.8" QHD+ Dynamic AMOLED 2X, 3,200 nits, Anti-Reflective Armor</td>
						<td>6.9" Super Retina XDR OLED, 3,000 nits, Ceramic Shield 2</td>
						<td>6.7" Super Actua LTPO OLED, 3,000 nits, Gorilla Glass Victus 2</td>
					</tr>
					<tr>
						<th scope="row" class="spec-label"><?php esc_html_e( 'Chipset & AI', 'publication-theme' ); ?></th>
						<td>Snapdragon 8 Gen 5 (3nm) • 55 TOPS NPU</td>
						<td>Apple A19 Pro (3nm) • 60 TOPS Neural Engine</td>
						<td>Google Tensor G6 (3nm) • Custom Gemini Edge TPU</td>
					</tr>
					<tr>
						<th scope="row" class="spec-label"><?php esc_html_e( 'Camera System', 'publication-theme' ); ?></th>
						<td>200MP Main + 50MP 5x Periscope + 50MP UW + 10MP 3x</td>
						<td>48MP Fusion Main + 48MP 5x Periscope + 48MP UW</td>
						<td>50MP Main + 48MP 5x Telephoto + 48MP Macro UW</td>
					</tr>
					<tr>
						<th scope="row" class="spec-label"><?php esc_html_e( 'Battery & Charge', 'publication-theme' ); ?></th>
						<td>5,500 mAh • 65W Fast Charge • 15W Wireless</td>
						<td>4,685 mAh • 35W Fast Charge • 25W MagSafe</td>
						<td>5,200 mAh • 45W Fast Charge • 23W Wireless</td>
					</tr>
					<tr class="verdict-row">
						<th scope="row" class="spec-label"><?php esc_html_e( 'Lab Verdict', 'publication-theme' ); ?></th>
						<td class="verdict-cell"><span class="verdict-tag winner-tag"><?php esc_html_e( 'Best Zoom & S-Pen', 'publication-theme' ); ?></span></td>
						<td class="verdict-cell"><span class="verdict-tag winner-tag"><?php esc_html_e( 'Best Video & Raw Power', 'publication-theme' ); ?></span></td>
						<td class="verdict-cell"><span class="verdict-tag winner-tag"><?php esc_html_e( 'Best AI & Skin Tones', 'publication-theme' ); ?></span></td>
					</tr>
				</tbody>
			</table>
		</div>
		<div class="showdown-footer">
			<a href="<?php echo esc_url( home_url( '/galaxy-s26-ultra-vs-iphone-17-pro-max-vs-pixel-10-pro-comparison/' ) ); ?>" class="btn-read-showdown">
				<span><?php esc_html_e( 'Read Complete Benchmarks & Camera Blind Test', 'publication-theme' ); ?></span>
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
			</a>
		</div>
	</div>

	<!-- 2. Related Mobile Comparison Articles Grid -->
	<?php if ( $comp_query->have_posts() ) : ?>
		<div class="comparisons-cards-grid">
			<?php
			while ( $comp_query->have_posts() ) :
				$comp_query->the_post();
				?>
				<article class="comp-summary-card">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="comp-card-thumb">
							<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
								<?php the_post_thumbnail( 'publication-card', array( 'class' => 'comp-thumb-img', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); ?>
							</a>
						</div>
					<?php endif; ?>
					<div class="comp-card-badge"><?php esc_html_e( 'Comparison', 'publication-theme' ); ?></div>
					<h3 class="comp-card-title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h3>
					<div class="comp-card-excerpt">
						<?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?>
					</div>
					<div class="comp-card-action">
						<a href="<?php the_permalink(); ?>" class="comp-link">
							<?php esc_html_e( 'Compare Specs', 'publication-theme' ); ?> &rarr;
						</a>
					</div>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	<?php endif; ?>
</section>
