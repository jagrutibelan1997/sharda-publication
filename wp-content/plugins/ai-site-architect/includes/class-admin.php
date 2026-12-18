<?php
/**
 * AI Site Architect - Admin Dashboard Controller
 *
 * @package AISiteArchitect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AISA_Admin {

	/**
	 * Admin page hook suffix.
	 *
	 * @var string
	 */
	private static $hook_suffix = '';

	/**
	 * Initialize admin hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_admin_menus' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( AISA_PLUGIN_DIR . 'ai-site-architect.php' ), array( __CLASS__, 'add_action_links' ) );
	}

	/**
	 * Register menu items in WP Dashboard.
	 */
	public static function register_admin_menus() {
		self::$hook_suffix = add_menu_page(
			__( 'AI Site Architect', 'ai-site-architect' ),
			__( 'AI Site Architect', 'ai-site-architect' ),
			'edit_theme_options',
			'ai-site-architect',
			array( __CLASS__, 'render_admin_page' ),
			'dashicons-admin-customizer',
			58
		);

		add_submenu_page(
			'ai-site-architect',
			__( 'AI Workspace', 'ai-site-architect' ),
			__( 'AI Workspace', 'ai-site-architect' ),
			'edit_theme_options',
			'ai-site-architect',
			array( __CLASS__, 'render_admin_page' )
		);

		add_submenu_page(
			'ai-site-architect',
			__( 'Theme Manager', 'ai-site-architect' ),
			__( 'Theme Manager', 'ai-site-architect' ),
			'edit_theme_options',
			'ai-site-architect#themes',
			array( __CLASS__, 'render_admin_page' )
		);

		add_submenu_page(
			'ai-site-architect',
			__( 'Page Manager', 'ai-site-architect' ),
			__( 'Page Manager', 'ai-site-architect' ),
			'edit_theme_options',
			'ai-site-architect#pages',
			array( __CLASS__, 'render_admin_page' )
		);

		add_submenu_page(
			'ai-site-architect',
			__( 'Revision History', 'ai-site-architect' ),
			__( 'Revision History', 'ai-site-architect' ),
			'edit_theme_options',
			'ai-site-architect#revisions',
			array( __CLASS__, 'render_admin_page' )
		);

		add_submenu_page(
			'ai-site-architect',
			__( 'Settings', 'ai-site-architect' ),
			__( 'Settings', 'ai-site-architect' ),
			'manage_options',
			'ai-site-architect#settings',
			array( __CLASS__, 'render_admin_page' )
		);
	}

	/**
	 * Enqueue admin scripts & stylesheets exclusively on plugin dashboard.
	 *
	 * @param string $hook
	 */
	public static function enqueue_admin_assets( $hook ) {
		if ( false === strpos( $hook, 'ai-site-architect' ) ) {
			return;
		}

		// Enqueue admin style
		wp_enqueue_style(
			'aisa-admin-css',
			AISA_PLUGIN_URL . 'admin/css/admin.css',
			array(),
			AISA_VERSION
		);

		// Enqueue main app script
		wp_enqueue_script(
			'aisa-admin-app',
			AISA_PLUGIN_URL . 'admin/js/app.js',
			array(),
			AISA_VERSION,
			true
		);

		// Get initial data for instantaneous loading
		$projects  = AISA_Database::get_projects();
		$settings  = AISA_Database::get_settings();
		$themes    = AISA_Theme_Manager::get_themes( true );
		$providers = AISA_AI_Service::get_supported_providers();

		// Populate preview URLs for all projects
		foreach ( $projects as &$proj ) {
			if ( ! empty( $proj['theme_slug'] ) ) {
				$proj['preview_url'] = AISA_Preview_Engine::get_preview_url( $proj['theme_slug'] );
			}
		}
		unset( $proj );

		// Mask API keys for safety
		foreach ( array( 'openai', 'anthropic', 'gemini' ) as $p ) {
			if ( ! empty( $settings[ $p . '_api_key' ] ) || ! empty( $settings[ $p . '_key' ] ) ) {
				$raw_key = ! empty( $settings[ $p . '_api_key' ] ) ? $settings[ $p . '_api_key' ] : $settings[ $p . '_key' ];
				$masked  = AISA_Security::mask_api_key( $raw_key );
				$settings[ $p . '_api_key' ] = $masked;
				$settings[ $p . '_key' ]     = $masked;
				$settings[ $p . '_has_key' ] = true;
			} else {
				$settings[ $p . '_has_key' ] = false;
			}
		}

		$current_project = ! empty( $projects ) ? $projects[0] : null;
		$current_messages = array();
		$current_pages = array();
		$current_revisions = array();

		if ( $current_project ) {
			$current_project['preview_url'] = AISA_Preview_Engine::get_preview_url( $current_project['theme_slug'] );
			$current_messages  = AISA_Database::get_messages( $current_project['id'] );
			$current_pages     = AISA_Page_Manager::get_pages( $current_project['id'] );
			$current_revisions = AISA_Database::get_revisions( $current_project['id'] );
		}

		wp_localize_script(
			'aisa-admin-app',
			'aisaConfig',
			array(
				'restUrl'        => esc_url_raw( rest_url( 'ai-site-architect/v1' ) ),
				'nonce'          => wp_create_nonce( 'wp_rest' ),
				'siteUrl'        => home_url( '/' ),
				'activeTheme'    => get_stylesheet(),
				'canManage'      => current_user_can( 'manage_options' ),
				'initialState'   => array(
					'projects'        => $projects,
					'activeProject'   => $current_project,
					'messages'        => $current_messages,
					'pages'           => $current_pages,
					'revisions'       => $current_revisions,
					'themes'          => $themes,
					'settings'        => $settings,
					'providers'       => $providers,
				),
			)
		);
	}

	/**
	 * Add custom action links in plugins.php table.
	 *
	 * @param array $links
	 * @return array
	 */
	public static function add_action_links( $links ) {
		$custom_links = array(
			'<a href="' . esc_url( admin_url( 'admin.php?page=ai-site-architect' ) ) . '" style="font-weight:700;color:#6366f1;">' . __( 'Open Studio', 'ai-site-architect' ) . '</a>',
			'<a href="' . esc_url( admin_url( 'admin.php?page=ai-site-architect#settings' ) ) . '">' . __( 'Settings', 'ai-site-architect' ) . '</a>',
		);
		return array_merge( $custom_links, $links );
	}

	/**
	 * Render main studio interface container.
	 */
	public static function render_admin_page() {
		require_once AISA_PLUGIN_DIR . 'admin/views/dashboard.php';
	}
}
