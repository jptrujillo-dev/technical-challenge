<?php
/**
 * Register Custom Post Type and Taxonomy
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function tlc_register_custom_content() {

    // Register Projects CPT
    $project_labels = array(
        'name'          => 'Projects',
        'singular_name' => 'Project',
        'add_new'       => 'Add New Project',
        'edit_item'     => 'Edit Project',
    );

    $project_args = array(
        'labels'             => $project_labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-portfolio',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest'       => true, // We enabled it for Gutenberg
        'rewrite'            => array( 'slug' => 'projects' ),
    );

    register_post_type( 'projects', $project_args );

    // Register Technology Taxonomy
    $tech_labels = array(
        'name'              => 'Technologies',
        'singular_name'     => 'Technology',
        'search_items'      => 'Search Tech',
        'all_items'         => 'All Tech',
        'parent_item'       => 'Parent Tech',
        'parent_item_colon' => 'Parent Tech:',
        'edit_item'         => 'Edit Tech',
        'update_item'       => 'Update Tech',
        'add_new_item'      => 'Add New Technology',
        'new_item_name'     => 'New Technology Name',
        'menu_name'         => 'Technology',
    );

    $tech_args = array(
        'hierarchical'      => true,
        'labels'            => $tech_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'technology' ),
    );

    register_taxonomy( 'technology', array( 'projects' ), $tech_args );
}

add_action( 'init', 'tlc_register_custom_content' );

// Clear cache when a project is saved/updated
function tlc_clear_project_transients() {
    global $wpdb;
    $wpdb->query("DELETE FROM $wpdb->options WHERE option_name LIKE '_transient_tlc_projects_%'");
}
add_action( 'save_post_projects', 'tlc_clear_project_transients' );