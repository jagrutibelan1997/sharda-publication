<?php
/**
 * Multilingual System (English, Hindi, Marathi) with Floating Right-Mid Corner Switcher.
 *
 * Implements seamless multi-language switching across English, Hindi (हिन्दी),
 * and Marathi (मराठी) with persistent preferences, Devanagari typography
 * optimization, WCAG accessibility, and SEO alternate links.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue Multilingual assets (CSS, JS, and Google Neural Translation bridge).
 */
function publication_theme_multilingual_scripts() {
	$version = PUBLICATION_THEME_VERSION;

	// CSS
	wp_enqueue_style(
		'publication-theme-multilingual',
		PUBLICATION_THEME_URI . '/assets/css/multilingual.css',
		array( 'publication-theme-main' ),
		$version,
		'all'
	);

	// JS Controller
	wp_enqueue_script(
		'publication-theme-multilingual',
		PUBLICATION_THEME_URI . '/assets/js/multilingual.js',
		array(),
		$version,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Google Translate API Script (async / defer)
	wp_enqueue_script(
		'google-translate-api',
		'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit',
		array( 'publication-theme-multilingual' ),
		null,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'publication_theme_multilingual_scripts' );

/**
 * Output SEO Hreflang Alternate Links in <head>.
 */
function publication_theme_multilingual_hreflang() {
	if ( is_admin() ) {
		return;
	}

	$current_url = home_url( add_query_arg( array(), $GLOBALS['wp']->request ) );
	$clean_url   = remove_query_arg( array( 'lang', 'googtrans' ), $current_url );
	?>
	<!-- Multilingual SEO Canonical & Alternate Tags -->
	<link rel="alternate" hreflang="x-default" href="<?php echo esc_url( $clean_url ); ?>" />
	<link rel="alternate" hreflang="en" href="<?php echo esc_url( $clean_url ); ?>" />
	<link rel="alternate" hreflang="hi" href="<?php echo esc_url( add_query_arg( 'lang', 'hi', $clean_url ) ); ?>" />
	<link rel="alternate" hreflang="mr" href="<?php echo esc_url( add_query_arg( 'lang', 'mr', $clean_url ) ); ?>" />
	<?php
}
add_action( 'wp_head', 'publication_theme_multilingual_hreflang', 2 );

/**
 * Render the Floating Right-Mid Corner Language Switcher Widget in wp_footer.
 */
function publication_theme_render_language_switcher() {
	?>
	<!-- Hidden Google Translate Mount Point -->
	<div id="google_translate_element" style="display:none !important;" aria-hidden="true"></div>

	<!-- Floating Right-Mid Corner Multilingual Widget -->
	<div class="pub-lang-widget" id="pub-lang-widget" role="region" aria-label="<?php esc_attr_e( 'Language Switcher', 'publication-theme' ); ?>">
		
		<!-- Trigger Pill Button in Right-Mid Corner -->
		<button
			type="button"
			class="pub-lang-trigger"
			id="pub-lang-trigger-btn"
			aria-haspopup="true"
			aria-expanded="false"
			aria-controls="pub-lang-dropdown-menu"
			aria-label="<?php esc_attr_e( 'Change Language / भाषा निवडा / भाषा चुनें', 'publication-theme' ); ?>"
		>
			<!-- Globe Icon -->
			<svg class="pub-lang-globe-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<circle cx="12" cy="12" r="10"></circle>
				<line x1="2" y1="12" x2="22" y2="12"></line>
				<path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
			</svg>

			<span class="pub-lang-active-label">English</span>

			<!-- Down Chevron -->
			<svg class="pub-lang-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<polyline points="6 9 12 15 18 9"></polyline>
			</svg>
		</button>

		<!-- Flyout Language Dropdown (Opens leftwards into view) -->
		<div class="pub-lang-dropdown" id="pub-lang-dropdown-menu" role="menu" aria-labelledby="pub-lang-trigger-btn">
			<div class="pub-lang-header">
				<span class="pub-lang-title"><?php esc_html_e( 'Select Language / भाषा', 'publication-theme' ); ?></span>
			</div>

			<ul class="pub-lang-list" role="presentation">
				<!-- English Option -->
				<li role="none">
					<button
						type="button"
						class="pub-lang-option-btn is-active"
						data-lang="en"
						role="menuitem"
						aria-selected="true"
					>
						<div class="pub-lang-meta">
							<span class="pub-lang-native">English</span>
							<span class="pub-lang-english-sub">Default (EN)</span>
						</div>
						<svg class="pub-lang-check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
					</button>
				</li>

				<!-- Hindi Option -->
				<li role="none">
					<button
						type="button"
						class="pub-lang-option-btn"
						data-lang="hi"
						role="menuitem"
						aria-selected="false"
					>
						<div class="pub-lang-meta">
							<span class="pub-lang-native">हिन्दी</span>
							<span class="pub-lang-english-sub">Hindi (HI)</span>
						</div>
						<svg class="pub-lang-check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
					</button>
				</li>

				<!-- Marathi Option -->
				<li role="none">
					<button
						type="button"
						class="pub-lang-option-btn"
						data-lang="mr"
						role="menuitem"
						aria-selected="false"
					>
						<div class="pub-lang-meta">
							<span class="pub-lang-native">मराठी</span>
							<span class="pub-lang-english-sub">Marathi (MR)</span>
						</div>
						<svg class="pub-lang-check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<polyline points="20 6 9 17 4 12"></polyline>
						</svg>
					</button>
				</li>
			</ul>
		</div>

	</div>
	<?php
}
add_action( 'wp_footer', 'publication_theme_render_language_switcher' );
