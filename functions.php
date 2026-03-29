<?php 
// Loading the Components
//Search
add_amp_theme_support('AMP-search');
//Logo
add_amp_theme_support('AMP-logo');
//Social Icons
add_amp_theme_support('AMP-social-icons');
//Menu
add_amp_theme_support('AMP-menu');
//Call Now
add_amp_theme_support('AMP-call-now');
//Sidebar
add_amp_theme_support('AMP-sidebar');
// Featured Image
add_amp_theme_support('AMP-featured-image');
//Author box
add_amp_theme_support('AMP-author-box');
//Loop
add_amp_theme_support('AMP-loop');
// Categories and Tags list
add_amp_theme_support('AMP-categories-tags');
// Comments
add_amp_theme_support('AMP-comments');
//Post Navigation
add_amp_theme_support('AMP-post-navigation');
// Related Posts
add_amp_theme_support('AMP-related-posts');
// Post Pagination
add_amp_theme_support('AMP-post-pagination');

amp_font('https://fonts.googleapis.com/css?family=Source+Serif+Pro:400,600|Source+Sans+Pro:400,700');

/**
 * Logo boyutunu 120x90 olarak zorla (core plugin'in 190x36 default'unu ezer)
 */
add_action( 'amp_post_template_css', function() {
    echo '.amp-logo amp-img { width: 120px !important; }';
    echo '.amp-logo .hide { display: none !important; }';
}, 99 );

/**
 * AMP loop sorgusunu video post type'a yönlendir
 */
add_filter( 'ampforwp_query_args', function( $args ) {
    if ( is_home() || is_front_page() ) {
        $args['post_type']      = 'video';
        $args['posts_per_page'] = 24;
        $args['orderby']        = 'date';
        $args['order']          = 'DESC';
    } elseif ( is_archive() && ( ! isset( $args['post_type'] ) || $args['post_type'] === 'post' ) ) {
        $args['post_type'] = array( 'video', 'post' );
    } elseif ( is_search() ) {
        $args['post_type'] = array( 'video', 'post' );
    }
    return $args;
} );

/**
 * Video taxonomy arşivlerinde post type'ı düzelt
 */
add_filter( 'ampforwp_query_args', function( $args ) {
    if ( is_tax( 'video_category' ) || is_tax( 'video_tag' ) ) {
        $args['post_type'] = 'video';
    }
    return $args;
}, 20 );