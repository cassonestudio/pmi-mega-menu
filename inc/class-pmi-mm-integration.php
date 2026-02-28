<?php
/**
 * PMI Mega Menu - Integration Class
 *
 * @package PMI_Mega_Menu
 * @subpackage Includes
 */

/**
 * WordPress menu integration handler.
 *
 * @since 0.2.0
 */
class PMI_MM_Integration {

	/**
	 * Panel render instance.
	 *
	 * @since 0.2.0
	 * @var PMI_MM_Panel_Render
	 */
	private $panel_render;

	/**
	 * Constructor.
	 *
	 * @since 0.2.0
	 * @param PMI_MM_Panel_Render $panel_render Panel render instance.
	 */
	public function __construct( $panel_render ) {
		$this->panel_render = $panel_render;

		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

		add_filter( 'walker_nav_menu_start_el', array( $this, 'inject_panel_markup' ), 10, 4 );
	}

	/**
	 * Enqueue frontend assets.
	 *
	 * @since 0.2.0
	 */
	public function enqueue_assets() {
		$has_mega_menu = $this->check_has_mega_menu();

		if ( ! $has_mega_menu ) {
			return;
		}

		wp_enqueue_style( 'pmi-mega-menu', PMI_MM_URI . 'assets/css/mega-menu.css', array(), PMI_MM_VERSION );
		wp_enqueue_script( 'pmi-mega-menu', PMI_MM_URI . 'assets/js/mega-menu.js', array(), PMI_MM_VERSION, true );

		$this->enqueue_theme_skin();
		$this->localize_script();
	}

	/**
	 * Check if current theme has mega menu items.
	 *
	 * @since 0.2.0
	 * @return bool
	 */
	private function check_has_mega_menu() {
		$menus = get_registered_nav_menus();

		if ( empty( $menus ) ) {
			return false;
		}

		foreach ( $menus as $location => $description ) {
			$menu = wp_get_nav_menu_object( $location );

			if ( ! $menu ) {
				continue;
			}

			$items = wp_get_nav_menu_items( $menu->term_id, array( 'meta_key' => PMI_MM_META_ENABLED, 'meta_value' => 1 ) );

			if ( ! empty( $items ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Enqueue theme-specific skin if available.
	 *
	 * @since 0.2.0
	 */
	private function enqueue_theme_skin() {
		$theme         = wp_get_theme();
		$stylesheet    = $theme ? $theme->get_stylesheet() : '';
		$template      = $theme ? $theme->get_template() : '';

		$skin_file = 'skins/site-' . sanitize_file_name( $stylesheet ) . '.css';

		if ( file_exists( PMI_MM_DIR . 'assets/css/' . $skin_file ) ) {
			wp_enqueue_style(
				'pmi-mega-menu-skin',
				PMI_MM_URI . 'assets/css/' . $skin_file,
				array( 'pmi-mega-menu' ),
				PMI_MM_VERSION
			);
		}

		do_action( 'pmi_mm_enqueue_skin', $stylesheet, $template );
	}

	/**
	 * Localize script with settings.
	 *
	 * @since 0.2.0
	 */
	private function localize_script() {
		$settings = apply_filters(
			'pmi_mm_script_settings',
			array(
				'closeOnEsc'        => true,
				'closeOnClickOutside' => true,
				'animationDuration' => 300,
				'animationEasing'   => 'ease',
			)
		);

		wp_localize_script( 'pmi-mega-menu', 'pmiMegaMenu', $settings );
	}

	/**
	 * Enqueue admin assets.
	 *
	 * @since 0.2.0
	 * @param string $hook Admin page hook.
	 */
	public function enqueue_admin_assets( $hook ) {
		if ( 'nav-menus.php' !== $hook ) {
			return;
		}

		wp_enqueue_style( 'pmi-mega-menu-admin', PMI_MM_URI . 'assets/css/admin.css', array(), PMI_MM_VERSION );
		wp_enqueue_media();
	}

	/**
	 * Inject mega menu panel markup.
	 *
	 * @since 0.2.0
	 * @param string $item_output Menu item output.
	 * @param object $item        Menu item object.
	 * @param int    $depth       Depth of menu item.
	 * @param array  $args        Menu arguments.
	 * @return string
	 */
	public function inject_panel_markup( $item_output, $item, $depth, $args ) {
		if ( $depth !== 0 ) {
			return $item_output;
		}

		$enabled = (bool) get_post_meta( $item->ID, PMI_MM_META_ENABLED, true );

		if ( ! $enabled ) {
			return $item_output;
		}

		$panel_id = absint( get_post_meta( $item->ID, PMI_MM_META_PANEL_ID, true ) );

		if ( ! $panel_id ) {
			return $item_output;
		}

		$settings = $this->get_menu_item_settings( $item->ID );
		$panel_html = $this->panel_render->get_panel_html( $panel_id );

		if ( '' === $panel_html ) {
			return $item_output;
		}

		$markup = $this->build_panel_markup( $item, $settings, $panel_html );

		$item_output = apply_filters( 'pmi_mm_item_output', $markup, $item, $depth, $args );

		return $item_output;
	}

	/**
	 * Get menu item settings.
	 *
	 * @since 0.2.0
	 * @param int $item_id Menu item ID.
	 * @return array
	 */
	private function get_menu_item_settings( $item_id ) {
		$settings = array(
			'width'          => (string) get_post_meta( $item_id, PMI_MM_META_WIDTH, true ),
			'custom_width'   => (string) get_post_meta( $item_id, PMI_MM_META_CUSTOM_WIDTH, true ),
			'cols_desktop'   => absint( get_post_meta( $item_id, PMI_MM_META_COLS_DESKTOP, true ) ),
			'cols_tablet'    => absint( get_post_meta( $item_id, PMI_MM_META_COLS_TABLET, true ) ),
			'align'          => (string) get_post_meta( $item_id, PMI_MM_META_ALIGN, true ),
			'trigger'        => (string) get_post_meta( $item_id, PMI_MM_META_TRIGGER_DESKTOP, true ),
			'icon'           => (string) get_post_meta( $item_id, PMI_MM_META_ICON, true ),
			'icon_position'  => (string) get_post_meta( $item_id, PMI_MM_META_ICON_POSITION, true ),
			'badge'          => (string) get_post_meta( $item_id, PMI_MM_META_BADGE, true ),
			'badge_color'    => (string) get_post_meta( $item_id, PMI_MM_META_BADGE_COLOR, true ),
			'badge_position' => (string) get_post_meta( $item_id, PMI_MM_META_BADGE_POSITION, true ),
			'image_id'       => absint( get_post_meta( $item_id, PMI_MM_META_IMAGE, true ) ),
			'subtitle'       => (string) get_post_meta( $item_id, PMI_MM_META_SUBTITLE, true ),
			'animation'      => (string) get_post_meta( $item_id, PMI_MM_META_ANIMATION, true ),
		);

		$settings['width']          = $settings['width'] ?: PMI_MM_DEFAULT_WIDTH;
		$settings['cols_desktop']    = ( $settings['cols_desktop'] >= 2 && $settings['cols_desktop'] <= 6 ) ? $settings['cols_desktop'] : PMI_MM_DEFAULT_COLS_DESKTOP;
		$settings['cols_tablet']     = ( $settings['cols_tablet'] >= 1 && $settings['cols_tablet'] <= 4 ) ? $settings['cols_tablet'] : PMI_MM_DEFAULT_COLS_TABLET;
		$settings['align']           = $settings['align'] ?: PMI_MM_DEFAULT_ALIGN;
		$settings['trigger']         = $settings['trigger'] ?: PMI_MM_DEFAULT_TRIGGER;
		$settings['icon_position']   = $settings['icon_position'] ?: PMI_MM_DEFAULT_ICON_POSITION;
		$settings['badge_position']  = $settings['badge_position'] ?: PMI_MM_DEFAULT_BADGE_POSITION;
		$settings['animation']       = $settings['animation'] ?: PMI_MM_DEFAULT_ANIMATION;
		$settings['badge_color']      = $settings['badge_color'] ?: '#e53935';

		return apply_filters( 'pmi_mm_item_settings', $settings, $item_id );
	}

	/**
	 * Build panel markup.
	 *
	 * @since 0.2.0
	 * @param object $item       Menu item object.
	 * @param array  $settings  Menu item settings.
	 * @param string $panel_html Panel HTML content.
	 * @return string
	 */
	private function build_panel_markup( $item, $settings, $panel_html ) {
		$submenu_id = 'pmi-mm-submenu-' . (int) $item->ID;

		$classes = $this->build_item_classes( $settings );

		$style_attr = $this->build_style_attribute( $settings );

		$toggle_button = $this->build_toggle_button( $item, $submenu_id );

		$rich_content = $this->build_rich_content( $settings );

		$submenu = $this->build_submenu( $submenu_id, $settings, $panel_html );

		$item_output = '<span class="' . esc_attr( implode( ' ', $classes ) ) . '">';
		$item_output .= $rich_content;
		$item_output .= $toggle_button;
		$item_output .= $submenu;
		$item_output .= '</span>';

		return $item_output;
	}

	/**
	 * Build item classes.
	 *
	 * @since 0.2.0
	 * @param array $settings Menu item settings.
	 * @return array
	 */
	private function build_item_classes( $settings ) {
		$classes = array(
			'pmi-mm-item',
			'pmi-mm-enabled',
			'pmi-mm-width-' . sanitize_html_class( $settings['width'] ),
			'pmi-mm-align-' . sanitize_html_class( $settings['align'] ),
			'pmi-mm-trigger-' . sanitize_html_class( $settings['trigger'] ),
			'pmi-mm-icon-' . sanitize_html_class( $settings['icon_position'] ),
			'pmi-mm-badge-' . sanitize_html_class( $settings['badge_position'] ),
			'pmi-mm-animation-' . sanitize_html_class( $settings['animation'] ),
		);

		if ( ! empty( $settings['icon'] ) ) {
			$classes[] = 'pmi-mm-has-icon';
		}

		if ( ! empty( $settings['badge'] ) ) {
			$classes[] = 'pmi-mm-has-badge';
		}

		if ( ! empty( $settings['image_id'] ) ) {
			$classes[] = 'pmi-mm-has-image';
		}

		if ( ! empty( $settings['subtitle'] ) ) {
			$classes[] = 'pmi-mm-has-subtitle';
		}

		return apply_filters( 'pmi_mm_item_classes', $classes );
	}

	/**
	 * Build style attribute.
	 *
	 * @since 0.2.0
	 * @param array $settings Menu item settings.
	 * @return string
	 */
	private function build_style_attribute( $settings ) {
		$styles = array();

		if ( 'custom' === $settings['width'] && ! empty( $settings['custom_width'] ) ) {
			$styles[] = '--pmi-mm-custom-width:' . esc_attr( $settings['custom_width'] ) . ';';
		}

		if ( ! empty( $settings['badge_color'] ) ) {
			$styles[] = '--pmi-mm-badge-color:' . esc_attr( $settings['badge_color'] ) . ';';
		}

		if ( empty( $styles ) ) {
			return '';
		}

		return ' style="' . implode( '', $styles ) . '"';
	}

	/**
	 * Build toggle button.
	 *
	 * @since 0.2.0
	 * @param object $item       Menu item object.
	 * @param string $submenu_id Submenu ID.
	 * @return string
	 */
	private function build_toggle_button( $item, $submenu_id ) {
		$label = sprintf(
			/* translators: %s: Menu item title */
			__( 'Open submenu: %s', 'pmi-mega-menu' ),
			$item->title
		);

		return '<button type="button" class="pmi-mm-toggle" aria-expanded="false" aria-controls="' . esc_attr( $submenu_id ) . '" aria-label="' . esc_attr( $label ) . '"></button>';
	}

	/**
	 * Build rich content (icon, badge, image, subtitle).
	 *
	 * @since 0.2.0
	 * @param array $settings Menu item settings.
	 * @return string
	 */
	private function build_rich_content( $settings ) {
		$content = '';

		if ( ! empty( $settings['icon'] ) ) {
			$content .= '<i class="pmi-mm-icon ' . esc_attr( $settings['icon'] ) . '"></i>';
		}

		if ( ! empty( $settings['badge'] ) ) {
			$content .= '<span class="pmi-mm-badge">' . esc_html( $settings['badge'] ) . '</span>';
		}

		if ( ! empty( $settings['image_id'] ) ) {
			$image_url = wp_get_attachment_image_url( $settings['image_id'], 'medium' );
			if ( $image_url ) {
				$content .= '<img class="pmi-mm-image" src="' . esc_url( $image_url ) . '" alt="" />';
			}
		}

		return $content;
	}

	/**
	 * Build submenu container.
	 *
	 * @since 0.2.0
	 * @param string $submenu_id Submenu ID.
	 * @param array  $settings   Menu item settings.
	 * @param string $panel_html Panel HTML content.
	 * @return string
	 */
	private function build_submenu( $submenu_id, $settings, $panel_html ) {
		$style_attr = $this->build_style_attribute( $settings );

		$submenu  = '<div id="' . esc_attr( $submenu_id ) . '" class="pmi-mm-submenu" hidden' . $style_attr;
		$submenu .= ' data-cols-desktop="' . esc_attr( (string) $settings['cols_desktop'] ) . '"';
		$submenu .= ' data-cols-tablet="' . esc_attr( (string) $settings['cols_tablet'] ) . '"';
		$submenu .= '>';
		$submenu .= '<div class="pmi-mm-inner">';
		$submenu .= $panel_html;
		$submenu .= '</div>';
		$submenu .= '</div>';

		return $submenu;
	}
}
