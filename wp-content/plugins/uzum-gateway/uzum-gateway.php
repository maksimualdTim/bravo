<?php
/*
 * Plugin Name: Платёжный плагин Uzum для WooCommerce
 * Plugin URI: https://icorp.uz
 * Description: Принимайте оплату по картам у себя на сайте через Uzum!
 * Author: @maksimuald
 * Author URI: https://github.com/maksimualdTim
 * Version: 1.0.1
 *
 */



/*
 * Этот фильтр-хук позволяет зарегистрировать наш PHP-класс в качестве платёжного шлюза WooCommerce
 */
add_filter( 'woocommerce_payment_gateways', 'uzum_register_gateway_class' );

function uzum_register_gateway_class( $gateways ) {
    $gateways[] = 'WC_Uzum_Gateway';
    return $gateways;
}

// Prevent direct access
if (!defined('ABSPATH')) exit;


add_action( 'plugins_loaded', 'uzum_gateway_class' );
function uzum_gateway_class() {
    
    class WC_Uzum_Gateway extends WC_Payment_Gateway {
        
        private string $apiKey;
        private string $terminalId;
        private string $merchantAccessToken;
        private string $checkoutUrl;
        private string $returnUrl;
        
        
        public function __construct() {
            $plugin_dir = plugin_dir_url(__FILE__);
            
            $this->id = 'uzum';
            $this->icon = apply_filters('woocommerce_payme_icon', '' . $plugin_dir . 'logo.svg');
            $this->has_fields = false;
            $this->method_title = 'Uzum';
            $this->method_description = 'Платежи Uzum';
            
            // платёжные плагины могут поддерживать подписки, сохранённые карты, возвраты
            // но в пределах этого урока начнём с простых платежей, хотя в виде ниже будет чуть подробнее и о другом
            $this->supports = array(
                'products'
            );
            
            $this->init_form_fields();
            $this->init_settings();
            
            // Populate options from the saved settings
            $this->apiKey = $this->get_option('apiKey');
            $this->terminalId = $this->get_option('terminalId');
            $this->merchantAccessToken = $this->get_option('merchantAccessToken');
            $this->checkoutUrl = $this->get_option('checkoutUrl');
            $this->returnUrl   = $this->get_option('returnUrl');
            
            
            // Хук для сохранения всех настроек, как видите, можно еще создать собственный метод process_admin_options() и закастомить всё
            add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
            
            // Если будет генерировать токен из данных карты, то по-любому нужно будет подключать какой-то JS
            add_action( 'wp_enqueue_scripts', array( $this, 'payment_scripts' ) );
        }
        
        
        
        public function init_form_fields()
        {
            $this->form_fields = [
                'enabled' => [
                    'title' => __('Enable/Disable', 'uzum'),
                    'type' => 'checkbox',
                    'label' => __('Enabled', 'uzum'),
                    'default' => 'yes'
                ],
                'apiKey' => [
                    'title' => __('API Key', 'uzum'),
                    'type' => 'text',
                    'description' => __('Obtain and set API Key from the Uzum', 'uzum'),
                    'default' => ''
                ],
                'merchantAccessToken' => [
                    'title' => __('merchantAccessToken', 'uzum'),
                    'type' => 'text',
                    'description' => __('Obtain and set KEY from the Uzum', 'uzum'),
                    'default' => ''
                ],
                'terminalId' => [
                    'title' => __('terminalId', 'uzum'),
                    'type' => 'text',
                    'description' => __('Obtain and set Terminal ID from the Uzum', 'uzum'),
                    'default' => ''
                ],
                'checkoutUrl' => [
                    'title' => __('Checkout URL', 'uzum'),
                    'type' => 'text',
                    'description' => __('Set Uzum Checkout URL to submit a payment', 'uzum'),
                    'default' => 'https://checkout.paycom.uz'
                ],
                'returnUrl' => [
                    'title' => __('Return URL', 'uzum'),
                    'type' => 'text',
                    'description' => __('Set Uzum return URL', 'uzum'),
                    'default' => site_url('/cart/?payme_success=1')
                ]
            ];
        }
        
        /**
         * А этот метод пригодится, если захотите добавить форму ввода данных карты прямо на сайт
         * Подробнее об этом мы поговорим в 4-м шаге
         */
        public function payment_fields() {
            

            
        }
        
        /*
         * Для подключения дополнительных CSS и JS, нужны также для формы ввода карт и создания токена для них
         */
        public function payment_scripts() {
            

            
        }
        
        /*
         * Валидация полей, подробнее в шаге 5
         */
        public function validate_fields() {
            

            
        }
        
        /*
         * Тут мы будем обрабатывать платёж, подробнее в шаге 5
         */
        public function process_payment( $order_id ) {
            

            
        }
        
        /*
         * В том случае, если нам нужен хук, к которому будет обращаться банк для передачи ответа, типа PayPal IPN
         */
        public function truemisha_webhook() {
            

            
        }
    }
}

