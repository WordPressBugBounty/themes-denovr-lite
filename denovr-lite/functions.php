<?php
/**
 * Theme Functions
 *
 * @author Jegstudio
 * @package denovr-lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

defined( 'DENOVR_LITE_VERSION' ) || define( 'DENOVR_LITE_VERSION', '1.0.4' );
defined( 'DENOVR_LITE_DIR' ) || define( 'DENOVR_LITE_DIR', trailingslashit( get_template_directory() ) );

defined( 'GUTENVERSE_COMPANION_REQUIRED_VERSION' ) || define( 'GUTENVERSE_COMPANION_REQUIRED_VERSION', '2.0.2' );
defined( 'GUTENVERSE_LIBRARY_SERVER' ) || define( 'GUTENVERSE_LIBRARY_SERVER', 'https://gutenverse.com/' );
defined( 'GUTENVERSE_PRO_SERVER' ) || define( 'GUTENVERSE_PRO_SERVER', 'https://pro.gutenverse.com/' );

require get_parent_theme_file_path( 'inc/autoload.php' );

Denovr_Lite\Init::instance();
