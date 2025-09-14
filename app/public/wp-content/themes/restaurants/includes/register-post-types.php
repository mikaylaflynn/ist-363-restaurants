<?php
function restaurants_cpt() {
	register_post_type('restaurants',
        array(
            'labels'      => array(
                'name'          => __('Restaurants', 'textdomain'),
                'singular_name' => __('Restaurant', 'textdomain'),
            ),
			'public'      => true,
			'exclude_from_search'   => false,
			'has_archive' => true, // 
			'show_in_rest' => true, // displays the new content editor
			'supports' => array('title', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_graphql' => true, // Set to false if you want to exclude this type from the GraphQL Schema
            'graphql_single_name' => 'restaurant', 
            'graphql_plural_name' => 'restaurants', 
		)
    );
} // function restaurants_cpt end
add_action('init', 'restaurants_cpt');
