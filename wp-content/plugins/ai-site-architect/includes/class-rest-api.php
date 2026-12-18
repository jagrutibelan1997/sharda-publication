<?php
/**
 * AI Site Architect - REST API Controller
 *
 * Exposes secure REST endpoints for AI generation, chat edits, theme management,
 * page creation, revision control, settings, and logging.
 *
 * @package AISiteArchitect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AISA_REST_API {

	const NAMESPACE = 'ai-site-architect/v1';

	/**
	 * Register REST API routes.
	 */
	public static function register_routes() {
		// 1. Generation & Planning
		register_rest_route( self::NAMESPACE, '/plan', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'handle_plan' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		register_rest_route( self::NAMESPACE, '/generate', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'handle_generate' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		// 2. Conversational Edit (Chat)
		register_rest_route( self::NAMESPACE, '/chat', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'handle_chat' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		// 3. Projects
		register_rest_route( self::NAMESPACE, '/projects', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'handle_get_projects' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		register_rest_route( self::NAMESPACE, '/projects/(?P<id>\d+)', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'handle_get_project' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		// 4. Themes
		register_rest_route( self::NAMESPACE, '/themes', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'handle_get_themes' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		register_rest_route( self::NAMESPACE, '/themes/activate', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'handle_activate_theme' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		register_rest_route( self::NAMESPACE, '/themes/duplicate', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'handle_duplicate_theme' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		register_rest_route( self::NAMESPACE, '/themes/delete', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'handle_delete_theme' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		register_rest_route( self::NAMESPACE, '/themes/export', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'handle_export_theme' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		register_rest_route( self::NAMESPACE, '/themes/colors', array(
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'handle_get_theme_colors' ),
				'permission_callback' => array( __CLASS__, 'check_permissions' ),
			),
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'handle_update_theme_colors' ),
				'permission_callback' => array( __CLASS__, 'check_permissions' ),
			),
		) );

		// 5. Pages
		register_rest_route( self::NAMESPACE, '/pages', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'handle_get_pages' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		register_rest_route( self::NAMESPACE, '/pages/create', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'handle_create_page' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		register_rest_route( self::NAMESPACE, '/pages/publish-wp', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'handle_publish_pages' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		// 6. Revisions
		register_rest_route( self::NAMESPACE, '/revisions', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'handle_get_revisions' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		register_rest_route( self::NAMESPACE, '/revisions/restore', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'handle_restore_revision' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		register_rest_route( self::NAMESPACE, '/revisions/diff', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'handle_get_diff' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		// 7. Settings
		register_rest_route( self::NAMESPACE, '/settings', array(
			array(
				'methods'             => 'GET',
				'callback'            => array( __CLASS__, 'handle_get_settings' ),
				'permission_callback' => array( __CLASS__, 'check_permissions' ),
			),
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'handle_save_settings' ),
				'permission_callback' => array( __CLASS__, 'check_permissions' ),
			),
		) );

		register_rest_route( self::NAMESPACE, '/settings/test-connection', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'handle_test_connection' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );

		// 8. Logs
		register_rest_route( self::NAMESPACE, '/logs', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'handle_get_logs' ),
			'permission_callback' => array( __CLASS__, 'check_permissions' ),
		) );
	}

	/**
	 * Permission check: Only users with edit_theme_options can manage AI Site Architect.
	 *
	 * @return bool
	 */
	public static function check_permissions() {
		return AISA_Security::check_permissions( 'edit_theme_options' );
	}

	/**
	 * Handler: Plan website from user prompt.
	 */
	public static function handle_plan( WP_REST_Request $request ) {
		$params  = $request->get_json_params() ?: array();
		$prompt  = isset( $params['prompt'] ) ? sanitize_textarea_field( $params['prompt'] ) : '';
		$options = isset( $params['options'] ) && is_array( $params['options'] ) ? $params['options'] : array();

		if ( empty( $prompt ) ) {
			return new WP_REST_Response( array(
				'success' => false,
				'message' => __( 'Please enter a description for your website.', 'ai-site-architect' ),
			), 400 );
		}

		$plan = AISA_Planner::generate_plan( $prompt, $options );
		return new WP_REST_Response( array(
			'success' => true,
			'plan'    => $plan,
		), 200 );
	}

	/**
	 * Handler: Generate theme from plan.
	 */
	public static function handle_generate( WP_REST_Request $request ) {
		$params = $request->get_json_params() ?: array();
		$plan   = isset( $params['plan'] ) && is_array( $params['plan'] ) ? $params['plan'] : array();

		if ( empty( $plan ) || empty( $plan['theme_slug'] ) ) {
			return new WP_REST_Response( array(
				'success' => false,
				'message' => __( 'Invalid or missing website plan.', 'ai-site-architect' ),
			), 400 );
		}

		$result = AISA_Theme_Generator::generate_theme( $plan );
		if ( ! $result['success'] ) {
			return new WP_REST_Response( $result, 500 );
		}

		// Register in database
		$project_id = AISA_Database::create_project( array(
			'name'          => $plan['site_name'] ?? 'AI Website',
			'theme_slug'    => $result['theme_slug'],
			'prompt'        => $plan['raw_prompt'] ?? '',
			'site_map'      => $plan['site_map'] ?? array(),
			'design_tokens' => $plan['palette'] ?? array(),
			'status'        => 'draft',
		) );

		// Initial revision snapshot
		AISA_Revision_Manager::create_snapshot( $project_id, $plan['raw_prompt'] ?? 'Initial creation', 'Initial site generation' );

		// Initial greeting message in chat history
		AISA_Database::add_message( array(
			'project_id' => $project_id,
			'role'       => 'assistant',
			'content'    => sprintf(
				__( "I've generated your complete website theme **%s** with %d templates and %d block patterns!\n\nYou can interactively preview it on the right, switch devices, or ask me for any modifications (e.g. *\"Change accent color to purple\"*, *\"Make hero section wider\"*, *\"Add pricing table\"*).", 'ai-site-architect' ),
				$plan['site_name'] ?? $result['theme_slug'],
				count( $result['templates'] ?? array() ),
				count( $result['patterns'] ?? array() )
			),
		) );

		$result['project_id']  = $project_id;
		$result['preview_url'] = AISA_Preview_Engine::get_preview_url( $result['theme_slug'] );

		return new WP_REST_Response( $result, 200 );
	}

	/**
	 * Handler: Conversational edit (chat).
	 */
	public static function handle_chat( WP_REST_Request $request ) {
		$params     = $request->get_json_params() ?: array();
		$project_id = isset( $params['project_id'] ) ? (int) $params['project_id'] : 0;
		$prompt     = isset( $params['prompt'] ) ? sanitize_textarea_field( $params['prompt'] ) : '';
		$context    = isset( $params['context'] ) && is_array( $params['context'] ) ? $params['context'] : array();

		if ( ! $project_id || empty( $prompt ) ) {
			return new WP_REST_Response( array(
				'success' => false,
				'message' => __( 'Missing project ID or message prompt.', 'ai-site-architect' ),
			), 400 );
		}

		$result = AISA_Editor::process_edit( $project_id, $prompt, $context );
		return new WP_REST_Response( $result, $result['success'] ? 200 : 500 );
	}

	/**
	 * Handler: Get projects list.
	 */
	public static function handle_get_projects( WP_REST_Request $request ) {
		$projects = AISA_Database::get_projects();
		return new WP_REST_Response( array(
			'success'  => true,
			'projects' => $projects,
		), 200 );
	}

	/**
	 * Handler: Get single project.
	 */
	public static function handle_get_project( WP_REST_Request $request ) {
		$id = (int) $request->get_param( 'id' );
		$project = AISA_Database::get_project( $id );
		if ( ! $project ) {
			return new WP_REST_Response( array( 'success' => false, 'message' => 'Project not found' ), 404 );
		}

		$messages = AISA_Database::get_messages( $id );
		$revisions = AISA_Database::get_revisions( $id );
		$pages = AISA_Page_Manager::get_pages( $id );

		return new WP_REST_Response( array(
			'success'     => true,
			'project'     => $project,
			'messages'    => $messages,
			'revisions'   => $revisions,
			'pages'       => $pages,
			'preview_url' => AISA_Preview_Engine::get_preview_url( $project['theme_slug'] ),
		), 200 );
	}

	/**
	 * Handler: Get themes.
	 */
	public static function handle_get_themes( WP_REST_Request $request ) {
		$themes = AISA_Theme_Manager::get_themes( true );
		return new WP_REST_Response( array(
			'success' => true,
			'themes'  => $themes,
		), 200 );
	}

	/**
	 * Handler: Activate theme.
	 */
	public static function handle_activate_theme( WP_REST_Request $request ) {
		$params = $request->get_json_params() ?: array();
		$slug   = isset( $params['slug'] ) ? sanitize_key( $params['slug'] ) : '';

		if ( empty( $slug ) ) {
			return new WP_REST_Response( array( 'success' => false, 'message' => 'Slug is required' ), 400 );
		}

		$res = AISA_Theme_Manager::activate_theme( $slug );
		return new WP_REST_Response( $res, $res['success'] ? 200 : 500 );
	}

	/**
	 * Handler: Duplicate theme.
	 */
	public static function handle_duplicate_theme( WP_REST_Request $request ) {
		$params   = $request->get_json_params() ?: array();
		$slug     = isset( $params['slug'] ) ? sanitize_key( $params['slug'] ) : '';
		$new_name = isset( $params['new_name'] ) ? sanitize_text_field( $params['new_name'] ) : '';

		$res = AISA_Theme_Manager::duplicate_theme( $slug, $new_name );
		return new WP_REST_Response( $res, $res['success'] ? 200 : 500 );
	}

	/**
	 * Handler: Delete theme.
	 */
	public static function handle_delete_theme( WP_REST_Request $request ) {
		$params = $request->get_json_params() ?: array();
		$slug   = isset( $params['slug'] ) ? sanitize_key( $params['slug'] ) : '';

		$res = AISA_Theme_Manager::delete_theme( $slug );
		return new WP_REST_Response( $res, $res['success'] ? 200 : 500 );
	}

	/**
	 * Handler: Export theme to ZIP.
	 */
	public static function handle_export_theme( WP_REST_Request $request ) {
		$slug = sanitize_key( $request->get_param( 'slug' ) );
		$res = AISA_Theme_Manager::export_theme_zip( $slug );
		if ( ! $res['success'] ) {
			return new WP_REST_Response( $res, 500 );
		}

		// If accessed directly from browser via GET request (e.g. window.location or link click)
		$accept = isset( $_SERVER['HTTP_ACCEPT'] ) ? $_SERVER['HTTP_ACCEPT'] : '';
		$is_json_request = ( false !== strpos( $accept, 'application/json' ) );

		if ( ! $is_json_request && ! empty( $res['zip_path'] ) && file_exists( $res['zip_path'] ) ) {
			if ( ! headers_sent() ) {
				header( 'Content-Description: File Transfer' );
				header( 'Content-Type: application/zip' );
				header( 'Content-Disposition: attachment; filename="' . esc_attr( $res['filename'] ) . '"' );
				header( 'Expires: 0' );
				header( 'Cache-Control: must-revalidate' );
				header( 'Pragma: public' );
				header( 'Content-Length: ' . filesize( $res['zip_path'] ) );
				readfile( $res['zip_path'] );
				exit;
			}
		}

		return new WP_REST_Response( $res, 200 );
	}

	/**
	 * Handler: Get theme colors palette.
	 */
	public static function handle_get_theme_colors( WP_REST_Request $request ) {
		$theme_slug = sanitize_key( $request->get_param( 'slug' ) ?: $request->get_param( 'theme_slug' ) );
		$project_id = (int) $request->get_param( 'project_id' );

		if ( ! $theme_slug && $project_id ) {
			$project = AISA_Database::get_project( $project_id );
			if ( $project && ! empty( $project['theme_slug'] ) ) {
				$theme_slug = $project['theme_slug'];
			}
		}

		if ( empty( $theme_slug ) ) {
			return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Theme slug or project ID required.', 'ai-site-architect' ) ), 400 );
		}

		$theme_dir = AISA_Security::get_safe_theme_path( $theme_slug );
		if ( ! is_dir( $theme_dir ) ) {
			return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Theme directory not found.', 'ai-site-architect' ) ), 404 );
		}

		$colors = array(
			'accent'     => '#6366f1',
			'primary'    => '#f8fafc',
			'background' => '#0f172a',
			'surface'    => '#1e293b',
			'text'       => '#f8fafc',
			'muted'      => '#94a3b8',
			'border'     => '#334155',
		);

		$theme_json_file = $theme_dir . '/theme.json';
		if ( file_exists( $theme_json_file ) ) {
			$tj = json_decode( file_get_contents( $theme_json_file ), true );
			if ( ! empty( $tj['settings']['color']['palette'] ) ) {
				foreach ( $tj['settings']['color']['palette'] as $p ) {
					$pslug = $p['slug'] ?? '';
					if ( isset( $colors[ $pslug ] ) && ! empty( $p['color'] ) ) {
						$colors[ $pslug ] = $p['color'];
					}
				}
			}
		}

		return new WP_REST_Response( array(
			'success'    => true,
			'theme_slug' => $theme_slug,
			'colors'     => $colors,
		), 200 );
	}

	/**
	 * Handler: Update theme colors palette and hex tokens.
	 */
	public static function handle_update_theme_colors( WP_REST_Request $request ) {
		$theme_slug = sanitize_key( $request->get_param( 'slug' ) ?: $request->get_param( 'theme_slug' ) );
		$project_id = (int) $request->get_param( 'project_id' );
		$raw_colors = (array) $request->get_param( 'colors' );

		if ( ! $theme_slug && $project_id ) {
			$project = AISA_Database::get_project( $project_id );
			if ( $project && ! empty( $project['theme_slug'] ) ) {
				$theme_slug = $project['theme_slug'];
			}
		}

		if ( empty( $theme_slug ) ) {
			return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Theme slug or project ID is required.', 'ai-site-architect' ) ), 400 );
		}

		$theme_dir = AISA_Security::get_safe_theme_path( $theme_slug );
		if ( ! is_dir( $theme_dir ) ) {
			return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Theme directory does not exist.', 'ai-site-architect' ) ), 404 );
		}

		$clean_colors = array();
		foreach ( $raw_colors as $key => $val ) {
			$sanitized_key = sanitize_key( $key );
			$val = trim( (string) $val );
			if ( 0 !== strpos( $val, '#' ) && preg_match( '/^[a-f0-9]{3,8}$/i', $val ) ) {
				$val = '#' . $val;
			}
			if ( preg_match( '/^#([a-f0-9]{3}|[a-f0-9]{6}|[a-f0-9]{8})$/i', $val ) ) {
				$clean_colors[ $sanitized_key ] = $val;
			}
		}

		if ( empty( $clean_colors ) ) {
			return new WP_REST_Response( array( 'success' => false, 'message' => __( 'No valid hex colors provided.', 'ai-site-architect' ) ), 400 );
		}

		// 1. Update theme.json palette
		$theme_json_file = $theme_dir . '/theme.json';
		if ( file_exists( $theme_json_file ) ) {
			$tj = json_decode( file_get_contents( $theme_json_file ), true );
			if ( ! isset( $tj['settings']['color']['palette'] ) || ! is_array( $tj['settings']['color']['palette'] ) ) {
				$tj['settings']['color']['palette'] = array();
			}
			$existing_slugs = array();
			foreach ( $tj['settings']['color']['palette'] as &$pal_item ) {
				$pslug = $pal_item['slug'] ?? '';
				$existing_slugs[] = $pslug;
				if ( isset( $clean_colors[ $pslug ] ) ) {
					$pal_item['color'] = $clean_colors[ $pslug ];
				}
			}
			unset( $pal_item );
			foreach ( $clean_colors as $ck => $cv ) {
				if ( ! in_array( $ck, $existing_slugs, true ) ) {
					$tj['settings']['color']['palette'][] = array(
						'slug'  => $ck,
						'color' => $cv,
						'name'  => ucfirst( $ck ),
					);
				}
			}
			file_put_contents( $theme_json_file, wp_json_encode( $tj, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) );
		}

		// 2. Update style.css :root variables
		$style_file = $theme_dir . '/style.css';
		if ( file_exists( $style_file ) ) {
			$style_css = file_get_contents( $style_file );
			foreach ( $clean_colors as $ck => $cv ) {
				$style_css = preg_replace( '/(--aisa-' . preg_quote( $ck, '/' ) . ':\s*)([^;]+)(;)/', '${1}' . $cv . '$3', $style_css );
			}
			file_put_contents( $style_file, $style_css );
		}

		// 3. Update assets/css/theme-custom.css
		$custom_css_file = $theme_dir . '/assets/css/theme-custom.css';
		if ( file_exists( $custom_css_file ) ) {
			$custom_css = file_get_contents( $custom_css_file );
			foreach ( $clean_colors as $ck => $cv ) {
				$custom_css = preg_replace( '/(--wp--preset--color--' . preg_quote( $ck, '/' ) . ':\s*)([^;]+)(;)/', '${1}' . $cv . '$3', $custom_css );
			}
			file_put_contents( $custom_css_file, $custom_css );
		}

		// 4. Update Database Project tokens & Revision Snapshot
		if ( $project_id ) {
			$project = AISA_Database::get_project( $project_id );
			if ( $project ) {
				$current_tokens = is_array( $project['design_tokens'] ) ? $project['design_tokens'] : ( json_decode( $project['design_tokens'], true ) ?: array() );
				$merged_tokens = array_merge( $current_tokens, $clean_colors );
				AISA_Database::update_project( $project_id, array(
					'design_tokens' => $merged_tokens,
				) );
				$accent_label = $clean_colors['accent'] ?? ( $clean_colors['primary'] ?? 'Custom' );
				AISA_Revision_Manager::create_snapshot( $project_id, 'Color Palette Updated', 'Custom hex colors applied: Accent ' . $accent_label );
			}
		}

		return new WP_REST_Response( array(
			'success'    => true,
			'message'    => __( 'Theme color palette updated successfully.', 'ai-site-architect' ),
			'theme_slug' => $theme_slug,
			'colors'     => $clean_colors,
		), 200 );
	}

	/**
	 * Handler: Get pages.
	 */
	public static function handle_get_pages( WP_REST_Request $request ) {
		$project_id = (int) $request->get_param( 'project_id' );
		$theme_slug = sanitize_key( $request->get_param( 'theme_slug' ) );

		$pages = AISA_Page_Manager::get_pages( $project_id ?: $theme_slug );
		return new WP_REST_Response( array(
			'success' => true,
			'pages'   => $pages,
		), 200 );
	}

	/**
	 * Handler: Create page via prompt.
	 */
	public static function handle_create_page( WP_REST_Request $request ) {
		$params     = $request->get_json_params() ?: array();
		$project_id = isset( $params['project_id'] ) ? (int) $params['project_id'] : 0;
		$title      = isset( $params['title'] ) ? sanitize_text_field( $params['title'] ) : '';
		$prompt     = isset( $params['prompt'] ) ? sanitize_textarea_field( $params['prompt'] ) : '';

		if ( ! $project_id || empty( $title ) ) {
			return new WP_REST_Response( array( 'success' => false, 'message' => 'Project ID and Page Title are required.' ), 400 );
		}

		$res = AISA_Page_Manager::create_page( $project_id, $title, $prompt );
		return new WP_REST_Response( $res, $res['success'] ? 200 : 500 );
	}

	/**
	 * Handler: Publish pages to WordPress posts table.
	 */
	public static function handle_publish_pages( WP_REST_Request $request ) {
		$params     = $request->get_json_params() ?: array();
		$project_id = isset( $params['project_id'] ) ? (int) $params['project_id'] : 0;

		$res = AISA_Page_Manager::publish_pages_to_wp( $project_id );
		return new WP_REST_Response( $res, $res['success'] ? 200 : 500 );
	}

	/**
	 * Handler: Get revisions.
	 */
	public static function handle_get_revisions( WP_REST_Request $request ) {
		$project_id = (int) $request->get_param( 'project_id' );
		$revisions  = AISA_Database::get_revisions( $project_id );
		return new WP_REST_Response( array(
			'success'   => true,
			'revisions' => $revisions,
		), 200 );
	}

	/**
	 * Handler: Restore revision.
	 */
	public static function handle_restore_revision( WP_REST_Request $request ) {
		$params      = $request->get_json_params() ?: array();
		$revision_id = isset( $params['revision_id'] ) ? (int) $params['revision_id'] : 0;

		$res = AISA_Revision_Manager::restore_revision( $revision_id );
		return new WP_REST_Response( $res, $res['success'] ? 200 : 500 );
	}

	/**
	 * Handler: Get revision diff.
	 */
	public static function handle_get_diff( WP_REST_Request $request ) {
		$revision_id = (int) $request->get_param( 'revision_id' );
		$res = AISA_Revision_Manager::get_diff( $revision_id );
		return new WP_REST_Response( $res, $res['success'] ? 200 : 500 );
	}

	/**
	 * Handler: Get settings.
	 */
	public static function handle_get_settings( WP_REST_Request $request ) {
		$settings = AISA_Database::get_settings();
		$providers = AISA_AI_Service::get_supported_providers();

		// Mask API keys for security in REST response
		foreach ( array( 'openai', 'anthropic', 'gemini' ) as $p ) {
			if ( ! empty( $settings[ $p . '_api_key' ] ) ) {
				$settings[ $p . '_api_key' ] = AISA_Security::mask_api_key( $settings[ $p . '_api_key' ] );
				$settings[ $p . '_has_key' ] = true;
			} else {
				$settings[ $p . '_has_key' ] = false;
			}
		}

		return new WP_REST_Response( array(
			'success'   => true,
			'settings'  => $settings,
			'providers' => $providers,
		), 200 );
	}

	/**
	 * Handler: Save settings.
	 */
	public static function handle_save_settings( WP_REST_Request $request ) {
		$params = $request->get_json_params() ?: array();
		$existing = AISA_Database::get_settings();

		$to_save = array();
		if ( isset( $params['ai_provider'] ) ) {
			$to_save['ai_provider'] = sanitize_key( $params['ai_provider'] );
		}

		foreach ( array( 'openai', 'anthropic', 'gemini' ) as $p ) {
			$key_field = $p . '_api_key';
			if ( isset( $params[ $key_field ] ) ) {
				$val = trim( $params[ $key_field ] );
				// If not masked (i.e. user typed a new key)
				if ( ! empty( $val ) && strpos( $val, '••••' ) === false ) {
					$to_save[ $key_field ] = $val;
				}
			}
			$model_field = $p . '_model';
			if ( isset( $params[ $model_field ] ) ) {
				$to_save[ $model_field ] = sanitize_text_field( $params[ $model_field ] );
			}
		}

		if ( isset( $params['ollama_endpoint'] ) ) {
			$to_save['ollama_endpoint'] = esc_url_raw( $params['ollama_endpoint'] );
		}
		if ( isset( $params['ollama_model'] ) ) {
			$to_save['ollama_model'] = sanitize_text_field( $params['ollama_model'] );
		}
		if ( isset( $params['generation_timeout'] ) ) {
			$to_save['generation_timeout'] = absint( $params['generation_timeout'] );
		}

		AISA_Database::save_settings( $to_save );

		return new WP_REST_Response( array(
			'success' => true,
			'message' => __( 'Settings updated successfully.', 'ai-site-architect' ),
		), 200 );
	}

	/**
	 * Handler: Test AI connection.
	 */
	public static function handle_test_connection( WP_REST_Request $request ) {
		$params   = $request->get_json_params() ?: array();
		$provider = isset( $params['provider'] ) ? sanitize_key( $params['provider'] ) : 'builtin';
		$api_key  = isset( $params['api_key'] ) ? trim( $params['api_key'] ) : '';

		// If user didn't provide a new key, check stored key
		if ( empty( $api_key ) || strpos( $api_key, '••••' ) !== false ) {
			$settings = AISA_Database::get_settings();
			$api_key  = $settings[ $provider . '_api_key' ] ?? '';
		}

		$res = AISA_AI_Service::test_connection( $provider, $api_key );
		return new WP_REST_Response( $res, 200 );
	}

	/**
	 * Handler: Get system logs.
	 */
	public static function handle_get_logs( WP_REST_Request $request ) {
		$limit = (int) ( $request->get_param( 'limit' ) ?: 50 );
		$logs  = AISA_Database::get_logs( $limit );
		return new WP_REST_Response( array(
			'success' => true,
			'logs'    => $logs,
		), 200 );
	}
}
