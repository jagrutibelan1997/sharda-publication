<?php
/**
 * Admin Menu Page, AJAX Handlers, and Assets Enqueue Class.
 *
 * @package Belan_SEO_Site_Audit
 */

namespace JagrutiBelan\Sitemetra;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Admin
 */
class Admin {

	/**
	 * Menu hook suffix store.
	 *
	 * @var string
	 */
	private $menu_hook = '';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

		// AJAX Action Endpoints (Primary & Backward Compatibility).
		add_action( 'wp_ajax_belan_seo_site_audit_start_scan', array( $this, 'ajax_start_scan' ) );
		add_action( 'wp_ajax_belan_seo_site_audit_scan_batch', array( $this, 'ajax_scan_batch' ) );
		add_action( 'wp_ajax_belan_seo_site_audit_cancel_scan', array( $this, 'ajax_cancel_scan' ) );
		add_action( 'wp_ajax_belan_seo_site_audit_delete_history', array( $this, 'ajax_delete_history' ) );
		add_action( 'wp_ajax_belan_seo_site_audit_get_history_report', array( $this, 'ajax_get_history_report' ) );

		// Legacy AJAX Action Endpoints.
		add_action( 'wp_ajax_sitemetra_start_scan', array( $this, 'ajax_start_scan' ) );
		add_action( 'wp_ajax_sitemetra_scan_batch', array( $this, 'ajax_scan_batch' ) );
		add_action( 'wp_ajax_sitemetra_cancel_scan', array( $this, 'ajax_cancel_scan' ) );
		add_action( 'wp_ajax_sitemetra_delete_history', array( $this, 'ajax_delete_history' ) );
		add_action( 'wp_ajax_sitemetra_get_history_report', array( $this, 'ajax_get_history_report' ) );

		// Admin Post Export Handlers (Primary & Backward Compatibility).
		add_action( 'admin_post_belan_seo_site_audit_export_csv', array( $this, 'handle_export_csv' ) );
		add_action( 'admin_post_belan_seo_site_audit_export_pdf', array( $this, 'handle_export_pdf' ) );
		add_action( 'admin_post_sitemetra_export_csv', array( $this, 'handle_export_csv' ) );
		add_action( 'admin_post_sitemetra_export_pdf', array( $this, 'handle_export_pdf' ) );
	}

	/**
	 * Register Belan SEO Site Audit menu in WordPress Dashboard.
	 */
	public function register_admin_menu() {
		$this->menu_hook = add_menu_page(
			__( 'Belan SEO Site Audit — Website SEO Audit', 'belan-seo-site-audit' ),
			__( 'Belan SEO Site Audit', 'belan-seo-site-audit' ),
			'manage_options',
			'belan-seo-site-audit',
			array( $this, 'render_dashboard_page' ),
			'dashicons-chart-area',
			95
		);

		// Hidden submenu alias for legacy slug 'sitemetra' to prevent broken bookmarks.
		add_submenu_page(
			null,
			'',
			'',
			'manage_options',
			'sitemetra',
			array( $this, 'render_dashboard_page' )
		);
	}

	/**
	 * Enqueue admin CSS and JS assets strictly scoped to plugin page.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		if ( $this->menu_hook !== $hook_suffix && 'admin_page_sitemetra' !== $hook_suffix ) {
			return;
		}

		$plugin_url     = defined( 'BELAN_SEO_SITE_AUDIT_URL' ) ? BELAN_SEO_SITE_AUDIT_URL : ( defined( 'SITEMETRA_URL' ) ? SITEMETRA_URL : plugin_dir_url( dirname( __FILE__ ) ) );
		$plugin_version = defined( 'BELAN_SEO_SITE_AUDIT_VERSION' ) ? BELAN_SEO_SITE_AUDIT_VERSION : ( defined( 'SITEMETRA_VERSION' ) ? SITEMETRA_VERSION : '1.0.0' );

		wp_enqueue_style(
			'belan-seo-site-audit-admin-css',
			$plugin_url . 'admin/css/admin.css',
			array(),
			$plugin_version
		);

		wp_enqueue_script(
			'belan-seo-site-audit-admin-js',
			$plugin_url . 'admin/js/admin.js',
			array( 'jquery' ),
			$plugin_version,
			true
		);

		$vars = array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'belan_seo_site_audit_nonce' ),
			'i18n'     => array(
				'discovering'    => __( 'Discovering website pages...', 'belan-seo-site-audit' ),
				'analyzing'      => __( 'Scanning and auditing SEO checks...', 'belan-seo-site-audit' ),
				'completed'      => __( 'Website scan completed!', 'belan-seo-site-audit' ),
				'error_occurred' => __( 'An error occurred during scanning. Please check target URL.', 'belan-seo-site-audit' ),
				'confirm_cancel' => __( 'Are you sure you want to cancel the current scan?', 'belan-seo-site-audit' ),
				'confirm_delete' => __( 'Are you sure you want to delete this scan record?', 'belan-seo-site-audit' ),
				'view_details'   => __( 'View Details', 'belan-seo-site-audit' ),
				'hide_details'   => __( 'Hide Details', 'belan-seo-site-audit' ),
			),
		);

		wp_localize_script(
			'belan-seo-site-audit-admin-js',
			'belanSeoVars',
			$vars
		);

		// Localize legacy object for backward compatibility.
		wp_localize_script(
			'belan-seo-site-audit-admin-js',
			'sitemetraVars',
			$vars
		);
	}

	/**
	 * Render Main Dashboard Page View.
	 */
	public function render_dashboard_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'belan-seo-site-audit' ) );
		}

		$history     = History::get_history();
		$plugin_path = defined( 'BELAN_SEO_SITE_AUDIT_PATH' ) ? BELAN_SEO_SITE_AUDIT_PATH : ( defined( 'SITEMETRA_PATH' ) ? SITEMETRA_PATH : plugin_dir_path( dirname( __FILE__ ) ) );
		include $plugin_path . 'admin/views/dashboard.php';
	}

	/**
	 * AJAX Handler: Start Scan Job.
	 */
	public function ajax_start_scan() {
		if ( ! check_ajax_referer( 'belan_seo_site_audit_nonce', 'nonce', false ) && ! check_ajax_referer( 'sitemetra_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'belan-seo-site-audit' ) ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'belan-seo-site-audit' ) ) );
		}

		$target_url = isset( $_POST['target_url'] ) ? esc_url_raw( wp_unslash( $_POST['target_url'] ) ) : '';
		$max_urls   = isset( $_POST['max_urls'] ) ? (int) $_POST['max_urls'] : 100;

		if ( empty( $target_url ) || ! Security::is_safe_url( $target_url ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid or unsafe target website URL entered.', 'belan-seo-site-audit' ) ) );
		}

		$result = Scanner::start_scan( $target_url, $max_urls );
		wp_send_json_success( $result );
	}

	/**
	 * AJAX Handler: Scan Batch Step.
	 */
	public function ajax_scan_batch() {
		if ( ! check_ajax_referer( 'belan_seo_site_audit_nonce', 'nonce', false ) && ! check_ajax_referer( 'sitemetra_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'belan-seo-site-audit' ) ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'belan-seo-site-audit' ) ) );
		}

		$scan_id = isset( $_POST['scan_id'] ) ? sanitize_text_field( wp_unslash( $_POST['scan_id'] ) ) : '';
		if ( empty( $scan_id ) ) {
			wp_send_json_error( array( 'message' => __( 'Missing scan ID parameter.', 'belan-seo-site-audit' ) ) );
		}

		$result = Scanner::process_batch( $scan_id );
		if ( isset( $result['status'] ) && 'failed' === $result['status'] ) {
			wp_send_json_error( $result );
		}

		wp_send_json_success( $result );
	}

	/**
	 * AJAX Handler: Cancel Scan.
	 */
	public function ajax_cancel_scan() {
		if ( ! check_ajax_referer( 'belan_seo_site_audit_nonce', 'nonce', false ) && ! check_ajax_referer( 'sitemetra_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'belan-seo-site-audit' ) ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'belan-seo-site-audit' ) ) );
		}

		$scan_id = isset( $_POST['scan_id'] ) ? sanitize_text_field( wp_unslash( $_POST['scan_id'] ) ) : '';
		if ( ! empty( $scan_id ) ) {
			Scanner::cancel_scan( $scan_id );
		}

		wp_send_json_success( array( 'cancelled' => true ) );
	}

	/**
	 * AJAX Handler: Delete History Item.
	 */
	public function ajax_delete_history() {
		if ( ! check_ajax_referer( 'belan_seo_site_audit_nonce', 'nonce', false ) && ! check_ajax_referer( 'sitemetra_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'belan-seo-site-audit' ) ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'belan-seo-site-audit' ) ) );
		}

		$scan_id = isset( $_POST['scan_id'] ) ? sanitize_text_field( wp_unslash( $_POST['scan_id'] ) ) : '';
		if ( empty( $scan_id ) ) {
			wp_send_json_error( array( 'message' => __( 'Missing scan ID parameter.', 'belan-seo-site-audit' ) ) );
		}

		$deleted = History::delete_scan( $scan_id );
		if ( $deleted ) {
			wp_send_json_success( array( 'deleted' => true ) );
		}

		wp_send_json_error( array( 'message' => __( 'Record not found.', 'belan-seo-site-audit' ) ) );
	}

	/**
	 * AJAX Handler: Get History Report Data.
	 */
	public function ajax_get_history_report() {
		if ( ! check_ajax_referer( 'belan_seo_site_audit_nonce', 'nonce', false ) && ! check_ajax_referer( 'sitemetra_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'belan-seo-site-audit' ) ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'belan-seo-site-audit' ) ) );
		}

		$scan_id = isset( $_POST['scan_id'] ) ? sanitize_text_field( wp_unslash( $_POST['scan_id'] ) ) : '';
		if ( empty( $scan_id ) ) {
			wp_send_json_error( array( 'message' => __( 'Missing scan ID parameter.', 'belan-seo-site-audit' ) ) );
		}

		$history_item = History::get_scan( $scan_id );
		if ( ! $history_item || empty( $history_item['report_payload'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Scan report not found in history.', 'belan-seo-site-audit' ) ) );
		}

		wp_send_json_success( array(
			'scan_id'  => $scan_id,
			'root_url' => $history_item['root_url'],
			'report'   => $history_item['report_payload'],
		) );
	}

	/**
	 * Admin Post Handler: Export CSV Download.
	 */
	public function handle_export_csv() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'belan-seo-site-audit' ) );
		}

		$scan_id = isset( $_GET['scan_id'] ) ? sanitize_text_field( wp_unslash( $_GET['scan_id'] ) ) : '';
		$nonce   = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

		$verified = wp_verify_nonce( $nonce, 'belan_seo_site_audit_export_' . $scan_id )
			|| wp_verify_nonce( $nonce, 'belan_seo_site_audit_nonce' )
			|| wp_verify_nonce( $nonce, 'sitemetra_export_' . $scan_id )
			|| wp_verify_nonce( $nonce, 'sitemetra_nonce' );

		if ( ! $verified ) {
			wp_die( esc_html__( 'Security check failed.', 'belan-seo-site-audit' ) );
		}

		$history_item = History::get_scan( $scan_id );
		if ( ! $history_item || empty( $history_item['report_payload'] ) ) {
			wp_die( esc_html__( 'Scan report payload not found.', 'belan-seo-site-audit' ) );
		}

		$parsed_host = wp_parse_url( $history_item['root_url'], PHP_URL_HOST );
		$filename    = 'belan-seo-site-audit-report-' . ( $parsed_host ? $parsed_host : 'site' ) . '-' . date( 'Y-m-d' ) . '.csv';

		Report::export_csv( $history_item['report_payload'], $filename );
	}

	/**
	 * Admin Post Handler: Export PDF Printable View.
	 */
	public function handle_export_pdf() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permission denied.', 'belan-seo-site-audit' ) );
		}

		$scan_id = isset( $_GET['scan_id'] ) ? sanitize_text_field( wp_unslash( $_GET['scan_id'] ) ) : '';
		$nonce   = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

		$verified = wp_verify_nonce( $nonce, 'belan_seo_site_audit_export_' . $scan_id )
			|| wp_verify_nonce( $nonce, 'belan_seo_site_audit_nonce' )
			|| wp_verify_nonce( $nonce, 'sitemetra_export_' . $scan_id )
			|| wp_verify_nonce( $nonce, 'sitemetra_nonce' );

		if ( ! $verified ) {
			wp_die( esc_html__( 'Security check failed.', 'belan-seo-site-audit' ) );
		}

		$history_item = History::get_scan( $scan_id );
		if ( ! $history_item || empty( $history_item['report_payload'] ) ) {
			wp_die( esc_html__( 'Scan report payload not found.', 'belan-seo-site-audit' ) );
		}

		Report::render_pdf_view( $history_item['report_payload'] );
	}
}
