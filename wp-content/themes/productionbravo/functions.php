<?php
add_action( 'wp_enqueue_scripts', 'load_bravo_production_scripts' );
add_action( 'init', 'bravo_production_custom_post_type' );
add_action('init', 'bravo_production_custom_taxonomy_services');

add_theme_support('custom-logo');

function load_bravo_production_scripts() {
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/libs/bootstrap.css');
    
    wp_enqueue_style('stylem', get_template_directory_uri() . '/assets/css/stylem.css');
    wp_enqueue_style('service', get_template_directory_uri() . '/assets/css/service.css');
    wp_enqueue_style('allservice', get_template_directory_uri() . '/assets/css/allservice.css');
    wp_enqueue_style('allprojects', get_template_directory_uri() . '/assets/css/allprojects.css');
    wp_enqueue_style('projects', get_template_directory_uri() . '/assets/css/projects.css');
    wp_enqueue_style('hotels', get_template_directory_uri() . '/assets/css/hotels.css');
    wp_enqueue_style('popup', get_template_directory_uri() . '/assets/css/popup.css');
    wp_enqueue_style('commercialoffer', get_template_directory_uri() . '/assets/css/commercialoffer.css');
    wp_enqueue_style( 'style', get_stylesheet_uri());
    
    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/libs/jquery.js');
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/libs/bootstrap.js');
    wp_enqueue_script('popper', get_template_directory_uri() . '/assets/js/libs/popper.js');
    wp_enqueue_script('inputmask', get_template_directory_uri() . '/assets/js/libs/inputmask.js');
    wp_enqueue_script('slick', get_template_directory_uri() . '/assets/js/libs/slick.min.js');
    
    wp_enqueue_script('services', get_template_directory_uri() . '/assets/js/services.js');
    wp_enqueue_script('popup', get_template_directory_uri() . '/assets/js/popup.js');
    wp_enqueue_script('languagedwopdown', get_template_directory_uri() . '/assets/js/languagedwopdown.js');
    wp_enqueue_script('numbercount', get_template_directory_uri() . '/assets/js/numbercount.js');
    wp_enqueue_script('mobilenav', get_template_directory_uri() . '/assets/js/mobilenav.js');
    wp_enqueue_script('searchform', get_template_directory_uri() . '/assets/js/searchform.js');
    wp_enqueue_script('catalogimageswap', get_template_directory_uri() . '/assets/js/catalogimageswap.js');
    wp_enqueue_script('popularfornitureslider', get_template_directory_uri() . '/assets/js/popularfornitureslider.js');
    wp_enqueue_script('infinity', get_template_directory_uri() . '/assets/js/infinity.js');
    wp_enqueue_script('slickmain', get_template_directory_uri() . '/assets/js/slickmain.js');
}


// Add this code to your theme's functions.php file or in a custom plugin

function bravo_production_custom_post_type() {
    $labels = array(
        'name'               => 'Проекты',
        'singular_name'      => "Проект",
        'menu_name'          => "Проекты",
        'name_admin_bar'     => "Проект",
        'add_new'            => "Добавить проект",
        'add_new_item'       => "Добавить новый проект",
        'new_item'           => "Новый проект",
        'edit_item'          => "Редактировать проект",
        'view_item'          => "Посмотреть проект",
        'all_items'          => "Все проекты",
        'search_items'       => "Искать проект",
        'parent_item_colon'  => "Родительский проект",
        'not_found'          => "Нет проектов",
        'not_found_in_trash' => "Нет проектов",
    );
    
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'projects'), // Customize the slug for your custom post type
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
    );
    
    register_post_type('projects', $args);
}




function bravo_production_custom_taxonomy_services() {
    $labels = array(
        'name'              => 'Услуги',
        'singular_name'     => 'Услуга',
        'search_items'      => 'Поиск услуг',
        'all_items'         => 'Все услуги',
        'parent_item'       => 'Родительская услуга',
        'parent_item_colon' => 'Родительская услуга',
        'edit_item'         => 'Редатировать услугу',
        'update_item'       => 'Обновить услугу',
        'add_new_item'      => 'Добавить услугу',
        'new_item_name'     => 'Добавить услугу',
        'menu_name'         => 'Услуги',
    );
    
    $args = array(
        'hierarchical'      => true, // If set to false, it acts like tags; if set to true, it acts like categories.
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'services'), // Customize the slug for your taxonomy
    );
    
    register_taxonomy('services', array('projects'), $args);
}


//Add phone number and email options to the WordPress Customizer
function custom_theme_customize_register( $wp_customize ) {
    // Add a section for contact information
    $wp_customize->add_section( 'contact_section', array(
        'title'    => __( 'Контактная информация', 'text-domain' ),
        'priority' => 30,
    ) );
    
    // Add a setting for phone number
    $wp_customize->add_setting( 'phone_number', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    // Add a control for the phone number setting
    $wp_customize->add_control( 'phone_number', array(
        'label'    => __( 'Номер телефона', 'text-domain' ),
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
        'label'    => __( 'Email', 'text-domain' ),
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
        'label'    => __( 'Адрес', 'text-domain' ),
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
        'label'    => __( 'Ссылка телеграм', 'text-domain' ),
        'section'  => 'contact_section',
        'type'     => 'text',
    ) );
    
    // Add a setting for Telegram link
    $wp_customize->add_setting( 'telegram_link_location', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    // Add a control for the Telegram link setting
    $wp_customize->add_control( 'telegram_link_location', array(
        'label'    => __( 'Ссылка получить локацию телеграм', 'text-domain' ),
        'section'  => 'contact_section',
        'type'     => 'text',
    ) );
}
add_action( 'customize_register', 'custom_theme_customize_register' );


function getTermPreview(WP_Term $term, string $field_name = 'card_pic'):string {
    $result = get_field($field_name, $term);
    if(empty($result))
        return wc_placeholder_img('thumbnail');
    
    
    return "<img src='$result' class='card-img-top'>";
}

