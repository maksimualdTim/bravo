<?php
add_action( 'wp_enqueue_scripts', 'load_bravo_scripts' );
add_theme_support( 'post-thumbnails', array( 'post' ) );
function load_bravo_scripts()
{
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.css');
    wp_enqueue_style( 'style', get_stylesheet_uri(), ['bootstrap']);

    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/libs/jquery.js');

    wp_enqueue_script('popper', get_template_directory_uri() . '/assets/js/libs/popper.min.js', ['jquery']);
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/libs/bootstrap.min.js', ['jquery']);
}