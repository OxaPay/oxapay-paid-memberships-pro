<?php
/*
Plugin Name: OxaPay Crypto Payment Gateway For Paid Memberships Pro
Plugin URI: https://app.oxapay.com/signin
Description: OxaPay provides a robust and secure platform for processing cryptocurrency payments, allowing businesses and developers to easily integrate crypto payments into their applications and websites.
Version: 1.0.0
Author: OxaPay.com
Author URI: https://OxaPay.com
Developer: OxaPay
Developer URI: https://app.oxapay.com/
Requires at least: 6.7
Tested up to: 6.8
Requires PHP: 7.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
*/

if ( ! defined( 'ABSPATH' ) ) exit; 

require_once dirname(__FILE__) . '/../paid-memberships-pro/classes/gateways/class.pmprogateway.php';

add_action('init', array('PMProGateway_oxapay', 'init'));
class PMProGateway_oxapay extends PMProGateway
{
    function __construct($gateway = NULL)
		{
			$this->gateway = $gateway;
			return $this->gateway;
		}
        
    static function init()
		{
			add_filter('pmpro_gateways', array('PMProGateway_oxapay', 'pmpro_gateways'));

			add_filter('pmpro_payment_options', array('PMProGateway_oxapay', 'pmpro_payment_options'));

            add_filter('pmpro_payment_option_fields', array('PMProGateway_oxapay', 'pmpro_payment_option_fields'), 10, 2);

			$gateway = pmpro_getGateway();
			if($gateway == "oxapay")
			{
				add_filter('pmpro_include_billing_address_fields', '__return_false');
				add_filter('pmpro_include_payment_information_fields', '__return_false');
				add_filter('pmpro_required_billing_fields', array('PMProGateway_oxapay', 'pmpro_required_billing_fields'));
                if (isset($_GET['oxa_pmpro']) && $_GET['oxa_pmpro'] === 'oxapay') {
                    self::process_ipn();
                    exit; 
                }
    
			}
		}
        
    static function pmpro_gateways($gateways)
		{
			if(empty($gateways['oxapay'])){
				$gateways['oxapay'] = __('OxaPay', 'oxapay-crypto-gateway-for-paid-memberships-pro' );
            }
			return $gateways;
		}

    static function getGatewayOptions()
		{
			$options = array(
                'oxapay_merchant_id',
                'oxapay_lifetime',
                'oxapay_sandbox'
			);

			return $options;
		}
    static function pmpro_payment_options($options)
		{
			$oxapay_options = PMProGateway_oxapay::getGatewayOptions();
			$options = array_merge($oxapay_options, $options);

			return $options;
		}

    public function pmpro_oxapay_payment_options($options) {
        $oxapay_options = array(
            'oxapay_merchant_id',
            'oxapay_lifetime',
            'oxapay_sandbox'
        );
        return array_merge($options, $oxapay_options);
    }
    public static function get_description_for_gateway_settings() {
			return esc_html__( 'OxaPay is a leading crypto payment gateway that enables businesses to accept payments in various cryptocurrencies securely.', 'paid-memberships-pro' );
		}

        
    static function pmpro_required_billing_fields($fields)
        {
        unset($fields['bfirstname']);
        unset($fields['blastname']);
        unset($fields['baddress1']);
        unset($fields['bcity']);
        unset($fields['bstate']);
        unset($fields['bzipcode']);
        unset($fields['bphone']);
        unset($fields['bemail']);
        unset($fields['bcountry']);
        unset($fields['CardType']);
        unset($fields['AccountNumber']);
        unset($fields['ExpirationMonth']);
        unset($fields['ExpirationYear']);
        unset($fields['CVV']);
        return $fields;
        }
    static function pmpro_payment_option_fields($values, $gateway) {
        _deprecated_function( __METHOD__, '3.5' );
        ?>
        <!-- OxaPay Settings Section -->
        <tr class="gateway oxapay_gateway gateway_oxapay" <?php if ($gateway != "oxapay") { ?>style="display: none;"<?php } ?>>
            <td colspan="2">
                <hr />
                <h2 class="title" style="font-size:20px; font-weight:600; margin:15px 0; color:#2c3e50;">
                    <?php esc_html_e('OxaPay Settings', 'oxapay-crypto-gateway-for-paid-memberships-pro'); ?>
                </h2>
                <p style="color:#7f8c8d; margin:0 0 15px;">
                    <?php esc_html_e('Configure your OxaPay payment gateway options below.', 'oxapay-crypto-gateway-for-paid-memberships-pro'); ?>
                </p>
            </td>
        </tr>

        <!-- Merchant Key -->
        <tr class="gateway oxapay_gateway gateway_oxapay oxapay_merchant_id" <?php if ($gateway != "oxapay") { ?>style="display: none;"<?php } ?>>
            <th scope="row" valign="top" style="font-weight:600;">
                <label for="oxapay_merchant_id">
                    <?php esc_html_e('OxaPay Merchant Key', 'oxapay-crypto-gateway-for-paid-memberships-pro'); ?>
                </label>
            </th>
            <td>
                <input type="text" 
                    id="oxapay_merchant_id" 
                    name="oxapay_merchant_id" 
                    value="<?php echo esc_attr($values['oxapay_merchant_id']); ?>" 
                    class="regular-text code" />
            </td>
        </tr>

        <!-- Lifetime -->
        <tr class="gateway oxapay_gateway gateway_oxapay oxapay_gateway" <?php if ($gateway != "oxapay") { ?>style="display: none;"<?php } ?>>
            <th scope="row" valign="top" style="font-weight:600;">
                <label for="oxapay_lifetime">
                    <?php esc_html_e('Lifetime', 'oxapay-crypto-gateway-for-paid-memberships-pro'); ?>
                </label>
            </th>
            <td>
                <select id="oxapay_lifetime" name="oxapay_lifetime">
                    <option value="30" <?php selected($values['oxapay_lifetime'], '30'); ?>>30 Min</option>
                    <option value="60" <?php selected($values['oxapay_lifetime'], '60'); ?>>60 Min</option>
                    <option value="90" <?php selected($values['oxapay_lifetime'], '90'); ?>>90 Min</option>
                    <option value="120" <?php selected($values['oxapay_lifetime'], '120'); ?>>120 Min</option>
                </select>
            </td>
        </tr>

        <!-- Sandbox -->
        <tr class="gateway oxapay_gateway gateway_oxapay oxapay_gateway" <?php if ($gateway != "oxapay") { ?>style="display: none;"<?php } ?>>
            <th scope="row" valign="top" style="font-weight:600;">
                <label for="oxapay_sandbox">
                    <?php esc_html_e('Sandbox Mode', 'oxapay-crypto-gateway-for-paid-memberships-pro'); ?>
                </label>
            </th>
            <td>
                <select id="oxapay_sandbox" name="oxapay_sandbox">
                    <option value="no" <?php selected($values['oxapay_sandbox'], 'no'); ?>>No</option>
                    <option value="yes" <?php selected($values['oxapay_sandbox'], 'yes'); ?>>Yes</option>
                </select>
            </td>
        </tr>
       <?php
            $script_handle = 'pmp-oxapay-custom-js';

            wp_register_script($script_handle, '', [], null, true);
            wp_enqueue_script($script_handle);
            $inline_js = "
                document.addEventListener('DOMContentLoaded', function() {
                    var gateway = document.querySelector('select[name=\"gateway\"]');
                    if (gateway && gateway.value === 'oxapay') { 
                        var section = document.getElementById('currency-tax-settings');
                        if (section) {
                            section.style.display = 'none';
                        }
                    }
                
                    if (gateway) {
                        gateway.addEventListener('change', function() {
                            var section = document.getElementById('currency-tax-settings');
                            if (section) {
                                section.style.display = (gateway.value === 'oxapay') ? 'none' : 'block';
                            }
                        });
                    }
                });
            ";

            wp_add_inline_script($script_handle, $inline_js);

    }

	public static function show_settings_fields() {
        ?>
        <p>To start using OxaPay Crypto Payment Gateway, you need to follow a few simple steps.</p>
        <p>1. Create an account on <a href="https://oxapay.com" target="_blank">OxaPay.com</a>.</p>
        <p>2. Navigate to the Merchants API tab in your account.</p>
        <p>3. Click on the "Generate Merchant API Key" button.</p>
        <p>4. Give your Merchant API key a meaningful name for identification purposes.</p>
        <p><a href="https://app.oxapay.com/signup" class="button" target="_blank">Create an account</a></p>
        <div id="pmpro_oxapay" class="pmpro_section" data-visibility="shown" data-activated="true">
            <div class="pmpro_section_toggle">
                <button class="pmpro_section-toggle-button" type="button" aria-expanded="true">
                    <span class="dashicons dashicons-arrow-up-alt2"></span>
                    <?php esc_html_e( 'OxaPay Settings', 'oxapay-crypto-gateway-for-paid-memberships-pro' ); ?>
                </button>
            </div>
            <div class="pmpro_section_inside">
                <table class="form-table">
                    <tbody>
                        <tr class="gateway oxapay_gateway gateway_oxapay oxapay_merchant_id">
                            <th scope="row" valign="top">
                                <label for="oxapay_merchant_id"><?php esc_html_e('OxaPay Merchant Key', 'oxapay-crypto-gateway-for-paid-memberships-pro' );?></label>
                            </th>
                            <td>
                                <input type="text" id="oxapay_merchant_id" name="oxapay_merchant_id" value="<?php echo esc_attr( get_option( 'oxapay_merchant_id' ) ); ?>" class="regular-text code" />
                            </td>
                        </tr>
                        <tr class="gateway oxapay_gateway gateway_oxapay oxapay_gateway">
                            <th scope="row" valign="top">
                                <label for="oxapay_lifetime"><?php esc_html_e('Lifetime', 'oxapay-crypto-gateway-for-paid-memberships-pro' );?></label>
                            </th>
                            <td>
                                <select id="oxapay_lifetime" name="oxapay_lifetime">
                                    <option value="30" <?php selected( get_option('oxapay_lifetime'), '30' );?>><?php esc_html_e( '30 Min', 'oxapay-crypto-gateway-for-paid-memberships-pro' ) ?></option>
                                    <option value="60" <?php selected( get_option('oxapay_lifetime'), '60' );?>><?php esc_html_e( '60 Min', 'oxapay-crypto-gateway-for-paid-memberships-proo' ) ?></option>
                                    <option value="90" <?php selected( get_option('oxapay_lifetime'), '90' );?>><?php esc_html_e( '90 Min', 'oxapay-crypto-gateway-for-paid-memberships-pro' ) ?></option>
                                    <option value="120" <?php selected( get_option('oxapay_lifetime'), '120' );?>><?php esc_html_e( '120 Min', 'oxapay-crypto-gateway-for-paid-memberships-pro' ) ?></option>
                                </select>
                            </td>
                        </tr>
                        
                        <tr class="gateway oxapay_gateway gateway_oxapay oxapay_gateway">
                            <th scope="row" valign="top">
                                <label for="oxapay_sandbox"><?php esc_html_e('Sandbox Mode', 'oxapay-crypto-gateway-for-paid-memberships-pro' );?></label>
                            </th>
                            <td>
                                <select id="oxapay_sandbox" name="oxapay_sandbox">
                                    <option value="no" <?php selected( get_option('oxapay_sandbox'), "no" );?>><?php esc_html_e( 'No', 'oxapay-crypto-gateway-for-paid-memberships-pro' ) ?></option>
                                    <option value="yes" <?php selected( get_option('oxapay_sandbox'), "yes" );?>><?php esc_html_e( 'Yes', 'oxapay-crypto-gateway-for-paid-memberships-pro' ) ?></option>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
    }

    public static function save_settings_fields() {

        $settings_to_save = array(
            'oxapay_merchant_id',
            'oxapay_lifetime',
            'oxapay_sandbox'
        );

        foreach ( $settings_to_save as $setting ) {
            if ( isset( $_REQUEST[ $setting ] ) ) {
                update_option($setting, sanitize_text_field( $_REQUEST[ $setting ] ) );
            }
        }

    }

    function process(&$order)
    {

        $code = $order->code;
        $initial_payment = $order->InitialPayment;
        $initial_payment_tax = $order->getTaxForPrice($initial_payment);
        $initial_payment = round((float)$initial_payment + (float)$initial_payment_tax, 2);
        $sandbox = get_option('oxapay_sandbox');
        $sandbox_mode = ($sandbox === 'no') ? 0 : 1;
        $data = array(
            'amount'      => floatval($initial_payment),
            'currency'    => 'USD',
            'order_id'     => $code,
            'email'       => $order->Email,
            'callback_url' => trailingslashit(home_url()) . '?oxa_pmpro=oxapay',
            'lifeTime' => get_option("oxapay_lifetime"),
            'return_url' => trailingslashit(home_url()) . "membership-account/membership-orders/?invoice=$code&" ,
            'sandbox'    => $sandbox_mode

        );
        $result = wp_remote_post('https://api.oxapay.com/v1/payment/invoice', [
            'timeout' => 25,
            'body' => wp_json_encode($data),
            'headers' => [
                'Content-Type' => 'application/json',
                'merchant_api_key' => sanitize_text_field(get_option("oxapay_merchant_id")),
				'origin' => 'oxa-wp-pmpro-plugin-v-1.0.0',
                'Accept' => 'application/json',
            ],
            'sslverify' => false,
        ]);
        if (is_wp_error($response))
        {
            $message = __('Erorr', 'oxapay-crypto-gateway-for-paid-memberships-pro') . ' : ' . $result->get_error_message();
            $order->error = $message;
            return false;
        }
        $pay = json_decode(wp_remote_retrieve_body($result));
        if ($pay->status == 200)
        {
            $order->code = $code;
            $order->payment_type = "OxaPay";
            $order->status = "review";
            $order->saveOrder();
            wp_redirect($pay->data->payment_url);
            exit;
        }
        else
        {
            $message = __('Erorr', 'oxapay-crypto-gateway-for-paid-memberships-pro') . ' : ' . $pay->message;
            $order->error = $message;
            return false;
        }
    }
    public static function convertToPMProStatus($status)
    {
        switch ($status) {
            case 'Waiting':
                $result = 'pending';
                break;
            case 'Paying':
                $result = 'review';
                break;
            case 'Failed':
                $result = 'error';
                break;
            case 'Expired':
                $result = 'cancelled'; 
                break;
            case 'Paid':
                $result = 'success';
                break;
            default:
                $result = 'pending'; 
                break;
        }
        return $result;
    }
        public static function process_ipn()
    {
        $postData = file_get_contents('php://input');
        $data = json_decode($postData, true);
        $apiSecretKey = get_option("oxapay_merchant_id");
        $hmacHeader = isset($_SERVER['HTTP_HMAC']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_HMAC'])) : '';
        $calculatedHmac = hash_hmac('sha512', $postData, $apiSecretKey);
        $code = $data['order_id'];
        if ($calculatedHmac === $hmacHeader) {
            $order = new MemberOrder();
            $order->getMemberOrderByCode($code);
            $status = self::convertToPMProStatus($data['status']);
            $order->status = $status;
            if ($status == 'success'){
                $order->payment_transaction_id = $data['track_id'];
                $user_id = $order->user_id; 
                $level_id = $order->membership_id;
                pmpro_changeMembershipLevel($level_id, $user_id);
            }
            $order->saveOrder();
            http_response_code(200);
            echo 'OK';
        } else {
            http_response_code(400);
            echo 'Invalid HMAC signature';
        }
    }

}

?>
