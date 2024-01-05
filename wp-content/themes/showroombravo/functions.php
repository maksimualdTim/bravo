<?php
/**
 * Showroom functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Showroom
 */
add_theme_support( 'woocommerce' );
add_action('wp_enqueue_scripts', 'showroom_enqueue_style');
add_action('wp_enqueue_scripts', 'showroom_enqueue_script');
add_action('after_setup_theme', 'theme_register_nav_menu');
add_action('init', 'custom_post_type_registration');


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
        $current = '';
        if ($item->current) {
            $current = 'active';
        }
        if ($depth === 0) {
            $this->current_item++;

            if ($this->current_item === 2) {
                ob_start();
                ?>
                        <div class="accordion-content" id="content2">
                            <ul class="mobile-nav-nested-child" >
                                <?php
                                $taxonomy = 'product_cat'; // WooCommerce product category taxonomy
                                $terms = get_terms([
                                    'taxonomy' => $taxonomy,
                                ]);
                                if (!empty($terms) && !is_wp_error($terms)) {
                                    foreach ($terms as $count => $term) {
                                        echo '<li><a href="' . get_term_link($term) . '">'.$term->name.'</a></li>';// Output the category name
                                    }
                                }
                                ?>
                            </ul>
                        </div>
                <?php
                $accordionContent = ob_get_clean();
                $output .= '<li class="mobile-navigation-nav-list-item mobile-nav-nested-parent">';
                $output .= '<a href="' . $item->url . '" class="mobile-navigation-nav-list-link" onclick="rotateAndToggleNavMobile(2)">' . $item->title . '<svg class="mobile-nav-svg" id="mobile-nav-svg" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M4.1665 7.5L15.8332 7.5L10.589 12.7442C10.4327 12.9004 10.2208 12.9882 9.99984 12.9882C9.77887 12.9882 9.56695 12.9004 9.41067 12.7442L4.1665 7.5Z" fill="white" fill-opacity="0.8"/>
                            </svg>' . '</a>';
                $output .= $accordionContent;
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


//Adding specific class to li tag on nav menu with location top

class Custom_Catalog_Nav_Walker extends Walker_Nav_Menu {
    private $counter = 0;

    function start_el(&$output, $item, $depth = 0, $args = NULL, $id = 0) {
        $this->counter++;
        if ($this->counter === 2) {
            ob_start();
            ?>
            <div id="nav-catalog-container" class="nav-catalog-container">
                <div class="container  d-flex mt-5 ">
                    <div class="col-4 left-section">
                        <h5 class="nav-catalog-title">Каталог</h5>
                        <ul class="nav-catalog-links">
                            <?php
                                $taxonomy = 'product_cat'; // WooCommerce product category taxonomy
                                $terms = get_terms([
                                    'taxonomy' => $taxonomy,
                                ]);

                                if (!empty($terms) && !is_wp_error($terms)) {
                                    foreach ($terms as $count => $term) {
                                        echo '<li class="nav-catalog-link" data-content="content-'.$count.'"><a href="' . get_term_link($term) . '">'.$term->name.'</a></li>';// Output the category name
                                    }
                                }
                            ?>
                        </ul>
                    </div>
                    <div class="right-section col-6">
                        <?php
                        if (!empty($terms) && !is_wp_error($terms)) {
                            foreach ($terms as $count => $term) {
                                $thumbnail_id = get_woocommerce_term_meta($term->term_id, 'thumbnail_id', true);
                                $category_image = wp_get_attachment_url( $thumbnail_id );
                                if ($category_image) {
                                    echo '<div id="content-'.$count.'" class="services-right-content"><img src="' . $category_image . '" alt="' . $term->name . '"></div>';
                                }
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
            <?php
            $accordionContent = ob_get_clean();
            $output .= sprintf('<li id="nav-item-catalog" class="nav-item-catalog nav-item menu-item-%s">', esc_attr($item->ID));
            $output .= '<a href="' . $item->url . '" class="nav-link nav-link-catalog">' . $item->title  . '</a>';
            $output .= $accordionContent;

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
    wp_enqueue_style('allservice', get_template_directory_uri() . '/assets/css/allservice.css');
    wp_enqueue_style('catalog', get_template_directory_uri() . '/assets/css/catalog.css');
    wp_enqueue_style('product', get_template_directory_uri() . '/assets/css/product.css');
    wp_enqueue_style('slickslider', get_template_directory_uri() . '/assets/css/slickslider.css');
    wp_enqueue_style('popup', get_template_directory_uri() . '/assets/css/popup.css');
    wp_enqueue_style('mainpagecarousel', get_template_directory_uri() . '/assets/css/cart.css');
    wp_enqueue_style('checkout', get_template_directory_uri() . '/assets/css/checkout.css');
    wp_enqueue_style('cart', get_template_directory_uri() . '/assets/css/mainpagecarousel.css');
    wp_enqueue_style('showroom-style', get_stylesheet_uri());

}


//Adding functions
function showroom_enqueue_script()
{

    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/jquery-3.6.1.min.js');
    wp_enqueue_script('slick.min', get_template_directory_uri() . '/assets/js/slick.min.js');
    wp_enqueue_script('slick', get_template_directory_uri() . '/assets/js/slickmain.js');
    wp_enqueue_script('inputmask', get_template_directory_uri() . '/assets/js/inputmask.js');
    wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/main.js');
    wp_enqueue_script('popper', get_template_directory_uri() . '/assets/js/popper.min.js');
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.min.js');
    wp_enqueue_script('mainpagecarousel', get_template_directory_uri() . '/assets/js/main-page-carousel.js');
    wp_enqueue_script('popup', get_template_directory_uri() . '/assets/js/popup.js');
    wp_enqueue_script('add-cart', get_template_directory_uri() . '/assets/js/add-product-cart.js');
    wp_enqueue_script('showroom', get_template_directory_uri() . '/assets/js/showroom.js', ['jquery']);
    
    
    wp_localize_script('main', 'ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'ajax_nonce_contact' => wp_create_nonce('ajax_nonce_contact'),
        'ajax_nonce_cart' =>  wp_create_nonce('ajax_nonce_cart'),
        'ajax_nonce_cart_delete' =>  wp_create_nonce('ajax_nonce_cart_delete'),
    ));
}








// Inside your functions.php or a custom plugin

// Hook for logged-in users
add_action('wp_ajax_add_to_cart', 'add_to_cart_ajax');
// Hook for non-logged-in users
add_action('wp_ajax_nopriv_add_to_cart', 'add_to_cart_ajax');

function add_to_cart_ajax() {
    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'ajax_nonce_cart')) {
        wp_send_json_error(['error' => 'Nonce verification failed']);
    }

    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

    // Check if the product exists in the cart
    $product_exists = false;
    $cart = WC()->cart->get_cart();
    foreach ($cart as $cart_item) {
        if ($cart_item['product_id'] === $product_id) {
            $product_exists = true;
            break;
        }
    }

    if ($product_exists) {
        // Product exists in the cart
        wp_send_json_success(['exists' => true]);
    } else {
        // Product doesn't exist in the cart, add it
        WC()->cart->add_to_cart($product_id);

        // Return success message with the cart count in the response
        wp_send_json_success(['exists' => false, 'cart_count' => WC()->cart->get_cart_contents_count()]);
    }

    wp_die();
}

//######### WORKING CODE FOR ADD PRODUCT TO CART
//
//add_action('wp_ajax_add_to_cart', 'add_to_cart_ajax');
//add_action('wp_ajax_nopriv_add_to_cart', 'add_to_cart_ajax');
//
//function add_to_cart_ajax() {
//    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'ajax_nonce_cart')) {
//        wp_send_json_error(['error' => 'Nonce verification failed']);
//    }
//
//    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
//
//    if ($product_id > 0) {
//        // Get cart contents to check if the product exists
//        $cart = WC()->cart->get_cart();
//
//        // Check if the product exists in the cart
//        $product_exists = false;
//        foreach ($cart as $cart_item_key => $cart_item) {
//            if ($cart_item['product_id'] === $product_id) {
//                $product_exists = true;
//                break;
//            }
//        }
//
//        if ($product_exists) {
//            // Product exists in the cart
//            wp_send_json_success(['exists' => true]);
//        } else {
//            // Product doesn't exist in the cart, add it
//            WC()->cart->add_to_cart($product_id);
//
//            // Return the cart count in the response
//            wp_send_json_success(['exists' => false, 'cart_count' => WC()->cart->get_cart_contents_count()]);
//        }
//    } else {
//        // Invalid product ID
//        wp_send_json_error();
//    }
//
//    wp_die();
//}







// AJAX handler to remove a product from the cart
add_action('wp_ajax_remove_from_cart', 'remove_from_cart_ajax');
add_action('wp_ajax_nopriv_remove_from_cart', 'remove_from_cart_ajax');

function remove_from_cart_ajax() {
    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'ajax_nonce_cart_delete')) {
        wp_send_json_error(['error' => 'Nonce verification failed']);
    }
    $cart_item_key = isset($_POST['cart_item_key']) ? sanitize_text_field($_POST['cart_item_key']) : '';

    if ($cart_item_key !== '') {
        // Remove the product from the cart
        WC()->cart->remove_cart_item($cart_item_key);

        // Return a JSON response
        wp_send_json_success();
    } else {
        // Return a JSON response for failure
        wp_send_json_error();
    }
    wp_die();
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






function display_custom_placeholder_img($class = '') {
    // Get the URL of the default placeholder image
    $placeholder_img_url = wc_placeholder_img_src('woocommerce_thumbnail');

    // Output the image HTML with the provided class
    printf('<img src="%s" alt="Placeholder Image" class="%s">', esc_url($placeholder_img_url), esc_attr($class));
}


function custom_post_type_registration() {
    $labels = array(
        'name'               => _x('Наши клиенты', 'post type general name', 'your-text-domain'),
        'singular_name'      => _x('Клиент', 'post type singular name', 'your-text-domain'),
        'menu_name'          => _x('Наши клиенты', 'admin menu', 'your-text-domain'),
        'name_admin_bar'     => _x('Наши клиенты', 'add new on admin bar', 'your-text-domain'),
        'add_new'            => _x('Добавить клиента', 'custom post', 'your-text-domain'),
        'add_new_item'       => __('Добавить нового клиента', 'your-text-domain'),
        'new_item'           => __('Новый клиент', 'your-text-domain'),
        'edit_item'          => __('Редактировать клиента', 'your-text-domain'),
        'view_item'          => __('Просмотр клиента', 'your-text-domain'),
        'all_items'          => __('Все клиенты', 'your-text-domain'),
        'search_items'       => __('Поиск клиента', 'your-text-domain'),
        'parent_item_colon'  => __('Родительские записи:', 'your-text-domain'),
        'not_found'          => __('Клиенты не найдены.', 'your-text-domain'),
        'not_found_in_trash' => __('Клиенты не найдены в Корзине.', 'your-text-domain')
    );
    
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'our-clients'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array('title', 'thumbnail'),
        'taxonomies'         => array()
    );
    
    register_post_type('our_clients', $args);
    
    
    $labels = array(
        'name'               => _x('Слайдер на главной', 'post type general name', 'your-text-domain'),
        'singular_name'      => _x('Слайдер', 'post type singular name', 'your-text-domain'),
        'menu_name'          => _x('Слайдер на главной', 'admin menu', 'your-text-domain'),
        'name_admin_bar'     => _x('Слайдер на главной', 'add new on admin bar', 'your-text-domain'),
        'add_new'            => _x('Добавить слайд', 'custom post', 'your-text-domain'),
        'add_new_item'       => __('Добавить новый слайд', 'your-text-domain'),
        'new_item'           => __('Новый слайд', 'your-text-domain'),
        'edit_item'          => __('Редактировать слайд', 'your-text-domain'),
        'view_item'          => __('Просмотр слайда', 'your-text-domain'),
        'all_items'          => __('Слайдеры на главной', 'your-text-domain'),
        'search_items'       => __('Поиск клиента', 'your-text-domain'),
        'parent_item_colon'  => __('Родительские записи:', 'your-text-domain'),
        'not_found'          => __('Клиенты не найдены.', 'your-text-domain'),
        'not_found_in_trash' => __('Клиенты не найдены в Корзине.', 'your-text-domain')
    );
    
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'sliders'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array('title', 'thumbnail'),
        'taxonomies'         => array()
    );
    
    register_post_type('sliders', $args);
    
    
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

// Hook for registered users
add_action('wp_ajax_lead_from_footer', 'lead_from_footer');
// Hook for non-registered users
add_action('wp_ajax_nopriv_lead_from_footer', 'lead_from_footer');
function lead_from_footer() {
    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'ajax_nonce_contact')) {
        wp_send_json_error(['error' => 'Nonce verification failed']);
    }
    require ABSPATH . 'amo/config.php';
    $tokens = json_decode(file_get_contents(ABSPATH . 'amo/tokens.json'), true);
    
    $phone = $_POST['phone'];
    $name = $_POST['name'];
    $comment = $_POST['comment'];
    
    $target = 'Заявка с bravo.uz';
    
    $ip = '1.2.3.4';
    $domain = 'bravo.uz';
    
    $utm_source   = '';
    $utm_content  = '';
    $utm_medium   = '';
    $utm_campaign = '';
    $utm_term     = '';
    $utm_referrer = '';
    
    $data = [
        [
            "name" => $phone,
            "_embedded" => [
                "metadata" => [
                    "category" => "forms",
                    "form_id" => 1,
                    "form_name" => "Форма контактов",
                    "form_page" => $target,
                    "form_sent_at" => strtotime(date("Y-m-d H:i:s")),
                    "ip" => $ip,
                    "referer" => $domain
                ],
                "tags" => [
                    [
                        'name' => 'showroom'
                    ]
                ],
                "contacts" => [
                    [
                        "first_name" => $name,
                        "custom_fields_values" => [
                            [
                                "field_code" => "PHONE",
                                "values" => [
                                    [
                                        "enum_code" => "WORK",
                                        "value" => $phone
                                    ]
                                ]
                            ],
                        ]
                    ]
                ],
            ],
            "custom_fields_values" => [
                [
                    "field_code" => 'UTM_SOURCE',
                    "values" => [
                        [
                            "value" => $utm_source
                        ]
                    ]
                ],
                [
                    "field_code" => 'UTM_CONTENT',
                    "values" => [
                        [
                            "value" => $utm_content
                        ]
                    ]
                ],
                [
                    "field_code" => 'UTM_MEDIUM',
                    "values" => [
                        [
                            "value" => $utm_medium
                        ]
                    ]
                ],
                [
                    "field_code" => 'UTM_CAMPAIGN',
                    "values" => [
                        [
                            "value" => $utm_campaign
                        ]
                    ]
                ],
                [
                    "field_code" => 'UTM_TERM',
                    "values" => [
                        [
                            "value" => $utm_term
                        ]
                    ]
                ],
                [
                    "field_code" => 'UTM_REFERRER',
                    "values" => [
                        [
                            "value" => $utm_referrer
                        ]
                    ]
                ],
            ],
        ]
    ];
    
    $method = "/api/v4/leads/complex";
    $headers = [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $tokens['access_token'],
    ];
    
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_USERAGENT, 'amoCRM-API-client/1.0');
    curl_setopt($curl, CURLOPT_URL, "https://$subdomain.amocrm.ru".$method);
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($curl, CURLOPT_HEADER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
    $out = curl_exec($curl);
    $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $code = (int) $code;
    $errors = [
        301 => 'Moved permanently.',
        400 => 'Wrong structure of the array of transmitted data, or invalid identifiers of custom fields.',
        401 => 'Not Authorized. There is no account information on the server. You need to make a request to another server on the transmitted IP.',
        403 => 'The account is blocked, for repeatedly exceeding the number of requests per second.',
        404 => 'Not found.',
        500 => 'Internal server error.',
        502 => 'Bad gateway.',
        503 => 'Service unavailable.'
    ];
    
    if ($code < 200 || $code > 204) die( "Error $code. " . (isset($errors[$code]) ? $errors[$code] : 'Undefined error') );
    
    
    $Response = json_decode($out, true);
    $leadId = $Response[0]['id'];
    
    if(empty($comment)) {
        wp_send_json_success();
        exit();
    }
    
    // send comment
    $method = "/api/v4/leads/notes";
    $data = [
        [
            'entity_id' => $leadId,
            'note_type' => 'common',
            'params' => [
                'text' => $comment
            ]
        ]
    ];
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_USERAGENT, 'amoCRM-API-client/1.0');
    curl_setopt($curl, CURLOPT_URL, "https://$subdomain.amocrm.ru".$method);
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($curl, CURLOPT_HEADER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
    $out = curl_exec($curl);
}


