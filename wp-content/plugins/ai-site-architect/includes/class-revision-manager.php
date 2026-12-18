<?php
/**
 * AI Site Architect - Revision Manager Class
 *
 * Handles version control, snapshotting, diff summaries, and rollbacks for generated websites.
 *
 * @package AISiteArchitect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AISA_Revision_Manager {

	/**
	 * Create a revision snapshot before modifying a theme.
	 *
	 * @param int    $project_id
	 * @param string $prompt
	 * @param string $summary
	 * @return int|false Revision ID or false
	 */
	public static function create_snapshot( $project_id, $prompt = '', $summary = '' ) {
		$project = AISA_Database::get_project( $project_id );
		if ( ! $project || empty( $project['theme_slug'] ) ) {
			return false;
		}

		$theme_slug = $project['theme_slug'];
		$theme_dir = AISA_Security::get_safe_theme_path( $theme_slug );
		if ( ! $theme_dir || ! is_dir( $theme_dir ) ) {
			return false;
		}

		// Snapshot key text files: style.css, theme.json, templates, parts, patterns, functions.php
		$files_snapshot = array();
		$iterator = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator( $theme_dir, RecursiveDirectoryIterator::SKIP_DOTS ),
			RecursiveIteratorIterator::LEAVES_ONLY
		);

		foreach ( $iterator as $file ) {
			if ( $file->isFile() ) {
				$ext = strtolower( pathinfo( $file->getFilename(), PATHINFO_EXTENSION ) );
				// Only snapshot editable code/template files (avoid large binaries/images in db)
				if ( in_array( $ext, array( 'php', 'json', 'html', 'css', 'js', 'svg' ), true ) ) {
					$rel_path = substr( $file->getRealPath(), strlen( $theme_dir ) + 1 );
					$rel_path = str_replace( '\\', '/', $rel_path );
					$files_snapshot[ $rel_path ] = file_get_contents( $file->getRealPath() );
				}
			}
		}

		// Get latest revision number
		$latest = AISA_Database::get_latest_revision( $project_id );
		$rev_number = $latest ? (int) $latest['revision_number'] + 1 : 1;

		$revision_id = AISA_Database::create_revision( array(
			'project_id'      => $project_id,
			'revision_number' => $rev_number,
			'prompt'          => $prompt,
			'diff_summary'    => $summary ?: sprintf( __( 'Revision #%d: %s', 'ai-site-architect' ), $rev_number, substr( $prompt, 0, 80 ) ),
			'file_snapshot'   => $files_snapshot,
			'created_by'      => get_current_user_id(),
		) );

		return $revision_id;
	}

	/**
	 * Restore a theme to a specific revision.
	 *
	 * @param int $revision_id
	 * @return array
	 */
	public static function restore_revision( $revision_id ) {
		global $wpdb;
		$table = $wpdb->prefix . 'aisa_revisions';
		$rev = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $revision_id ), ARRAY_A );

		if ( ! $rev ) {
			return array(
				'success' => false,
				'message' => __( 'Revision not found.', 'ai-site-architect' ),
			);
		}

		$project_id = (int) $rev['project_id'];
		$project = AISA_Database::get_project( $project_id );
		if ( ! $project ) {
			return array(
				'success' => false,
				'message' => __( 'Associated project not found.', 'ai-site-architect' ),
			);
		}

		$theme_slug = $project['theme_slug'];
		$theme_dir = AISA_Security::get_safe_theme_path( $theme_slug );
		if ( ! $theme_dir || ! is_dir( $theme_dir ) ) {
			return array(
				'success' => false,
				'message' => __( 'Theme directory not found on filesystem.', 'ai-site-architect' ),
			);
		}

		// Create a backup snapshot of CURRENT state before restoring
		$rev_num = isset( $rev['revision_number'] ) ? $rev['revision_number'] : $rev['id'];
		self::create_snapshot( $project_id, __( 'Auto-backup prior to rollback', 'ai-site-architect' ), sprintf( __( 'Rollback backup before restoring #%d', 'ai-site-architect' ), $rev_num ) );

		$snapshot_raw = isset( $rev['files_snapshot'] ) ? $rev['files_snapshot'] : ( isset( $rev['file_snapshot'] ) ? $rev['file_snapshot'] : '' );
		$snapshot = maybe_unserialize( $snapshot_raw );
		if ( is_string( $snapshot ) ) {
			$snapshot = json_decode( $snapshot, true );
		}

		if ( ! is_array( $snapshot ) || empty( $snapshot ) ) {
			return array(
				'success' => false,
				'message' => __( 'Snapshot data is invalid or empty.', 'ai-site-architect' ),
			);
		}

		$restored_count = 0;
		foreach ( $snapshot as $rel_path => $content ) {
			$safe_file_path = AISA_Security::sanitize_path( $theme_dir . '/' . $rel_path );
			// Security check: Must reside within theme_dir
			if ( strpos( $safe_file_path, $theme_dir ) !== 0 ) {
				continue;
			}

			$parent_dir = dirname( $safe_file_path );
			if ( ! is_dir( $parent_dir ) ) {
				wp_mkdir_p( $parent_dir );
			}

			file_put_contents( $safe_file_path, $content );
			$restored_count++;
		}

		AISA_Database::log(
			'info',
			sprintf( 'Restored theme %s to Revision #%d', $theme_slug, $rev_num ),
			array( 'project_id' => $project_id, 'revision_id' => $revision_id, 'files_restored' => $restored_count )
		);

		return array(
			'success'         => true,
			'message'         => sprintf( __( 'Successfully restored Revision #%d (%d files updated).', 'ai-site-architect' ), $rev_num, $restored_count ),
			'revision_number' => $rev_num,
			'files_restored'  => $restored_count,
		);
	}

	/**
	 * Compute a summary diff between current files and a revision.
	 *
	 * @param int $revision_id
	 * @return array
	 */
	public static function get_diff( $revision_id ) {
		global $wpdb;
		$table = $wpdb->prefix . 'aisa_revisions';
		$rev = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $revision_id ), ARRAY_A );

		if ( ! $rev ) {
			return array( 'success' => false, 'message' => 'Revision not found' );
		}

		$project = AISA_Database::get_project( $rev['project_id'] );
		$theme_dir = AISA_Security::get_safe_theme_path( $project['theme_slug'] );

		$snapshot_raw = isset( $rev['files_snapshot'] ) ? $rev['files_snapshot'] : ( isset( $rev['file_snapshot'] ) ? $rev['file_snapshot'] : '' );
		$snapshot = maybe_unserialize( $snapshot_raw );
		if ( is_string( $snapshot ) ) {
			$snapshot = json_decode( $snapshot, true );
		}

		$changed_files = array();
		if ( is_array( $snapshot ) ) {
			foreach ( $snapshot as $rel_path => $old_content ) {
				$current_file = $theme_dir . '/' . $rel_path;
				if ( ! file_exists( $current_file ) ) {
					$changed_files[] = array(
						'file'   => $rel_path,
						'status' => 'deleted_in_current',
					);
				} else {
					$curr_content = file_get_contents( $current_file );
					if ( $curr_content !== $old_content ) {
						$changed_files[] = array(
							'file'       => $rel_path,
							'status'     => 'modified',
							'old_lines'  => substr_count( $old_content, "\n" ) + 1,
							'curr_lines' => substr_count( $curr_content, "\n" ) + 1,
						);
					}
				}
			}
		}

		$rev_num = isset( $rev['revision_number'] ) ? $rev['revision_number'] : $rev['id'];

		return array(
			'success'         => true,
			'revision_number' => $rev_num,
			'diff_summary'    => $rev['diff_summary'],
			'changed_files'   => $changed_files,
		);
	}
}
