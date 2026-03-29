<?php

global $wpdb;

// Check the user's permissions.
if(isset($_POST['post_type'] ) && 'stripe_subscriber' == $_POST['post_type'] &&  !current_user_can( 'edit_page', $post_id )){
	return;
}
else if(!current_user_can( 'edit_post', $post_id )){
	return;
}

if(!isset($_POST['subscription_plan_id']) || !isset($_POST['email'])){
	return;
}


$post_title = isset($_POST['post_title']) && !empty($_POST['post_title']) ? trim($_POST['post_title']) : '';
$email = isset($_POST['email']) && !empty($_POST['email']) ? trim($_POST['email']) : '';
$subscription_plan_id = isset($_POST['subscription_plan_id']) && !empty($_POST['subscription_plan_id']) ? trim($_POST['subscription_plan_id']) : '';
$schedule_date = isset($_POST['schedule_date']) && !empty($_POST['schedule_date']) ? trim($_POST['schedule_date']) : '';

update_post_meta($post_id,'stripe_subscription_error_log','');

//get current post meta here
$arrPostMeta = get_post_meta($post_id);

$stripe_customer_id = isset($arrPostMeta['stripe_customer_id']) && !empty($arrPostMeta['stripe_customer_id'][0]) ? trim($arrPostMeta['stripe_customer_id'][0]) : '';


//get product id to plan and price information
$productURL = 'https://api.stripe.com/v1/products/'.$subscription_plan_id;

$arrProductDetails = e2m_get_stripe_plan_details($productURL);

$subscription_plan_price_id = '';
$product_name = '';
$interval_count = 12;

//save all meta details here
if(!empty($arrProductDetails) && !isset($arrProductDetails['status'])){
	
	$subscription_plan_price_id = $arrProductDetails['default_price'];
	$product_name = $arrProductDetails['name'];
	
	//get plan price iteration here
	//define price API URL here
	$plansURL = 'https://api.stripe.com/v1/plans/';
	//get current price related plan details here
	$plansURLNew = $plansURL.$subscription_plan_price_id;
	$arrPlanDetails = e2m_get_stripe_plan_details($plansURLNew);
	//save all meta details here
	if(!empty($arrPlanDetails) && !isset($arrPlanDetails['status'])){
		$interval_count = $arrPlanDetails['interval_count'];
	}	
}


//check customer id exist or not 
if(!empty($stripe_customer_id) && !empty($product_name) && !empty($subscription_plan_price_id)){
	
	//manage update schedule subscription here
	
	//check customer already have subscription or not 
	$stripe_subscription_schedule_id = isset($arrPostMeta['stripe_subscription_schedule_id']) && !empty($arrPostMeta['stripe_subscription_schedule_id'][0]) ? trim($arrPostMeta['stripe_subscription_schedule_id'][0]) : '';
	
	if(!empty($stripe_subscription_schedule_id)){
		
		//update subscription here
		//submit schedule subscription here 
		$timestamp = strtotime(str_replace('/','-',$schedule_date));
		
		//submit schedule subscription plan details here
		$scheduleURL = 'https://api.stripe.com/v1/subscription_schedules/'.$stripe_subscription_schedule_id;
		$arrSubscription = array(
			
			//'customer' => $stripe_customer_id,
			//'default_payment_method' => 'pm_1LC4heSHhkzUH551xV88TFiI',
			'end_behavior' => 'release',
			'phases' => array(
							array(
							  'items' => array(
								array(
								  'price' => $subscription_plan_price_id,
								  'quantity' => 1,
								),
							  ),
							  'iterations' => $interval_count,
							  'start_date' => $timestamp,
							),
						),
			
		); 
		
		$arrScheduleSubscription = e2m_post_stripe_plan_details($scheduleURL,$arrSubscription);
		
		//save all meta details here
		if(!empty($arrScheduleSubscription) && isset($arrScheduleSubscription['id']) ){
			
			$subscription_schedule_id = $arrScheduleSubscription['id'];
			$subscription_status = $arrScheduleSubscription['status'];
			//save all other meta information here
			//update_post_meta($post_id,'email',$email);
			update_post_meta($post_id,'subscription_plan',$product_name);
			update_post_meta($post_id,'subscription_plan_id',$subscription_plan_id);
			update_post_meta($post_id,'subscription_plan_price_id',$subscription_plan_price_id);
			update_post_meta($post_id,'subscription_status',$subscription_status);
			update_post_meta($post_id,'stripe_subscription_start_from',$timestamp);
			update_post_meta($post_id,'schedule_date',$schedule_date);
			
		}
		else if(!empty($arrScheduleSubscription) && isset($arrScheduleSubscription['status'])){
			
			$message = $arrScheduleSubscription['message'];
			update_post_meta($post_id,'stripe_subscription_error_log',$message);
		}
		
		
	}
	else{
		
		//create new subscription here 
		//submit schedule subscription here 
		$timestamp = strtotime(str_replace('/','-',$schedule_date));
		
		//submit schedule subscription plan details here
		$scheduleURL = 'https://api.stripe.com/v1/subscription_schedules';
		$arrSubscription = array(
			
			'customer' => $stripe_customer_id,
			//'default_payment_method' => 'pm_1LC4heSHhkzUH551xV88TFiI',
			'start_date' => $timestamp,
			'end_behavior' => 'release',
			'phases' => array(
							array(
							  'items' => array(
								array(
								  'price' => $subscription_plan_price_id,
								  'quantity' => 1,
								),
							  ),
							  'iterations' => $interval_count,
							),
						),
			
		); 
		
		$arrScheduleSubscription = e2m_post_stripe_plan_details($scheduleURL,$arrSubscription);
		
		//save all meta details here
		if(!empty($arrScheduleSubscription) && isset($arrScheduleSubscription['id']) ){
			
			$subscription_schedule_id = $arrScheduleSubscription['id'];
			$subscription_status = $arrScheduleSubscription['status'];
			
			//save all meta information here 
			update_post_meta($post_id,'stripe_subscription_schedule_id',$subscription_schedule_id);
			update_post_meta($post_id,'subscription_plan',$product_name);
			update_post_meta($post_id,'subscription_plan_id',$subscription_plan_id);
			update_post_meta($post_id,'subscription_plan_price_id',$subscription_plan_price_id);
			update_post_meta($post_id,'subscription_status',$subscription_status);
			update_post_meta($post_id,'stripe_subscription_start_from',$timestamp);
			update_post_meta($post_id,'schedule_date',$schedule_date);
		
		}
		else if(!empty($arrScheduleSubscription) && isset($arrScheduleSubscription['status'])){
			
			$message = $arrScheduleSubscription['message'];
			update_post_meta($post_id,'stripe_subscription_error_log',$message);
		}
		
		
	}
	
	
	
}
else if(!empty($product_name) && !empty($subscription_plan_price_id)){
	
	//create new schedule subscription here 
	
	//create payment method here
	$paymentMethodURL = 'https://api.stripe.com/v1/payment_methods';
	$arrPaymentMethod = array(
							'type' => 'card',
							'card' => array(
									'number' => '4242424242424242',
									'exp_month' => 6,
									'exp_year' => 2023,
									'cvc' => '314',
								  ),
						);
	
	$arrPaymentMethods = array();
	if(function_exists('e2m_post_stripe_plan_details')){
		$arrPaymentMethods = e2m_post_stripe_plan_details($paymentMethodURL,$arrPaymentMethod);
	}
	
	//check payment method created or not 
	if(!empty($arrPaymentMethods) && !isset($arrPaymentMethods['status']) ){
		
		$paymentMethodTypeId = $arrPaymentMethods['id'];
		
		//submit customer to the strip here
		$customerURL = 'https://api.stripe.com/v1/customers';
		
		//prepare customer array here
		$arrBody = array(
			'name' => $post_title,
			'email' => $email,
			'payment_method' => $paymentMethodTypeId,
		);
		
		$arrCustomer = e2m_post_stripe_plan_details($customerURL,$arrBody);
		//get customer id information here
		if(!empty($arrCustomer) && !isset($arrCustomer['status']) ){
			
			$customerId = $arrCustomer['id'];
			
			update_post_meta($post_id,'stripe_payment_method_id',$paymentMethodTypeId);
			update_post_meta($post_id,'stripe_customer_id',$customerId);
				
			
			//submit schedule subscription here 
			$timestamp = strtotime(str_replace('/','-',$schedule_date));
			
			//submit schedule subscription plan details here
			$scheduleURL = 'https://api.stripe.com/v1/subscription_schedules';
			$arrSubscription = array(
				
				'customer' => $customerId,
				//'default_payment_method' => 'pm_1LC4heSHhkzUH551xV88TFiI',
				'start_date' => $timestamp,
				'end_behavior' => 'release',
				'phases' => array(
								array(
								  'items' => array(
									array(
									  'price' => $subscription_plan_price_id,
									  'quantity' => 1,
									),
								  ),
								  'iterations' => $interval_count,
								),
							),
				
			); 
			
			$arrScheduleSubscription = e2m_post_stripe_plan_details($scheduleURL,$arrSubscription);
			
			
			//save all meta details here
			if(!empty($arrScheduleSubscription) && isset($arrScheduleSubscription['id']) ){
				
				$subscription_schedule_id = $arrScheduleSubscription['id'];
				$subscription_status = $arrScheduleSubscription['status'];
				
				//save all meta information here 
				update_post_meta($post_id,'stripe_subscription_schedule_id',$subscription_schedule_id);
				update_post_meta($post_id,'subscription_plan',$product_name);
				update_post_meta($post_id,'subscription_plan_id',$subscription_plan_id);
				update_post_meta($post_id,'subscription_plan_price_id',$subscription_plan_price_id);
				update_post_meta($post_id,'subscription_status',$subscription_status);
				update_post_meta($post_id,'stripe_subscription_start_from',$timestamp);
				update_post_meta($post_id,'schedule_date',$schedule_date);
			}
			else if(!empty($arrScheduleSubscription) && isset($arrScheduleSubscription['status'])){
			
				$message = $arrScheduleSubscription['message'];
				update_post_meta($post_id,'stripe_subscription_error_log',$message);
			}
		
			
		}
		else if(!empty($arrCustomer) && isset($arrCustomer['status'])){
			
			$message = $arrCustomer['message'];
			update_post_meta($post_id,'stripe_subscription_error_log',$message);
		}
	
	}//close if for payment method id
	else if(!empty($arrPaymentMethods) && isset($arrPaymentMethods['status'])){
			
			$message = $arrPaymentMethods['message'];
			update_post_meta($post_id,'stripe_subscription_error_log',$message);
	}
	
	//save all other meta information here
	update_post_meta($post_id,'email',$email);
	
}

