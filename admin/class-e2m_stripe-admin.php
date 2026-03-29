<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       www.test.com
 * @since      1.0.0
 *
 * @package    E2m_stripe
 * @subpackage E2m_stripe/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    E2m_stripe
 * @subpackage E2m_stripe/admin
 * @author     Sanjay <sanjaybhardwaj490@gmail.com>
 */
class E2m_stripe_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in E2m_stripe_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The E2m_stripe_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_register_style( 'e2m_stripe_admin_css', plugin_dir_url( __FILE__ ) . 'css/e2m_stripe-admin.css', array(), $this->version, 'all' );
		wp_register_style( 'e2m_stripe_date_time_admin_css', plugin_dir_url( __FILE__ ) . 'css/jquery.datetimepicker.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in E2m_stripe_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The E2m_stripe_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_register_script( 'e2m_stripe_admin_js', plugin_dir_url( __FILE__ ) . 'js/e2m_stripe-admin.js', array( 'jquery' ), $this->version, false );
		wp_register_script( 'e2m_stripe_date_time_admin_js', plugin_dir_url( __FILE__ ) . 'js/jquery.datetimepicker.js', array( 'jquery' ), $this->version, false );
		

	}
	
	function e2m_stripe_subscription_cpt(){
		
		
		/////////////// Register  CPT ////////////
		$arr_post_type = array('stripe_subscriber');
		$cap_type 	= 'post';
		$text_domain = 'e2m_stripe';

		foreach($arr_post_type as $post_name){

			if($post_name == 'stripe_subscriber' ){
				$plural 	= 'Stripe Subscribers';
				$single 	= 'Stripe Subscriber';
				$cpt_name 	= 'stripe_subscriber';
			}
			
			// define labels for show in admin side
			$post_labels = array(
								'name'                  => __( $plural, $text_domain ),
								'singular_name'         => __( $single, $text_domain ),
								'add_new'               => __( "Add {$single}", $text_domain ),
								'add_new_item'          => __( "Add {$single}", $text_domain ),
								'edit_item'             =>  __( "Edit {$single}" , $text_domain ),
								'new_item'              => __( "New {$single}", $text_domain ),
								'all_items' 			=> __( $plural, $text_domain ),
								'view_item'             => __( "View {$single}", $text_domain ),
								'search_items'          => __( "Search {$plural}", $text_domain ),
								'not_found'             => __( "No {$plural} Found", $text_domain ),
								'not_found_in_trash'    => __( "No {$plural} Found in Trash", $text_domain ),
							);



			// define which arguments are passed in custom posts type and used.
			$post_args = array(
							'labels'                => $post_labels,
							'public'                => true,
							'show_ui'               => true,
							'show_in_nav_menus'		=> false,
							'publicly_queryable' 	=> false,
							'capability_type'       => 'post',
							'menu_icon'				=> 'dashicons-groups',
							'menu_position'			=> 26,
							'exclude_from_search' 	=> true,
							'hierarchical' 			=> false,
							'has_archive' 			=> false,
							'supports'              => array( 'title'),
							'query_var'				=> true,
							'show_in_menu'			=> true,
							'show_in_rest' 			=> true,
							'rewrite' 				=> array('slug' => 'stripe-subscriber'),

						);
			
			// register custom post type
			register_post_type(strtolower( $cpt_name ),$post_args);

		}//close for each
		
	}
	
	function e2m_stripe_subscription_custom_menu_callback(){
		
		$cpt_name 	= 'stripe_subscriber';
		$text_domain = 'e2m_stripe';

		//Add sub menu 
		add_submenu_page( 'edit.php?post_type=stripe_subscriber', __('Stripe Setting', $text_domain), __('Stripe Setting',$text_domain), 'manage_options', 'stripe_settings',array($this,'e2m_stripe_subscriber_settings_callback') );
		
		add_submenu_page( 'edit.php?post_type=stripe_subscriber', __('Stripe Plans', $text_domain), __('Stripe Plans',$text_domain), 'manage_options', 'stripe_plans',array($this,'e2m_stripe_subscriber_plans_callback') );

	}
	
	function e2m_stripe_subscriber_settings_callback(){
		require_once(dirname(__FILE__) . '/partials/e2m_stripe_subscriber_settings.php');
	}
	
	function e2m_stripe_subscriber_plans_callback(){
		
		require_once(dirname(__FILE__) . '/partials/e2m_stripe_subscriber_plans.php');
	}
	
	function e2m_stripe_subscriber_register_metabox_callback(){
		
		$cpt_name 	= 'stripe_subscriber';
		$text_domain = 'e2m_stripe';

		
		//add company profile information meta box
		add_meta_box(
			'e2m_customer_profile',__( 'Customer Details', $text_domain),
			array($this,'e2m_customer_profile_callback'),
			$cpt_name,'normal','high');
	}
	
	function e2m_customer_profile_callback($post){
		include(dirname(__FILE__) . '/partials/e2m_customer_profile.php');
	}
	
	// selected meta box value save with specific post in this function.
	public function e2m_stripe_save_meta_box_data( $post_id, $post, $update){
		if(is_admin() && !empty($_POST) && (isset($_POST['post_type']) && $_POST['post_type'] == 'stripe_subscriber')){
			require_once(dirname(__FILE__) . '/partials/e2m_stripe_subscriber_save_meta_box_data.php');
		}
	}

	//update place holder text
	public function e2m_stripe_change_title_text_callback( $title ){
		$screen = get_current_screen();

		if('stripe_subscriber' == $screen->post_type ) {
          $title = 'Add customer name';
		}
  		return $title;
	}
	
	// Add custom colums list listing table
	public function e2m_stripe_subscriber_register_custom_columns_callback($columns){

		unset($columns['date']);
		$columns['plan_name'] = __( 'Plan Name' );
		$columns['start_from'] = __('Start From');
		$columns['account_status'] = __( 'Account Status' );
		$columns['date'] = __( 'Date' );

		return $columns;
	}
	
	//Displaying the custom column data
	public function e2m_stripe_subscriber_display_custom_columns_details_callback($column , $post_id){

		$arrPostMeta = get_post_meta($post_id);
		
		switch( $column ) {

			case 'plan_name' :
				print isset($arrPostMeta['subscription_plan']) && !empty($arrPostMeta['subscription_plan'][0]) ? trim($arrPostMeta['subscription_plan'][0]) : '-' ;
			
			break;
			
			case 'start_from' :
				print isset($arrPostMeta['schedule_date']) && !empty($arrPostMeta['schedule_date'][0]) ? trim($arrPostMeta['schedule_date'][0]) : '-' ;
			
			break;
			
			case 'account_status' :
				print isset($arrPostMeta['subscription_status']) && !empty($arrPostMeta['subscription_status'][0]) ? trim($arrPostMeta['subscription_status'][0]) : '-' ;
			
			break;

		}
	}
	
}//close class
