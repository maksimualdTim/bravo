<?php
/**
 * Showroom functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Showroom
 */

add_action('wp_enqueue_scripts', 'showroom_enqueue_style');
add_action('wp_enqueue_scripts', 'showroom_enqueue_script');
add_action('after_setup_theme', 'theme_register_nav_menu');



add_theme_support('custom-logo');

//Register nav menu
function theme_register_nav_menu() {
    register_nav_menu('top','Верхнее меню');
    register_nav_menu('footer-pages','Страницы в Footer');
    register_nav_menu('footer-catalog','Каталог в Footer');
    register_nav_menu('mobile','Мобильное меню');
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


//Adding specific class to li tag on mobile nav menu with location mobile
class Custom_Walker_Nav_Menu extends Walker_Nav_Menu {
    private $current_item = 0;

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        if ($depth === 0) {
            $this->current_item++;

            if ($this->current_item === 2) {
                $output .= '<li class="mobile-navigation-nav-list-item mobile-nav-nested-parent">';
                $output .= '<a href="' . $item->url . '" class="mobile-navigation-nav-list-link" onclick="rotateAndToggleNavMobile(2)">' . $item->title . '<svg class="mobile-nav-svg" id="mobile-nav-svg" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M4.1665 7.5L15.8332 7.5L10.589 12.7442C10.4327 12.9004 10.2208 12.9882 9.99984 12.9882C9.77887 12.9882 9.56695 12.9004 9.41067 12.7442L4.1665 7.5Z" fill="white" fill-opacity="0.8"/>
                            </svg>' . '</a>';
            } else {
                $output .= '<li class="mobile-navigation-nav-list-item">';
                $output .= '<a href="' . $item->url . '" class="mobile-navigation-nav-list-link">' . $item->title . '</a>';
            }
        } else {
            // Submenu items
            $output .= '<li>';
            $output .= '<a href="' . $item->url . '" class="mobile-navigation-nav-list-link">' . $item->title . '</a>';
        }
    }

    function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= '</li>';
    }
}



class Custom_Catalog_Nav_Walker extends Walker_Nav_Menu {
    private $counter = 0;

    function start_el(&$output, $item, $depth = 0, $args = NULL, $id = 0) {
        $this->counter++;

        if ($this->counter === 2) {
            $output .= sprintf('<li id="nav-item-catalog" class="nav-item-catalog nav-item menu-item-%s">', esc_attr($item->ID));
            $output .= '<a href="' . $item->url . '" class="nav-link nav-link-catalog">' . $item->title  . '</a>';
        } else {
            $output .= sprintf('<li class="nav-item-catalog nav-item menu-item-%s">', esc_attr($item->ID));
            $output .= '<a href="' . $item->url . '" class="nav-link nav-link-catalog">' . $item->title  . '</a>';
        }

        // Rest of your start_el function logic...
    }
}



//Adding styles
function showroom_enqueue_style()
{
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.css');
    wp_enqueue_style('showroom-style', get_stylesheet_uri());

}


//Adding functions
function showroom_enqueue_script()
{

    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/jquery-3.6.1.min.js');
    wp_enqueue_script('slick.min', get_template_directory_uri() . '/assets/js/slick.min.js');
    wp_enqueue_script('slick', get_template_directory_uri() . '/assets/js/slickmain.js');
    wp_enqueue_script('popper', get_template_directory_uri() . '/assets/js/popper.min.js');
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.min.js');
    wp_enqueue_script('showroom', get_template_directory_uri() . '/assets/js/showroom.js', ['jquery']);
}





//Add phone number and email options to the WordPress Customizer
function custom_theme_customize_register( $wp_customize ) {
    // Add a section for contact information
    $wp_customize->add_section( 'contact_section', array(
        'title'    => __( 'Contact Information', 'text-domain' ),
        'priority' => 30,
    ) );

    // Add a setting for phone number
    $wp_customize->add_setting( 'phone_number', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    // Add a control for the phone number setting
    $wp_customize->add_control( 'phone_number', array(
        'label'    => __( 'Phone Number', 'text-domain' ),
        'section'  => 'contact_section',
        'type'     => 'text',
    ) );

    // Add a setting for email
    $wp_customize->add_setting( 'email_address', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_email',
    ) );

    // Add a control for the email setting
    $wp_customize->add_control( 'email_address', array(
        'label'    => __( 'Email Address', 'text-domain' ),
        'section'  => 'contact_section',
        'type'     => 'email',
    ) );

    // Add a setting for home address
    $wp_customize->add_setting( 'address', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );

    // Add a control for the home address setting
    $wp_customize->add_control( 'address', array(
        'label'    => __( 'Address', 'text-domain' ),
        'section'  => 'contact_section',
        'type'     => 'textarea',
    ) );

    // Add a setting for Telegram link
    $wp_customize->add_setting( 'telegram_link', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    // Add a control for the Telegram link setting
    $wp_customize->add_control( 'telegram_link', array(
        'label'    => __( 'Telegram Link (Redirect)', 'text-domain' ),
        'section'  => 'contact_section',
        'type'     => 'text',
    ) );
}
add_action( 'customize_register', 'custom_theme_customize_register' );