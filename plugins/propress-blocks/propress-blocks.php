<?php
/**
 * Plugin Name:       ProPress Blocks
 * Plugin URI:        https://pro-solutions.net/propress-blocks/
 * Description:       Portable dynamic blocks and shortcodes for breadcrumbs, the current year, and reading time.
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Author:            Pro-Solutions.net
 * Author URI:        https://pro-solutions.net/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       propress-blocks
 * Domain Path:       /languages
 *
 * @package ProPressBlocks
 */

defined( 'ABSPATH' ) || exit;

define( 'PROPRESS_BLOCKS_VERSION', '0.1.0' );
define( 'PROPRESS_BLOCKS_FILE', __FILE__ );
define( 'PROPRESS_BLOCKS_DIR', plugin_dir_path( __FILE__ ) );

require_once PROPRESS_BLOCKS_DIR . 'src/Autoloader.php';
\ProSolutions\ProPress\Blocks\Autoloader::register();

add_action(
	'plugins_loaded',
	static function () {
		\ProSolutions\ProPress\Blocks\Plugin::instance()->boot();
	}
);
