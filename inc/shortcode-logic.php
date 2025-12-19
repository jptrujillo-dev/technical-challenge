<?php
/**
 * Shortcode to display latest projects by technology
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function tlc_projects_list_shortcode( $atts ) {
    // Sanitize input attributes
    $args = shortcode_atts( array(
        'tech' => '',
    ), $atts );

    $tech_slug = sanitize_title( $args['tech'] );

    if ( empty( $tech_slug ) ) {
        return '<p>Error: Please specify a technology (e.g. [latest_projects tech="php"]).</p>';
    }

    // Check for cache (Transient)
    $transient_key = 'tlc_projects_' . $tech_slug;
    $output = get_transient( $transient_key );

    if ( false !== $output ) {
        // Return cached HTML
        return $output;
    }

    //If no cache, perform WP_Query
    $query_args = array(
        'post_type'      => 'projects',
        'posts_per_page' => 3,
        'tax_query'      => array(
            array(
                'taxonomy' => 'technology',
                'field'    => 'slug',
                'terms'    => $tech_slug,
            ),
        ),
    );

    $projects_query = new WP_Query( $query_args );

    ob_start();

    if ( $projects_query->have_posts() ) {
        echo '<div class="projects-grid tlc-layout">';
        
        while ( $projects_query->have_posts() ) {
            $projects_query->the_post();
            ?>
            <div class="project-card">
                <h3 class="project-title"><?php echo esc_html( get_the_title() ); ?></h3>
                <div class="project-excerpt">
                    <?php echo wp_trim_words( get_the_excerpt(), 15 ); ?>
                </div>
            </div>
            <?php
        }
        
        echo '</div>';
        wp_reset_postdata();
    } else {
        echo '<p>No projects found for ' . esc_html( $tech_slug ) . '.</p>';
    }

    $output = ob_get_clean();

    //Save to cache for 1 hour
    set_transient( $transient_key, $output, HOUR_IN_SECONDS );

    return $output;
}

add_shortcode( 'latest_projects', 'tlc_projects_list_shortcode' );