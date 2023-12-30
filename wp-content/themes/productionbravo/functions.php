<?php
add_action( 'wp_enqueue_scripts', 'load_bravo_production_scripts' );
add_action( 'init', 'bravo_production_custom_post_type' );
add_action('init', 'bravo_production_custom_taxonomy_services');
add_action('after_setup_theme', 'theme_register_nav_menu');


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
    wp_enqueue_style('slick', get_template_directory_uri() . '/assets/css/slickslider.css');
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
    wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/main.js');
    
    
    wp_localize_script('popup', 'ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'ajax_nonce_contact' => wp_create_nonce('ajax_nonce_contact'),
        'ajax_nonce_pilon' => wp_create_nonce('ajax_nonce_pilon'),
        'ajax_nonce_commercial' => wp_create_nonce('ajax_nonce_commercial'),
    ));
}




//Register nav menu
function theme_register_nav_menu() {
    register_nav_menu('top','Верхнее меню');
    register_nav_menu('footer-pages','Страницы в Footer');
    register_nav_menu('footer-catalog','Услуги в Footer');
    register_nav_menu('mobile','Мобильное меню');
}



//Adding specific class to li tag on nav menu with location top
class Custom_Catalog_Nav_Walker extends Walker_Nav_Menu {
    private $counter = 0;

    function start_el(&$output, $item, $depth = 0, $args = NULL, $id = 0) {
        $this->counter++;

        if ($this->counter === 2) {
            $services = get_terms([
                'parent' => 0,
                'taxonomy' => 'services',
                'hide_empty' => false
            ]);
            ob_start();
            ?>
            <div id="nav-catalog-container" class="nav-catalog-container">
                <div class="container d-flex mt-5 ">
                    <div class="left-section col-4 ">
                        <h5 class="nav-catalog-title">Услуги</h5>
                        <ul class="nav-catalog-links">
                            <?php foreach ($services as $n => $service):?>
                                <li class="nav-catalog-link" data-content="content-<?=$n?>"><a href="<?=get_term_link($service->term_id, 'services')?>"><?=$service->name?></a></li>
                            <?php endforeach;?>
                        </ul>
                    </div>
                    <div class="right-section col-6 ">
                        <?php foreach ($services as $n => $service):?>
                            <div id="content-<?=$n?>" class="services-right-content">
                                <hr style="height: 2px">

                                <div class="right-side-content">
                                    <ul class="list-unstyled">
                                        <?php
                                        $child_terms = get_terms([
                                            'parent' => $service->term_id,
                                            'taxonomy' => 'services',
                                            'hide_empty' => false
                                        ]);
                                        foreach ($child_terms as $child_term):
                                            ?>
                                            <li><a class="right-side-content-link" href="<?=get_term_link($child_term->term_id, 'services')?>"><?=$child_term->name?></a></li>
                                        <?php endforeach;?>
                                    </ul>
                                </div>
                            </div>
                        <?php endforeach;?>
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





//Adding specific class to li tag on mobile nav menu with location mobile
class Custom_Walker_Nav_Menu extends Walker_Nav_Menu {
    private $current_item = 0;

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        if ($depth === 0) {
            $this->current_item++;

            if ($this->current_item === 2) {

                $services = get_terms([
                    'parent' => 0,
                    'taxonomy' => 'services',
                    'hide_empty' => false
                ]);
                ob_start();
                ?>
                <div class="accordion-content" id="content2">
                    <ul class="mobile-nav-nested-child" >
                        <?php foreach($services as $service):?>
                            <li><a href="<?=get_term_link($service->term_id, 'services');?>"><?=$service->name?></a></li>
                        <?php endforeach;?>
                    </ul>
                </div>
                <?php
                $accordionContent = ob_get_clean();
                $output .= '<li class="mobile-navigation-nav-list-item mobile-nav-nested-parent">';
                $output .= '<span style="display: block;" href="' . $item->url . '" class="mobile-navigation-nav-list-link" onclick="rotateAndToggleNavMobile(2)">' . $item->title . '<svg class="mobile-nav-svg" id="mobile-nav-svg" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M4.1665 7.5L15.8332 7.5L10.589 12.7442C10.4327 12.9004 10.2208 12.9882 9.99984 12.9882C9.77887 12.9882 9.56695 12.9004 9.41067 12.7442L4.1665 7.5Z" fill="white" fill-opacity="0.8"/>
                            </svg>' . '</span>';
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
    
    $labels = array(
        'name'               => 'Этапность работ',
        'singular_name'      => "Этап",
        'menu_name'          => "Этапы",
        'name_admin_bar'     => "Этап",
        'add_new'            => "Добавить этап",
        'add_new_item'       => "Добавить новый этап",
        'new_item'           => "Новый этап",
        'edit_item'          => "Редактировать этап",
        'view_item'          => "Посмотреть этап",
        'all_items'          => "Все этапы",
        'search_items'       => "Искать этап",
        'parent_item_colon'  => "Родительский этап",
        'not_found'          => "Нет этапов",
        'not_found_in_trash' => "Нет этапов",
    );
    
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'stage'), // Customize the slug for your custom post type
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array('title', 'editor'),
    );
    
    register_post_type('stages', $args);
    
    
    
    $labels = array(
        'name'               => 'Рекламные пилоны',
        'singular_name'      => "Рекламный пилон",
        'menu_name'          => "Рекламные пилоны",
        'name_admin_bar'     => "Рекламный пилон",
        'add_new'            => "Добавить рекламный пилон",
        'add_new_item'       => "Добавить новый рекламный пилон",
        'new_item'           => "Новый рекламный пилон",
        'edit_item'          => "Редактировать рекламный пилон",
        'view_item'          => "Посмотреть рекламный пилон",
        'all_items'          => "Все рекламные пилоны",
        'search_items'       => "Искать рекламный пилон",
        'parent_item_colon'  => "Родительский рекламный пилон",
        'not_found'          => "Нет рекламных пилонов",
        'not_found_in_trash' => "Нет рекламных пилонов",
    );
    
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'pilons'), // Customize the slug for your custom post type
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array('title', 'editor', 'thumbnail'),
    );
    
    register_post_type('pilons', $args);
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
    
    
    
    $labels = array(
        'name'              => 'Категории',
        'singular_name'     => 'Категория',
        'search_items'      => 'Поиск категории',
        'all_items'         => 'Все категории',
        'parent_item'       => 'Родительская категория',
        'parent_item_colon' => 'Родительская категория',
        'edit_item'         => 'Редатировать категорию',
        'update_item'       => 'Обновить категорию',
        'add_new_item'      => 'Добавить категорию',
        'new_item_name'     => 'Добавить категорию',
        'menu_name'         => 'Категории',
    );
    
    $args = array(
        'hierarchical'      => true, // If set to false, it acts like tags; if set to true, it acts like categories.
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'categories'), // Customize the slug for your taxonomy
    );
    
    register_taxonomy('categories', array('projects', 'pilons'), $args);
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
                        'name' => 'production'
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



// Hook for registered users
add_action('wp_ajax_lead_from_pilon', 'lead_from_pilon');
// Hook for non-registered users
add_action('wp_ajax_nopriv_lead_from_pilon', 'lead_from_pilon');
function lead_from_pilon() {
    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'ajax_nonce_pilon')) {
        wp_send_json_error(['error' => 'Nonce verification failed']);
    }
    require ABSPATH . 'amo/config.php';
    $tokens = json_decode(file_get_contents(ABSPATH . 'amo/tokens.json'), true);

    $phone = $_POST['phone'];
    $name = $_POST['name'];
    $comment = $_POST['comment'];
    $id = $_POST['id'];
    
    $pilon = get_post($id);
    
    $target = $pilon->post_title;
    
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
                        'name' => 'production'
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


// Hook for registered users
add_action('wp_ajax_lead_from_commercial', 'lead_from_commercial');
// Hook for non-registered users
add_action('wp_ajax_nopriv_lead_from_commercial', 'lead_from_commercial');
function lead_from_commercial() {
    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'ajax_nonce_commercial')) {
        wp_send_json_error(['error' => 'Nonce verification failed']);
    }
    require ABSPATH . 'amo/config.php';
    $tokens = json_decode(file_get_contents(ABSPATH . 'amo/tokens.json'), true);

    $phone = $_POST['phone'];
    $name = $_POST['name'];
    $company = $_POST['company'];
    $email = $_POST['email'];
    $comment = $_POST['comment'];
    
    $target = "Заявка на коммерческое bravo.uz";
    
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
                        'name' => 'production'
                    ]
                ],
                "contacts" => [
                    [
                        "first_name" => $name,
                        "custom_fields_values" => [
                            [
                                "field_code" => "EMAIL",
                                "values" => [
                                    [
                                        "enum_code" => "WORK",
                                        "value" => $email
                                    ]
                                ]
                            ],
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
                "companies" => [
                    [
                        "name" => $company
                    ]
                ]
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