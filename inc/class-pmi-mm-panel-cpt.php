<?php
/**
 * PMI Mega Menu - Panel CPT Class
 *
 * @package PMI_Mega_Menu
 * @subpackage Includes
 */

/**
 * Panel Custom Post Type handler.
 *
 * @since 0.2.0
 */
class PMI_MM_Panel_CPT {

	/**
	 * Constructor.
	 *
	 * @since 0.2.0
	 */
	public function __construct() {
		$this->register();
	}

	/**
	 * Register the custom post type.
	 *
	 * @since 0.2.0
	 * @return void
	 */
	private function register() {
		$labels = array(
			'name'               => __( 'Mega Menu Panels', 'pmi-mega-menu' ),
			'singular_name'      => __( 'Mega Menu Panel', 'pmi-mega-menu' ),
			'add_new'            => __( 'Add New', 'pmi-mega-menu' ),
			'add_new_item'       => __( 'Add New Panel', 'pmi-mega-menu' ),
			'edit_item'          => __( 'Edit Panel', 'pmi-mega-menu' ),
			'new_item'           => __( 'New Panel', 'pmi-mega-menu' ),
			'view_item'          => __( 'View Panel', 'pmi-mega-menu' ),
			'search_items'       => __( 'Search Panels', 'pmi-mega-menu' ),
			'not_found'          => __( 'No panels found.', 'pmi-mega-menu' ),
			'not_found_in_trash' => __( 'No panels found in Trash.', 'pmi-mega-menu' ),
			'menu_name'          => __( 'Mega Menu', 'pmi-mega-menu' ),
		);

		$args = array(
			'labels'             => $labels,
			'public'             => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'menu_position'      => 58,
			'menu_icon'          => 'dashicons-screenoptions',
			'supports'           => array( 'title', 'editor', 'revisions' ),
			'show_in_rest'      => true,
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
			'has_archive'        => false,
			'exclude_from_search'=> true,
		);

		$args = apply_filters( 'pmi_mm_panel_cpt_args', $args );

		register_post_type( PMI_MM_PANEL_POST_TYPE, $args );
	}
}
