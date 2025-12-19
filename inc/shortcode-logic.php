<?php
/**
 * Shortcode to display latest projects by technology
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function tlc_projects_list_shortcode( $atts ) {

    // Change this value (e.g., to 'v3') to instantly invalidate cache for ALL projects
    // useful when deploying design changes to thousands of posts.
    $ui_version = 'v2';

    // Sanitize input attributes
    $args = shortcode_atts( array(
        'tech' => '',
    ), $atts );

    $tech_slug = sanitize_title( $args['tech'] );

    if ( empty( $tech_slug ) ) {
        return '<p>Error: Please specify a technology example: [latest_projects tech="php"].</p>';
    }

    // Check for cache (Transient)
    $transient_key = 'tlc_projects_' . $ui_version . '_' . $tech_slug;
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

    // HTML Output starts here
    ob_start();

    if ( $projects_query->have_posts() ) {
        // Tailwind Grid Container for the projects list
        echo '<div class="max-w-7xl mx-auto px-4 py-12">';
        echo '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">';
        
        while ( $projects_query->have_posts() ) {
            $projects_query->the_post();
            ?>
            <article class="flex flex-col bg-white border border-gray-100 rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="p-6">
                    <span class="inline-block px-3 py-1 text-xs font-semibold tracking-wide text-blue-600 uppercase bg-blue-50 rounded-full mb-4">
                        <?php echo esc_html( $tech_slug ); ?>
                    </span>
                    
                    <h3 class="text-xl font-bold text-gray-800 mb-2">
                        <?php echo esc_html( get_the_title() ); ?>
                    </h3>
                    
                    <div class="text-gray-600 text-sm leading-relaxed mb-4">
                        <?php echo wp_trim_words( get_the_excerpt(), 18 ); ?>
                    </div>
                </div>

                <div class="mt-auto p-6 pt-0">
                    <a href="<?php the_permalink(); ?>" class="inline-flex items-center text-sm font-medium text-blue-700 hover:text-blue-800">
                        View Project Case 
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </article>
            <?php
        }
        
        echo '</div>'; // End of the grid   
        echo '</div>'; // End of the container
        wp_reset_postdata();
    } else {
        echo '<div class="max-w-7xl mx-auto px-4 py-12">';
        echo '<div class="p-6 border-l-4 border-yellow-400 bg-yellow-50 text-yellow-700">No projects found for this technology.</div>';
        echo '</div>';
    }

    $output = ob_get_clean();

    //Save to cache for 1 hour
    set_transient( $transient_key, $output, HOUR_IN_SECONDS );

    return $output;
}

add_shortcode( 'latest_projects', 'tlc_projects_list_shortcode' );