<?php
// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

if(isset($_POST['e2m-settings-submit'])){
	
 	  $payment_settings = array(
		'payment_test_publishable_key' 	=> trim($_POST['e2m-payment-test-publishable-key']),
		'payment_test_secret_key' 	=> trim($_POST['e2m-payment-test-secret-key']),
		);
 	  update_option('e2m_stripe_simple_booking_settings',$payment_settings);


 }

//get settings
 $settings = get_option('e2m_stripe_simple_booking_settings');

 
 $payment_test_publishable_key 	= ( isset( $settings['payment_test_publishable_key'] ) ) ? $settings['payment_test_publishable_key']:''; 
 $payment_test_secret_key 	= ( isset( $settings['payment_test_secret_key'] ) ) ? $settings['payment_test_secret_key']:''; 
 
?>


<div class="e2m-simple-booking-page">
	<div class="wrap">
		<h3>Stripe settings</h3>
		<div class="settings-form-sec">

			<form name="e2m-booking-setting" method="post">
				<table class="form-table">
					<tbody>
						<tr>
							<th><label for="e2m-payment-test-publishable-key">Test Publishable Key</label></th>
							<td>
								<input type="text" id="e2m-payment-test-publishable-key" name="e2m-payment-test-publishable-key" value="<?php echo $payment_test_publishable_key;?>">
							</td>
						</tr>
                        <tr>
							<th><label for="e2m-payment-test-secret-key">Test Secret Key</label></th>
							<td>
								<input type="text" id="e2m-payment-test-secret-key" name="e2m-payment-test-secret-key" value="<?php echo $payment_test_secret_key;?>">
							</td>
						</tr>
                        <tr>
							<th></th>
							<td>
								<input type="submit" id="e2m-settings-submit" name="e2m-settings-submit" class="button button-primary button-large" value="save">
							</td>
						</tr>
					</tbody>
				</table>
			</form>
		</div>
	</div>
</div>

