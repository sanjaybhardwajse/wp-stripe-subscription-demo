<?php

//Get all post meta
$arrSecDetails = get_post_meta($post->ID);

$productURL = 'https://api.stripe.com/v1/products';

$arrPlans = array();
if(function_exists('e2m_get_stripe_plan_details')){
	$arrPlans = e2m_get_stripe_plan_details($productURL);
}

wp_enqueue_style('e2m_stripe_date_time_admin_css');
wp_enqueue_script('e2m_stripe_date_time_admin_js');
wp_enqueue_script('e2m_stripe_admin_js');


$message = '';
//save all meta details here
if(!empty($arrPlans) && isset($arrPlans['status'])){
	$message = $arrPlans['message'];
	$arrPlans = array();
}

$error_log =  isset($arrSecDetails['stripe_subscription_error_log']) && !empty($arrSecDetails['stripe_subscription_error_log'][0]) ? trim($arrSecDetails['stripe_subscription_error_log'][0]) : '';
$email =  isset($arrSecDetails['email']) && !empty($arrSecDetails['email'][0]) ? trim($arrSecDetails['email'][0]) : '';

?><div><?php
	if(!empty($message)){
		print '<div class="" style="color: red;">'.$message.'</div>';
	}
	if(!empty($error_log)){
		print '<div class="" style="color: red;">'.$error_log.'</div>';
	}
?></div>
<table class="form-table">
	<tr class="form-field form-required">
		<th>
			<label for="email">Email :* </label>
		</th>
		<td>
			<input type="text" name="email" id="email" title="Email"  value="<?php print($email);?>" <?php print !empty($email) ? 'readonly' : ''; ?>/>
		</td>
	</tr>
	<tr class="form-field form-required">
		<th>
			<label for="subscription_plan_id">Select Plan:* </label>
		</th>
		<td>
			<select name="subscription_plan_id" id="subscription_plan_id" readonly >
				<option value="">Select Plan</option><?php
				if(!empty($arrPlans)){
					foreach($arrPlans as $key => $arrInner){
						$planId = 	$arrInner['id'];
						$planName = 	$arrInner['name'];
						$default_price_id = 	$arrInner['default_price'];
						$plansURLNew = $plansURL.$default_price_id;
						//$arrPlanDetails = e2m_get_stripe_plan_details($plansURLNew);
						$price = 0;
						/* if(!empty($arrPlanDetails)){
							$price = number_format($arrPlanDetails['amount_decimal'],2);
						} */
						
						if(isset($arrSecDetails['subscription_plan_id']) && !empty($arrSecDetails['subscription_plan_id'][0]) && $arrSecDetails['subscription_plan_id'][0] == $planId){
							print '<option value="'.$planId.'" selected >'.$planName.'</option>';
						}
						else{
							print '<option value="'.$planId.'">'.$planName.'</option>';	
						}
						
					}
				}					
			?></select>
		</td>
	</tr>
	<tr class="form-field form-required">
		<th>
			<label for="schedule_date">Schedule Date:* </label>
		</th>
		<td>
			<input type="text" class="date-text" name="schedule_date" id="schedule_date" title="Schedule Date" value="<?php print( !empty($arrSecDetails['schedule_date'][0]) ? esc_html($arrSecDetails['schedule_date'][0]) : date('d/m/Y'));?>" />
		</td>
	</tr>
</table>	
	