<?php
/**
 * PMI Mega Menu - Main Class
 *
 * @package PMI_Mega_Menu
 * @subpackage Includes
 */

/**
 * Main plugin class.
 *
 * Initializes the plugin and registers all hooks.
 *
 * @since 0.2.0
 */
class PMI_Mega_Menu {

	/**
	 * Single instance of the class.
	 *
	 * @since 0.2.0
	 * @var PMI_Mega_Menu|null
	 */
	private static $instance = null;

	/**
	 * Panel CPT handler.
	 *
	 * @since 0.2.0
	 * @var PMI_MM_Panel_CPT
	 */
	private $cpt;

	/**
	 * Menu fields handler.
	 *
	 * @since 0.2.0
	 * @var PMI_MM_Menu_Fields
	 */
	private $menu_fields;

	/**
	 * Panel render handler.
	 *
	 * @since 0.2.0
	 * @var PMI_MM_Panel_Render
	 */
	private $panel_render;

	/**
	 * Integration handler.
	 *
	 * @since 0.2.0
	 * @var PMI_MM_Integration
	 */
	private $integration;

	/**
	 * Get single instance.
	 *
	 * @since 0.2.0
	 * @return PMI_Mega_Menu
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 *
	 * @since 0.2.0
	 */
	private function __construct() {
		$this->init();
	}

	/**
	 * Initialize plugin.
	 *
	 * @since 0.2.0
	 */
	private function init() {
		$this->load_dependencies();
		$this->init_hooks();
	}

	/**
	 * Load required files.
	 *
	 * @since 0.2.0
	 */
	private function load_dependencies() {
		require_once PMI_MM_DIR . 'inc/class-pmi-mm-panel-cpt.php';
		require_once PMI_MM_DIR . 'inc/class-pmi-mm-menu-fields.php';
		require_once PMI_MM_DIR . 'inc/class-pmi-mm-panel-render.php';
		require_once PMI_MM_DIR . 'inc/class-pmi-mm-integration.php';
	}

	/**
	 * Initialize hooks.
	 *
	 * @since 0.2.0
	 */
	private function init_hooks() {
		add_action( 'init', array( $this, 'register_panel_cpt' ) );
		add_action( 'init', array( $this, 'init_components' ) );
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
	}

	/**
	 * Register panel custom post type.
	 *
	 * @since 0.2.0
	 */
	public function register_panel_cpt() {
		$this->cpt = new PMI_MM_Panel_CPT();
	}

	/**
	 * Initialize component handlers.
	 *
	 * @since 0.2.0
	 */
	public function init_components() {
		$this->menu_fields = new PMI_MM_Menu_Fields();
		$this->panel_render = new PMI_MM_Panel_Render();
		$this->integration = new PMI_MM_Integration( $this->panel_render );
	}

	/**
	 * Load plugin textdomain.
	 *
	 * @since 0.2.0
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'pmi-mega-menu',
			false,
			dirname( plugin_basename( __FILE__ ) ) . '/languages'
		);
	}

	/**
	 * Get panel CPT instance.
	 *
	 * @since 0.2.0
	 * @return PMI_MM_Panel_CPT
	 */
	public function get_cpt() {
		return $this->cpt;
	}

	/**
	 * Get menu fields instance.
	 *
	 * @since 0.2.0
	 * @return PMI_MM_Menu_Fields
	 */
	public function get_menu_fields() {
		return $this->menu_fields;
	}

	/**
	 * Get panel render instance.
	 *
	 * @since 0.2.0
	 * @return PMI_MM_Panel_Render
	 */
	public function get_panel_render() {
		return $this->panel_render;
	}

	/**
	 * Get integration instance.
	 *
	 * @since 0.2.0
	 * @return PMI_MM_Integration
	 */
	public function get_integration() {
		return $this->integration;
	}
}

/**
 * Get plugin instance.
 *
 * @since 0.2.0
 * @return PMI_Mega_Menu
 */
function pmi_mega_menu() {
	return PMI_Mega_Menu::instance();
}

pmi_mega_menu();
