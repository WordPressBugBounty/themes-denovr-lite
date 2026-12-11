<?php
/**
 * Block Pattern Class
 *
 * @author Jegstudio
 * @package denovr-lite
 */
namespace Denovr_Lite;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Init Class
 *
 * @package denovr-lite
 */
class Asset_Enqueue {
	/**
	 * Class constructor.
	 */
	public function __construct() {
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ), 20 );
		add_action( 'enqueue_block_assets', array( $this, 'enqueue_scripts' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'admin_scripts' ), 20 );
	}

    /**
	 * Enqueue scripts and styles.
	 */
	public function enqueue_scripts() {
		wp_register_style(
			'denovr-lite-style',
			get_stylesheet_uri(),
			array(),
			DENOVR_LITE_VERSION
		);

		wp_style_add_data( 'denovr-lite-style', 'path', get_stylesheet_directory() . '/style.css' );
		
		wp_enqueue_style( 'denovr-lite-style' );

				wp_register_style( 'denovr-lite-css-presets', trailingslashit( get_template_directory_uri() ) . 'assets/css/denovr-lite-css-presets.css', array(), DENOVR_LITE_VERSION );
		if ( file_exists( trailingslashit( get_template_directory() ) . 'assets/css/denovr-lite-css-presets.css' ) && filesize( trailingslashit( get_template_directory() ) . 'assets/css/denovr-lite-css-presets.css' ) < 51200 ) {
			wp_style_add_data( 'denovr-lite-css-presets', 'path', trailingslashit( get_template_directory() ) . 'assets/css/denovr-lite-css-presets.css' );
		}
		wp_enqueue_style( 'denovr-lite-css-presets' );
		wp_register_script( 'denovr-lite-script-template', trailingslashit( get_template_directory_uri() ) . 'assets/js/denovr-lite-script-template.js', array(), DENOVR_LITE_VERSION, true );
		wp_enqueue_script( 'denovr-lite-script-template' );
		wp_register_style( 'denovr-lite-custom-styling', trailingslashit( get_template_directory_uri() ) . 'assets/css/denovr-lite-custom-styling.css', array(), DENOVR_LITE_VERSION );
		if ( file_exists( trailingslashit( get_template_directory() ) . 'assets/css/denovr-lite-custom-styling.css' ) && filesize( trailingslashit( get_template_directory() ) . 'assets/css/denovr-lite-custom-styling.css' ) < 51200 ) {
			wp_style_add_data( 'denovr-lite-custom-styling', 'path', trailingslashit( get_template_directory() ) . 'assets/css/denovr-lite-custom-styling.css' );
		}
		wp_enqueue_style( 'denovr-lite-custom-styling' );


        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
    }

	/**
	 * Enqueue admin scripts and styles.
	 */
	public function admin_scripts() {
		
    }
}
