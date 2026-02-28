<?php
/**
 * PMI Mega Menu - Menu Fields Class
 *
 * @package PMI_Mega_Menu
 * @subpackage Includes
 */

/**
 * Menu item fields handler.
 *
 * @since 0.2.0
 */
class PMI_MM_Menu_Fields {

	/**
	 * Constructor.
	 *
	 * @since 0.2.0
	 */
	public function __construct() {
		add_action( 'wp_nav_menu_item_custom_fields', array( $this, 'render_fields' ), 10, 5 );
		add_action( 'wp_update_nav_menu_item', array( $this, 'save_fields' ), 10, 3 );
	}

	/**
	 * Get available dashicons.
	 *
	 * @since 0.2.0
	 * @return array
	 */
	public static function get_dashicons() {
		return apply_filters(
			'pmi_mm_available_icons',
			array(
				''                          => __( 'None', 'pmi-mega-menu' ),
				'dashicons-admin-home'      => 'admin-home',
				'dashicons-admin-site'      => 'admin-site',
				'dashicons-admin-media'     => 'admin-media',
				'dashicons-admin-page'      => 'admin-page',
				'dashicons-admin-comments'  => 'admin-comments',
				'dashicons-admin-appearance'=> 'admin-appearance',
				'dashicons-admin-plugins'  => 'admin-plugins',
				'dashicons-admin-users'     => 'admin-users',
				'dashicons-admin-tools'     => 'admin-tools',
				'dashicons-admin-settings'  => 'admin-settings',
				'dashicons-admin-network'   => 'admin-network',
				'dashicons-admin-generic'   => 'admin-generic',
				'dashicons-cart'            => 'cart',
				'dashicons-cart-alt'        => 'cart-alt',
				'dashicons-products'        => 'products',
				'dashicons-tickets'        => 'tickets',
				'dashicons-heart'           => 'heart',
				'dashicons-megaphone'       => 'megaphone',
				'dashicons-star-filled'     => 'star-filled',
				'dashicons-star-empty'      => 'star-empty',
				'dashicons-book'            => 'book',
				'dashicons-book-alt'        => 'book-alt',
				'dashicons-graduation'      => 'graduation',
				'dashicons-awards'          => 'awards',
				'dashicons-store'           => 'store',
				'dashicons-money'           => 'money',
				'dashicons-money-alt'       => 'money-alt',
				'dashicons-email'           => 'email',
				'dashicons-email-alt'       => 'email-alt',
				'dashicons-businessperson'   => 'businessperson',
				'dashicons-businessman'      => 'businessman',
				'dashicons-id'              => 'id',
				'dashicons-id-alt'          => 'id-alt',
				'dashicons-download'        => 'download',
				'dashicons-upload'         => 'upload',
				'dashicons-calendar'        => 'calendar',
				'dashicons-calendar-alt'    => 'calendar-alt',
				'dashicons-location'        => 'location',
				'dashicons-location-alt'    => 'location-alt',
				'dashicons-phone'           => 'phone',
				'dashicons-menu'            => 'menu',
				'dashicons-admin-menu'      => 'admin-menu',
				'dashicons-arrow-up'        => 'arrow-up',
				'dashicons-arrow-down'      => 'arrow-down',
				'dashicons-arrow-left'      => 'arrow-left',
				'dashicons-arrow-right'     => 'arrow-right',
				'dashicons-arrow-up-alt'    => 'arrow-up-alt',
				'dashicons-arrow-down-alt'  => 'arrow-down-alt',
				'dashicons-arrow-left-alt'  => 'arrow-left-alt',
				'dashicons-arrow-right-alt' => 'arrow-right-alt',
			)
		);
	}

	/**
	 * Render menu item fields.
	 *
	 * @since 0.2.0
	 * @param int    $item_id Menu item ID.
	 * @param object $item    Menu item data object.
	 * @param int    $depth   Depth of menu item.
	 * @param array  $args    Menu item arguments.
	 * @param int    $id      Nav menu ID.
	 */
	public function render_fields( $item_id, $item, $depth, $args, $id ) {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}

		if ( $depth !== 0 ) {
			return;
		}

		$enabled         = (bool) get_post_meta( $item_id, PMI_MM_META_ENABLED, true );
		$panel_id        = absint( get_post_meta( $item_id, PMI_MM_META_PANEL_ID, true ) );
		$width           = (string) get_post_meta( $item_id, PMI_MM_META_WIDTH, true );
		$custom_width    = (string) get_post_meta( $item_id, PMI_MM_META_CUSTOM_WIDTH, true );
		$cols_desktop    = absint( get_post_meta( $item_id, PMI_MM_META_COLS_DESKTOP, true ) );
		$cols_tablet     = absint( get_post_meta( $item_id, PMI_MM_META_COLS_TABLET, true ) );
		$align           = (string) get_post_meta( $item_id, PMI_MM_META_ALIGN, true );
		$trigger         = (string) get_post_meta( $item_id, PMI_MM_META_TRIGGER_DESKTOP, true );
		$icon            = (string) get_post_meta( $item_id, PMI_MM_META_ICON, true );
		$icon_position   = (string) get_post_meta( $item_id, PMI_MM_META_ICON_POSITION, true );
		$badge           = (string) get_post_meta( $item_id, PMI_MM_META_BADGE, true );
		$badge_color     = (string) get_post_meta( $item_id, PMI_MM_META_BADGE_COLOR, true );
		$badge_position  = (string) get_post_meta( $item_id, PMI_MM_META_BADGE_POSITION, true );
		$image_id        = absint( get_post_meta( $item_id, PMI_MM_META_IMAGE, true ) );
		$subtitle        = (string) get_post_meta( $item_id, PMI_MM_META_SUBTITLE, true );
		$animation       = (string) get_post_meta( $item_id, PMI_MM_META_ANIMATION, true );

		$width          = $width ?: PMI_MM_DEFAULT_WIDTH;
		$cols_desktop   = ( $cols_desktop >= 2 && $cols_desktop <= 6 ) ? $cols_desktop : PMI_MM_DEFAULT_COLS_DESKTOP;
		$cols_tablet    = ( $cols_tablet >= 1 && $cols_tablet <= 4 ) ? $cols_tablet : PMI_MM_DEFAULT_COLS_TABLET;
		$align          = $align ?: PMI_MM_DEFAULT_ALIGN;
		$trigger        = $trigger ?: PMI_MM_DEFAULT_TRIGGER;
		$icon_position  = $icon_position ?: PMI_MM_DEFAULT_ICON_POSITION;
		$badge_position = $badge_position ?: PMI_MM_DEFAULT_BADGE_POSITION;
		$animation     = $animation ?: PMI_MM_DEFAULT_ANIMATION;
		$badge_color    = $badge_color ?: '#e53935';

		$panels = get_posts(
			array(
				'post_type'   => PMI_MM_PANEL_POST_TYPE,
				'post_status' => array( 'publish', 'draft' ),
				'numberposts' => 200,
				'orderby'     => 'title',
				'order'       => 'ASC',
			)
		);

		echo '<div class="pmi-mm-fields description-wide">';

		wp_nonce_field( PMI_MM_NONCE_ACTION, PMI_MM_NONCE_FIELD );

		$this->render_field_enabled( $item_id, $enabled );
		$this->render_field_panel( $item_id, $panel_id, $panels );
		$this->render_field_grid( $item_id, $width, $custom_width, $cols_desktop, $cols_tablet, $align, $trigger );
		$this->render_field_icon( $item_id, $icon, $icon_position );
		$this->render_field_badge( $item_id, $badge, $badge_color, $badge_position );
		$this->render_field_image( $item_id, $image_id );
		$this->render_field_subtitle( $item_id, $subtitle );
		$this->render_field_animation( $item_id, $animation );

		echo '</div>';
	}

	/**
	 * Render enabled checkbox.
	 *
	 * @since 0.2.0
	 * @param int $item_id Menu item ID.
	 * @param bool $enabled Is mega menu enabled.
	 */
	private function render_field_enabled( $item_id, $enabled ) {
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
	 * @since 0.2.0
	 * @param int   $item_id Menu item ID.
	 * @param int   $panel_id Selected panel ID.
	 * @param array $panels Available panels.
	 */
	private function render_field_panel( $item_id, $panel_id, $panels ) {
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

		echo '</select>';
		echo '</label>';

		$new_url = admin_url( 'post-new.php?post_type=' . PMI_MM_PANEL_POST_TYPE );

		if ( $panel_id ) {
			$edit_url = admin_url( 'post.php?post=' . $panel_id . '&action=edit' );
			echo '<span class="pmi-mm-panel-actions">';
			echo '<a class="button" target="_blank" rel="noopener noreferrer" href="' . esc_url( $edit_url ) . '">';
			echo esc_html__( 'Edit panel', 'pmi-mega-menu' ) . '</a> ';
			echo '<a class="button" target="_blank" rel="noopener noreferrer" href="' . esc_url( $new_url ) . '">';
			echo esc_html__( 'Create new', 'pmi-mega-menu' ) . '</a>';
			echo '</span>';
		} else {
			echo '<span class="pmi-mm-panel-actions">';
			echo '<a class="button" target="_blank" rel="noopener noreferrer" href="' . esc_url( $new_url ) . '">';
			echo esc_html__( 'Create panel', 'pmi-mega-menu' ) . '</a>';
			echo '</span>';
		}

		echo '</p>';
	}

	/**
	 * Render grid settings.
	 *
	 * @since 0.2.0
	 * @param int    $item_id      Menu item ID.
	 * @param string $width        Width option.
	 * @param string $custom_width Custom width value.
	 * @param int    $cols_desktop Desktop columns.
	 * @param int    $cols_tablet  Tablet columns.
	 * @param string $align        Alignment.
	 * @param string $trigger      Trigger type.
	 */
	private function render_field_grid( $item_id, $width, $custom_width, $cols_desktop, $cols_tablet, $align, $trigger ) {
		echo '<div class="pmi-mm-grid">';

		echo '<p class="field-pmi-mm-width description">';
		echo '<label>' . esc_html__( 'Width', 'pmi-mega-menu' ) . '<br />';
		echo '<select class="widefat" name="menu-item-pmi-mm-width[' . esc_attr( $item_id ) . ']">';
		foreach ( PMI_MM_WIDTH_OPTIONS as $opt ) {
			echo '<option value="' . esc_attr( $opt ) . '" ' . selected( $width, $opt, false ) . '>' . esc_html( $opt ) . '</option>';
		}
		echo '</select>';
		echo '</label>';
		echo '</p>';

		echo '<p class="field-pmi-mm-custom-width description">';
		echo '<label>' . esc_html__( 'Custom width (e.g. 980px)', 'pmi-mega-menu' ) . '<br />';
		echo '<input class="widefat" type="text" name="menu-item-pmi-mm-custom-width[' . esc_attr( $item_id ) . ']" ';
		echo 'value="' . esc_attr( $custom_width ) . '" />';
		echo '</label>';
		echo '</p>';

		echo '<p class="field-pmi-mm-cols-desktop description">';
		echo '<label>' . esc_html__( 'Columns (desktop)', 'pmi-mega-menu' ) . '<br />';
		echo '<input class="widefat" type="number" min="2" max="6" name="menu-item-pmi-mm-cols-desktop[' . esc_attr( $item_id ) . ']" ';
		echo 'value="' . esc_attr( $cols_desktop ) . '" />';
		echo '</label>';
		echo '</p>';

		echo '<p class="field-pmi-mm-cols-tablet description">';
		echo '<label>' . esc_html__( 'Columns (tablet)', 'pmi-mega-menu' ) . '<br />';
		echo '<input class="widefat" type="number" min="1" max="4" name="menu-item-pmi-mm-cols-tablet[' . esc_attr( $item_id ) . ']" ';
		echo 'value="' . esc_attr( $cols_tablet ) . '" />';
		echo '</label>';
		echo '</p>';

		echo '<p class="field-pmi-mm-align description">';
		echo '<label>' . esc_html__( 'Align', 'pmi-mega-menu' ) . '<br />';
		echo '<select class="widefat" name="menu-item-pmi-mm-align[' . esc_attr( $item_id ) . ']">';
		foreach ( PMI_MM_ALIGN_OPTIONS as $opt ) {
			echo '<option value="' . esc_attr( $opt ) . '" ' . selected( $align, $opt, false ) . '>' . esc_html( $opt ) . '</option>';
		}
		echo '</select>';
		echo '</label>';
		echo '</p>';

		echo '<p class="field-pmi-mm-trigger description">';
		echo '<label>' . esc_html__( 'Desktop trigger', 'pmi-mega-menu' ) . '<br />';
		echo '<select class="widefat" name="menu-item-pmi-mm-trigger-desktop[' . esc_attr( $item_id ) . ']">';
		foreach ( PMI_MM_TRIGGER_OPTIONS as $opt ) {
			echo '<option value="' . esc_attr( $opt ) . '" ' . selected( $trigger, $opt, false ) . '>' . esc_html( $opt ) . '</option>';
		}
		echo '</select>';
		echo '</label>';
		echo '</p>';

		echo '</div>';
	}

	/**
	 * Render icon settings.
	 *
	 * @since 0.2.0
	 * @param int    $item_id     Menu item ID.
	 * @param string $icon        Icon class.
	 * @param string $icon_position Icon position.
	 */
	private function render_field_icon( $item_id, $icon, $icon_position ) {
		echo '<div class="pmi-mm-grid pmi-mm-icon-grid">';

		echo '<p class="field-pmi-mm-icon description">';
		echo '<label>' . esc_html__( 'Icon', 'pmi-mega-menu' ) . '<br />';
		echo '<select class="widefat pmi-mm-icon-select" name="menu-item-pmi-mm-icon[' . esc_attr( $item_id ) . ']">';

		foreach ( self::get_dashicons() as $icon_class => $icon_name ) {
			echo '<option value="' . esc_attr( $icon_class ) . '" ' . selected( $icon, $icon_class, false ) . ' data-class="' . esc_attr( $icon_class ) . '">';
			echo esc_html( $icon_name );
			echo '</option>';
		}

		echo '</select>';
		echo '</label>';
		echo '</p>';

		echo '<p class="field-pmi-mm-icon-position description">';
		echo '<label>' . esc_html__( 'Icon position', 'pmi-mega-menu' ) . '<br />';
		echo '<select class="widefat" name="menu-item-pmi-mm-icon-position[' . esc_attr( $item_id ) . ']">';
		foreach ( PMI_MM_ICON_POSITION_OPTIONS as $opt ) {
			echo '<option value="' . esc_attr( $opt ) . '" ' . selected( $icon_position, $opt, false ) . '>' . esc_html( $opt ) . '</option>';
		}
		echo '</select>';
		echo '</label>';
		echo '</p>';

		echo '</div>';
	}

	/**
	 * Render badge settings.
	 *
	 * @since 0.2.0
	 * @param int    $item_id        Menu item ID.
	 * @param string $badge          Badge text.
	 * @param string $badge_color    Badge background color.
	 * @param string $badge_position Badge position.
	 */
	private function render_field_badge( $item_id, $badge, $badge_color, $badge_position ) {
		echo '<div class="pmi-mm-grid pmi-mm-badge-grid">';

		echo '<p class="field-pmi-mm-badge description">';
		echo '<label>' . esc_html__( 'Badge text', 'pmi-mega-menu' ) . '<br />';
		echo '<input class="widefat" type="text" name="menu-item-pmi-mm-badge[' . esc_attr( $item_id ) . ']" ';
		echo 'value="' . esc_attr( $badge ) . '" placeholder="' . esc_attr__( 'e.g. New!', 'pmi-mega-menu' ) . '" />';
		echo '</label>';
		echo '</p>';

		echo '<p class="field-pmi-mm-badge-color description">';
		echo '<label>' . esc_html__( 'Badge color', 'pmi-mega-menu' ) . '<br />';
		echo '<input class="pmi-mm-color-picker" type="text" name="menu-item-pmi-mm-badge-color[' . esc_attr( $item_id ) . ']" ';
		echo 'value="' . esc_attr( $badge_color ) . '" data-default-color="#e53935" />';
		echo '</label>';
		echo '</p>';

		echo '<p class="field-pmi-mm-badge-position description">';
		echo '<label>' . esc_html__( 'Badge position', 'pmi-mega-menu' ) . '<br />';
		echo '<select class="widefat" name="menu-item-pmi-mm-badge-position[' . esc_attr( $item_id ) . ']">';
		foreach ( PMI_MM_BADGE_POSITION_OPTIONS as $opt ) {
			echo '<option value="' . esc_attr( $opt ) . '" ' . selected( $badge_position, $opt, false ) . '>' . esc_html( $opt ) . '</option>';
		}
		echo '</select>';
		echo '</label>';
		echo '</p>';

		echo '</div>';
	}

	/**
	 * Render image field.
	 *
	 * @since 0.2.0
	 * @param int $item_id  Menu item ID.
	 * @param int $image_id Featured image ID.
	 */
	private function render_field_image( $item_id, $image_id ) {
		echo '<p class="field-pmi-mm-image description description-wide">';
		echo '<label>' . esc_html__( 'Featured image', 'pmi-mega-menu' ) . '<br />';

		$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';

		echo '<input type="hidden" name="menu-item-pmi-mm-image[' . esc_attr( $item_id ) . ']" ';
		echo 'value="' . esc_attr( $image_id ) . '" class="pmi-mm-image-id" />';

		echo '<div class="pmi-mm-image-preview">';
		if ( $image_url ) {
			echo '<img src="' . esc_url( $image_url ) . '" alt="" />';
			echo '<button type="button" class="button pmi-mm-remove-image">' . esc_html__( 'Remove', 'pmi-mega-menu' ) . '</button>';
		} else {
			echo '<button type="button" class="button pmi-mm-upload-image">' . esc_html__( 'Upload image', 'pmi-mega-menu' ) . '</button>';
		}
		echo '</div>';

		echo '</label>';
		echo '</p>';
	}

	/**
	 * Render subtitle field.
	 *
	 * @since 0.2.0
	 * @param int    $item_id Menu item ID.
	 * @param string $subtitle Subtitle text.
	 */
	private function render_field_subtitle( $item_id, $subtitle ) {
		echo '<p class="field-pmi-mm-subtitle description">';
		echo '<label>' . esc_html__( 'Subtitle', 'pmi-mega-menu' ) . '<br />';
		echo '<input class="widefat" type="text" name="menu-item-pmi-mm-subtitle[' . esc_attr( $item_id ) . ']" ';
		echo 'value="' . esc_attr( $subtitle ) . '" placeholder="' . esc_attr__( 'e.g. View all products', 'pmi-mega-menu' ) . '" />';
		echo '</label>';
		echo '</p>';
	}

	/**
	 * Render animation field.
	 *
	 * @since 0.2.0
	 * @param int    $item_id   Menu item ID.
	 * @param string $animation Animation type.
	 */
	private function render_field_animation( $item_id, $animation ) {
		echo '<p class="field-pmi-mm-animation description">';
		echo '<label>' . esc_html__( 'Opening animation', 'pmi-mega-menu' ) . '<br />';
		echo '<select class="widefat" name="menu-item-pmi-mm-animation[' . esc_attr( $item_id ) . ']">';
		foreach ( PMI_MM_ANIMATION_OPTIONS as $opt ) {
			echo '<option value="' . esc_attr( $opt ) . '" ' . selected( $animation, $opt, false ) . '>' . esc_html( $opt ) . '</option>';
		}
		echo '</select>';
		echo '</label>';
		echo '</p>';
	}

	/**
	 * Save menu item fields.
	 *
	 * @since 0.2.0
	 * @param int $menu_id         Menu ID.
	 * @param int $menu_item_db_id Menu item DB ID.
	 * @param array $args          Menu item arguments.
	 */
	public function save_fields( $menu_id, $menu_item_db_id, $args ) {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}

		if ( ! isset( $_POST[ PMI_MM_NONCE_FIELD ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ PMI_MM_NONCE_FIELD ] ) ), PMI_MM_NONCE_ACTION ) ) {
			return;
		}

		$id = (int) $menu_item_db_id;

		$enabled = isset( $_POST['menu-item-pmi-mm-enabled'][ $id ] ) ? 1 : 0;
		update_post_meta( $id, PMI_MM_META_ENABLED, $enabled );

		$panel_id = isset( $_POST['menu-item-pmi-mm-panel'][ $id ] ) ? absint( $_POST['menu-item-pmi-mm-panel'][ $id ] ) : 0;
		update_post_meta( $id, PMI_MM_META_PANEL_ID, $panel_id );

		$width = isset( $_POST['menu-item-pmi-mm-width'][ $id ] ) ? sanitize_text_field( wp_unslash( $_POST['menu-item-pmi-mm-width'][ $id ] ) ) : PMI_MM_DEFAULT_WIDTH;
		$width = in_array( $width, PMI_MM_WIDTH_OPTIONS, true ) ? $width : PMI_MM_DEFAULT_WIDTH;
		update_post_meta( $id, PMI_MM_META_WIDTH, $width );

		$custom_width = isset( $_POST['menu-item-pmi-mm-custom-width'][ $id ] ) ? sanitize_text_field( wp_unslash( $_POST['menu-item-pmi-mm-custom-width'][ $id ] ) ) : '';
		update_post_meta( $id, PMI_MM_META_CUSTOM_WIDTH, $custom_width );

		$cols_desktop = isset( $_POST['menu-item-pmi-mm-cols-desktop'][ $id ] ) ? absint( $_POST['menu-item-pmi-mm-cols-desktop'][ $id ] ) : PMI_MM_DEFAULT_COLS_DESKTOP;
		$cols_desktop = max( 2, min( 6, $cols_desktop ) );
		update_post_meta( $id, PMI_MM_META_COLS_DESKTOP, $cols_desktop );

		$cols_tablet = isset( $_POST['menu-item-pmi-mm-cols-tablet'][ $id ] ) ? absint( $_POST['menu-item-pmi-mm-cols-tablet'][ $id ] ) : PMI_MM_DEFAULT_COLS_TABLET;
		$cols_tablet = max( 1, min( 4, $cols_tablet ) );
		update_post_meta( $id, PMI_MM_META_COLS_TABLET, $cols_tablet );

		$align = isset( $_POST['menu-item-pmi-mm-align'][ $id ] ) ? sanitize_text_field( wp_unslash( $_POST['menu-item-pmi-mm-align'][ $id ] ) ) : PMI_MM_DEFAULT_ALIGN;
		$align = in_array( $align, PMI_MM_ALIGN_OPTIONS, true ) ? $align : PMI_MM_DEFAULT_ALIGN;
		update_post_meta( $id, PMI_MM_META_ALIGN, $align );

		$trigger = isset( $_POST['menu-item-pmi-mm-trigger-desktop'][ $id ] ) ? sanitize_text_field( wp_unslash( $_POST['menu-item-pmi-mm-trigger-desktop'][ $id ] ) ) : PMI_MM_DEFAULT_TRIGGER;
		$trigger = in_array( $trigger, PMI_MM_TRIGGER_OPTIONS, true ) ? $trigger : PMI_MM_DEFAULT_TRIGGER;
		update_post_meta( $id, PMI_MM_META_TRIGGER_DESKTOP, $trigger );

		$icon = isset( $_POST['menu-item-pmi-mm-icon'][ $id ] ) ? sanitize_text_field( wp_unslash( $_POST['menu-item-pmi-mm-icon'][ $id ] ) ) : '';
		update_post_meta( $id, PMI_MM_META_ICON, $icon );

		$icon_position = isset( $_POST['menu-item-pmi-mm-icon-position'][ $id ] ) ? sanitize_text_field( wp_unslash( $_POST['menu-item-pmi-mm-icon-position'][ $id ] ) ) : PMI_MM_DEFAULT_ICON_POSITION;
		$icon_position = in_array( $icon_position, PMI_MM_ICON_POSITION_OPTIONS, true ) ? $icon_position : PMI_MM_DEFAULT_ICON_POSITION;
		update_post_meta( $id, PMI_MM_META_ICON_POSITION, $icon_position );

		$badge = isset( $_POST['menu-item-pmi-mm-badge'][ $id ] ) ? sanitize_text_field( wp_unslash( $_POST['menu-item-pmi-mm-badge'][ $id ] ) ) : '';
		update_post_meta( $id, PMI_MM_META_BADGE, $badge );

		$badge_color = isset( $_POST['menu-item-pmi-mm-badge-color'][ $id ] ) ? sanitize_hex_color( wp_unslash( $_POST['menu-item-pmi-mm-badge-color'][ $id ] ) ) : '#e53935';
		update_post_meta( $id, PMI_MM_META_BADGE_COLOR, $badge_color );

		$badge_position = isset( $_POST['menu-item-pmi-mm-badge-position'][ $id ] ) ? sanitize_text_field( wp_unslash( $_POST['menu-item-pmi-mm-badge-position'][ $id ] ) ) : PMI_MM_DEFAULT_BADGE_POSITION;
		$badge_position = in_array( $badge_position, PMI_MM_BADGE_POSITION_OPTIONS, true ) ? $badge_position : PMI_MM_DEFAULT_BADGE_POSITION;
		update_post_meta( $id, PMI_MM_META_BADGE_POSITION, $badge_position );

		$image_id = isset( $_POST['menu-item-pmi-mm-image'][ $id ] ) ? absint( $_POST['menu-item-pmi-mm-image'][ $id ] ) : 0;
		update_post_meta( $id, PMI_MM_META_IMAGE, $image_id );

		$subtitle = isset( $_POST['menu-item-pmi-mm-subtitle'][ $id ] ) ? sanitize_text_field( wp_unslash( $_POST['menu-item-pmi-mm-subtitle'][ $id ] ) ) : '';
		update_post_meta( $id, PMI_MM_META_SUBTITLE, $subtitle );

		$animation = isset( $_POST['menu-item-pmi-mm-animation'][ $id ] ) ? sanitize_text_field( wp_unslash( $_POST['menu-item-pmi-mm-animation'][ $id ] ) ) : PMI_MM_DEFAULT_ANIMATION;
		$animation = in_array( $animation, PMI_MM_ANIMATION_OPTIONS, true ) ? $animation : PMI_MM_DEFAULT_ANIMATION;
		update_post_meta( $id, PMI_MM_META_ANIMATION, $animation );
	}
}
