<?php
/**
 * PMI Mega Menu - Menu Fields
 *
 * @package PMI_Mega_Menu
 * @subpackage Components
 */

namespace PMI_Mega_Menu\Components;

use PMI_Mega_Menu\Config;

/**
 * Menu item fields handler.
 *
 * @since 0.3.0
 */
class Menu_Fields {

	/**
	 * Config instance.
	 *
	 * @since 0.3.0
	 * @var Config
	 */
	private $config;

	/**
	 * Constructor.
	 *
	 * @since 0.3.0
	 * @param Config $config Config instance.
	 */
	public function __construct( Config $config ) {
		$this->config = $config;
		add_action( 'wp_nav_menu_item_custom_fields', array( $this, 'render_fields' ), 10, 5 );
		add_action( 'wp_update_nav_menu_item', array( $this, 'save_fields' ), 10, 3 );
	}

	/**
	 * Get available icons.
	 *
	 * @since 0.3.0
	 * @return array
	 */
	public static function get_icons() {
		return apply_filters(
			'pmi_mm_available_icons',
			array(
				''                          => __( 'None', 'pmi-mega-menu' ),
				'dashicons-admin-home'      => 'admin-home',
				'dashicons-admin-site'      => 'admin-site',
				'dashicons-cart'            => 'cart',
				'dashicons-products'        => 'products',
				'dashicons-heart'           => 'heart',
				'dashicons-megaphone'       => 'megaphone',
				'dashicons-star-filled'     => 'star-filled',
				'dashicons-book'            => 'book',
				'dashicons-calendar'        => 'calendar',
				'dashicons-location'        => 'location',
				'dashicons-phone'           => 'phone',
				'dashicons-email'           => 'email',
				'dashicons-menu'            => 'menu',
			)
		);
	}

	/**
	 * Render menu item fields.
	 *
	 * @since 0.3.0
	 * @param int    $item_id Menu item ID.
	 * @param object $item    Menu item data object.
	 * @param int    $depth   Depth of menu item.
	 * @param array  $args    Menu item arguments.
	 * @param int    $id      Nav menu ID.
	 */
	public function render_fields( $item_id, $item, $depth, $args, $id ) {
		if ( ! current_user_can( 'edit_theme_options' ) || $depth !== 0 ) {
			return;
		}

		$meta_keys = $this->config->get_meta_keys();
		$defaults  = $this->config->get_defaults();

		$data = array(
			'enabled'       => (bool) get_post_meta( $item_id, $meta_keys['enabled'], true ),
			'panel_id'      => absint( get_post_meta( $item_id, $meta_keys['panel_id'], true ) ),
			'width'         => (string) get_post_meta( $item_id, $meta_keys['width'], true ),
			'custom_width'  => (string) get_post_meta( $item_id, $meta_keys['custom_width'], true ),
			'cols_desktop'  => absint( get_post_meta( $item_id, $meta_keys['cols_desktop'], true ) ),
			'cols_tablet'   => absint( get_post_meta( $item_id, $meta_keys['cols_tablet'], true ) ),
			'align'         => (string) get_post_meta( $item_id, $meta_keys['align'], true ),
			'trigger'       => (string) get_post_meta( $item_id, $meta_keys['trigger_desktop'], true ),
			'icon'          => (string) get_post_meta( $item_id, $meta_keys['icon'], true ),
			'icon_position' => (string) get_post_meta( $item_id, $meta_keys['icon_position'], true ),
			'badge'         => (string) get_post_meta( $item_id, $meta_keys['badge'], true ),
			'badge_color'   => (string) get_post_meta( $item_id, $meta_keys['badge_color'], true ),
			'badge_position' => (string) get_post_meta( $item_id, $meta_keys['badge_position'], true ),
			'image_id'      => absint( get_post_meta( $item_id, $meta_keys['image'], true ) ),
			'subtitle'      => (string) get_post_meta( $item_id, $meta_keys['subtitle'], true ),
			'animation'      => (string) get_post_meta( $item_id, $meta_keys['animation'], true ),
		);

		$data['width']         = $data['width'] ?: $defaults['width'];
		$data['cols_desktop']  = $this->sanitize_cols( $data['cols_desktop'], 2, 6, $defaults['cols_desktop'] );
		$data['cols_tablet']   = $this->sanitize_cols( $data['cols_tablet'], 1, 4, $defaults['cols_tablet'] );
		$data['align']         = $data['align'] ?: $defaults['align'];
		$data['trigger']       = $data['trigger'] ?: $defaults['trigger'];
		$data['icon_position'] = $data['icon_position'] ?: $defaults['icon_position'];
		$data['badge_position'] = $data['badge_position'] ?: $defaults['badge_position'];
		$data['animation']     = $data['animation'] ?: $defaults['animation'];
		$data['badge_color']    = $data['badge_color'] ?: $defaults['badge_color'];

		$panels = get_posts(
			array(
				'post_type'   => $this->config::CPT_PANEL,
				'post_status' => array( 'publish', 'draft' ),
				'numberposts' => 200,
				'orderby'     => 'title',
				'order'       => 'ASC',
			)
		);

		$nonce = $this->config->get_nonce();

		echo '<div class="pmi-mm-fields description-wide">';
		wp_nonce_field( $nonce['action'], $nonce['field'] );

		$this->render_enabled_field( $item_id, $data['enabled'] );
		$this->render_panel_field( $item_id, $data['panel_id'], $panels );
		$this->render_grid_fields( $item_id, $data );
		$this->render_icon_fields( $item_id, $data['icon'], $data['icon_position'] );
		$this->render_badge_fields( $item_id, $data['badge'], $data['badge_color'], $data['badge_position'] );
		$this->render_image_field( $item_id, $data['image_id'] );
		$this->render_subtitle_field( $item_id, $data['subtitle'] );
		$this->render_animation_field( $item_id, $data['animation'] );

		echo '</div>';
	}

	/**
	 * Render enabled checkbox.
	 *
	 * @since 0.3.0
	 * @param int  $item_id Menu item ID.
	 * @param bool $enabled Is mega menu enabled.
	 */
	private function render_enabled_field( $item_id, $enabled ) {
		echo '<p class="field-pmi-mm-enabled description description-wide">';
		echo '<label for="edit-menu-item-pmi-mm-enabled-' . esc_attr( $item_id ) . '">';
		echo '<input type="checkbox" id="edit-menu-item-pmi-mm-enabled-' . esc_attr( $item_id ) . '" ';
		echo 'name="menu-item-pmi-mm-enabled[' . esc_attr( $item_id ) . ']" value="1" ';
		echo checked( $enabled, true, false ) . ' /> ';
		echo esc_html__( 'Enable Mega Menu', 'pmi-mega-menu' );
		echo '</label>';
		echo '</p>';
	}

	/**
	 * Render panel select.
	 *
	 * @since 0.3.0
	 */
	private function render_panel_field( $item_id, $panel_id, $panels ) {
		echo '<p class="field-pmi-mm-panel description description-wide">';
		echo '<label for="edit-menu-item-pmi-mm-panel-' . esc_attr( $item_id ) . '">';
		echo esc_html__( 'Mega Menu Panel', 'pmi-mega-menu' ) . '<br />';
		echo '<select id="edit-menu-item-pmi-mm-panel-' . esc_attr( $item_id ) . '" class="widefat" ';
		echo 'name="menu-item-pmi-mm-panel[' . esc_attr( $item_id ) . ']">';
		echo '<option value="0">' . esc_html__( 'Select a panel', 'pmi-mega-menu' ) . '</option>';

		foreach ( $panels as $panel ) {
			$pid   = (int) $panel->ID;
			$label = $panel->post_title ? $panel->post_title : ( '#' . $pid );
			$status = $panel->post_status === 'publish' ? '' : ' (' . esc_html__( 'draft', 'pmi-mega-menu' ) . ')';

			echo '<option value="' . esc_attr( $pid ) . '" ' . selected( $panel_id, $pid, false ) . '>';
			echo esc_html( $label . $status );
			echo '</option>';
		}

		echo '</select></label>';

		$new_url = admin_url( 'post-new.php?post_type=' . $this->config::CPT_PANEL );

		if ( $panel_id ) {
			$edit_url = admin_url( 'post.php?post=' . $panel_id . '&action=edit' );
			echo '<span class="pmi-mm-panel-actions">';
			echo '<a class="button" target="_blank" href="' . esc_url( $edit_url ) . '">' . esc_html__( 'Edit panel', 'pmi-mega-menu' ) . '</a> ';
			echo '<a class="button" target="_blank" href="' . esc_url( $new_url ) . '">' . esc_html__( 'Create new', 'pmi-mega-menu' ) . '</a>';
			echo '</span>';
		} else {
			echo '<span class="pmi-mm-panel-actions">';
			echo '<a class="button" target="_blank" href="' . esc_url( $new_url ) . '">' . esc_html__( 'Create panel', 'pmi-mega-menu' ) . '</a>';
			echo '</span>';
		}

		echo '</p>';
	}

	/**
	 * Render grid settings fields.
	 *
	 * @since 0.3.0
	 */
	private function render_grid_fields( $item_id, $data ) {
		echo '<div class="pmi-mm-grid">';

		$this->render_select_field( $item_id, 'width', $data['width'], $this->config->get_width_options(), __( 'Width', 'pmi-mega-menu' ) );
		$this->render_input_field( $item_id, 'custom-width', $data['custom_width'], __( 'Custom width (e.g. 980px)', 'pmi-mega-menu' ) );
		$this->render_number_field( $item_id, 'cols-desktop', $data['cols_desktop'], 2, 6, __( 'Columns (desktop)', 'pmi-mega-menu' ) );
		$this->render_number_field( $item_id, 'cols-tablet', $data['cols_tablet'], 1, 4, __( 'Columns (tablet)', 'pmi-mega-menu' ) );
		$this->render_select_field( $item_id, 'align', $data['align'], $this->config->get_align_options(), __( 'Align', 'pmi-mega-menu' ) );
		$this->render_select_field( $item_id, 'trigger-desktop', $data['trigger'], $this->config->get_trigger_options(), __( 'Desktop trigger', 'pmi-mega-menu' ) );

		echo '</div>';
	}

	/**
	 * Render icon fields.
	 *
	 * @since 0.3.0
	 */
	private function render_icon_fields( $item_id, $icon, $icon_position ) {
		echo '<div class="pmi-mm-grid pmi-mm-icon-grid">';

		echo '<p class="field-pmi-mm-icon description">';
		echo '<label>' . esc_html__( 'Icon', 'pmi-mega-menu' ) . '<br />';
		echo '<select class="widefat" name="menu-item-pmi-mm-icon[' . esc_attr( $item_id ) . ']">';
		foreach ( self::get_icons() as $icon_class => $icon_name ) {
			echo '<option value="' . esc_attr( $icon_class ) . '" ' . selected( $icon, $icon_class, false ) . '>';
			echo esc_html( $icon_name );
			echo '</option>';
		}
		echo '</select></label></p>';

		$this->render_select_field( $item_id, 'icon-position', $icon_position, $this->config->get_icon_position_options(), __( 'Icon position', 'pmi-mega-menu' ) );

		echo '</div>';
	}

	/**
	 * Render badge fields.
	 *
	 * @since 0.3.0
	 */
	private function render_badge_fields( $item_id, $badge, $badge_color, $badge_position ) {
		echo '<div class="pmi-mm-grid pmi-mm-badge-grid">';

		$this->render_input_field( $item_id, 'badge', $badge, __( 'Badge text', 'pmi-mega-menu' ), 'e.g. New!' );
		$this->render_color_field( $item_id, 'badge-color', $badge_color );
		$this->render_select_field( $item_id, 'badge-position', $badge_position, $this->config->get_badge_position_options(), __( 'Badge position', 'pmi-mega-menu' ) );

		echo '</div>';
	}

	/**
	 * Render image field.
	 *
	 * @since 0.3.0
	 */
	private function render_image_field( $item_id, $image_id ) {
		echo '<p class="field-pmi-mm-image description description-wide">';
		echo '<label>' . esc_html__( 'Featured image', 'pmi-mega-menu' ) . '<br />';
		echo '<input type="hidden" name="menu-item-pmi-mm-image[' . esc_attr( $item_id ) . ']" ';
		echo 'value="' . esc_attr( $image_id ) . '" class="pmi-mm-image-id" />';
		echo '<div class="pmi-mm-image-preview">';

		if ( $image_id ) {
			$image_url = wp_get_attachment_image_url( $image_id, 'medium' );
			if ( $image_url ) {
				echo '<img src="' . esc_url( $image_url ) . '" alt="" />';
				echo '<button type="button" class="button pmi-mm-remove-image">' . esc_html__( 'Remove', 'pmi-mega-menu' ) . '</button>';
			}
		} else {
			echo '<button type="button" class="button pmi-mm-upload-image">' . esc_html__( 'Upload image', 'pmi-mega-menu' ) . '</button>';
		}

		echo '</div></label></p>';
	}

	/**
	 * Render subtitle field.
	 *
	 * @since 0.3.0
	 */
	private function render_subtitle_field( $item_id, $subtitle ) {
		$this->render_input_field( $item_id, 'subtitle', $subtitle, __( 'Subtitle', 'pmi-mega-menu' ), 'e.g. View all products' );
	}

	/**
	 * Render animation field.
	 *
	 * @since 0.3.0
	 */
	private function render_animation_field( $item_id, $animation ) {
		$this->render_select_field( $item_id, 'animation', $animation, $this->config->get_animation_options(), __( 'Opening animation', 'pmi-mega-menu' ) );
	}

	/**
	 * Render a select field.
	 *
	 * @since 0.3.0
	 */
	private function render_select_field( $item_id, $name, $value, $options, $label ) {
		echo '<p class="field-pmi-mm-' . esc_attr( $name ) . ' description">';
		echo '<label>' . esc_html( $label ) . '<br />';
		echo '<select class="widefat" name="menu-item-pmi-mm-' . esc_attr( $name ) . '[' . esc_attr( $item_id ) . ']">';
		foreach ( $options as $opt ) {
			echo '<option value="' . esc_attr( $opt ) . '" ' . selected( $value, $opt, false ) . '>' . esc_html( $opt ) . '</option>';
		}
		echo '</select></label></p>';
	}

	/**
	 * Render an input field.
	 *
	 * @since 0.3.0
	 */
	private function render_input_field( $item_id, $name, $value, $label, $placeholder = '' ) {
		$placeholder_attr = $placeholder ? ' placeholder="' . esc_attr( $placeholder ) . '"' : '';
		echo '<p class="field-pmi-mm-' . esc_attr( $name ) . ' description">';
		echo '<label>' . esc_html( $label ) . '<br />';
		echo '<input class="widefat" type="text" name="menu-item-pmi-mm-' . esc_attr( $name ) . '[' . esc_attr( $item_id ) . ']" ';
		echo 'value="' . esc_attr( $value ) . '"' . $placeholder_attr . ' /></label></p>';
	}

	/**
	 * Render a number field.
	 *
	 * @since 0.3.0
	 */
	private function render_number_field( $item_id, $name, $value, $min, $max, $label ) {
		echo '<p class="field-pmi-mm-' . esc_attr( $name ) . ' description">';
		echo '<label>' . esc_html( $label ) . '<br />';
		echo '<input class="widefat" type="number" min="' . esc_attr( $min ) . '" max="' . esc_attr( $max ) . '" ';
		echo 'name="menu-item-pmi-mm-' . esc_attr( $name ) . '[' . esc_attr( $item_id ) . ']" ';
		echo 'value="' . esc_attr( $value ) . '" /></label></p>';
	}

	/**
	 * Render a color field.
	 *
	 * @since 0.3.0
	 */
	private function render_color_field( $item_id, $name, $value ) {
		echo '<p class="field-pmi-mm-' . esc_attr( $name ) . ' description">';
		echo '<label>' . esc_html__( 'Badge color', 'pmi-mega-menu' ) . '<br />';
		echo '<input class="pmi-mm-color-picker" type="text" name="menu-item-pmi-mm-' . esc_attr( $name ) . '[' . esc_attr( $item_id ) . ']" ';
		echo 'value="' . esc_attr( $value ) . '" data-default-color="#e53935" /></label></p>';
	}

	/**
	 * Sanitize column value.
	 *
	 * @since 0.3.0
	 * @param int    $value Column value.
	 * @param int    $min   Minimum value.
	 * @param int    $max   Maximum value.
	 * @param int    $default Default value.
	 * @return int
	 */
	private function sanitize_cols( $value, $min, $max, $default ) {
		$value = absint( $value );
		return ( $value >= $min && $value <= $max ) ? $value : $default;
	}

	/**
	 * Save menu item fields.
	 *
	 * @since 0.3.0
	 * @param int $menu_id         Menu ID.
	 * @param int $menu_item_db_id Menu item DB ID.
	 * @param array $args          Menu item arguments.
	 */
	public function save_fields( $menu_id, $menu_item_db_id, $args ) {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}

		$nonce = $this->config->get_nonce();

		if ( ! isset( $_POST[ $nonce['field'] ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $nonce['field'] ] ) ), $nonce['action'] ) ) {
			return;
		}

		$id = (int) $menu_item_db_id;
		$meta_keys = $this->config->get_meta_keys();
		$defaults  = $this->config->get_defaults();

		update_post_meta( $id, $meta_keys['enabled'], isset( $_POST['menu-item-pmi-mm-enabled'][ $id ] ) ? 1 : 0 );

		$this->save_meta( $id, 'panel_id', 'menu-item-pmi-mm-panel', 'absint', 0 );
		$this->save_meta( $id, $meta_keys['width'], 'menu-item-pmi-mm-width', 'sanitize_text_field', $defaults['width'] );
		$this->save_meta( $id, $meta_keys['custom_width'], 'menu-item-pmi-mm-custom-width', 'sanitize_text_field', '' );
		$this->save_meta( $id, $meta_keys['cols_desktop'], 'menu-item-pmi-mm-cols-desktop', 'absint', $defaults['cols_desktop'] );
		$this->save_meta( $id, $meta_keys['cols_tablet'], 'menu-item-pmi-mm-cols-tablet', 'absint', $defaults['cols_tablet'] );
		$this->save_meta( $id, $meta_keys['align'], 'menu-item-pmi-mm-align', 'sanitize_text_field', $defaults['align'] );
		$this->save_meta( $id, $meta_keys['trigger_desktop'], 'menu-item-pmi-mm-trigger-desktop', 'sanitize_text_field', $defaults['trigger'] );
		$this->save_meta( $id, $meta_keys['icon'], 'menu-item-pmi-mm-icon', 'sanitize_text_field', '' );
		$this->save_meta( $id, $meta_keys['icon_position'], 'menu-item-pmi-mm-icon-position', 'sanitize_text_field', $defaults['icon_position'] );
		$this->save_meta( $id, $meta_keys['badge'], 'menu-item-pmi-mm-badge', 'sanitize_text_field', '' );
		$this->save_meta( $id, $meta_keys['badge_color'], 'menu-item-pmi-mm-badge-color', 'sanitize_hex_color', $defaults['badge_color'] );
		$this->save_meta( $id, $meta_keys['badge_position'], 'menu-item-pmi-mm-badge-position', 'sanitize_text_field', $defaults['badge_position'] );
		$this->save_meta( $id, $meta_keys['image'], 'menu-item-pmi-mm-image', 'absint', 0 );
		$this->save_meta( $id, $meta_keys['subtitle'], 'menu-item-pmi-mm-subtitle', 'sanitize_text_field', '' );
		$this->save_meta( $id, $meta_keys['animation'], 'menu-item-pmi-mm-animation', 'sanitize_text_field', $defaults['animation'] );
	}

	/**
	 * Save a meta field.
	 *
	 * @since 0.3.0
	 */
	private function save_meta( $id, $meta_key, $post_key, $sanitize_callback, $default ) {
		$value = isset( $_POST[ $post_key ][ $id ] ) ? call_user_func( $sanitize_callback, wp_unslash( $_POST[ $post_key ][ $id ] ) ) : $default;
		update_post_meta( $id, $meta_key, $value );
	}
}
