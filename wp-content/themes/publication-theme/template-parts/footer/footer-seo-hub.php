<?php
/**
 * Template part for displaying high-authority SEO keyword directory in the footer.
 *
 * Provides crawlable internal topical authority links for All India and Worldwide
 * search rankings, targeting high-volume mobile comparisons, gadgets, politics,
 * and tech policy keywords.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$seo_groups = array(
	array(
		'heading' => __( 'India Mobile & Gadget Rankings', 'publication-theme' ),
		'badge'   => __( 'All India', 'publication-theme' ),
		'links'   => array(
			array( 'label' => 'Best Smartphones in India 2026', 'query' => 'best smartphones india' ),
			array( 'label' => 'Mobile Comparisons India', 'query' => 'mobile comparisons' ),
			array( 'label' => 'Best Phones Under ₹20,000', 'query' => 'phones under 20000' ),
			array( 'label' => 'Best Phones Under ₹30,000', 'query' => 'best phones under 30000' ),
			array( 'label' => '5G Mobile Prices & Specs', 'query' => '5g mobile' ),
			array( 'label' => 'Best Camera Phones in India', 'query' => 'camera phones' ),
			array( 'label' => 'Best Battery Life Phones', 'query' => 'battery' ),
			array( 'label' => 'Top Foldable Phones India', 'query' => 'foldables' ),
		),
	),
	array(
		'heading' => __( 'World Best Tech & Flagship Showdowns', 'publication-theme' ),
		'badge'   => __( 'World Ranking', 'publication-theme' ),
		'links'   => array(
			array( 'label' => 'Best Gadgets to Watch in 2026', 'query' => 'best gadgets to watch in 2026' ),
			array( 'label' => 'Galaxy S26 Ultra vs iPhone 17 Pro Max', 'query' => 'galaxy s26 vs iphone 17' ),
			array( 'label' => 'Pixel 10 Pro Lab Benchmarks', 'query' => 'pixel 10 pro' ),
			array( 'label' => 'Flagship Processor Rankings 3nm', 'query' => 'processors' ),
			array( 'label' => 'Solid-State Battery Tech 2026', 'query' => 'solid state battery' ),
			array( 'label' => 'Top Noise-Cancelling Headphones', 'query' => 'headphones' ),
			array( 'label' => 'AI Laptops & NPU Performance', 'query' => 'artificial intelligence' ),
			array( 'label' => 'Next-Gen Smartwatches & Health Tech', 'query' => 'smartwatches' ),
		),
	),
	array(
		'heading' => __( 'India Policy, Governance & Innovation', 'publication-theme' ),
		'badge'   => __( 'National Policy', 'publication-theme' ),
		'links'   => array(
			array( 'label' => 'India Semiconductor Mission Fabs', 'query' => 'semiconductor mission' ),
			array( 'label' => 'Digital India & Global UPI Network', 'query' => 'digital india' ),
			array( 'label' => 'Data Privacy & DPDP Act India', 'query' => 'data protection' ),
			array( 'label' => 'Telecom & 6G Spectrum Roadmap', 'query' => 'telecom' ),
			array( 'label' => 'Make in India Tech Manufacturing', 'query' => 'make in india' ),
			array( 'label' => 'Clean Tech & Green Hydrogen Hubs', 'query' => 'green hydrogen' ),
			array( 'label' => 'Parliamentary Tech Policy Bills', 'query' => 'politics' ),
			array( 'label' => 'ISRO Space Tech & Satellites', 'query' => 'space tech' ),
		),
	),
	array(
		'heading' => __( 'Global Politics, Silicon & DeepTech', 'publication-theme' ),
		'badge'   => __( 'Geopolitics', 'publication-theme' ),
		'links'   => array(
			array( 'label' => 'Global AI Governance Treaties', 'query' => 'ai policy' ),
			array( 'label' => 'Silicon Geopolitics & Chip Controls', 'query' => 'silicon' ),
			array( 'label' => 'Clean Energy Cross-Border Grids', 'query' => 'clean energy' ),
			array( 'label' => 'Zero-Trust Cybersecurity Standards', 'query' => 'cybersecurity' ),
			array( 'label' => 'Quantum Computing Breakthroughs', 'query' => 'quantum computing' ),
			array( 'label' => 'Autonomous Robotics & Vision', 'query' => 'robotics' ),
			array( 'label' => 'Global Trade Routes & Treaties', 'query' => 'trade' ),
			array( 'label' => 'Emerging Tech Market Indexes', 'query' => 'markets' ),
		),
	),
);
?>

<div class="footer-seo-hub-wrapper">
	<div class="site-container">
		<nav class="footer-seo-hub" aria-label="<?php esc_attr_e( 'Popular Editorial Searches & Topic Rankings', 'publication-theme' ); ?>">
			<div class="seo-hub-header">
				<div class="seo-hub-title-group">
					<span class="seo-hub-eyebrow"><?php esc_html_e( 'Topic Index & Ranking Hub', 'publication-theme' ); ?></span>
					<h3 class="seo-hub-heading"><?php esc_html_e( 'Trending Searches Across India & Worldwide', 'publication-theme' ); ?></h3>
				</div>
				<p class="seo-hub-desc">
					<?php esc_html_e( 'Direct access to authoritative mobile comparisons, gadget benchmarks, politics, and technology reporting.', 'publication-theme' ); ?>
				</p>
			</div>

			<div class="seo-hub-grid">
				<?php foreach ( $seo_groups as $group ) : ?>
					<div class="seo-hub-column">
						<div class="seo-col-header">
							<span class="seo-col-badge"><?php echo esc_html( $group['badge'] ); ?></span>
							<h4 class="seo-col-title"><?php echo esc_html( $group['heading'] ); ?></h4>
						</div>
						<ul class="seo-keywords-list">
							<?php foreach ( $group['links'] as $item ) : ?>
								<li>
									<a href="<?php echo esc_url( home_url( '/?s=' . rawurlencode( $item['query'] ) ) ); ?>" class="seo-keyword-link">
										<span class="keyword-bullet" aria-hidden="true">&bull;</span>
										<span class="keyword-text"><?php echo esc_html( $item['label'] ); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		</nav>
	</div>
</div>
