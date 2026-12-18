<?php
/**
 * Plugin Name:       AI Site Architect
 * Plugin URI:        https://wordpress.org/plugins/ai-site-architect/
 * Description:       Production-ready conversational AI website builder and theme generator for WordPress. Create, customize, preview, and publish complete modern block and classic WordPress themes from natural-language prompts.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Jagruti Belan
 * 
 * 
 * Author URI:        https://jagruti.dev/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ai-site-architect
 * Domain Path:       /languages
 *
 * @package AI_Site_Architect
 */
if ( ! defined( 'ABSPATH' ) ) {
	
	exit;
}

// Plugin Constants.
define( 'AISA_VERSION', '1.0.0' );
define( 'AISA_PLUGIN_FILE', __FILE__ );
define( 'AISA_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AISA_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'AISA_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

define( 'AI_SITE_ARCHITECT_VERSION', AISA_VERSION );
define( 'AI_SITE_ARCHITECT_FILE', AISA_PLUGIN_FILE );
define( 'AI_SITE_ARCHITECT_PATH', AISA_PLUGIN_DIR );
define( 'AI_SITE_ARCHITECT_URL', AISA_PLUGIN_URL );
define( 'AI_SITE_ARCHITECT_BASENAME', AISA_PLUGIN_BASENAME );

// Autoload Core Classes.
require_once AISA_PLUGIN_DIR . 'includes/class-security.php';
require_once AISA_PLUGIN_DIR . 'includes/class-database.php';
require_once AISA_PLUGIN_DIR . 'includes/class-ai-provider.php';
require_once AISA_PLUGIN_DIR . 'includes/class-ai-service.php';
require_once AISA_PLUGIN_DIR . 'includes/class-planner.php';
require_once AISA_PLUGIN_DIR . 'includes/class-theme-generator.php';
require_once AISA_PLUGIN_DIR . 'includes/class-theme-manager.php';
require_once AISA_PLUGIN_DIR . 'includes/class-preview-engine.php';
require_once AISA_PLUGIN_DIR . 'includes/class-revision-manager.php';
require_once AISA_PLUGIN_DIR . 'includes/class-editor.php';
require_once AISA_PLUGIN_DIR . 'includes/class-page-manager.php';
require_once AISA_PLUGIN_DIR . 'includes/class-rest-api.php';
require_once AISA_PLUGIN_DIR . 'includes/class-admin.php';
require_once AISA_PLUGIN_DIR . 'includes/class-plugin.php';

// Activation and Deactivation Hooks.
register_activation_hook( __FILE__, array( 'AISA_Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'AISA_Plugin', 'deactivate' ) );

/**
 * Initialize AI Site Architect Plugin.
 */
function ai_site_architect_init() {
	return AISA_Plugin::get_instance();
}

add_action( 'plugins_loaded', 'ai_site_architect_init' );
