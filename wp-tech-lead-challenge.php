<?php
/**
 * Plugin Name: WP Technical Lead Challenge
 * Description: Custom solution with Projects CPT, Transients API, and Tailwind CSS.
 * Version: 1.0.0
 * Author: Jean Trujillo
 * Text Domain: wp-tech-challenge
 */

// Security check: prevents direct access to the file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define constants for paths
define( 'TLC_PATH', plugin_dir_path( __FILE__ ) );
define( 'TLC_URL', plugin_dir_url( __FILE__ ) );

/**
 * Load requirements
 * We will create these files in the next steps
 */
require_once TLC_PATH . 'inc/cpt-logic.php';
require_once TLC_PATH . 'inc/shortcode-logic.php';
require_once TLC_PATH . 'inc/assets-manager.php';