<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              www.test.com
 * @since             1.0.0
 * @package           E2m_stripe
 *
 * @wordpress-plugin
 * Plugin Name:       Stripe Integration
 * Plugin URI:        www.test.com
 * Description:       This plugin manage the Strip subscription feature.
 * Version:           1.0.0
 * Author:            Sanjay
 * Author URI:        www.test.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       stripe_payment
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'E2M_STRIPE_VERSION', '1.0.0' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-e2m_stripe-activator.php
 */
function activate_e2m_stripe() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-e2m_stripe-activator.php';
	E2m_stripe_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-e2m_stripe-deactivator.php
 */
function deactivate_e2m_stripe() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-e2m_stripe-deactivator.php';
	E2m_stripe_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_e2m_stripe' );
register_deactivation_hook( __FILE__, 'deactivate_e2m_stripe' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-e2m_stripe.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_e2m_stripe() {

	$plugin = new E2m_stripe();
	$plugin->run();

}
run_e2m_stripe();



if(!function_exists('e2m_get_stripe_plan_details')){
	
	function e2m_get_stripe_plan_details($apiURL,$arrBody=array()){
		
		$arrReturn = array();
		if(empty($apiURL)) return $arrReturn;
		
		//get settings
		$settings = get_option('e2m_stripe_simple_booking_settings');

	 
		$stripe_public_key 	= ( isset( $settings['payment_test_publishable_key'] ) ) ? $settings['payment_test_publishable_key'] :  ''; 
		$stripe_private_key 	= ( isset( $settings['payment_test_secret_key'] ) ) ? $settings['payment_test_secret_key'] : ''; 
		//set token here
		$stripeToken = 'Bearer '.$stripe_private_key;

		//create array for additional parameters
		$arrParam = array(
						'method'      => 'GET',
						'timeout'     => 45,
						'redirection' => 5,
						'httpversion' => '1.0',
						'blocking'    => true,
						'headers'     => array(
							"authorization" => "".$stripeToken."",
							"cache-control" => "no-cache",
							"content-type" => "application/x-www-form-urlencoded"
						)
					);
					
		if(!empty($arrBody)){
			$arrParam['body'] = $arrBody;
		}

		//get data from the Stripe
		$response = wp_remote_get( $apiURL, $arrParam );
		//get status and body details
		$statusCode = wp_remote_retrieve_response_code($response);
		$arrBody = json_decode(wp_remote_retrieve_body($response),true);
		
		if($statusCode == 200 && !empty($arrBody) && isset($arrBody['data'])){
			$arrReturn = $arrBody['data'];	
		}
		else if($statusCode == 200 && !empty($arrBody)){
			$arrReturn = $arrBody;	
		}
		else if(isset($arrBody['error']) && !empty($arrBody['error'])){
			$errorMessage = $arrBody['error']['message'];
			//display error message here
			$arrReturn = array('status' => 'failed','message' => $errorMessage);
		}
		else if(is_wp_error($response)){

			$error_message = $response->get_error_message();
			//add error message in log file

			//display error message here
			$arrReturn = array('status' => 'failed','message' => $error_message);
		}
		
			
		return $arrReturn;
	 
	}
	
}


if(!function_exists('e2m_post_stripe_plan_details')){
	
	function e2m_post_stripe_plan_details($apiURL,$arrBody=array()){
		
		$arrReturn = array();
		if(empty($apiURL) || empty($arrBody)) return $arrReturn;
		
		//get settings
		$settings = get_option('e2m_stripe_simple_booking_settings');

	 
		$stripe_public_key 	= ( isset( $settings['payment_test_publishable_key'] ) ) ? $settings['payment_test_publishable_key'] :  ''; 
		$stripe_private_key 	= ( isset( $settings['payment_test_secret_key'] ) ) ? $settings['payment_test_secret_key'] : ''; 
		//set token here
		$stripeToken = 'Bearer '.$stripe_private_key;

		//create array for additional parameters
		$arrParam = array(
						'method'      => 'POST',
						'timeout'     => 45,
						'redirection' => 5,
						'httpversion' => '1.0',
						'blocking'    => true,
						'headers'     => array(
							"authorization" => "".$stripeToken."",
							"cache-control" => "no-cache",
							"content-type" => "application/x-www-form-urlencoded"
						)
					);
					
		if(!empty($arrBody)){
			$arrParam['body'] = $arrBody;
		}

		//post data from the Stripe
		$response = wp_remote_post( $apiURL, $arrParam );
		//get status and body details
		$statusCode = wp_remote_retrieve_response_code($response);
		$arrBody = json_decode(wp_remote_retrieve_body($response),true);
		
		if($statusCode == 200 && !empty($arrBody) && isset($arrBody['data'])){
			$arrReturn = $arrBody['data'];	
		}
		else if($statusCode == 200 && !empty($arrBody)){
			$arrReturn = $arrBody;	
		}
		else if(isset($arrBody['error']) && !empty($arrBody['error'])){
			$errorMessage = $arrBody['error']['message'];
			//display error message here
			$arrReturn = array('status' => 'failed','message' => $errorMessage);
		}
		else if(is_wp_error($response)){

			$error_message = $response->get_error_message();
			//add error message in log file

			//display error message here
			$arrReturn = array('status' => 'failed','message' => $error_message);
		}
		
			
		return $arrReturn;
	 
	}
	
}