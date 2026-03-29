<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       www.test.com
 * @since      1.0.0
 *
 * @package    E2m_stripe
 * @subpackage E2m_stripe/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    E2m_stripe
 * @subpackage E2m_stripe/includes
 * @author     Sanjay <sanjaybhardwaj490@gmail.com>
 */
class E2m_stripe {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      E2m_stripe_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'E2M_STRIPE_VERSION' ) ) {
			$this->version = E2M_STRIPE_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'e2m_stripe';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();

	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - E2m_stripe_Loader. Orchestrates the hooks of the plugin.
	 * - E2m_stripe_i18n. Defines internationalization functionality.
	 * - E2m_stripe_Admin. Defines all hooks for the admin area.
	 * - E2m_stripe_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-e2m_stripe-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-e2m_stripe-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-e2m_stripe-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-e2m_stripe-public.php';

		$this->loader = new E2m_stripe_Loader();

	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the E2m_stripe_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {

		$plugin_i18n = new E2m_stripe_i18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		$plugin_admin = new E2m_stripe_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		
		//////////////////////////// register custom post type here  //////////////////////////
		$this->loader->add_action( 'init', $plugin_admin, 'e2m_stripe_subscription_cpt');
		
		// display connect to menu in admin menu
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'e2m_stripe_subscription_custom_menu_callback' );
		
		// add meta box for define detail fields.
		$this->loader->add_action( 'add_meta_boxes_stripe_subscriber', $plugin_admin, 'e2m_stripe_subscriber_register_metabox_callback');
		
		//save post for meta box detail value
		$this->loader->add_action( 'save_post_stripe_subscriber', $plugin_admin, 'e2m_stripe_save_meta_box_data',10, 3 );

		//update title place holder text
		$this->loader->add_filter( 'enter_title_here',  $plugin_admin,'e2m_stripe_change_title_text_callback',10,1);
		
		// Add Table header in custom field
		$this->loader->add_filter( 'manage_edit-stripe_subscriber_columns',$plugin_admin, 'e2m_stripe_subscriber_register_custom_columns_callback' ) ;

		//Display Value for custom field in table
		$this->loader->add_action( 'manage_stripe_subscriber_posts_custom_column',$plugin_admin, 'e2m_stripe_subscriber_display_custom_columns_details_callback', 10, 2 );



	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {

		$plugin_public = new E2m_stripe_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );

	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    E2m_stripe_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}

}
