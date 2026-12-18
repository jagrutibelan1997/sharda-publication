<?php
/**
 * AI Site Architect - Preview Engine Class
 *
 * Implements isolated staging and sandboxed previewing of generated themes
 * without altering or affecting the active production website.
 *
 * @package AISiteArchitect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AISA_Preview_Engine {

	/**
	 * Preview query parameter key.
	 */
	const PREVIEW_PARAM = 'aisa_preview';

	/**
	 * Active preview theme slug if currently in preview request.
	 *
	 * @var string|null
	 */
	private static $preview_theme = null;

	/**
	 * Initialize preview engine hooks.
	 */
	public static function init() {
		// Detect preview request early on 'init'
		add_action( 'init', array( __CLASS__, 'detect_preview_request' ), 1 );

		// Custom template & stylesheet filters when preview is active
		add_filter( 'template', array( __CLASS__, 'filter_template' ), 999 );
		add_filter( 'stylesheet', array( __CLASS__, 'filter_stylesheet' ), 999 );
		add_filter( 'pre_option_template', array( __CLASS__, 'filter_stylesheet' ), 999 );
		add_filter( 'pre_option_stylesheet', array( __CLASS__, 'filter_stylesheet' ), 999 );

		// Hook into wp_enqueue_scripts and wp_footer to inject sandbox helper
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_sandbox_assets' ), 999 );
		add_action( 'wp_footer', array( __CLASS__, 'render_preview_badge' ), 999 );

		// Handle standalone direct preview route
		add_action( 'template_redirect', array( __CLASS__, 'handle_direct_template_preview' ), 1 );
	}

	/**
	 * Check if current HTTP request is an AI Site Architect sandbox preview.
	 *
	 * @return bool
	 */
	public static function is_preview_active() {
		return ! empty( self::$preview_theme );
	}

	/**
	 * Get current preview theme slug.
	 *
	 * @return string|null
	 */
	public static function get_preview_theme() {
		return self::$preview_theme;
	}

	/**
	 * Detect if the request contains valid preview params and user permissions.
	 */
	public static function detect_preview_request() {
		if ( ! isset( $_GET[ self::PREVIEW_PARAM ] ) || '1' !== sanitize_text_field( $_GET[ self::PREVIEW_PARAM ] ) ) {
			return;
		}

		$theme_slug = isset( $_GET['theme'] ) ? sanitize_key( $_GET['theme'] ) : '';
		$nonce      = isset( $_GET['aisa_nonce'] ) ? sanitize_text_field( $_GET['aisa_nonce'] ) : '';
		$token      = isset( $_GET['aisa_token'] ) ? sanitize_text_field( $_GET['aisa_token'] ) : '';

		if ( empty( $theme_slug ) ) {
			return;
		}

		// Security Check: Verify user has capabilities, valid preview nonce, or valid cryptographic preview token
		$valid_token = ! empty( $token ) && (
			hash_equals( wp_hash( 'aisa_preview_' . $theme_slug . '_' . gmdate( 'Y-m-d' ) ), $token ) ||
			hash_equals( wp_hash( 'aisa_preview_' . $theme_slug . '_' . gmdate( 'Y-m-d', strtotime( '-1 day' ) ) ), $token )
		);

		$is_authorized = current_user_can( 'edit_theme_options' )
			|| wp_verify_nonce( $nonce, 'aisa_preview_' . $theme_slug )
			|| $valid_token;

		if ( ! $is_authorized ) {
			wp_die(
				esc_html__( 'Unauthorized access: You do not have permission to preview this theme.', 'ai-site-architect' ),
				esc_html__( 'Preview Authorization Failed', 'ai-site-architect' ),
				array( 'response' => 403 )
			);
		}

		// Validate that the requested theme exists in wp-content/themes/
		$theme_dir = AISA_Security::get_safe_theme_path( $theme_slug );
		if ( ! $theme_dir || ! is_dir( $theme_dir ) ) {
			wp_die(
				esc_html__( 'The requested theme does not exist or has an invalid path.', 'ai-site-architect' ),
				esc_html__( 'Theme Not Found', 'ai-site-architect' ),
				array( 'response' => 404 )
			);
		}

		self::$preview_theme = $theme_slug;

		// Prevent search engine indexing of previews
		add_action( 'wp_head', function () {
			echo '<meta name="robots" content="noindex, nofollow, noarchive" />' . "\n";
		}, 1 );
	}

	/**
	 * Filter template directory name to the preview theme.
	 *
	 * @param string $template
	 * @return string
	 */
	public static function filter_template( $template ) {
		if ( self::$preview_theme ) {
			return self::$preview_theme;
		}
		return $template;
	}

	/**
	 * Filter stylesheet directory name to the preview theme.
	 *
	 * @param string $stylesheet
	 * @return string
	 */
	public static function filter_stylesheet( $stylesheet ) {
		if ( self::$preview_theme ) {
			return self::$preview_theme;
		}
		return $stylesheet;
	}

	/**
	 * Handle direct template rendering for templates within the preview theme.
	 */
	public static function handle_direct_template_preview() {
		if ( ! self::is_preview_active() ) {
			return;
		}

		self::render_sandboxed_preview();
		exit;
	}

	/**
	 * Render the full sandboxed theme template with all parts, patterns, blocks, and styles.
	 */
	public static function render_sandboxed_preview() {
		$theme_slug    = self::$preview_theme;
		$theme_dir     = AISA_Security::get_safe_theme_path( $theme_slug );
		$page_template = isset( $_GET['template'] ) ? sanitize_key( $_GET['template'] ) : 'front-page';

		// Clean template name if user passed 'page-xxx'
		$template_candidates = array(
			$theme_dir . '/templates/' . $page_template . '.html',
			$theme_dir . '/templates/' . ( strpos( $page_template, 'page-' ) === 0 ? $page_template : 'page-' . $page_template ) . '.html',
			$theme_dir . '/templates/front-page.html',
			$theme_dir . '/templates/index.html',
			$theme_dir . '/templates/page.html',
		);

		$matched_template = null;
		foreach ( $template_candidates as $cand ) {
			if ( file_exists( $cand ) ) {
				$matched_template = $cand;
				break;
			}
		}

		if ( ! $matched_template || ! is_readable( $matched_template ) ) {
			wp_die(
				esc_html__( 'Template file could not be found for this preview.', 'ai-site-architect' ),
				esc_html__( 'Template Missing', 'ai-site-architect' ),
				array( 'response' => 404 )
			);
		}

		$raw_content = file_get_contents( $matched_template );

		// 1. Expand template parts (2 passes to handle nested parts like nav inside header)
		for ( $pass = 0; $pass < 2; $pass++ ) {
			$raw_content = preg_replace_callback(
				'/<!--\s*wp:template-part\s+({[^}]+})\s*\/-->/s',
				function ( $matches ) use ( $theme_dir ) {
					$attrs = json_decode( $matches[1], true );
					$slug = $attrs['slug'] ?? '';
					$part_file = $theme_dir . '/parts/' . $slug . '.html';
					if ( file_exists( $part_file ) ) {
						return file_get_contents( $part_file );
					}
					return '';
				},
				$raw_content
			);
		}

		// 2. Expand patterns
		$raw_content = preg_replace_callback(
			'/<!--\s*wp:pattern\s+({[^}]+})\s*\/-->/s',
			function ( $matches ) use ( $theme_dir ) {
				$attrs = json_decode( $matches[1], true );
				$slug = $attrs['slug'] ?? '';
				$parts = explode( '/', $slug );
				$pattern_name = end( $parts );

				$pattern_php  = $theme_dir . '/patterns/' . $pattern_name . '.php';
				$pattern_html = $theme_dir . '/patterns/' . $pattern_name . '.html';

				if ( file_exists( $pattern_php ) ) {
					ob_start();
					include $pattern_php;
					return ob_get_clean();
				} elseif ( file_exists( $pattern_html ) ) {
					return file_get_contents( $pattern_html );
				}
				return '';
			},
			$raw_content
		);

		// 3. Setup post context for dynamic single article blocks if previewing an article
		$is_single = ( $page_template === 'single' || strpos( $matched_template, 'single.html' ) !== false );
		if ( $is_single ) {
			$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;
			$preview_post = $post_id ? get_post( $post_id ) : null;
			if ( ! $preview_post ) {
				$preview_posts = get_posts(
					array(
						'numberposts' => 1,
						'post_type'   => 'post',
						'post_status' => 'publish',
					)
				);
				if ( ! empty( $preview_posts ) ) {
					$preview_post = $preview_posts[0];
				}
			}
			if ( $preview_post ) {
				$GLOBALS['post'] = $preview_post;
				setup_postdata( $GLOBALS['post'] );
			}
		}

		// 4. Render Gutenberg blocks into standard HTML
		$rendered_body = function_exists( 'do_blocks' ) ? do_blocks( $raw_content ) : $raw_content;

		if ( $is_single ) {
			wp_reset_postdata();
		}

		// 5. Generate CSS variables and utility classes from theme.json
		$css_vars = '';
		$utility_classes = '';
		$theme_json_file = $theme_dir . '/theme.json';

		if ( file_exists( $theme_json_file ) ) {
			$tj = json_decode( file_get_contents( $theme_json_file ), true );
			if ( ! empty( $tj['settings']['color']['palette'] ) ) {
				$css_vars .= ":root {\n";
				foreach ( $tj['settings']['color']['palette'] as $p ) {
					$pslug = $p['slug'];
					$pcol  = $p['color'];
					$css_vars .= "  --wp--preset--color--{$pslug}: {$pcol};\n";
					$utility_classes .= ".has-{$pslug}-color { color: var(--wp--preset--color--{$pslug}) !important; }\n";
					$utility_classes .= ".has-{$pslug}-background-color { background-color: var(--wp--preset--color--{$pslug}) !important; }\n";
				}
				$css_vars .= "}\n";
			}
		}

		// Read custom theme styles
		$style_css  = file_exists( $theme_dir . '/style.css' ) ? file_get_contents( $theme_dir . '/style.css' ) : '';
		$custom_css = file_exists( $theme_dir . '/assets/css/theme-custom.css' ) ? file_get_contents( $theme_dir . '/assets/css/theme-custom.css' ) : '';
		$theme_interactions_js = file_exists( $theme_dir . '/assets/js/theme-interactions.js' ) ? file_get_contents( $theme_dir . '/assets/js/theme-interactions.js' ) : '';

		// Sandbox Bridge JS
		$sandbox_js = file_exists( AISA_PLUGIN_DIR . 'admin/js/preview-sandbox.js' ) ? file_get_contents( AISA_PLUGIN_DIR . 'admin/js/preview-sandbox.js' ) : '';

		// Block library stylesheet URL
		$block_library_css = includes_url( 'css/dist/block-library/style.min.css' );

		?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow, noarchive">
	<title><?php echo esc_html( sprintf( __( 'AI Sandboxed Preview: %s', 'ai-site-architect' ), $theme_slug ) ); ?></title>
	<link rel="stylesheet" id="wp-block-library-css" href="<?php echo esc_url( $block_library_css ); ?>">
	<style>
		/* theme.json tokens */
		<?php echo $css_vars; ?>
		<?php echo $utility_classes; ?>

		/* style.css & custom styles */
		<?php echo $style_css; ?>
		<?php echo $custom_css; ?>

		/* Full Site Editing Standard Grid Classes */
		.alignwide { max-width: 1200px; margin-left: auto; margin-right: auto; }
		.alignfull { max-width: 100%; width: 100%; margin-left: auto; margin-right: auto; }
		.is-layout-flex { display: flex; }
		.is-content-justification-space-between { justify-content: space-between; }
		.is-nowrap { flex-wrap: nowrap; }
		.wp-block-buttons { display: flex; gap: 0.75rem; flex-wrap: wrap; }
		.wp-block-button__link { display: inline-block; text-decoration: none; font-weight: 600; cursor: pointer; transition: all 0.2s ease; }

		/* Sandbox Hover & Selection Indicators */
		.aisa-section-hover {
			outline: 2px dashed #38bdf8 !important;
			outline-offset: -2px !important;
			cursor: pointer !important;
			position: relative !important;
		}
		.aisa-section-selected {
			outline: 3px solid #6366f1 !important;
			outline-offset: -3px !important;
			box-shadow: 0 0 25px rgba(99,102,241,0.35) !important;
		}
		.aisa-section-hover::after {
			content: attr(data-aisa-label);
			position: absolute;
			top: 8px;
			left: 8px;
			background: #0f172a;
			color: #38bdf8;
			padding: 4px 10px;
			border-radius: 4px;
			font-size: 11.5px;
			font-weight: 600;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
			z-index: 100000;
			pointer-events: none;
			border: 1px solid rgba(56,189,248,0.35);
			box-shadow: 0 4px 6px -1px rgba(0,0,0,0.4);
		}
		@keyframes aisa-pulse {
			0%, 100% { opacity: 1; transform: scale(1); }
			50% { opacity: 0.4; transform: scale(0.85); }
		}
	</style>
</head>
<body class="aisa-preview-body">
	<?php echo $rendered_body; ?>

	<!-- Floating Sandbox Preview Badge -->
	<div id="aisa-sandbox-badge" style="position:fixed;bottom:16px;right:16px;z-index:999999;background:rgba(15,23,42,0.92);backdrop-filter:blur(8px);color:#38bdf8;padding:8px 14px;border-radius:9999px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;font-size:12px;font-weight:600;box-shadow:0 10px 25px -5px rgba(0,0,0,0.5),0 0 0 1px rgba(56,189,248,0.25);display:flex;align-items:center;gap:8px;pointer-events:none;user-select:none;">
		<span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#22c55e;animation:aisa-pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;"></span>
		<span>AI Sandboxed Preview &bull; <?php echo esc_html( $theme_slug ); ?></span>
	</div>

	<!-- Theme JS Interactions -->
	<?php if ( ! empty( $theme_interactions_js ) ) : ?>
		<script><?php echo $theme_interactions_js; ?></script>
	<?php endif; ?>

	<!-- In-Iframe Sandbox Bridge Script -->
	<?php if ( ! empty( $sandbox_js ) ) : ?>
		<script><?php echo $sandbox_js; ?></script>
	<?php endif; ?>
</body>
</html>
		<?php
	}

	/**
	 * Enqueue sandbox bridge script inside preview iframe (when standard theme rendering is used).
	 */
	public static function enqueue_sandbox_assets() {
		if ( ! self::is_preview_active() ) {
			return;
		}

		wp_enqueue_script(
			'aisa-preview-sandbox',
			AISA_PLUGIN_URL . 'admin/js/preview-sandbox.js',
			array(),
			AISA_VERSION,
			true
		);

		wp_localize_script(
			'aisa-preview-sandbox',
			'aisaPreviewConfig',
			array(
				'themeSlug' => self::$preview_theme,
				'siteUrl'   => home_url(),
				'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			)
		);
	}

	/**
	 * Render floating indicator inside preview iframe.
	 */
	public static function render_preview_badge() {
		if ( ! self::is_preview_active() ) {
			return;
		}
		?>
		<div id="aisa-sandbox-badge" style="position:fixed;bottom:16px;right:16px;z-index:999999;background:rgba(15,23,42,0.92);backdrop-filter:blur(8px);color:#38bdf8;padding:8px 14px;border-radius:9999px;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;font-size:12px;font-weight:600;box-shadow:0 10px 25px -5px rgba(0,0,0,0.5),0 0 0 1px rgba(56,189,248,0.25);display:flex;align-items:center;gap:8px;pointer-events:none;user-select:none;">
			<span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#22c55e;animation:aisa-pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;"></span>
			<span>AI Sandboxed Preview &bull; <?php echo esc_html( self::$preview_theme ); ?></span>
		</div>
		<?php
	}

	/**
	 * Generate an isolated preview URL for a theme.
	 *
	 * @param string $theme_slug
	 * @param string $template
	 * @return string
	 */
	public static function get_preview_url( $theme_slug, $template = '' ) {
		$nonce = wp_create_nonce( 'aisa_preview_' . $theme_slug );
		$token = wp_hash( 'aisa_preview_' . $theme_slug . '_' . gmdate( 'Y-m-d' ) );

		$params = array(
			self::PREVIEW_PARAM => '1',
			'theme'             => $theme_slug,
			'aisa_nonce'        => $nonce,
			'aisa_token'        => $token,
		);

		if ( ! empty( $template ) ) {
			$params['template'] = $template;
		}

		return add_query_arg( $params, home_url( '/' ) );
	}
}
