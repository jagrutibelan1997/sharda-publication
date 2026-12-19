<?php
/**
 * Advertising and monetization slots with VIP-compliant layout alignment and CLS prevention.
 *
 * Provides standardized IAB ad positions (Top Leaderboard, Sidebar MPU,
 * Mid-feed Billboard, In-Article MPU) with reserved bounding dimensions
 * to eliminate Cumulative Layout Shift (CLS) across mobile and desktop.
 *
 * Supports single banners or up to 5 rotating image banners per slot with
 * a configurable 2-5 second rotation interval (managed under Appearance -> Advertisements).
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'PUBLICATION_THEME_AD_MAX_BANNERS' ) ) {
	define( 'PUBLICATION_THEME_AD_MAX_BANNERS', 5 );
}

if ( ! defined( 'PUBLICATION_THEME_AD_MIN_SECONDS' ) ) {
	define( 'PUBLICATION_THEME_AD_MIN_SECONDS', 2 );
}

if ( ! defined( 'PUBLICATION_THEME_AD_MAX_SECONDS' ) ) {
	define( 'PUBLICATION_THEME_AD_MAX_SECONDS', 5 );
}

if ( ! defined( 'PUBLICATION_THEME_AD_DEFAULT_SECONDS' ) ) {
	define( 'PUBLICATION_THEME_AD_DEFAULT_SECONDS', 4 );
}

/**
 * Return configuration dictionary for all supported advertisement slots.
 *
 * @return array
 */
function publication_theme_get_ad_slots_config() {
	return array(
		'top_leaderboard'    => array(
			'title'       => __( 'Top Leaderboard', 'publication-theme' ),
			'location'    => __( 'Homepage Top (Below Navigation, Above Hero Story)', 'publication-theme' ),
			'ratio'       => '8:1 (Desktop) / 6.4:1 (Mobile)',
			'dimensions'  => '728×90 px (Standard) or 970×250 px (Billboard) / 320×50 px (Mobile)',
			'best_size'   => '728 × 90 px or 970 × 250 px',
			'css_mod'     => 'ad-slot-leaderboard',
			'description' => __( 'High-impact primary banner placed at the very top of the publication homepage.', 'publication-theme' ),
		),
		'sidebar_mpu'        => array(
			'title'       => __( 'Sidebar Rectangle (MPU)', 'publication-theme' ),
			'location'    => __( 'Homepage Sidebar (Right column next to Trending Stories)', 'publication-theme' ),
			'ratio'       => '6:5 (1.2:1) or 1:2 (Half-Page)',
			'dimensions'  => '300×250 px (Medium Rectangle) or 300×600 px (Half Page)',
			'best_size'   => '300 × 250 px or 300 × 600 px',
			'css_mod'     => 'ad-slot-mpu',
			'description' => __( 'Sticky or prominent sidebar unit seen alongside latest editorial analysis and rankings.', 'publication-theme' ),
		),
		'mid_feed_billboard' => array(
			'title'       => __( 'Mid-Feed Billboard', 'publication-theme' ),
			'location'    => __( 'Homepage Middle (Between Latest News and Mobile Comparisons)', 'publication-theme' ),
			'ratio'       => '3.88:1 (~4:1) or 8:1',
			'dimensions'  => '970×250 px (Billboard) or 728×90 px (Leaderboard)',
			'best_size'   => '970 × 250 px',
			'css_mod'     => 'ad-slot-billboard',
			'description' => __( 'Full-width high-visibility editorial break between homepage coverage sections.', 'publication-theme' ),
		),
		'article_in_content' => array(
			'title'       => __( 'In-Article Sponsor Unit', 'publication-theme' ),
			'location'    => __( 'Single Article Pages (Directly below post body content)', 'publication-theme' ),
			'ratio'       => '6:5 (1.2:1) or 8:1',
			'dimensions'  => '300×250 px / 336×280 px / 728×90 px',
			'best_size'   => '300 × 250 px or 728 × 90 px',
			'css_mod'     => 'ad-slot-in-article',
			'description' => __( 'Engaged audience unit displayed immediately after the reader finishes an article.', 'publication-theme' ),
		),
	);
}

/**
 * Return clamped rotation interval in seconds (2-5s) for an ad slot.
 *
 * @param array $slot_settings Saved slot settings.
 * @return int
 */
function publication_theme_get_slot_rotation_seconds( $slot_settings ) {
	if ( ! is_array( $slot_settings ) || ! isset( $slot_settings['rotation_seconds'] ) ) {
		return PUBLICATION_THEME_AD_DEFAULT_SECONDS;
	}

	$seconds = absint( $slot_settings['rotation_seconds'] );
	if ( $seconds < PUBLICATION_THEME_AD_MIN_SECONDS || $seconds > PUBLICATION_THEME_AD_MAX_SECONDS ) {
		return max( PUBLICATION_THEME_AD_MIN_SECONDS, min( PUBLICATION_THEME_AD_MAX_SECONDS, $seconds ? $seconds : PUBLICATION_THEME_AD_DEFAULT_SECONDS ) );
	}

	return $seconds;
}

/**
 * Return normalized list of configured banner creatives for an ad slot.
 *
 * Supports the multi-banner `banners` array with automatic fallback to legacy
 * single-image fields (`image_url`, `link_url`, `alt_text`, `open_new_tab`).
 *
 * @param array  $slot_settings Saved slot settings.
 * @param string $fallback_alt  Fallback alt text if banner alt is empty.
 * @return array List of active banner arrays.
 */
function publication_theme_get_slot_banners( $slot_settings, $fallback_alt = '' ) {
	$banners = array();

	if ( ! empty( $slot_settings['banners'] ) && is_array( $slot_settings['banners'] ) ) {
		foreach ( $slot_settings['banners'] as $banner ) {
			if ( ! is_array( $banner ) || empty( $banner['image_url'] ) ) {
				continue;
			}
			$image_url = esc_url( $banner['image_url'] );
			if ( empty( $image_url ) ) {
				continue;
			}
			$banners[] = array(
				'image_url'    => $image_url,
				'link_url'     => ! empty( $banner['link_url'] ) ? esc_url( $banner['link_url'] ) : '',
				'alt_text'     => ! empty( $banner['alt_text'] ) ? $banner['alt_text'] : $fallback_alt,
				'open_new_tab' => isset( $banner['open_new_tab'] ) ? (bool) $banner['open_new_tab'] : true,
			);
			if ( count( $banners ) >= PUBLICATION_THEME_AD_MAX_BANNERS ) {
				break;
			}
		}
	}

	// Backward compatibility: fall back to legacy single-banner fields.
	if ( empty( $banners ) && ! empty( $slot_settings['image_url'] ) ) {
		$image_url = esc_url( $slot_settings['image_url'] );
		if ( ! empty( $image_url ) ) {
			$banners[] = array(
				'image_url'    => $image_url,
				'link_url'     => ! empty( $slot_settings['link_url'] ) ? esc_url( $slot_settings['link_url'] ) : '',
				'alt_text'     => ! empty( $slot_settings['alt_text'] ) ? $slot_settings['alt_text'] : $fallback_alt,
				'open_new_tab' => ! empty( $slot_settings['open_new_tab'] ),
			);
		}
	}

	return $banners;
}

/**
 * Build HTML markup for a single image banner (with optional click-through link).
 *
 * @param array $banner    Normalized banner array.
 * @param bool  $is_hidden Whether this slide starts hidden inside a rotator.
 * @param bool  $is_multi  Whether this banner is inside a multi-banner rotator.
 * @return string Escaped HTML markup.
 */
function publication_theme_build_ad_banner_html( $banner, $is_hidden = false, $is_multi = false ) {
	$image_url = esc_url( $banner['image_url'] );
	$link_url  = ! empty( $banner['link_url'] ) ? esc_url( $banner['link_url'] ) : '';
	$alt_text  = esc_attr( $banner['alt_text'] );
	$target    = ! empty( $banner['open_new_tab'] ) ? '_blank' : '_self';
	$loading   = $is_multi ? 'eager' : 'lazy';

	$img_tag = sprintf(
		'<img src="%1$s" alt="%2$s" class="ad-banner-img" loading="%3$s" decoding="async" />',
		$image_url,
		$alt_text,
		esc_attr( $loading )
	);

	if ( empty( $link_url ) ) {
		return $img_tag;
	}

	$tabindex_attr = $is_hidden ? ' tabindex="-1"' : '';

	return sprintf(
		'<a href="%1$s" target="%2$s" rel="noopener sponsored" class="ad-banner-link" aria-label="%3$s"%4$s>%5$s</a>',
		$link_url,
		esc_attr( $target ),
		$alt_text,
		$tabindex_attr,
		$img_tag
	);
}

if ( ! function_exists( 'publication_theme_ad_slot' ) ) :
	/**
	 * Render an advertising slot with proper semantics, alignment, and CLS reservation.
	 *
	 * @param string $slot_id Identifier for the slot: 'top_leaderboard', 'sidebar_mpu', 'mid_feed_billboard', 'article_in_content'.
	 * @param array  $args    Additional configuration arguments.
	 */
	function publication_theme_ad_slot( $slot_id, $args = array() ) {
		$slot_id = sanitize_key( $slot_id );

		$defaults = array(
			'custom_class' => '',
			'show_label'   => true,
		);
		$args     = wp_parse_args( $args, $defaults );

		$slot_configs = publication_theme_get_ad_slots_config();

		$config = isset( $slot_configs[ $slot_id ] ) ? $slot_configs[ $slot_id ] : array(
			'title'       => __( 'Sponsored Placement', 'publication-theme' ),
			'dimensions'  => 'Responsive Unit',
			'css_mod'     => 'ad-slot-generic',
			'description' => '',
		);

		$slot_settings = array();

		// First allow third-party ad managers (GAM / Prebid / AdSense) to supply live scripts via filter.
		$ad_markup = apply_filters( 'publication_theme_ad_content', '', $slot_id, $args );

		// If no filter override, check our WordPress Dashboard theme settings.
		if ( empty( $ad_markup ) ) {
			$all_ads_settings = get_option( 'publication_theme_ads_settings', array() );
			$slot_settings    = isset( $all_ads_settings[ $slot_id ] ) && is_array( $all_ads_settings[ $slot_id ] ) ? $all_ads_settings[ $slot_id ] : array();

			$banners     = publication_theme_get_slot_banners( $slot_settings, $config['title'] );
			$custom_code = ! empty( $slot_settings['custom_code'] ) ? trim( $slot_settings['custom_code'] ) : '';

			$has_creative = ! empty( $banners ) || ! empty( $custom_code );
			$is_paused    = ( isset( $slot_settings['status'] ) && 'paused' === $slot_settings['status'] );

			// Auto-enable if creative exists unless explicitly paused.
			$is_enabled = $has_creative && ! $is_paused;
			if ( ! empty( $slot_settings['enabled'] ) && ! $is_paused ) {
				$is_enabled = true;
			}

			if ( $is_enabled && $has_creative ) {
				if ( ! empty( $custom_code ) ) {
					$ad_markup = $custom_code;
				} elseif ( 1 === count( $banners ) ) {
					$ad_markup = publication_theme_build_ad_banner_html( $banners[0], false, false );
				} elseif ( count( $banners ) > 1 ) {
					$rotation_seconds = publication_theme_get_slot_rotation_seconds( $slot_settings );
					$rotation_ms      = $rotation_seconds * 1000;

					$slides_html = '';
					$dots_html   = '';

					foreach ( $banners as $index => $banner ) {
						$is_active = ( 0 === $index );
						$slides_html .= sprintf(
							'<div class="ad-slide%1$s" aria-hidden="%2$s">%3$s</div>',
							$is_active ? ' is-active' : '',
							$is_active ? 'false' : 'true',
							publication_theme_build_ad_banner_html( $banner, ! $is_active, true )
						);

						$dot_label = sprintf(
							/* translators: 1: slide number, 2: total slides */
							__( 'Show advertisement %1$d of %2$d', 'publication-theme' ),
							$index + 1,
							count( $banners )
						);

						$dots_html .= sprintf(
							'<button type="button" class="ad-rotator-dot%1$s" aria-label="%2$s"%3$s></button>',
							$is_active ? ' is-active' : '',
							esc_attr( $dot_label ),
							$is_active ? ' aria-current="true"' : ''
						);
					}

					$ad_markup = sprintf(
						'<div class="ad-rotator" data-rotation-ms="%1$d" role="region" aria-roledescription="carousel" aria-label="%2$s">%3$s<div class="ad-rotator-dots" aria-label="%4$s">%5$s</div></div>',
						(int) $rotation_ms,
						esc_attr( $config['title'] ),
						$slides_html,
						esc_attr__( 'Choose advertisement slide', 'publication-theme' ),
						$dots_html
					);
				}
			}
		}

		$container_classes = array(
			'ad-unit-wrapper',
			$config['css_mod'],
			'ad-slot-' . $slot_id,
		);
		if ( ! empty( $args['custom_class'] ) ) {
			$container_classes[] = sanitize_html_class( $args['custom_class'] );
		}

		$box_classes = array( 'ad-placement-box' );
		if ( ! empty( $ad_markup ) ) {
			$box_classes[] = 'has-creative';
			$fit_mode      = ! empty( $slot_settings['fit_mode'] ) ? sanitize_html_class( $slot_settings['fit_mode'] ) : 'cover';
			$box_classes[] = 'ad-fit-' . $fit_mode;
		}

		?>
		<aside class="<?php echo esc_attr( implode( ' ', $container_classes ) ); ?>" aria-label="<?php esc_attr_e( 'Advertisement', 'publication-theme' ); ?>">
			<div class="ad-unit-inner">
				<?php if ( $args['show_label'] ) : ?>
					<span class="ad-disclosure-label" aria-hidden="true"><?php esc_html_e( 'ADVERTISEMENT', 'publication-theme' ); ?></span>
				<?php endif; ?>

				<div class="<?php echo esc_attr( implode( ' ', $box_classes ) ); ?>" data-slot="<?php echo esc_attr( $slot_id ); ?>">
					<?php if ( ! empty( $ad_markup ) ) : ?>
						<?php echo $ad_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built with esc_* helpers or filtered hook. ?>
					<?php else : ?>
						<!-- Standard High-Performance IAB Fallback / Placeholder Container -->
						<div class="ad-placeholder-creative" role="presentation">
							<div class="ad-placeholder-info">
								<span class="ad-placeholder-brand"><?php bloginfo( 'name' ); ?> &bull; <?php echo esc_html( $config['title'] ); ?></span>
								<span class="ad-placeholder-size"><?php echo esc_html( $config['dimensions'] ); ?></span>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</aside>
		<?php
		do_action( 'publication_theme_after_ad_slot', $slot_id );
	}
endif;

/**
 * Register Appearance -> Advertisements Admin Menu.
 */
function publication_theme_register_ads_admin_menu() {
	add_theme_page(
		__( 'Advertisements', 'publication-theme' ),
		__( 'Advertisements', 'publication-theme' ),
		'manage_options',
		'publication-theme-ads',
		'publication_theme_render_ads_admin_page'
	);
}
add_action( 'admin_menu', 'publication_theme_register_ads_admin_menu' );

/**
 * Enqueue Media Uploader scripts for Advertisements Admin Page.
 *
 * @param string $hook The current admin page hook.
 */
function publication_theme_ads_admin_scripts( $hook ) {
	if ( 'appearance_page_publication-theme-ads' !== $hook ) {
		return;
	}

	wp_enqueue_media();
}
add_action( 'admin_enqueue_scripts', 'publication_theme_ads_admin_scripts' );

/**
 * Handle saving of theme advertisements settings.
 */
function publication_theme_save_ads_settings() {
	if ( ! isset( $_POST['publication_theme_ads_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['publication_theme_ads_nonce'] ) ), 'publication_theme_save_ads' ) ) {
		wp_die( esc_html__( 'Security check failed. Please try again.', 'publication-theme' ) );
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'publication-theme' ) );
	}

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Fields sanitized individually below.
	$raw_slots    = isset( $_POST['ads'] ) && is_array( $_POST['ads'] ) ? wp_unslash( $_POST['ads'] ) : array();
	$sanitized    = array();
	$slots_config = publication_theme_get_ad_slots_config();

	foreach ( array_keys( $slots_config ) as $slot_id ) {
		$slot_data = isset( $raw_slots[ $slot_id ] ) && is_array( $raw_slots[ $slot_id ] ) ? $raw_slots[ $slot_id ] : array();

		$banners = array();
		if ( ! empty( $slot_data['banners'] ) && is_array( $slot_data['banners'] ) ) {
			foreach ( array_slice( $slot_data['banners'], 0, PUBLICATION_THEME_AD_MAX_BANNERS ) as $banner_data ) {
				if ( ! is_array( $banner_data ) ) {
					continue;
				}
				$b_image = ! empty( $banner_data['image_url'] ) ? esc_url_raw( trim( (string) $banner_data['image_url'] ) ) : '';
				if ( empty( $b_image ) ) {
					continue;
				}
				$banners[] = array(
					'image_url'    => $b_image,
					'link_url'     => ! empty( $banner_data['link_url'] ) ? esc_url_raw( trim( (string) $banner_data['link_url'] ) ) : '',
					'alt_text'     => ! empty( $banner_data['alt_text'] ) ? sanitize_text_field( (string) $banner_data['alt_text'] ) : '',
					'open_new_tab' => ! empty( $banner_data['open_new_tab'] ) ? 1 : 0,
				);
			}
		} elseif ( ! empty( $slot_data['image_url'] ) ) {
			$legacy_image = esc_url_raw( trim( (string) $slot_data['image_url'] ) );
			if ( ! empty( $legacy_image ) ) {
				$banners[] = array(
					'image_url'    => $legacy_image,
					'link_url'     => ! empty( $slot_data['link_url'] ) ? esc_url_raw( trim( (string) $slot_data['link_url'] ) ) : '',
					'alt_text'     => ! empty( $slot_data['alt_text'] ) ? sanitize_text_field( (string) $slot_data['alt_text'] ) : '',
					'open_new_tab' => ! empty( $slot_data['open_new_tab'] ) ? 1 : 0,
				);
			}
		}

		$primary_banner = ! empty( $banners ) ? $banners[0] : array(
			'image_url'    => '',
			'link_url'     => '',
			'alt_text'     => '',
			'open_new_tab' => 1,
		);

		$custom_code      = ! empty( $slot_data['custom_code'] ) ? wp_kses_post( (string) $slot_data['custom_code'] ) : '';
		$has_creative     = ! empty( $banners ) || ! empty( $custom_code );
		$rotation_seconds = publication_theme_get_slot_rotation_seconds( $slot_data );

		// Status selection: active or paused.
		$status = isset( $slot_data['status'] ) ? sanitize_text_field( (string) $slot_data['status'] ) : '';
		if ( 'paused' === $status ) {
			$enabled = 0;
			$status  = 'paused';
		} else {
			$enabled = ( 'active' === $status || ! empty( $slot_data['enabled'] ) || $has_creative ) ? 1 : 0;
			$status  = $enabled ? 'active' : 'paused';
		}

		$fit_mode = ( isset( $slot_data['fit_mode'] ) && 'contain' === $slot_data['fit_mode'] ) ? 'contain' : 'cover';

		$sanitized[ $slot_id ] = array(
			'enabled'          => $enabled,
			'status'           => $status,
			'fit_mode'         => $fit_mode,
			'rotation_seconds' => $rotation_seconds,
			'banners'          => $banners,
			// Sync legacy single-banner keys with slide #1 for backward compatibility.
			'image_url'        => $primary_banner['image_url'],
			'link_url'         => $primary_banner['link_url'],
			'alt_text'         => $primary_banner['alt_text'],
			'open_new_tab'     => $primary_banner['open_new_tab'],
			'custom_code'      => $custom_code,
		);
	}

	update_option( 'publication_theme_ads_settings', $sanitized );

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'    => 'publication-theme-ads',
				'updated' => 1,
			),
			admin_url( 'themes.php' )
		)
	);
	exit;
}
add_action( 'admin_init', 'publication_theme_save_ads_settings' );

/**
 * Render Appearance -> Advertisements Settings Page.
 */
function publication_theme_render_ads_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$slots_config     = publication_theme_get_ad_slots_config();
	$all_ads_settings = get_option( 'publication_theme_ads_settings', array() );
	?>
	<div class="wrap" style="max-width: 1060px; margin-top: 20px;">
		<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
			<div>
				<h1 style="font-size: 24px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">
					<?php esc_html_e( 'Advertisement Placements & Rotating Banners', 'publication-theme' ); ?>
				</h1>
				<p style="color: #64748b; font-size: 14px; margin: 0;">
					<?php
					printf(
						/* translators: %d: maximum number of rotating banners per slot */
						esc_html__( 'Add up to %d sponsor banner images per slot with automatic 2–5 second rotation, hover/focus pause, and zero layout shift.', 'publication-theme' ),
						(int) PUBLICATION_THEME_AD_MAX_BANNERS
					);
					?>
				</p>
			</div>
			<div>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener" class="button">
					<?php esc_html_e( 'View Live Site ↗', 'publication-theme' ); ?>
				</a>
			</div>
		</div>

		<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible" style="margin-bottom: 24px;">
				<p><strong><?php esc_html_e( 'Advertisement settings have been saved successfully!', 'publication-theme' ); ?></strong></p>
			</div>
		<?php endif; ?>

		<!-- Aspect Ratio & Sizing Quick Reference Guide -->
		<div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #b91c1c; border-radius: 6px; padding: 18px 20px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
			<h2 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 10px 0;">
				<?php esc_html_e( 'Recommended Image Aspect Ratios & Rotation Settings', 'publication-theme' ); ?>
			</h2>
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; font-size: 13px;">
				<div style="background: #f8fafc; padding: 10px 14px; border-radius: 4px; border: 1px solid #e2e8f0;">
					<strong style="color: #0f172a; display: block; margin-bottom: 2px;">1. <?php esc_html_e( 'Top Leaderboard', 'publication-theme' ); ?></strong>
					<span style="color: #2563eb; font-weight: 700; font-family: monospace;">8:1</span> (728 × 90 px)<br>
					<span style="color: #64748b;"><?php esc_html_e( 'Mobile:', 'publication-theme' ); ?> 320 × 50 px</span>
				</div>
				<div style="background: #f8fafc; padding: 10px 14px; border-radius: 4px; border: 1px solid #e2e8f0;">
					<strong style="color: #0f172a; display: block; margin-bottom: 2px;">2. <?php esc_html_e( 'Sidebar Rectangle', 'publication-theme' ); ?></strong>
					<span style="color: #2563eb; font-weight: 700; font-family: monospace;">6:5</span> (300 × 250 px)<br>
					<span style="color: #64748b;"><?php esc_html_e( 'Or Half-Page:', 'publication-theme' ); ?> 300 × 600 px</span>
				</div>
				<div style="background: #f8fafc; padding: 10px 14px; border-radius: 4px; border: 1px solid #e2e8f0;">
					<strong style="color: #0f172a; display: block; margin-bottom: 2px;">3. <?php esc_html_e( 'Mid-Feed Billboard', 'publication-theme' ); ?></strong>
					<span style="color: #2563eb; font-weight: 700; font-family: monospace;">3.88:1</span> (970 × 250 px)<br>
					<span style="color: #64748b;"><?php esc_html_e( 'Or Leaderboard:', 'publication-theme' ); ?> 728 × 90 px</span>
				</div>
				<div style="background: #f8fafc; padding: 10px 14px; border-radius: 4px; border: 1px solid #e2e8f0;">
					<strong style="color: #0f172a; display: block; margin-bottom: 2px;">4. <?php esc_html_e( 'In-Article Sponsor', 'publication-theme' ); ?></strong>
					<span style="color: #2563eb; font-weight: 700; font-family: monospace;">8:1 / 6:5</span> (728 × 90 / 300 × 250 px)<br>
					<span style="color: #64748b;"><?php esc_html_e( 'Rotation: 2s–5s per slide', 'publication-theme' ); ?></span>
				</div>
			</div>
		</div>

		<form method="post" action="<?php echo esc_url( admin_url( 'themes.php?page=publication-theme-ads' ) ); ?>">
			<?php wp_nonce_field( 'publication_theme_save_ads', 'publication_theme_ads_nonce' ); ?>

			<div style="display: flex; flex-direction: column; gap: 24px;">
				<?php
				foreach ( $slots_config as $slot_id => $slot ) :
					$data             = isset( $all_ads_settings[ $slot_id ] ) && is_array( $all_ads_settings[ $slot_id ] ) ? $all_ads_settings[ $slot_id ] : array();
					$existing_banners = publication_theme_get_slot_banners( $data, '' );
					$rotation_seconds = publication_theme_get_slot_rotation_seconds( $data );
					$custom_code      = isset( $data['custom_code'] ) ? $data['custom_code'] : '';
					$fit_mode         = isset( $data['fit_mode'] ) ? $data['fit_mode'] : 'cover';

					$has_content = ! empty( $existing_banners ) || ! empty( $custom_code );
					$is_paused   = isset( $data['status'] ) && 'paused' === $data['status'];
					$is_active   = ( isset( $data['status'] ) && 'active' === $data['status'] ) || ( ! $is_paused && $has_content ) || ! empty( $data['enabled'] );
					?>
					<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); overflow: hidden;">
						<!-- Card Header -->
						<div style="padding: 16px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
							<div>
								<span style="display: inline-block; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; background: #e2e8f0; color: #334155; padding: 2px 8px; border-radius: 4px; margin-bottom: 4px;">
									<?php echo esc_html( $slot['location'] ); ?>
								</span>
								<h2 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">
									<?php echo esc_html( $slot['title'] ); ?>
									<span style="font-size: 12px; font-weight: 600; color: #475569; margin-left: 6px;">
										<?php
										printf(
											/* translators: %d: number of active banners in this slot */
											esc_html__( '(%d active)', 'publication-theme' ),
											count( $existing_banners )
										);
										?>
									</span>
								</h2>
							</div>

							<div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
								<span style="font-family: monospace; font-size: 12px; background: #eff6ff; color: #1d4ed8; padding: 4px 10px; border-radius: 12px; border: 1px solid #bfdbfe;">
									<?php echo esc_html( $slot['dimensions'] ); ?>
								</span>

								<div style="display: flex; align-items: center; gap: 6px;">
									<label for="ad_status_<?php echo esc_attr( $slot_id ); ?>" class="screen-reader-text">
										<?php esc_html_e( 'Slot Status', 'publication-theme' ); ?>
									</label>
									<select
										id="ad_status_<?php echo esc_attr( $slot_id ); ?>"
										name="ads[<?php echo esc_attr( $slot_id ); ?>][status]"
										style="font-size: 13px; font-weight: 600; padding: 4px 10px; border-radius: 4px; border: 1px solid #cbd5e1; background: #ffffff; cursor: pointer;"
									>
										<option value="active" <?php selected( $is_active, true ); ?>><?php esc_html_e( 'Active (Visible on site)', 'publication-theme' ); ?></option>
										<option value="paused" <?php selected( $is_active, false ); ?>><?php esc_html_e( 'Paused (Hidden)', 'publication-theme' ); ?></option>
									</select>
								</div>
							</div>
						</div>

						<!-- Card Body -->
						<div style="padding: 20px;">
							<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 18px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
								<div>
									<label for="ad_rotation_<?php echo esc_attr( $slot_id ); ?>" style="display: block; font-weight: 700; font-size: 13px; margin-bottom: 4px; color: #1e293b;">
										<?php esc_html_e( 'Rotation Speed (Seconds per Banner)', 'publication-theme' ); ?>
									</label>
									<select
										id="ad_rotation_<?php echo esc_attr( $slot_id ); ?>"
										name="ads[<?php echo esc_attr( $slot_id ); ?>][rotation_seconds]"
										style="width: 100%; font-size: 13px; padding: 4px 8px; border-radius: 4px; border: 1px solid #cbd5e1;"
									>
										<?php for ( $sec = PUBLICATION_THEME_AD_MIN_SECONDS; $sec <= PUBLICATION_THEME_AD_MAX_SECONDS; $sec++ ) : ?>
											<option value="<?php echo esc_attr( (string) $sec ); ?>" <?php selected( $rotation_seconds, $sec ); ?>>
												<?php
												printf(
													/* translators: %d: rotation interval in seconds */
													esc_html__( 'Every %d seconds', 'publication-theme' ),
													(int) $sec
												);
												?>
											</option>
										<?php endfor; ?>
									</select>
									<p style="font-size: 11px; color: #64748b; margin: 4px 0 0 0;">
										<?php esc_html_e( 'Applies when 2 or more banners are added. Automatically pauses on hover/focus.', 'publication-theme' ); ?>
									</p>
								</div>

								<div>
									<label for="ad_fit_<?php echo esc_attr( $slot_id ); ?>" style="display: block; font-weight: 700; font-size: 13px; margin-bottom: 4px; color: #1e293b;">
										<?php esc_html_e( 'Image Fitting & Ratio Adjustment', 'publication-theme' ); ?>
									</label>
									<select
										id="ad_fit_<?php echo esc_attr( $slot_id ); ?>"
										name="ads[<?php echo esc_attr( $slot_id ); ?>][fit_mode]"
										style="width: 100%; font-size: 13px; padding: 4px 8px; border-radius: 4px; border: 1px solid #cbd5e1;"
									>
										<option value="cover" <?php selected( $fit_mode, 'cover' ); ?>>
											<?php esc_html_e( 'Auto-Adapt & Fill Exact Ratio (Recommended)', 'publication-theme' ); ?>
										</option>
										<option value="contain" <?php selected( $fit_mode, 'contain' ); ?>>
											<?php esc_html_e( 'Fit Full Image (Preserve edges / No Crop)', 'publication-theme' ); ?>
										</option>
									</select>
									<p style="font-size: 11px; color: #64748b; margin: 4px 0 0 0;">
										<?php esc_html_e( 'Target ratio:', 'publication-theme' ); ?> <code style="color: #b91c1c; font-weight: bold;"><?php echo esc_html( $slot['ratio'] ); ?></code>
									</p>
								</div>
							</div>

							<!-- Up to 5 Rotating Banner Slides -->
							<div style="display: flex; flex-direction: column; gap: 12px;">
								<?php
								for ( $i = 0; $i < PUBLICATION_THEME_AD_MAX_BANNERS; $i++ ) :
									$banner       = isset( $existing_banners[ $i ] ) ? $existing_banners[ $i ] : array();
									$b_image_url  = isset( $banner['image_url'] ) ? $banner['image_url'] : '';
									$b_link_url   = isset( $banner['link_url'] ) ? $banner['link_url'] : '';
									$b_alt_text   = isset( $banner['alt_text'] ) ? $banner['alt_text'] : '';
									$b_new_tab    = isset( $banner['open_new_tab'] ) ? (bool) $banner['open_new_tab'] : true;
									$field_key    = $slot_id . '_' . $i;
									$is_open      = ( 0 === $i || ! empty( $b_image_url ) );
									$slide_number = $i + 1;
									?>
									<details <?php echo $is_open ? 'open' : ''; ?> style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 14px;">
										<summary style="font-size: 13px; font-weight: 700; color: #0f172a; cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
											<span>
												<?php
												printf(
													/* translators: %d: banner slide number */
													esc_html__( 'Banner Slide %d', 'publication-theme' ),
													(int) $slide_number
												);
												?>
												<?php if ( ! empty( $b_alt_text ) ) : ?>
													<span style="font-weight: 400; color: #475569;"> — <?php echo esc_html( $b_alt_text ); ?></span>
												<?php elseif ( ! empty( $b_image_url ) ) : ?>
													<span style="font-weight: 400; color: #16a34a;"> — <?php esc_html_e( 'Image set', 'publication-theme' ); ?></span>
												<?php else : ?>
													<span style="font-weight: 400; color: #94a3b8;"> — <?php esc_html_e( 'Empty (optional)', 'publication-theme' ); ?></span>
												<?php endif; ?>
											</span>
										</summary>

										<div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #e2e8f0; display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
											<!-- Left Column: Media Uploader & Preview -->
											<div>
												<label for="ad_image_<?php echo esc_attr( $field_key ); ?>" style="display: block; font-weight: 700; font-size: 12px; margin-bottom: 6px; color: #1e293b;">
													<?php esc_html_e( 'Banner Image URL', 'publication-theme' ); ?>
												</label>

												<div style="display: flex; gap: 6px; margin-bottom: 8px;">
													<input
														type="url"
														id="ad_image_<?php echo esc_attr( $field_key ); ?>"
														name="ads[<?php echo esc_attr( $slot_id ); ?>][banners][<?php echo esc_attr( (string) $i ); ?>][image_url]"
														value="<?php echo esc_attr( $b_image_url ); ?>"
														placeholder="<?php esc_attr_e( 'https://... or Select Image', 'publication-theme' ); ?>"
														style="width: 100%;"
													/>
													<button
														type="button"
														class="button button-secondary upload-ad-image-btn"
														data-key="<?php echo esc_attr( $field_key ); ?>"
														data-slot="<?php echo esc_attr( $slot_id ); ?>"
														style="white-space: nowrap;"
													>
														<?php esc_html_e( 'Select', 'publication-theme' ); ?>
													</button>
													<button
														type="button"
														class="button remove-ad-image-btn"
														data-key="<?php echo esc_attr( $field_key ); ?>"
														style="color: #b91c1c; <?php echo empty( $b_image_url ) ? 'display: none;' : ''; ?>"
													>
														<?php esc_html_e( 'Remove', 'publication-theme' ); ?>
													</button>
												</div>

												<div
													id="ad_preview_<?php echo esc_attr( $field_key ); ?>"
													style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 4px; padding: 8px; min-height: 64px; display: flex; align-items: center; justify-content: center; text-align: center;"
												>
													<?php if ( ! empty( $b_image_url ) ) : ?>
														<img src="<?php echo esc_url( $b_image_url ); ?>" alt="<?php echo esc_attr( $b_alt_text ); ?>" style="max-width: 100%; max-height: 96px; border-radius: 4px; display: block;" />
													<?php else : ?>
														<span style="color: #94a3b8; font-size: 12px; font-style: italic;">
															<?php esc_html_e( 'No image selected.', 'publication-theme' ); ?>
														</span>
													<?php endif; ?>
												</div>
											</div>

											<!-- Right Column: Link, Alt Text, Target -->
											<div>
												<div style="margin-bottom: 10px;">
													<label for="ad_link_<?php echo esc_attr( $field_key ); ?>" style="display: block; font-weight: 700; font-size: 12px; margin-bottom: 4px; color: #1e293b;">
														<?php esc_html_e( 'Destination Click-Through URL', 'publication-theme' ); ?>
													</label>
													<input
														type="url"
														id="ad_link_<?php echo esc_attr( $field_key ); ?>"
														name="ads[<?php echo esc_attr( $slot_id ); ?>][banners][<?php echo esc_attr( (string) $i ); ?>][link_url]"
														value="<?php echo esc_attr( $b_link_url ); ?>"
														placeholder="<?php esc_attr_e( 'https://advertiser.com/landing-page', 'publication-theme' ); ?>"
														style="width: 100%;"
													/>
												</div>

												<div style="margin-bottom: 10px;">
													<label for="ad_alt_<?php echo esc_attr( $field_key ); ?>" style="display: block; font-weight: 700; font-size: 12px; margin-bottom: 4px; color: #1e293b;">
														<?php esc_html_e( 'Alt Text / Campaign Name', 'publication-theme' ); ?>
													</label>
													<input
														type="text"
														id="ad_alt_<?php echo esc_attr( $field_key ); ?>"
														name="ads[<?php echo esc_attr( $slot_id ); ?>][banners][<?php echo esc_attr( (string) $i ); ?>][alt_text]"
														value="<?php echo esc_attr( $b_alt_text ); ?>"
														placeholder="<?php esc_attr_e( 'e.g. Global Tech Summit 2026', 'publication-theme' ); ?>"
														style="width: 100%;"
													/>
												</div>

												<label style="display: flex; align-items: center; gap: 6px; font-size: 12px; color: #334155; cursor: pointer;">
													<input
														type="checkbox"
														name="ads[<?php echo esc_attr( $slot_id ); ?>][banners][<?php echo esc_attr( (string) $i ); ?>][open_new_tab]"
														value="1"
														<?php checked( true, $b_new_tab ); ?>
													/>
													<span><?php esc_html_e( 'Open link in a new browser tab', 'publication-theme' ); ?></span>
												</label>
											</div>
										</div>
									</details>
								<?php endfor; ?>
							</div>

							<!-- Optional Custom Ad Network / Script Tag Accordion -->
							<details style="margin-top: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 10px 14px;">
								<summary style="font-size: 12px; font-weight: 700; color: #475569; cursor: pointer;">
									<?php esc_html_e( 'Advanced: Custom HTML / Ad Network Markup (Optional alternative to banner images)', 'publication-theme' ); ?>
								</summary>
								<div style="margin-top: 10px;">
									<textarea
										name="ads[<?php echo esc_attr( $slot_id ); ?>][custom_code]"
										rows="3"
										style="width: 100%; font-family: monospace; font-size: 12px;"
										placeholder="<?php esc_attr_e( 'Optional custom HTML markup', 'publication-theme' ); ?>"
									><?php echo esc_textarea( $custom_code ); ?></textarea>
									<p style="font-size: 11px; color: #64748b; margin: 4px 0 0 0;">
										<?php esc_html_e( 'Note: If custom HTML is provided here, it takes precedence over the rotating banner images above.', 'publication-theme' ); ?>
									</p>
								</div>
							</details>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div style="margin-top: 24px; position: sticky; bottom: 20px; background: #ffffff; padding: 16px 20px; border-radius: 6px; border: 1px solid #cbd5e1; box-shadow: 0 4px 12px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: space-between; z-index: 10;">
				<div>
					<strong><?php esc_html_e( 'Ready to publish your advertisement updates?', 'publication-theme' ); ?></strong>
				</div>
				<div>
					<button type="submit" class="button button-primary button-large" style="font-size: 14px; padding: 6px 24px; height: auto;">
						<?php esc_html_e( 'Save Advertisements', 'publication-theme' ); ?>
					</button>
				</div>
			</div>
		</form>
	</div>

	<!-- Native WordPress Media Modal JavaScript (safe DOM updates) -->
	<script>
	jQuery(document).ready(function($) {
		var removedMessage = '<?php echo esc_js( __( 'Banner image removed. Save changes to apply.', 'publication-theme' ) ); ?>';
		var modalTitle = '<?php echo esc_js( __( 'Select or Upload Advertisement Banner', 'publication-theme' ) ); ?>';
		var modalButton = '<?php echo esc_js( __( 'Use this banner image', 'publication-theme' ) ); ?>';

		$('.upload-ad-image-btn').on('click', function(e) {
			e.preventDefault();
			var button = $(this);
			var fieldKey = button.data('key');
			var slotId = button.data('slot');

			var mediaFrame = wp.media({
				title: modalTitle,
				button: { text: modalButton },
				multiple: false,
				library: { type: 'image' }
			});

			mediaFrame.on('select', function() {
				var attachment = mediaFrame.state().get('selection').first().toJSON();
				var preview = $('#ad_preview_' + fieldKey);
				var img = $('<img>', {
					src: attachment.url,
					alt: attachment.alt || 'Banner preview'
				}).css({
					maxWidth: '100%',
					maxHeight: '96px',
					borderRadius: '4px',
					display: 'block'
				});

				$('#ad_image_' + fieldKey).val(attachment.url);
				preview.empty().append(img);
				$('#ad_status_' + slotId).val('active');
				button.siblings('.remove-ad-image-btn').show();
			});

			mediaFrame.open();
		});

		$('.remove-ad-image-btn').on('click', function(e) {
			e.preventDefault();
			var button = $(this);
			var fieldKey = button.data('key');
			var msg = $('<span>', { text: removedMessage }).css({
				color: '#94a3b8',
				fontSize: '12px',
				fontStyle: 'italic'
			});

			$('#ad_image_' + fieldKey).val('');
			$('#ad_preview_' + fieldKey).empty().append(msg);
			button.hide();
		});
	});
	</script>
	<?php
}
