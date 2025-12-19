<?php
/**
 * Assets Manager for loading CSS and JS
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function tlc_enqueue_scripts() {
    // We not use it in the WP admin panel
    if ( is_admin() ) return;

    /**
     * Using Tailwind Play CDN for this technical test.
     * This allows the reviewer to see the UI immediately.
     * For production, I would use a compiled and purged CSS file.
     */
    wp_enqueue_script( 
        'tailwind-cdn', 
        'https://cdn.tailwindcss.com', 
        array(), 
        '3.4.1', 
        false 
    );
}

add_action( 'wp_enqueue_scripts', 'tlc_enqueue_scripts' );