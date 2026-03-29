(function( $ ) {
	'use strict';

	/**
	 * All of the code for your admin-facing JavaScript source
	 * should reside in this file.
	 *
	 * Note: It has been assumed you will write jQuery code here, so the
	 * $ function reference has been prepared for usage within the scope
	 * of this function.
	 *
	 * This enables you to define handlers, for when the DOM is ready:
	 *
	 * $(function() {
	 *
	 * });
	 *
	 * When the window is loaded:
	 *
	 * $( window ).load(function() {
	 *
	 * });
	 *
	 * ...and/or other possibilities.
	 *
	 * Ideally, it is not considered best practise to attach more than a
	 * single DOM-ready or window-load handler for a particular page.
	 * Although scripts in the WordPress core, Plugins and Themes may be
	 * practising this, we should strive to set a better example in our own work.
	 */
	 
	 
	 
		jQuery('.date-text').attr('readonly', 'true'); // mark it as read only
		jQuery('.date-text').css('background-color' , '#fff'); // change the background color

	 
		var page_type = $("#post_type").val();
		if(page_type == 'stripe_subscriber'){
			
			$("#post").submit("click", function(){
				
				var arr_error = [];
				var errorFieldId = 'lost-connection-notice';
				
				if($(".append-error")[0]){
					$('.append-error').remove();
				}
				
				if($( "#lost-connection-notice" ).hasClass( "is-dismissible" ) === false){
					$('#lost-connection-notice').addClass("notice is-dismissible ");
				}
				
				
				if($('#lost-connection-notice .exhi-error').length){
					$('#lost-connection-notice .exhi-error').each(function(){
						$(this).parent().css('display','none');
					});
				}
				
				if($('#message').length){
					$('#message').each(function(){
						$(this).css('display','none');
					});
				}
				
				if($("#title").val() == '' ){
					$("#title").css("border","1px solid red");
					arr_error.push('Kindly enter customer name.');
					errorFieldId = 'title';
				}
				else{
					$("#title").css("border","");
				}
				
				if($("#email").val() == '' ){
					$("#email").css("border","1px solid red");
					arr_error.push('Kindly enter email');
					errorFieldId = 'email';
				}
				else if(!validateEmail($("#email").val())){
					
					$("#email").css("border","1px solid red");
					arr_error.push('Kindly enter valid email');
					errorFieldId = 'email';
				}
				else{
					$("#email").css("border","");
				}
				
				if($("#subscription_plan_id").val() == '' ){
					$("#subscription_plan_id").css("border","1px solid red");
					arr_error.push('Kindly select plan name.');
					errorFieldId = 'subscription_plan_id';
				}
				else{
					$("#subscription_plan_id").css("border","");
				}
				
				
				if($("#schedule_date").val() == '' ){
					$("#schedule_date").css("border","1px solid red");
					arr_error.push('Kindly select schedule date.');
					errorFieldId = 'schedule_date';
				}
				else{
					$("#schedule_date").css("border","");
				}
				
				
				if(arr_error.length >=  1){
					var htmlString = '<p class="exhi-error">';
					for(var i=0; i<arr_error.length;i++){
						htmlString += arr_error[i]+'<br/>';
					}
					htmlString += '</p>';
					$("#lost-connection-notice").html(htmlString);
					$("#lost-connection-notice").show();
					jQuery('html, body').animate({ scrollTop: jQuery("#lost-connection-notice").offset().top-200 }, 1000);
					return false;
				}
				
			});
		}
		 
	 
	 
	 
	jQuery('.date-text').datetimepicker({
				
		timepicker:false,
		format:'d/m/Y',
		//scrollInput:false,
		minDate:'0',//yesterday is minimum date(for today use 0 or -1970/01/01)
		closeOnDateSelect:true,
		scrollInput: false,
		scrollMonth: false,
	}); 
	 

})( jQuery );


function validateEmail(email){
	var expr = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,10}|[0-9]{1,3})(\]?)$/;
	return expr.test(email);
}