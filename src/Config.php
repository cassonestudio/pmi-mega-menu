<?php
/**
 * PMI Mega Menu - Configuration
 *
 * @package PMI_Mega_Menu
 * @subpackage Config
 */

namespace PMI_Mega_Menu;

use PMI_Mega_Menu\Core\Interfaces\Cacheable_Interface;

/**
 * Plugin configuration container.
 *
 * @since 0.3.0
 */
class Config {

	/**
	 * Plugin version.
	 *
	 * @since 0.3.0
	 * @var string
	 */
	const VERSION = '0.3.0';

	/**
	 * Plugin text domain.
	 *
	 * @since 0.3.0
	 * @var string
	 */
	const TEXTDOMAIN = 'pmi-mega-menu';

	/**
	 * Plugin basename.
	 *
	 * @since 0.3.0
	 * @var string
	 */
	const BASENAME = 'pmi-mega-menu/pmi-mega-menu.php';

	/**
	 * Custom post type for panels.
	 *
	 * @since 0.3.0
	 * @var string
	 */
	const CPT_PANEL = 'pmi_mega_panel';

	/**
	 * Default cache duration (12 hours in seconds).
	 *
	 * @since 0.3.0
	 * @var int
	 */
	const CACHE_DURATION = 43200;

	/**
	 * Plugin directory path.
	 *
	 * @since 0.3.0
	 * @var string
	 */
	private $dir;

	/**
	 * Plugin directory URL.
	 *
	 * @since 0.3.0
	 * @var string
	 */
	private $url;

	/**
	 * Cache handler instance.
	 *
	 * @since 0.3.0
	 * @var Cacheable_Interface
	 */
	private $cache;

	/**
	 * Constructor.
	 *
	 * @since 0.3.0
	 */
	public function __construct() {
		$this->dir = defined( 'PMI_MM_DIR' ) ? PMI_MM_DIR : plugin_dir_path( dirname( __FILE__ ) );
		$this->url = defined( 'PMI_MM_URI' ) ? PMI_MM_URI : plugin_dir_url( dirname( __FILE__ ) );
	}

	/**
	 * Get plugin directory path.
	 *
	 * @since 0.3.0
	 * @return string
	 */
	public function get_dir() {
		return $this->dir;
	}

	/**
	 * Get plugin directory URL.
	 *
	 * @since 0.3.0
	 * @return string
	 */
	public function get_url() {
		return $this->url;
	}

	/**
	 * Get assets directory path.
	 *
	 * @since 0.3.0
	 * @return string
	 */
	public function get_assets_dir() {
		return $this->dir . 'assets/';
	}

	/**
	 * Get assets directory URL.
	 *
	 * @since 0.3.0
	 * @return string
	 */
	public function get_assets_url() {
		return $this->url . 'assets/';
	}

	/**
	 * Get src directory path.
	 *
	 * @since 0.3.0
	 * @return string
	 */
	public function get_src_dir() {
		return $this->dir . 'src/';
	}

	/**
	 * Set cache handler.
	 *
	 * @since 0.3.0
	 * @param Cacheable_Interface $cache Cache handler.
	 * @return self
	 */
	public function set_cache( Cacheable_Interface $cache ) {
		$this->cache = $cache;
		return $this;
	}

	/**
	 * Get cache handler.
	 *
	 * @since 0.3.0
	 * @return Cacheable_Interface|null
	 */
	public function get_cache() {
		return $this->cache;
	}

	/**
	 * Get meta keys configuration.
	 *
	 * @since 0.3.0
	 * @return array
	 */
	public function get_meta_keys() {
		return array(
			'enabled'         => '_pmi_mm_enabled',
			'panel_id'        => '_pmi_mm_panel_id',
			'width'           => '_pmi_mm_width',
			'custom_width'   => '_pmi_mm_custom_width',
			'cols_desktop'   => '_pmi_mm_cols_desktop',
			'cols_tablet'    => '_pmi_mm_cols_tablet',
			'align'          => '_pmi_mm_align',
			'trigger_desktop' => '_pmi_mm_trigger_desktop',
			'icon'           => '_pmi_mm_icon',
			'icon_position'  => '_pmi_mm_icon_position',
			'badge'          => '_pmi_mm_badge',
			'badge_color'    => '_pmi_mm_badge_color',
			'badge_position' => '_pmi_mm_badge_position',
			'image'          => '_pmi_mm_image',
			'subtitle'       => '_pmi_mm_subtitle',
			'animation'       => '_pmi_mm_animation',
		);
	}

	/**
	 * Get default values.
	 *
	 * @since 0.3.0
	 * @return array
	 */
	public function get_defaults() {
		return array(
			'cols_desktop'   => 4,
			'cols_tablet'    => 2,
			'width'          => 'container',
			'align'          => 'left',
			'trigger'        => 'both',
			'icon_position'  => 'left',
			'badge_position' => 'right',
			'badge_color'    => '#e53935',
			'animation'       => 'fade',
		);
	}

	/**
	 * Get width options.
	 *
	 * @since 0.3.0
	 * @return array
	 */
	public function get_width_options() {
		return array( 'auto', 'container', 'full', 'custom' );
	}

	/**
	 * Get align options.
	 *
	 * @since 0.3.0
	 * @return array
	 */
	public function get_align_options() {
		return array( 'left', 'center', 'right' );
	}

	/**
	 * Get trigger options.
	 *
	 * @since 0.3.0
	 * @return array
	 */
	public function get_trigger_options() {
		return array( 'both', 'click', 'hover' );
	}

	/**
	 * Get icon position options.
	 *
	 * @since 0.3.0
	 * @return array
	 */
	public function get_icon_position_options() {
		return array( 'left', 'right', 'top' );
	}

	/**
	 * Get badge position options.
	 *
	 * @since 0.3.0
	 * @return array
	 */
	public function get_badge_position_options() {
		return array( 'left', 'right', 'top-left', 'top-right' );
	}

	/**
	 * Get animation options.
	 *
	 * @since 0.3.0
	 * @return array
	 */
	public function get_animation_options() {
		return array( 'none', 'fade', 'fade-up', 'fade-down', 'slide-up', 'slide-down', 'scale' );
	}

	/**
	 * Get nonce configuration.
	 *
	 * @since 0.3.0
	 * @return array
	 */
	public function get_nonce() {
		return array(
			'field'   => '_pmi_mm_nonce',
			'action'  => 'pmi_mm_save_menu_item',
		);
	}
}
