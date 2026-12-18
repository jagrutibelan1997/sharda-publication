<?php
/**
 * AI Site Architect - Page Manager Class
 *
 * Manages website pages, template association, page creation via prompts,
 * and publishing to WordPress database.
 *
 * @package AISiteArchitect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AISA_Page_Manager {

	/**
	 * Get list of pages and templates for a given project or theme.
	 *
	 * @param int|string $project_id_or_slug
	 * @return array
	 */
	public static function get_pages( $project_id_or_slug ) {
		$theme_slug = '';
		$project = null;

		if ( is_numeric( $project_id_or_slug ) ) {
			$project = AISA_Database::get_project( (int) $project_id_or_slug );
			if ( $project ) {
				$theme_slug = $project['theme_slug'];
			}
		} else {
			$theme_slug = sanitize_key( $project_id_or_slug );
			$project = AISA_Database::get_project_by_theme( $theme_slug );
		}

		if ( empty( $theme_slug ) ) {
			return array();
		}

		$theme_dir = AISA_Security::get_safe_theme_path( $theme_slug );
		if ( ! $theme_dir || ! is_dir( $theme_dir ) ) {
			return array();
		}

		$pages = array();

		// Check templates directory
		$templates_dir = $theme_dir . '/templates';
		if ( is_dir( $templates_dir ) ) {
			$template_files = glob( $templates_dir . '/*.html' ) ?: array();
			foreach ( $template_files as $filepath ) {
				$filename = basename( $filepath, '.html' );
				$title = ucwords( str_replace( array( '-', '_' ), ' ', $filename ) );

				// Clean common template names
				if ( 'front-page' === $filename ) {
					$title = __( 'Home (Front Page)', 'ai-site-architect' );
				} elseif ( 'index' === $filename ) {
					$title = __( 'Main Index / Blog', 'ai-site-architect' );
				} elseif ( 'page' === $filename ) {
					$title = __( 'Default Page Template', 'ai-site-architect' );
				} elseif ( 'single' === $filename ) {
					$title = __( 'Single Post Template', 'ai-site-architect' );
				} elseif ( '404' === $filename ) {
					$title = __( '404 Error Page', 'ai-site-architect' );
				}

				// Check if corresponding WP Page exists
				$wp_page = get_page_by_path( $filename );

				$pages[] = array(
					'slug'         => $filename,
					'title'        => $title,
					'template'     => $filename . '.html',
					'file_size'    => size_format( filesize( $filepath ) ),
					'modified'     => gmdate( 'Y-m-d H:i:s', filemtime( $filepath ) ),
					'preview_url'  => AISA_Preview_Engine::get_preview_url( $theme_slug, $filename ),
					'is_wp_synced' => (bool) $wp_page,
					'wp_page_id'   => $wp_page ? $wp_page->ID : null,
					'status'       => $wp_page ? $wp_page->post_status : 'template_only',
				);
			}
		}

		// Also check project site_map if available
		if ( $project && ! empty( $project['site_map'] ) ) {
			$site_map = maybe_unserialize( $project['site_map'] );
			if ( is_string( $site_map ) ) {
				$site_map = json_decode( $site_map, true );
			}
			if ( is_array( $site_map ) ) {
				// Augment items with description or type
			}
		}

		return $pages;
	}

	/**
	 * Create a new page template and corresponding WordPress page using a prompt.
	 *
	 * @param int    $project_id
	 * @param string $title
	 * @param string $prompt
	 * @return array
	 */
	public static function create_page( $project_id, $title, $prompt = '' ) {
		$project = AISA_Database::get_project( $project_id );
		if ( ! $project ) {
			return array(
				'success' => false,
				'message' => __( 'Project not found.', 'ai-site-architect' ),
			);
		}

		$theme_slug = $project['theme_slug'];
		$theme_dir = AISA_Security::get_safe_theme_path( $theme_slug );
		if ( ! $theme_dir || ! is_dir( $theme_dir ) ) {
			return array(
				'success' => false,
				'message' => __( 'Theme directory not found.', 'ai-site-architect' ),
			);
		}

		$page_slug = sanitize_title( $title );
		$template_file = $theme_dir . '/templates/page-' . $page_slug . '.html';

		// Generate clean semantic HTML blocks for the page
		$content_html = '<!-- wp:template-part {"slug":"header","theme":"' . esc_attr( $theme_slug ) . '","tagName":"header"} /-->' . "\n\n";

		// Page banner
		$content_html .= '<main class="wp-block-group" style="padding-top:4rem;padding-bottom:5rem;">' . "\n";
		$content_html .= '<div class="wp-block-group alignwide" style="text-align:center;margin-bottom:3.5rem;">' . "\n";
		$content_html .= '  <h1 class="wp-block-heading" style="font-size:clamp(2.2rem, 4vw, 3.2rem);font-weight:800;letter-spacing:-0.03em;margin-bottom:1rem;">' . esc_html( $title ) . '</h1>' . "\n";
		if ( ! empty( $prompt ) ) {
			$content_html .= '  <p style="font-size:1.15rem;color:var(--wp--preset--color--muted, #64748b);max-width:650px;margin-left:auto;margin-right:auto;">' . esc_html( $prompt ) . '</p>' . "\n";
		}
		$content_html .= '</div>' . "\n\n";

		// Main content grid
		$content_html .= '<div class="wp-block-group alignwide" style="background:var(--wp--preset--color--surface, #1e293b);padding:clamp(2rem, 4vw, 3rem);border-radius:16px;border:1px solid rgba(255,255,255,0.08);">' . "\n";
		$content_html .= '  <div class="wp-block-columns">' . "\n";
		$content_html .= '    <div class="wp-block-column" style="flex-basis:60%;">' . "\n";
		$content_html .= '      <h2 style="font-size:1.75rem;margin-bottom:1rem;font-weight:700;">' . sprintf( esc_html__( 'About %s', 'ai-site-architect' ), esc_html( $title ) ) . '</h2>' . "\n";
		$content_html .= '      <p style="line-height:1.75;color:var(--wp--preset--color--muted, #94a3b8);">' . esc_html__( 'This page was intelligently planned and crafted by AI Site Architect. It conforms to standard WordPress block theme specifications and is fully responsive.', 'ai-site-architect' ) . '</p>' . "\n";
		$content_html .= '    </div>' . "\n";
		$content_html .= '    <div class="wp-block-column" style="flex-basis:40%;">' . "\n";
		$content_html .= '      <div style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.25);border-radius:12px;padding:24px;">' . "\n";
		$content_html .= '        <h3 style="font-size:1.25rem;font-weight:600;margin-bottom:0.75rem;color:#818cf8;">' . esc_html__( 'Key Highlights', 'ai-site-architect' ) . '</h3>' . "\n";
		$content_html .= '        <ul style="line-height:1.8;color:var(--wp--preset--color--text, #f8fafc);padding-left:20px;">' . "\n";
		$content_html .= '          <li>' . esc_html__( 'Seamless Gutenberg block integration', 'ai-site-architect' ) . '</li>' . "\n";
		$content_html .= '          <li>' . esc_html__( 'Optimized for high-speed performance', 'ai-site-architect' ) . '</li>' . "\n";
		$content_html .= '          <li>' . esc_html__( 'Accessible and search-engine friendly', 'ai-site-architect' ) . '</li>' . "\n";
		$content_html .= '        </ul>' . "\n";
		$content_html .= '      </div>' . "\n";
		$content_html .= '    </div>' . "\n";
		$content_html .= '  </div>' . "\n";
		$content_html .= '</div>' . "\n";
		$content_html .= '</main>' . "\n\n";

		$content_html .= '<!-- wp:template-part {"slug":"footer","theme":"' . esc_attr( $theme_slug ) . '","tagName":"footer"} /-->' . "\n";

		// Save template file
		file_put_contents( $template_file, $content_html );

		// Create corresponding WordPress page in DB
		$existing_page = get_page_by_path( $page_slug );
		$page_id = null;
		if ( ! $existing_page ) {
			$page_id = wp_insert_post( array(
				'post_title'   => wp_strip_all_tags( $title ),
				'post_name'    => $page_slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '<!-- wp:template-part {"slug":"header"} /--><p>' . esc_html( $prompt ) . '</p><!-- wp:template-part {"slug":"footer"} /-->',
			) );
		} else {
			$page_id = $existing_page->ID;
		}

		AISA_Database::log(
			'info',
			sprintf( 'Page created: %s (%s)', $title, $page_slug ),
			array( 'project_id' => $project_id, 'template' => basename( $template_file ), 'page_id' => $page_id )
		);

		return array(
			'success'     => true,
			'message'     => sprintf( __( 'Page "%s" generated and added to theme.', 'ai-site-architect' ), $title ),
			'slug'        => $page_slug,
			'template'    => 'page-' . $page_slug . '.html',
			'page_id'     => $page_id,
			'preview_url' => AISA_Preview_Engine::get_preview_url( $theme_slug, 'page-' . $page_slug ),
		);
	}

	/**
	 * Publish all pages planned for a theme to WordPress pages table.
	 *
	 * @param int $project_id
	 * @return array
	 */
	public static function publish_pages_to_wp( $project_id ) {
		$project = AISA_Database::get_project( $project_id );
		if ( ! $project ) {
			return array( 'success' => false, 'message' => 'Project not found' );
		}

		$theme_slug = $project['theme_slug'];
		$pages = self::get_pages( $project_id );
		$created_count = 0;

		foreach ( $pages as $p ) {
			if ( in_array( $p['slug'], array( 'index', 'single', '404', 'page' ), true ) ) {
				continue;
			}

			$slug = ( 'front-page' === $p['slug'] ) ? 'home' : $p['slug'];
			$existing = get_page_by_path( $slug );
			if ( ! $existing ) {
				wp_insert_post( array(
					'post_title'   => $p['title'],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
				) );
				$created_count++;
			}
		}

		return array(
			'success'       => true,
			'message'       => sprintf( __( '%d WordPress pages published and linked.', 'ai-site-architect' ), $created_count ),
			'created_count' => $created_count,
		);
	}
}
