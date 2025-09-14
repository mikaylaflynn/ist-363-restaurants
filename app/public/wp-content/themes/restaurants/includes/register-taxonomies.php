<?php 
function restaurant_taxonomies() {
$labels = array(
        'name'              => _x( 'Restaurant Types', 'taxonomy general name', 'textdomain' ),
        'singular_name'     => _x( 'Restaurant Type', 'taxonomy singular name', 'textdomain' ),
        'search_items'      => __( 'Search Restaurant Types', 'textdomain' ),
        'all_items'         => __( 'All Restaurant Types', 'textdomain' ),
        'parent_item'       => __( 'Parent Restaurant Type', 'textdomain' ),
        'parent_item_colon' => __( 'Parent Restaurant Type:', 'textdomain' ),
        'edit_item'         => __( 'Edit Restaurant Type', 'textdomain' ),
        'update_item'       => __( 'Update Restaurant Type', 'textdomain' ),
        'add_new_item'      => __( 'Add New Restaurant Type', 'textdomain' ),
        'new_item_name'     => __( 'New Restaurant Type Name', 'textdomain' ),
        'menu_name'         => __( 'Restaurant Type', 'textdomain' ),
);

$args = array(
	'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_in_rest' => true,
    'show_admin_column' => true,
    'show_in_graphql' => true,
    'graphql_single_name' => 'restaurantType',
    'graphql_plural_name' => 'restaurantTypes',
);

// expose it only to the 'restaurants' custom post type, not posts or pages
$postTypes = array('restaurants');
 
// required arguments: slug identifier, post types, options
register_taxonomy( 'restaurant-type', $postTypes, $args );
} // end of restaurant_taxonomies

// call restaurant_taxonomies when the "init" event happens
add_action( 'init', 'restaurant_taxonomies', 0 );
