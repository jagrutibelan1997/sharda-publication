<?php
/**
 * Advertising and monetization slots with VIP-compliant layout alignment and CLS prevention.
 *
 * Provides standardized IAB ad positions (Top Leaderboard, Sidebar MPU,
 * Mid-feed Billboard, In-Article MPU) with reserved bounding dimensions
 * to eliminate Cumulative Layout Shift (CLS) across mobile and desktop.
 *
 * Includes an Admin Management Screen under Appearance -> Advertisements
 * where site administrators can upload/select ad images from the Media Library,
 * set click-through URLs, or inject custom ad network scripts.
 *
 * @package Publication_Theme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return configuration dictionary for all supported advertisement slots.
 *
 * @return array
 */
function publication_theme_get_ad_slots_config() {
	return array(
		'top_leaderboard'    => array(
			'title'          => __( 'Top Leaderboard', 'publication-theme' ),
			'location'       => __( 'Homepage Top (Below Navigation, Above Hero Story)', 'publication-theme' ),
			'ratio'          => '8:1 (Desktop) / 6.4:1 (Mobile)',
			'dimensions'     => '728×90 px (Standard) or 970×250 px (Billboard) / 320×50 px (Mobile)',
			'best_size'      => '728 × 90 px or 970 × 250 px',
			'css_mod'        => 'ad-slot-leaderboard',
			'description'    => __( 'High-impact primary banner placed at the very top of the publication homepage.', 'publication-theme' ),
		),
		'sidebar_mpu'        => array(
			'title'          => __( 'Sidebar Rectangle (MPU)', 'publication-theme' ),
			'location'       => __( 'Homepage Sidebar (Right column next to Trending Stories)', 'publication-theme' ),
			'ratio'          => '6:5 (1.2:1) or 1:2 (Half-Page)',
			'dimensions'     => '300×250 px (Medium Rectangle) or 300×600 px (Half Page)',
			'best_size'      => '300 × 250 px or 300 × 600 px',
			'css_mod'        => 'ad-slot-mpu',
			'description'    => __( 'Sticky or prominent sidebar unit seen alongside latest editorial analysis and rankings.', 'publication-theme' ),
		),
		'mid_feed_billboard' => array(
			'title'          => __( 'Mid-Feed Billboard', 'publication-theme' ),
			'location'       => __( 'Homepage Middle (Between Latest News and Mobile Comparisons)', 'publication-theme' ),
			'ratio'          => '3.88:1 (~4:1) or 8:1',
			'dimensions'     => '970×250 px (Billboard) or 728×90 px (Leaderboard)',
			'best_size'      => '970 × 250 px',
			'css_mod'        => 'ad-slot-billboard',
			'description'    => __( 'Full-width high-visibility editorial break between homepage coverage sections.', 'publication-theme' ),
		),
		'article_in_content' => array(
			'title'          => __( 'In-Article Sponsor Unit', 'publication-theme' ),
			'location'       => __( 'Single Article Pages (Directly below post body content)', 'publication-theme' ),
			'ratio'          => '6:5 (1.2:1) or 8:1',
			'dimensions'     => '300×250 px / 336×280 px / 728×90 px',
			'best_size'      => '300 × 250 px or 728 × 90 px',
			'css_mod'        => 'ad-slot-in-article',
			'description'    => __( 'Engaged audience unit displayed immediately after the reader finishes an article.', 'publication-theme' ),
		),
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

		// First allow third-party ad managers (GAM / Prebid / AdSense) to supply live scripts via filter.
		$ad_markup = apply_filters( 'publication_theme_ad_content', '', $slot_id, $args );

		// If no filter override, check our WordPress Dashboard theme settings.
		if ( empty( $ad_markup ) ) {
			$all_ads_settings = get_option( 'publication_theme_ads_settings', array() );
			$slot_settings    = isset( $all_ads_settings[ $slot_id ] ) ? $all_ads_settings[ $slot_id ] : array();

			$image_url   = ! empty( $slot_settings['image_url'] ) ? esc_url( $slot_settings['image_url'] ) : '';
			$link_url    = ! empty( $slot_settings['link_url'] ) ? esc_url( $slot_settings['link_url'] ) : '';
			$alt_text    = ! empty( $slot_settings['alt_text'] ) ? esc_attr( $slot_settings['alt_text'] ) : esc_attr( $config['title'] );
			$target      = ! empty( $slot_settings['open_new_tab'] ) ? '_blank' : '_self';
			$custom_code = ! empty( $slot_settings['custom_code'] ) ? trim( $slot_settings['custom_code'] ) : '';

			$has_creative = ! empty( $image_url ) || ! empty( $custom_code );
			$is_paused    = ( isset( $slot_settings['status'] ) && 'paused' === $slot_settings['status'] );

			// Auto-enable if creative exists unless explicitly paused:
			$is_enabled = $has_creative && ! $is_paused;
			if ( ! empty( $slot_settings['enabled'] ) && ! $is_paused ) {
				$is_enabled = true;
			}

			if ( $is_enabled && $has_creative ) {
				if ( ! empty( $custom_code ) ) {
					$ad_markup = $custom_code;
				} elseif ( ! empty( $image_url ) ) {
					$img_tag = sprintf(
						'<img src="%1$s" alt="%2$s" class="ad-banner-img" loading="lazy" />',
						$image_url,
						$alt_text
					);

					if ( ! empty( $link_url ) ) {
						$ad_markup = sprintf(
							'<a href="%1$s" target="%2$s" rel="noopener sponsored" class="ad-banner-link" aria-label="%3$s">%4$s</a>',
							$link_url,
							esc_attr( $target ),
							$alt_text,
							$img_tag
						);
					} else {
						$ad_markup = $img_tag;
					}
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
						<?php echo $ad_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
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

	$raw_slots = isset( $_POST['ads'] ) && is_array( $_POST['ads'] ) ? $_POST['ads'] : array();
	$sanitized = array();

	$slots_config = publication_theme_get_ad_slots_config();

	foreach ( array_keys( $slots_config ) as $slot_id ) {
		$slot_data = isset( $raw_slots[ $slot_id ] ) && is_array( $raw_slots[ $slot_id ] ) ? $raw_slots[ $slot_id ] : array();

		$image_url    = ! empty( $slot_data['image_url'] ) ? esc_url_raw( trim( $slot_data['image_url'] ) ) : '';
		$custom_code  = ! empty( $slot_data['custom_code'] ) ? wp_kses_post( $slot_data['custom_code'] ) : '';
		$has_creative = ! empty( $image_url ) || ! empty( $custom_code );

		// Status selection: active or paused.
		$status = isset( $slot_data['status'] ) ? sanitize_text_field( $slot_data['status'] ) : '';
		if ( 'paused' === $status ) {
			$enabled = 0;
			$status  = 'paused';
		} else {
			// Auto-enable if creative is present or if explicitly active or enabled checkbox was present.
			$enabled = ( 'active' === $status || ! empty( $slot_data['enabled'] ) || $has_creative ) ? 1 : 0;
			$status  = $enabled ? 'active' : 'paused';
		}

		$fit_mode = ( isset( $slot_data['fit_mode'] ) && 'contain' === $slot_data['fit_mode'] ) ? 'contain' : 'cover';

		$sanitized[ $slot_id ] = array(
			'enabled'      => $enabled,
			'status'       => $status,
			'fit_mode'     => $fit_mode,
			'image_url'    => $image_url,
			'link_url'     => ! empty( $slot_data['link_url'] ) ? esc_url_raw( trim( $slot_data['link_url'] ) ) : '',
			'alt_text'     => ! empty( $slot_data['alt_text'] ) ? sanitize_text_field( $slot_data['alt_text'] ) : '',
			'open_new_tab' => ! empty( $slot_data['open_new_tab'] ) ? 1 : 0,
			'custom_code'  => $custom_code,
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
	<div class="wrap" style="max-width: 1040px; margin-top: 20px;">
		<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
			<div>
				<h1 style="font-size: 24px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">
					<?php esc_html_e( 'Advertisement Placements & Banners', 'publication-theme' ); ?>
				</h1>
				<p style="color: #64748b; font-size: 14px; margin: 0;">
					<?php esc_html_e( 'Upload custom sponsor banner images or paste ad network tags for the publication theme monetization slots.', 'publication-theme' ); ?>
				</p>
			</div>
			<div>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="button">
					<?php esc_html_e( 'View Live Site ↗', 'publication-theme' ); ?>
				</a>
			</div>
		</div>

		<?php if ( isset( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible" style="margin-bottom: 24px;">
				<p><strong><?php esc_html_e( 'Advertisement settings have been saved successfully!', 'publication-theme' ); ?></strong></p>
			</div>
		<?php endif; ?>

		<!-- Aspect Ratio & Sizing Quick Reference Guide -->
		<div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #b91c1c; border-radius: 6px; padding: 18px 20px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
			<h2 style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 10px 0;">
				<?php esc_html_e( '📐 Recommended Image Aspect Ratios & Dimensions', 'publication-theme' ); ?>
			</h2>
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; font-size: 13px;">
				<div style="background: #f8fafc; padding: 10px 14px; border-radius: 4px; border: 1px solid #e2e8f0;">
					<strong style="color: #0f172a; display: block; margin-bottom: 2px;">1. Top Leaderboard</strong>
					<span style="color: #2563eb; font-weight: 700; font-family: monospace;">Ratio: 8:1</span> (728 × 90 px)<br>
					<span style="color: #64748b;">Or Billboard: <strong>3.88:1</strong> (970 × 250 px)</span>
				</div>
				<div style="background: #f8fafc; padding: 10px 14px; border-radius: 4px; border: 1px solid #e2e8f0;">
					<strong style="color: #0f172a; display: block; margin-bottom: 2px;">2. Sidebar Rectangle</strong>
					<span style="color: #2563eb; font-weight: 700; font-family: monospace;">Ratio: 6:5 (1.2:1)</span> (300 × 250 px)<br>
					<span style="color: #64748b;">Or Half-Page: <strong>1:2</strong> (300 × 600 px)</span>
				</div>
				<div style="background: #f8fafc; padding: 10px 14px; border-radius: 4px; border: 1px solid #e2e8f0;">
					<strong style="color: #0f172a; display: block; margin-bottom: 2px;">3. Mid-Feed Billboard</strong>
					<span style="color: #2563eb; font-weight: 700; font-family: monospace;">Ratio: 3.88:1 (~4:1)</span> (970 × 250 px)<br>
					<span style="color: #64748b;">Or Leaderboard: <strong>8:1</strong> (728 × 90 px)</span>
				</div>
				<div style="background: #f8fafc; padding: 10px 14px; border-radius: 4px; border: 1px solid #e2e8f0;">
					<strong style="color: #0f172a; display: block; margin-bottom: 2px;">4. In-Article Sponsor</strong>
					<span style="color: #2563eb; font-weight: 700; font-family: monospace;">Ratio: 6:5 (1.2:1)</span> (300 × 250 px)<br>
					<span style="color: #64748b;">Or Wide Banner: <strong>8:1</strong> (728 × 90 px)</span>
				</div>
			</div>
		</div>

		<form method="post" action="<?php echo esc_url( admin_url( 'themes.php?page=publication-theme-ads' ) ); ?>">
			<?php wp_nonce_field( 'publication_theme_save_ads', 'publication_theme_ads_nonce' ); ?>

			<div style="display: flex; flex-direction: column; gap: 24px;">
				<?php
				foreach ( $slots_config as $slot_id => $slot ) :
					$data = isset( $all_ads_settings[ $slot_id ] ) ? $all_ads_settings[ $slot_id ] : array();
					$image_url    = isset( $data['image_url'] ) ? $data['image_url'] : '';
					$link_url     = isset( $data['link_url'] ) ? $data['link_url'] : '';
					$alt_text     = isset( $data['alt_text'] ) ? $data['alt_text'] : '';
					$open_new_tab = isset( $data['open_new_tab'] ) ? (bool) $data['open_new_tab'] : true;
					$custom_code  = isset( $data['custom_code'] ) ? $data['custom_code'] : '';
					$fit_mode     = isset( $data['fit_mode'] ) ? $data['fit_mode'] : 'cover';

					$has_content = ! empty( $image_url ) || ! empty( $custom_code );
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
								</h2>
							</div>

							<div style="display: flex; align-items: center; gap: 12px;">
								<span style="font-family: monospace; font-size: 12px; background: #eff6ff; color: #1d4ed8; padding: 4px 10px; border-radius: 12px; border: 1px solid #bfdbfe;">
									<?php echo esc_html( $slot['dimensions'] ); ?>
								</span>

								<!-- Prominent Status Selector -->
								<div style="display: flex; align-items: center; gap: 6px;">
									<label for="ad_status_<?php echo esc_attr( $slot_id ); ?>" class="screen-reader-text">
										<?php esc_html_e( 'Slot Status', 'publication-theme' ); ?>
									</label>
									<select
										id="ad_status_<?php echo esc_attr( $slot_id ); ?>"
										name="ads[<?php echo esc_attr( $slot_id ); ?>][status]"
										style="font-size: 13px; font-weight: 600; padding: 4px 10px; border-radius: 4px; border: 1px solid #cbd5e1; background: #ffffff; cursor: pointer;"
									>
										<option value="active" <?php selected( $is_active, true ); ?>>🟢 <?php esc_html_e( 'Active (Visible on site)', 'publication-theme' ); ?></option>
										<option value="paused" <?php selected( $is_active, false ); ?>>⏸️ <?php esc_html_e( 'Paused (Hidden)', 'publication-theme' ); ?></option>
									</select>
								</div>
							</div>
						</div>

						<!-- Card Body -->
						<div style="padding: 20px;">
							<p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">
								<?php echo esc_html( $slot['description'] ); ?>
								<strong><?php esc_html_e( 'Target Aspect Ratio:', 'publication-theme' ); ?></strong> <code style="color: #b91c1c; font-weight: bold;"><?php echo esc_html( $slot['ratio'] ); ?></code>
							</p>

							<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
								<!-- Left Column: Media Uploader & Image URL -->
								<div>
									<label style="display: block; font-weight: 700; font-size: 13px; margin-bottom: 6px; color: #1e293b;">
										<?php esc_html_e( 'Advertisement Banner Image', 'publication-theme' ); ?>
									</label>

									<div style="display: flex; gap: 8px; margin-bottom: 10px;">
										<input
											type="url"
											id="ad_image_<?php echo esc_attr( $slot_id ); ?>"
											name="ads[<?php echo esc_attr( $slot_id ); ?>][image_url]"
											value="<?php echo esc_attr( $image_url ); ?>"
											placeholder="<?php esc_attr_e( 'https://... or click Select Image', 'publication-theme' ); ?>"
											style="width: 100%;"
										/>
										<button
											type="button"
											class="button button-secondary upload-ad-image-btn"
											data-slot="<?php echo esc_attr( $slot_id ); ?>"
											style="white-space: nowrap;"
										>
											<?php esc_html_e( 'Select Image', 'publication-theme' ); ?>
										</button>
										<button
											type="button"
											class="button remove-ad-image-btn"
											data-slot="<?php echo esc_attr( $slot_id ); ?>"
											style="color: #b91c1c; <?php echo empty( $image_url ) ? 'display: none;' : ''; ?>"
										>
											<?php esc_html_e( 'Remove', 'publication-theme' ); ?>
										</button>
									</div>

									<!-- Live Image Preview Box -->
									<div
										id="ad_preview_<?php echo esc_attr( $slot_id ); ?>"
										style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 4px; padding: 12px; min-height: 80px; display: flex; align-items: center; justify-content: center; text-align: center;"
									>
										<?php if ( ! empty( $image_url ) ) : ?>
											<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $alt_text ); ?>" style="max-width: 100%; max-height: 120px; border-radius: 4px; display: block;" />
										<?php else : ?>
											<span style="color: #94a3b8; font-size: 12px; font-style: italic;">
												<?php printf( esc_html__( 'No image uploaded yet. (Recommended ratio: %1$s | Size: %2$s)', 'publication-theme' ), esc_html( $slot['ratio'] ), esc_html( $slot['best_size'] ) ); ?>
											</span>
										<?php endif; ?>
									</div>
								</div>

								<!-- Right Column: Destination Link, Alt Text, and Target -->
								<div>
									<div style="margin-bottom: 12px;">
										<label for="ad_link_<?php echo esc_attr( $slot_id ); ?>" style="display: block; font-weight: 700; font-size: 13px; margin-bottom: 4px; color: #1e293b;">
											<?php esc_html_e( 'Destination Click-Through URL', 'publication-theme' ); ?>
										</label>
										<input
											type="url"
											id="ad_link_<?php echo esc_attr( $slot_id ); ?>"
											name="ads[<?php echo esc_attr( $slot_id ); ?>][link_url]"
											value="<?php echo esc_attr( $link_url ); ?>"
											placeholder="<?php esc_attr_e( 'https://advertiser.com/landing-page', 'publication-theme' ); ?>"
											style="width: 100%;"
										/>
									</div>

									<div style="margin-bottom: 12px;">
										<label for="ad_alt_<?php echo esc_attr( $slot_id ); ?>" style="display: block; font-weight: 700; font-size: 13px; margin-bottom: 4px; color: #1e293b;">
											<?php esc_html_e( 'Alt Text / Campaign Name (Accessibility)', 'publication-theme' ); ?>
										</label>
										<input
											type="text"
											id="ad_alt_<?php echo esc_attr( $slot_id ); ?>"
											name="ads[<?php echo esc_attr( $slot_id ); ?>][alt_text]"
											value="<?php echo esc_attr( $alt_text ); ?>"
											placeholder="<?php esc_attr_e( 'e.g. Acme Tech Summit 2026', 'publication-theme' ); ?>"
											style="width: 100%;"
										/>
									</div>

									<div style="margin-bottom: 14px;">
										<label for="ad_fit_<?php echo esc_attr( $slot_id ); ?>" style="display: block; font-weight: 700; font-size: 13px; margin-bottom: 4px; color: #1e293b;">
											<?php esc_html_e( 'Image Fitting & Ratio Adjustment', 'publication-theme' ); ?>
										</label>
										<select
											id="ad_fit_<?php echo esc_attr( $slot_id ); ?>"
											name="ads[<?php echo esc_attr( $slot_id ); ?>][fit_mode]"
											style="width: 100%; font-size: 13px; padding: 4px 8px; border-radius: 4px; border: 1px solid #cbd5e1;"
										>
											<option value="cover" <?php selected( $fit_mode, 'cover' ); ?>>
												<?php esc_html_e( '📐 Auto-Adapt & Fill Exact Ratio (Crop to match dimensions) - Recommended', 'publication-theme' ); ?>
											</option>
											<option value="contain" <?php selected( $fit_mode, 'contain' ); ?>>
												<?php esc_html_e( '🔍 Fit Full Image (Preserve original edges / No Crop)', 'publication-theme' ); ?>
											</option>
										</select>
										<p style="font-size: 11px; color: #64748b; margin: 4px 0 0 0;">
											<?php esc_html_e( 'Auto-Adapt scales any uploaded image to fill the exact slot dimension with zero distortion and zero layout shift.', 'publication-theme' ); ?>
										</p>
									</div>

									<div>
										<label style="display: flex; align-items: center; gap: 6px; font-size: 13px; color: #334155; cursor: pointer;">
											<input
												type="checkbox"
												name="ads[<?php echo esc_attr( $slot_id ); ?>][open_new_tab]"
												value="1"
												<?php checked( true, $open_new_tab ); ?>
											/>
											<span><?php esc_html_e( 'Open destination link in a new browser tab (target="_blank")', 'publication-theme' ); ?></span>
										</label>
									</div>
								</div>
							</div>

							<!-- Optional Custom Ad Network / Script Tag Accordion -->
							<details style="margin-top: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 10px 14px;">
								<summary style="font-size: 12px; font-weight: 700; color: #475569; cursor: pointer;">
									<?php esc_html_e( 'Advanced: Custom HTML / Google AdSense / Script Tag (Optional alternative to banner image)', 'publication-theme' ); ?>
								</summary>
								<div style="margin-top: 10px;">
									<textarea
										name="ads[<?php echo esc_attr( $slot_id ); ?>][custom_code]"
										rows="3"
										style="width: 100%; font-family: monospace; font-size: 12px;"
										placeholder="<?php esc_attr_e( '<script async src="..."></script> or <ins class="adsbygoogle" ...></ins>', 'publication-theme' ); ?>"
									><?php echo esc_textarea( $custom_code ); ?></textarea>
									<p style="font-size: 11px; color: #64748b; margin: 4px 0 0 0;">
										<?php esc_html_e( 'Note: If custom script or HTML is provided here, it takes precedence over the static banner image above.', 'publication-theme' ); ?>
									</p>
								</div>
							</details>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div style="margin-top: 24px; position: sticky; bottom: 20px; background: #ffffff; padding: 16px 20px; border-radius: 6px; border: 1px solid #cbd5e1; box-shadow: 0 4px 12px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: space-between;">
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

	<!-- Native WordPress Media Modal JavaScript -->
	<script>
	jQuery(document).ready(function($) {
		$('.upload-ad-image-btn').on('click', function(e) {
			e.preventDefault();
			var button = $(this);
			var slotId = button.data('slot');

			var mediaFrame = wp.media({
				title: '<?php echo esc_js( __( 'Select or Upload Advertisement Banner', 'publication-theme' ) ); ?>',
				button: {
					text: '<?php echo esc_js( __( 'Use this banner image', 'publication-theme' ) ); ?>'
				},
				multiple: false,
				library: {
					type: 'image'
				}
			});

			mediaFrame.on('select', function() {
				var attachment = mediaFrame.state().get('selection').first().toJSON();
				$('#ad_image_' + slotId).val(attachment.url);
				$('#ad_preview_' + slotId).html(
					'<img src="' + attachment.url + '" alt="Banner preview" style="max-width: 100%; max-height: 120px; border-radius: 4px; display: block;" />'
				);
				// Automatically activate status when image selected!
				$('#ad_status_' + slotId).val('active');
				button.siblings('.remove-ad-image-btn').show();
			});

			mediaFrame.open();
		});

		$('.remove-ad-image-btn').on('click', function(e) {
			e.preventDefault();
			var button = $(this);
			var slotId = button.data('slot');

			$('#ad_image_' + slotId).val('');
			$('#ad_preview_' + slotId).html(
				'<span style="color: #94a3b8; font-size: 12px; font-style: italic;"><?php echo esc_js( __( 'Banner image removed. Please save changes.', 'publication-theme' ) ); ?></span>'
			);
			$('#ad_status_' + slotId).val('paused');
			button.hide();
		});
	});
	</script>
	<?php
}
