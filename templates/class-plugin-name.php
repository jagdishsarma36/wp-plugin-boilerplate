<?php
/**
 * {Plugin_Name} class.
 * Setup {Plugin_Name} functionality.
 *
 * @package {plugin-slug}
 */

namespace {PLUGIN_PREFIX}\{Plugin_Namespace}\Inc;

use {PLUGIN_PREFIX}\{Plugin_Namespace}\Inc\Traits\Singleton;

/**
 * Class {Plugin_Namespace}
 */
class {Plugin_Namespace} {

	use Singleton;

	/**
	 * Stores the plugins options.
	 *
	 * @var array
	 */
	public $options;

	/**
	 * Error message.
	 *
	 * @var string
	 */
	public $error_msg = '';

	/**
	 * Post types for this plugin.
	 *
	 * @var array
	 */
	public static $post_types = array( '{plugin-slug}' );

	/**
	 * Construct method.
	 */
	protected function __construct() {
		$this->setup_hooks();
	}

	/**
	 * To setup action/filter.
	 *
	 * @return void
	 */
	protected function setup_hooks() {
		// Register assets
		add_action( 'init', [ $this, 'register_assets' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );

		// Register custom post types and taxonomies
		add_action( 'init', [ $this, 'register_custom_post_types' ] );
		add_action( 'init', [ $this, 'register_custom_taxonomies' ] );

		// Register shortcodes
		add_action( 'init', [ $this, 'register_shortcodes' ] );

		// Admin menu
		add_action( 'admin_menu', [ $this, 'add_admin_menu' ] );
	}

	/**
	 * Register assets.
	 */
	public function register_assets() {
		wp_register_style(
			'{plugin-slug}-style',
			{PLUGIN_PREFIX}_URL . '/assets/css/{plugin-slug}.css',
			[],
			'1.0.0'
		);

		wp_register_script(
			'{plugin-slug}-script',
			{PLUGIN_PREFIX}_URL . '/assets/js/{plugin-slug}.js',
			[ 'jquery' ],
			'1.0.0',
			true
		);
	}

	/**
	 * Enqueue frontend assets.
	 */
	public function enqueue_assets() {
		wp_enqueue_style( '{plugin-slug}-style' );
		wp_enqueue_script( '{plugin-slug}-script' );
	}

	/**
	 * Enqueue admin assets.
	 */
	public function enqueue_admin_assets() {
		wp_enqueue_style(
			'{plugin-slug}-admin-style',
			{PLUGIN_PREFIX}_URL . '/assets/css/admin.css',
			[],
			'1.0.0'
		);
	}

	/**
	 * Register custom post types.
	 */
	public function register_custom_post_types() {
		register_post_type( '{plugin-slug}', [
			'labels' => [
				'name' => __( '{Plugin_Name}', '{plugin-slug}' ),
				'singular_name' => __( '{Plugin_Name}', '{plugin-slug}' )
			],
			'public' => true,
			'has_archive' => true,
			'supports' => [ 'title', 'editor', 'custom-fields' ],
			'show_in_menu' => '{plugin-slug}',
			'menu_icon' => 'dashicons-admin-generic'
		] );
	}

	/**
	 * Register custom taxonomies.
	 */
	public function register_custom_taxonomies() {
		// Register taxonomies here if needed
	}

	/**
	 * Register shortcodes.
	 */
	public function register_shortcodes() {
		add_shortcode( '{plugin-slug}_form', [ $this, '{plugin_prefix}_form_shortcode' ] );
	}

	/**
	 * Form shortcode.
	 */
	public function {plugin_prefix}_form_shortcode( $atts ) {
		ob_start();
		?>
		<div class="{plugin-slug}-form">
			<h3><?php esc_html_e( '{Plugin_Name} Form', '{plugin-slug}' ); ?></h3>
			<!-- Your form content here -->
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Add admin menu items.
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( '{Plugin_Name}', '{plugin-slug}' ),
			__( '{Plugin_Name}', '{plugin-slug}' ),
			'manage_options',
			'{plugin-slug}',
			[ $this, 'admin_page_callback' ],
			'dashicons-admin-generic',
			6
		);
	}

	/**
	 * Main admin page callback.
	 */
	public function admin_page_callback() {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( '{Plugin_Name} Dashboard', '{plugin-slug}' ); ?></h1>
		</div>
		<?php
	}
}