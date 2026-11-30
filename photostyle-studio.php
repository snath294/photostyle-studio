<?php
/**
 * Plugin Name: PhotoStyle Studio
 * Plugin URI: https://github.com/snath294/photostyle-studio
 * Description: Free browser-based photo editor with presets, adjustments and local export.
 * Version: 0.1.0
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Author: PhotoStyle Studio Contributors
 * License: GPL-2.0-or-later
 * Text Domain: photostyle-studio
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'PHOTOSTYLE_STUDIO_VERSION', '0.1.0' );
define( 'PHOTOSTYLE_STUDIO_FILE', __FILE__ );
define( 'PHOTOSTYLE_STUDIO_PATH', plugin_dir_path( __FILE__ ) );
define( 'PHOTOSTYLE_STUDIO_URL', plugin_dir_url( __FILE__ ) );
require_once PHOTOSTYLE_STUDIO_PATH . 'includes/class-photostyle-studio.php';
add_action( 'plugins_loaded', static function () { PhotoStyle_Studio::instance(); } );
