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
add_action('after_setup_theme', 'theme_register_nav_menu');


//Register nav menu
function theme_register_nav_menu() {
    register_nav_menu('top','Верхнее меню');
    register_nav_menu('bottom','Нижнее меню');
}


//Adding specific class to li tag on nav menu with location top
function custom_nav_menu_classes($classes, $item, $args, $depth) {
    // Check if the menu location matches the target location
    if ($args->theme_location === 'top') {
        // Add your custom classes for this specific menu
        $classes[] = 'nav-item'; // Replace with your desired class name
        $item->classes[] = 'nav-link'; // Class for <a> element
    }

    return $classes;
}
add_filter('nav_menu_css_class', 'custom_nav_menu_classes', 10, 4);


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

//Add allery
function property_gallery_add_metabox(){
    add_meta_box(
        'post_custom_gallery',
        'Галлерея',
        'property_gallery_metabox_callback',
        'flat', // Change post type name
        'normal',
        'core'
    );
}
add_action( 'admin_init', 'property_gallery_add_metabox' );