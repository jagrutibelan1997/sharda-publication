<?php
/**
 * AI Site Architect - Main Plugin Orchestrator
 *
 * @package AISiteArchitect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AISA_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var AISA_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return AISA_Plugin
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Alias for get_instance().
	 */
	public static function instance() {
		return self::get_instance();
	}

	/**
	 * Activation hook callback.
	 */
	public static function activate() {
		AISA_Database::init();
		flush_rewrite_rules();
	}

	/**
	 * Deactivation hook callback.
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->init_hooks();
	}

	/**
	 * Wire all plugin actions and filters.
	 */
	private function init_hooks() {
		// Ensure DB tables exist
		AISA_Database::init();

		// Initialize isolated preview engine
		AISA_Preview_Engine::init();

		// Register REST API
		add_action( 'rest_api_init', array( 'AISA_REST_API', 'register_routes' ) );

		// Admin UI & Assets
		if ( is_admin() ) {
			AISA_Admin::init();
		}
	}
}
