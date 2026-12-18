<?php
/**
 * AI Site Architect - Theme Manager Class
 *
 * Manages WordPress themes: listing, activation, duplication, export, deletion, and validation.
 *
 * @package AISiteArchitect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AISA_Theme_Manager {

	/**
	 * Get list of themes with AI Site Architect metadata.
	 *
	 * @param bool $all_themes Whether to include non-AISA themes.
	 * @return array
	 */
	public static function get_themes( $all_themes = true ) {
		$wp_themes = wp_get_themes();
		$active_stylesheet = get_stylesheet();
		$themes_list = array();

		// Fetch AISA projects to link metadata
		$projects = AISA_Database::get_projects();
		$project_map = array();
		foreach ( $projects as $proj ) {
			if ( ! empty( $proj['theme_slug'] ) ) {
				$project_map[ $proj['theme_slug'] ] = $proj;
			}
		}

		foreach ( $wp_themes as $slug => $theme_obj ) {
			$theme_dir = $theme_obj->get_stylesheet_directory();
			$style_file = $theme_dir . '/style.css';
			$is_aisa = false;

			if ( file_exists( $style_file ) ) {
				$content = file_get_contents( $style_file, false, null, 0, 1024 );
				if ( stripos( $content, 'AI Site Architect' ) !== false || isset( $project_map[ $slug ] ) ) {
					$is_aisa = true;
				}
			}

			if ( ! $all_themes && ! $is_aisa ) {
				continue;
			}

			$screenshot = $theme_obj->get_screenshot();
			if ( ! $screenshot ) {
				// Check for svg screenshot
				if ( file_exists( $theme_dir . '/screenshot.svg' ) ) {
					$screenshot = get_theme_root_uri() . '/' . $slug . '/screenshot.svg';
				}
			}

			// Count templates and patterns
			$templates_count = 0;
			$templates_dir = $theme_dir . '/templates';
			if ( is_dir( $templates_dir ) ) {
				$templates_count = count( glob( $templates_dir . '/*.html' ) ?: array() );
			}

			$patterns_count = 0;
			$patterns_dir = $theme_dir . '/patterns';
			if ( is_dir( $patterns_dir ) ) {
				$patterns_count = count( glob( $patterns_dir . '/*.php' ) ?: array() );
			}

			$themes_list[] = array(
				'slug'            => $slug,
				'name'            => $theme_obj->get( 'Name' ),
				'version'         => $theme_obj->get( 'Version' ) ?: '1.0.0',
				'description'     => $theme_obj->get( 'Description' ),
				'author'          => $theme_obj->get( 'Author' ),
				'screenshot'      => $screenshot ?: '',
				'is_active'       => ( $slug === $active_stylesheet ),
				'is_aisa'         => $is_aisa,
				'is_block_theme'  => $theme_obj->is_block_theme(),
				'templates_count' => $templates_count,
				'patterns_count'  => $patterns_count,
				'project_id'      => isset( $project_map[ $slug ] ) ? $project_map[ $slug ]['id'] : null,
				'created_at'      => isset( $project_map[ $slug ] ) ? $project_map[ $slug ]['created_at'] : null,
			);
		}

		// Sort: Active theme first, then AISA themes, then others
		usort( $themes_list, function ( $a, $b ) {
			if ( $a['is_active'] ) return -1;
			if ( $b['is_active'] ) return 1;
			if ( $a['is_aisa'] && ! $b['is_aisa'] ) return -1;
			if ( ! $a['is_aisa'] && $b['is_aisa'] ) return 1;
			return strcasecmp( $a['name'], $b['name'] );
		} );

		return $themes_list;
	}

	/**
	 * Safe theme activation.
	 *
	 * @param string $slug
	 * @return array
	 */
	public static function activate_theme( $slug ) {
		$theme_path = AISA_Security::get_safe_theme_path( $slug );
		if ( ! $theme_path || ! is_dir( $theme_path ) ) {
			return array(
				'success' => false,
				'message' => __( 'Theme directory does not exist.', 'ai-site-architect' ),
			);
		}

		$theme = wp_get_theme( $slug );
		if ( ! $theme->exists() ) {
			return array(
				'success' => false,
				'message' => __( 'WordPress could not find the specified theme.', 'ai-site-architect' ),
			);
		}

		// Validate syntax / required files
		$validation = self::validate_theme( $slug );
		if ( ! $validation['valid'] ) {
			return array(
				'success' => false,
				'message' => sprintf( __( 'Theme validation failed: %s', 'ai-site-architect' ), implode( ', ', $validation['errors'] ) ),
			);
		}

		// Switch theme safely
		switch_theme( $slug );

		AISA_Database::log(
			'info',
			sprintf( 'Theme activated: %s', $slug ),
			array( 'theme_slug' => $slug )
		);

		return array(
			'success' => true,
			'message' => sprintf( __( 'Theme "%s" activated successfully.', 'ai-site-architect' ), $theme->get( 'Name' ) ),
			'theme'   => array(
				'slug'      => $slug,
				'name'      => $theme->get( 'Name' ),
				'is_active' => true,
			),
		);
	}

	/**
	 * Duplicate a theme directory and register it as a copy.
	 *
	 * @param string $slug
	 * @param string $new_name
	 * @return array
	 */
	public static function duplicate_theme( $slug, $new_name = '' ) {
		$source_dir = AISA_Security::get_safe_theme_path( $slug );
		if ( ! $source_dir || ! is_dir( $source_dir ) ) {
			return array(
				'success' => false,
				'message' => __( 'Source theme directory not found.', 'ai-site-architect' ),
			);
		}

		$source_theme = wp_get_theme( $slug );
		$target_name = $new_name ? sanitize_text_field( $new_name ) : $source_theme->get( 'Name' ) . ' (Copy)';
		$new_slug = AISA_Security::sanitize_slug( $target_name );

		// Ensure unique slug
		$target_dir = AISA_Security::get_safe_theme_path( $new_slug );
		$counter = 1;
		while ( file_exists( $target_dir ) ) {
			$new_slug = AISA_Security::sanitize_slug( $target_name ) . '-' . $counter;
			$target_dir = AISA_Security::get_safe_theme_path( $new_slug );
			$counter++;
		}

		// Copy files recursively
		$copied = self::recursive_copy( $source_dir, $target_dir );
		if ( ! $copied ) {
			return array(
				'success' => false,
				'message' => __( 'Failed to copy theme files.', 'ai-site-architect' ),
			);
		}

		// Update style.css in the new theme
		$style_css = $target_dir . '/style.css';
		if ( file_exists( $style_css ) ) {
			$content = file_get_contents( $style_css );
			$content = preg_replace( '/Theme Name:\s*.+/i', 'Theme Name: ' . $target_name, $content, 1 );
			$content = preg_replace( '/Text Domain:\s*.+/i', 'Text Domain: ' . $new_slug, $content, 1 );
			file_put_contents( $style_css, $content );
		}

		// Create a project entry for the duplicate if the source had one
		$source_project = AISA_Database::get_project_by_theme( $slug );
		$new_project_id = null;
		if ( $source_project ) {
			$new_project_id = AISA_Database::create_project( array(
				'name'          => $target_name,
				'slug'          => $new_slug,
				'theme_slug'    => $new_slug,
				'prompt'        => isset( $source_project['prompt'] ) ? $source_project['prompt'] : '',
				'plan_json'     => isset( $source_project['plan_json'] ) ? $source_project['plan_json'] : '',
				'status'        => 'draft',
			) );
		}

		AISA_Database::log(
			'info',
			sprintf( 'Theme duplicated: %s -> %s', $slug, $new_slug ),
			array( 'source' => $slug, 'target' => $new_slug )
		);

		return array(
			'success'  => true,
			'message'  => sprintf( __( 'Theme duplicated as "%s".', 'ai-site-architect' ), $target_name ),
			'new_slug' => $new_slug,
			'new_name' => $target_name,
		);
	}

	/**
	 * Export a theme to a ZIP archive.
	 *
	 * @param string $slug
	 * @return array
	 */
	public static function export_theme_zip( $slug ) {
		$theme_dir = AISA_Security::get_safe_theme_path( $slug );
		if ( ! $theme_dir || ! is_dir( $theme_dir ) ) {
			return array(
				'success' => false,
				'message' => __( 'Theme directory not found.', 'ai-site-architect' ),
			);
		}

		if ( ! class_exists( 'ZipArchive' ) ) {
			return array(
				'success' => false,
				'message' => __( 'PHP ZipArchive extension is not enabled on this server.', 'ai-site-architect' ),
			);
		}

		$upload_dir = wp_upload_dir();
		$export_dir = $upload_dir['basedir'] . '/aisa-exports';
		if ( ! is_dir( $export_dir ) ) {
			wp_mkdir_p( $export_dir );
			// Add index.php and .htaccess to prevent listing
			file_put_contents( $export_dir . '/index.php', '<?php // Silence is golden' );
		}

		$zip_filename = $slug . '-theme-' . gmdate( 'Ymd-His' ) . '.zip';
		$zip_filepath = $export_dir . '/' . $zip_filename;

		$zip = new ZipArchive();
		if ( $zip->open( $zip_filepath, ZipArchive::CREATE | ZipArchive::OVERWRITE ) !== true ) {
			return array(
				'success' => false,
				'message' => __( 'Failed to create ZIP archive.', 'ai-site-architect' ),
			);
		}

		$files = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator( $theme_dir, RecursiveDirectoryIterator::SKIP_DOTS ),
			RecursiveIteratorIterator::LEAVES_ONLY
		);

		foreach ( $files as $file ) {
			if ( ! $file->isDir() ) {
				$real_path = $file->getRealPath();
				$relative_path = $slug . '/' . substr( $real_path, strlen( $theme_dir ) + 1 );
				// Standardize directory separators in ZIP
				$relative_path = str_replace( '\\', '/', $relative_path );
				$zip->addFile( $real_path, $relative_path );
			}
		}

		$zip->close();

		$download_url = $upload_dir['baseurl'] . '/aisa-exports/' . $zip_filename;

		AISA_Database::log(
			'info',
			sprintf( 'Theme exported to ZIP: %s', $zip_filename ),
			array( 'theme_slug' => $slug, 'file' => $zip_filepath )
		);

		return array(
			'success'      => true,
			'message'      => __( 'Theme packaged into ZIP successfully.', 'ai-site-architect' ),
			'download_url' => $download_url,
			'filename'     => $zip_filename,
			'filesize'     => size_format( filesize( $zip_filepath ) ),
			'zip_path'     => $zip_filepath,
			'zip_file'     => $zip_filepath,
		);
	}

	/**
	 * Safe theme deletion.
	 *
	 * @param string $slug
	 * @return array
	 */
	public static function delete_theme( $slug ) {
		$theme_dir = AISA_Security::get_safe_theme_path( $slug );
		if ( ! $theme_dir || ! is_dir( $theme_dir ) ) {
			return array(
				'success' => false,
				'message' => __( 'Theme directory not found.', 'ai-site-architect' ),
			);
		}

		// NEVER delete the active theme
		if ( get_stylesheet() === $slug || get_template() === $slug ) {
			return array(
				'success' => false,
				'message' => __( 'Cannot delete the currently active theme. Please activate another theme first.', 'ai-site-architect' ),
			);
		}

		// Prevent deleting default core themes
		$protected_themes = array( 'twentytwentyfive', 'twentytwentyfour', 'twentytwentythree', 'twentytwentytwo', 'twentytwentyone', 'twentytwenty' );
		if ( in_array( $slug, $protected_themes, true ) ) {
			return array(
				'success' => false,
				'message' => __( 'Cannot delete standard WordPress core themes.', 'ai-site-architect' ),
			);
		}

		// Delete directory
		$deleted = self::recursive_delete( $theme_dir );
		if ( ! $deleted ) {
			return array(
				'success' => false,
				'message' => __( 'Failed to delete theme directory. Check file permissions.', 'ai-site-architect' ),
			);
		}

		// Clean up project record if it exists
		$project = AISA_Database::get_project_by_theme( $slug );
		if ( $project ) {
			AISA_Database::delete_project( $project['id'] );
		}

		AISA_Database::log(
			'info',
			sprintf( 'Theme deleted: %s', $slug ),
			array( 'theme_slug' => $slug )
		);

		return array(
			'success' => true,
			'message' => sprintf( __( 'Theme "%s" deleted successfully.', 'ai-site-architect' ), $slug ),
		);
	}

	/**
	 * Validate a theme's structure and files.
	 *
	 * @param string $slug
	 * @return array
	 */
	public static function validate_theme( $slug ) {
		$theme_dir = AISA_Security::get_safe_theme_path( $slug );
		$errors = array();
		$warnings = array();

		if ( ! $theme_dir || ! is_dir( $theme_dir ) ) {
			return array(
				'valid'    => false,
				'errors'   => array( __( 'Theme folder does not exist.', 'ai-site-architect' ) ),
				'warnings' => array(),
			);
		}

		// 1. style.css
		if ( ! file_exists( $theme_dir . '/style.css' ) ) {
			$errors[] = __( 'Missing style.css', 'ai-site-architect' );
		}

		// 2. Templates or index.html/index.php
		$has_index = file_exists( $theme_dir . '/index.php' ) ||
		             file_exists( $theme_dir . '/templates/index.html' ) ||
		             file_exists( $theme_dir . '/index.html' );

		if ( ! $has_index ) {
			$errors[] = __( 'Missing index template (index.php or templates/index.html)', 'ai-site-architect' );
		}

		// 3. theme.json validation if present
		if ( file_exists( $theme_dir . '/theme.json' ) ) {
			$json_content = file_get_contents( $theme_dir . '/theme.json' );
			$decoded = json_decode( $json_content, true );
			if ( null === $decoded && json_last_error() !== JSON_ERROR_NONE ) {
				$errors[] = sprintf( __( 'Invalid theme.json syntax: %s', 'ai-site-architect' ), json_last_error_msg() );
			}
		} else {
			$warnings[] = __( 'No theme.json found (traditional classic theme mode).', 'ai-site-architect' );
		}

		// 4. Check screenshot
		if ( ! file_exists( $theme_dir . '/screenshot.png' ) && ! file_exists( $theme_dir . '/screenshot.svg' ) ) {
			$warnings[] = __( 'No screenshot.png or screenshot.svg found.', 'ai-site-architect' );
		}

		return array(
			'valid'    => empty( $errors ),
			'errors'   => $errors,
			'warnings' => $warnings,
		);
	}

	/**
	 * Recursive directory copy.
	 *
	 * @param string $src
	 * @param string $dst
	 * @return bool
	 */
	private static function recursive_copy( $src, $dst ) {
		$dir = opendir( $src );
		if ( ! $dir ) return false;
		if ( ! is_dir( $dst ) ) {
			wp_mkdir_p( $dst );
		}

		while ( false !== ( $file = readdir( $dir ) ) ) {
			if ( ( $file !== '.' ) && ( $file !== '..' ) ) {
				$src_file = $src . '/' . $file;
				$dst_file = $dst . '/' . $file;
				if ( is_dir( $src_file ) ) {
					self::recursive_copy( $src_file, $dst_file );
				} else {
					copy( $src_file, $dst_file );
				}
			}
		}
		closedir( $dir );
		return true;
	}

	/**
	 * Recursive directory delete.
	 *
	 * @param string $dir
	 * @return bool
	 */
	private static function recursive_delete( $dir ) {
		if ( ! is_dir( $dir ) ) return false;

		$files = array_diff( scandir( $dir ), array( '.', '..' ) );
		foreach ( $files as $file ) {
			$path = $dir . '/' . $file;
			if ( is_dir( $path ) ) {
				self::recursive_delete( $path );
			} else {
				unlink( $path );
			}
		}
		return rmdir( $dir );
	}
}
