<?php
/**
 * Database schema and storage management.
 *
 * @package AI_Site_Architect
 */

namespace AISiteArchitect;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Database
 */
class Database {

	/**
	 * Database schema version.
	 */
	const DB_VERSION = '1.0.0';

	/**
	 * Run table creation queries on plugin activation.
	 */
	public static function install_tables() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		// 1. Projects Table.
		$table_projects = $wpdb->prefix . 'aisa_projects';
		$sql_projects   = "CREATE TABLE $table_projects (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(255) NOT NULL,
			slug varchar(100) NOT NULL,
			theme_slug varchar(100) NOT NULL,
			prompt longtext NOT NULL,
			plan_json longtext DEFAULT NULL,
			status varchar(50) DEFAULT 'ready',
			theme_type varchar(50) DEFAULT 'block',
			active_revision_id bigint(20) unsigned DEFAULT 0,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY (id),
			UNIQUE KEY slug (slug),
			KEY theme_slug (theme_slug)
		) $charset_collate;";
		dbDelta( $sql_projects );

		// 2. Revisions Table.
		$table_revisions = $wpdb->prefix . 'aisa_revisions';
		$sql_revisions   = "CREATE TABLE $table_revisions (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			project_id bigint(20) unsigned NOT NULL,
			prompt longtext NOT NULL,
			diff_summary text DEFAULT NULL,
			files_snapshot longtext DEFAULT NULL,
			created_by bigint(20) unsigned DEFAULT 0,
			created_at datetime NOT NULL,
			PRIMARY KEY (id),
			KEY project_id (project_id)
		) $charset_collate;";
		dbDelta( $sql_revisions );

		// 3. Messages / Chat Session Table.
		$table_messages = $wpdb->prefix . 'aisa_messages';
		$sql_messages   = "CREATE TABLE $table_messages (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			project_id bigint(20) unsigned NOT NULL,
			role varchar(20) NOT NULL,
			content longtext NOT NULL,
			structured_data longtext DEFAULT NULL,
			created_at datetime NOT NULL,
			PRIMARY KEY (id),
			KEY project_id (project_id)
		) $charset_collate;";
		dbDelta( $sql_messages );

		// 4. Audit & Diagnostics Logs Table.
		$table_logs = $wpdb->prefix . 'aisa_logs';
		$sql_logs   = "CREATE TABLE $table_logs (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			action varchar(100) NOT NULL,
			details text DEFAULT NULL,
			user_id bigint(20) unsigned DEFAULT 0,
			created_at datetime NOT NULL,
			PRIMARY KEY (id),
			KEY action (action)
		) $charset_collate;";
		dbDelta( $sql_logs );

		update_option( 'aisa_db_version', self::DB_VERSION );
	}

	/**
	 * Log system event.
	 *
	 * @param string $action Action label or log level.
	 * @param mixed  $details Action metadata or message.
	 * @param mixed  $extra Optional additional metadata.
	 */
	public static function log( $action, $details = '', $extra = null ) {
		global $wpdb;
		$table = $wpdb->prefix . 'aisa_logs';

		if ( null !== $extra ) {
			$action_str  = sanitize_text_field( $details );
			$details_str = wp_json_encode( array( 'level' => $action, 'meta' => $extra ) );
		} else {
			$action_str  = sanitize_text_field( $action );
			$details_str = is_string( $details ) ? $details : wp_json_encode( $details );
		}

		$wpdb->insert(
			$table,
			array(
				'action'     => $action_str,
				'details'    => $details_str,
				'user_id'    => get_current_user_id(),
				'created_at' => current_time( 'mysql' ),
			),
			array( '%s', '%s', '%d', '%s' )
		);
	}

	/**
	 * Get recent activity logs.
	 *
	 * @param int $limit Max items.
	 * @return array
	 */
	public static function get_logs( $limit = 50 ) {
		global $wpdb;
		$table = $wpdb->prefix . 'aisa_logs';
		return $wpdb->get_results(
			$wpdb->prepare( "SELECT * FROM $table ORDER BY id DESC LIMIT %d", $limit ),
			ARRAY_A
		);
	}

	/**
	 * Save or create project.
	 *
	 * @param array $data Project attributes.
	 * @return int Project ID.
	 */
	public static function save_project( $data ) {
		global $wpdb;
		$table = $wpdb->prefix . 'aisa_projects';

		$id = isset( $data['id'] ) ? (int) $data['id'] : 0;
		$now = current_time( 'mysql' );

		$row = array(
			'name'        => sanitize_text_field( $data['name'] ),
			'slug'        => Security::sanitize_theme_slug( $data['slug'] ),
			'theme_slug'  => Security::sanitize_theme_slug( $data['theme_slug'] ),
			'prompt'      => wp_kses_post( $data['prompt'] ),
			'plan_json'   => is_string( $data['plan_json'] ) ? $data['plan_json'] : wp_json_encode( $data['plan_json'] ),
			'status'      => sanitize_text_field( isset( $data['status'] ) ? $data['status'] : 'ready' ),
			'theme_type'  => sanitize_text_field( isset( $data['theme_type'] ) ? $data['theme_type'] : 'block' ),
			'updated_at'  => $now,
		);

		if ( $id > 0 ) {
			if ( isset( $data['active_revision_id'] ) ) {
				$row['active_revision_id'] = (int) $data['active_revision_id'];
			}
			$wpdb->update( $table, $row, array( 'id' => $id ) );
			return $id;
		}

		// Check if project with this slug already exists to prevent duplicate key constraint failure
		$existing_id = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE slug = %s", $row['slug'] ) );
		if ( $existing_id ) {
			$wpdb->update( $table, $row, array( 'id' => (int) $existing_id ) );
			return (int) $existing_id;
		}

		$row['created_at'] = $now;
		$row['active_revision_id'] = 0;
		$res = $wpdb->insert( $table, $row );
		if ( false === $res ) {
			self::log( 'error', 'Failed inserting project: ' . $wpdb->last_error );
			return 0;
		}
		return (int) $wpdb->insert_id;
	}

	/**
	 * Get project by ID or Slug.
	 *
	 * @param int|string $id_or_slug Project ID or slug.
	 * @return array|null
	 */
	public static function get_project( $id_or_slug ) {
		global $wpdb;
		$table = $wpdb->prefix . 'aisa_projects';

		if ( is_numeric( $id_or_slug ) ) {
			return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d", (int) $id_or_slug ), ARRAY_A );
		}

		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE slug = %s OR theme_slug = %s", $id_or_slug, $id_or_slug ), ARRAY_A );
	}

	/**
	 * List all projects.
	 *
	 * @return array
	 */
	public static function get_all_projects() {
		global $wpdb;
		$table = $wpdb->prefix . 'aisa_projects';
		return $wpdb->get_results( "SELECT * FROM $table ORDER BY updated_at DESC", ARRAY_A );
	}

	/**
	 * Delete project.
	 *
	 * @param int $id Project ID.
	 * @return bool
	 */
	public static function delete_project( $id ) {
		global $wpdb;
		$wpdb->delete( $wpdb->prefix . 'aisa_projects', array( 'id' => (int) $id ) );
		$wpdb->delete( $wpdb->prefix . 'aisa_revisions', array( 'project_id' => (int) $id ) );
		$wpdb->delete( $wpdb->prefix . 'aisa_messages', array( 'project_id' => (int) $id ) );
		return true;
	}

	/**
	 * Add message to project chat history.
	 *
	 * @param int|array   $project_id Project ID or associative array of message data.
	 * @param string      $role Role (user, assistant, system).
	 * @param string      $content Message text.
	 * @param mixed       $structured_data Optional metadata.
	 * @return int Message ID.
	 */
	public static function add_message( $project_id, $role = 'user', $content = '', $structured_data = null ) {
		if ( is_array( $project_id ) ) {
			$data            = $project_id;
			$project_id      = isset( $data['project_id'] ) ? (int) $data['project_id'] : 0;
			$role            = isset( $data['role'] ) ? $data['role'] : 'user';
			$content         = isset( $data['content'] ) ? $data['content'] : '';
			$structured_data = isset( $data['structured_data'] ) ? $data['structured_data'] : null;
		}

		global $wpdb;
		$table = $wpdb->prefix . 'aisa_messages';

		$wpdb->insert(
			$table,
			array(
				'project_id'      => (int) $project_id,
				'role'            => sanitize_text_field( $role ),
				'content'         => $content,
				'structured_data' => $structured_data ? ( is_string( $structured_data ) ? $structured_data : wp_json_encode( $structured_data ) ) : null,
				'created_at'      => current_time( 'mysql' ),
			)
		);

		return (int) $wpdb->insert_id;
	}

	/**
	 * Get chat messages for a project.
	 *
	 * @param int $project_id Project ID.
	 * @return array
	 */
	public static function get_messages( $project_id ) {
		global $wpdb;
		$table = $wpdb->prefix . 'aisa_messages';
		return $wpdb->get_results(
			$wpdb->prepare( "SELECT * FROM $table WHERE project_id = %d ORDER BY id ASC", (int) $project_id ),
			ARRAY_A
		);
	}

	/**
	 * Alias for install_tables.
	 */
	public static function init() {
		self::install_tables();
	}

	/**
	 * Alias for get_all_projects.
	 */
	public static function get_projects() {
		return self::get_all_projects();
	}

	/**
	 * Alias for get_project by theme slug.
	 */
	public static function get_project_by_theme( $slug ) {
		return self::get_project( $slug );
	}

	/**
	 * Create or save project alias.
	 */
	public static function create_project( $data ) {
		if ( empty( $data['slug'] ) && ! empty( $data['theme_slug'] ) ) {
			$data['slug'] = $data['theme_slug'];
		}
		if ( empty( $data['name'] ) ) {
			$data['name'] = 'AI Website';
		}
		if ( ! isset( $data['plan_json'] ) && isset( $data['site_map'] ) ) {
			$data['plan_json'] = $data['site_map'];
		}
		return self::save_project( $data );
	}

	/**
	 * Create revision snapshot record.
	 *
	 * @param array $data Revision details.
	 * @return int Revision ID.
	 */
	public static function create_revision( $data ) {
		global $wpdb;
		$table = $wpdb->prefix . 'aisa_revisions';

		$project_id      = isset( $data['project_id'] ) ? (int) $data['project_id'] : 0;
		$prompt          = isset( $data['prompt'] ) ? $data['prompt'] : '';
		$diff_summary    = isset( $data['diff_summary'] ) ? $data['diff_summary'] : '';
		$files_snapshot  = isset( $data['file_snapshot'] ) ? $data['file_snapshot'] : ( isset( $data['files_snapshot'] ) ? $data['files_snapshot'] : '' );
		$snapshot_str    = is_string( $files_snapshot ) ? $files_snapshot : wp_json_encode( $files_snapshot );
		$created_by      = isset( $data['created_by'] ) ? (int) $data['created_by'] : get_current_user_id();

		$wpdb->insert(
			$table,
			array(
				'project_id'     => $project_id,
				'prompt'         => $prompt,
				'diff_summary'   => $diff_summary,
				'files_snapshot' => $snapshot_str,
				'created_by'     => $created_by,
				'created_at'     => current_time( 'mysql' ),
			),
			array( '%d', '%s', '%s', '%s', '%d', '%s' )
		);

		return (int) $wpdb->insert_id;
	}

	/**
	 * Get revisions for a project.
	 *
	 * @param int $project_id
	 * @return array
	 */
	public static function get_revisions( $project_id ) {
		global $wpdb;
		$table = $wpdb->prefix . 'aisa_revisions';
		$rows = $wpdb->get_results(
			$wpdb->prepare( "SELECT * FROM $table WHERE project_id = %d ORDER BY id DESC", (int) $project_id ),
			ARRAY_A
		);

		// Compute 1-based revision numbers
		$count = count( $rows );
		foreach ( $rows as $idx => &$row ) {
			$row['revision_number'] = $count - $idx;
			$row['file_snapshot']   = $row['files_snapshot'];
		}

		return $rows;
	}

	/**
	 * Get latest revision for a project.
	 *
	 * @param int $project_id
	 * @return array|null
	 */
	public static function get_latest_revision( $project_id ) {
		$revisions = self::get_revisions( $project_id );
		return ! empty( $revisions ) ? $revisions[0] : null;
	}

	/**
	 * Get system settings.
	 *
	 * @return array
	 */
	public static function get_settings() {
		return AI_Service::get_settings();
	}

	/**
	 * Save system settings.
	 *
	 * @param array $settings
	 * @return bool
	 */
	public static function save_settings( $settings ) {
		return AI_Service::save_settings( $settings );
	}

	/**
	 * Update system settings (alias).
	 *
	 * @param array $settings
	 * @return bool
	 */
	public static function update_settings( $settings ) {
		return AI_Service::save_settings( $settings );
	}
}

// Global class alias for cross-compatibility
if ( ! class_exists( 'AISA_Database' ) ) {
	class_alias( 'AISiteArchitect\Database', 'AISA_Database' );
}

