<?php


$productURL = 'https://api.stripe.com/v1/products';

$arrPlans = array();
if(function_exists('e2m_get_stripe_plan_details')){
	$arrPlans = e2m_get_stripe_plan_details($productURL);
}

//save all meta details here
if(!empty($arrPlans) && isset($arrPlans['status'])){
	$message = $arrPlans['message'];
	$arrPlans = array();
}

//define price API URL here
$plansURL = 'https://api.stripe.com/v1/plans/';


?><div class="wrap">
	<h2><?php
		esc_html_e('View Stripe Plans','e2m_stripe');
	?></h2>
</div>
<div><?php
	if(!empty($message)){
		print '<div class="" style="color: red;">'.$message.'</div>';
	}
?></div>
<div class="wrap our-class">
	<div class="span12 table-structure">
		<div class="table-inner-structure">
			<table class="wp-list-table widefat fixed striped posts cf7d-admin-table">
				<thead>
					<tr>
						<th class="manage-column">ID</th>
						<th class="manage-column">Name</th>
						<th class="manage-column">Price ID</th>
						<th class="manage-column">Price</th>
						<th class="manage-column">Interval</th>
					</tr>
				</thead>
				<tbody><?php
				if(!empty($arrPlans)){
					foreach($arrPlans as $key => $arrInner){
						$planId = 	$arrInner['id'];
						$planName = 	$arrInner['name'];
						$default_price_id = 	$arrInner['default_price'];
						$plansURLNew = $plansURL.$default_price_id;
						$arrPlanDetails = e2m_get_stripe_plan_details($plansURLNew);
						$price = 0;
						if(!empty($arrPlanDetails) && isset($arrPlanDetails['status'])) continue;
						
						$price =  number_format(($arrPlanDetails['amount_decimal']/100),2);
						
						
						?><tr>
							<td><?php print $planId;?></td>
							<td><?php print $planName;?></td>
							<td><?php print $default_price_id;?></td>
							<td><?php print $price;?></td>
							<td><?php print $arrPlanDetails['interval'];?></td>
						
						</tr><?php
						
					}
				}
				
				?></tbody>
			</table>
		</div>		
	</div>		
</div>