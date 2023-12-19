<?php
/**
 * Showroom functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Showroom
 */

add_action('wp_enqueue_scripts', 'showroom_enqueue_style');
add_action('wp_footer', 'showroom_enqueue_script');


//Adding styles
function showroom_enqueue_style()
{
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.css');
    wp_enqueue_style('showroom-style', get_stylesheet_uri());

}


//Adding functions
function showroom_enqueue_script()
{
//    wp_deregister_script( 'jquery-core' );
//    wp_register_script( 'popper', '//cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js');
//    wp_register_script( 'bootstrap', '//cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js');
//    wp_enqueue_script( 'jquery' );

    wp_enqueue_script('showroom', get_template_directory_uri() . '/assets/js/showroom.js');
    wp_enqueue_script('slick.min', get_template_directory_uri() . '/assets/js/slick.min.js');
    wp_enqueue_script('slick', get_template_directory_uri() . '/assets/js/slickmain.js');
    wp_enqueue_script('popper', get_template_directory_uri() . '/assets/js/popper.min.js');
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/jquery-3.6.1.min.js');
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.min.js');
}


