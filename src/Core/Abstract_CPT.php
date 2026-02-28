<?php
/**
 * PMI Mega Menu - Abstract CPT
 *
 * @package PMI_Mega_Menu
 * @subpackage Core
 */

namespace PMI_Mega_Menu\Core;

/**
 * Abstract base class for Custom Post Types.
 *
 * @since 0.3.0
 */
abstract class Abstract_CPT {

	/**
	 * Post type slug.
	 *
	 * @since 0.3.0
	 * @var string
	 */
	protected $post_type;

	/**
	 * Post type labels.
	 *
	 * @since 0.3.0
	 * @var array
	 */
	protected $labels = array();

	/**
	 * Post type arguments.
	 *
	 * @since 0.3.0
	 * @var array
	 */
	protected $args = array();

	/**
	 * Constructor.
	 *
	 * @since 0.3.0
	 */
	public function __construct() {
		$this->init();
	}

	/**
	 * Initialize the CPT.
	 *
	 * @since 0.3.0
	 */
	abstract protected function init();

	/**
	 * Register the CPT.
	 *
	 * @since 0.3.0
	 */
	public function register() {
		register_post_type( $this->post_type, $this->args );
	}

	/**
	 * Get default labels.
	 *
	 * @since 0.3.0
	 * @param string $singular Singular label.
	 * @param string $plural    Plural label.
	 * @return array
	 */
	protected function get_default_labels( $singular, $plural ) {
		return array(
			'name'               => $plural,
			'singular_name'      => $singular,
			'add_new'            => __( 'Add New', 'pmi-mega-menu' ),
			'add_new_item'       => sprintf( __( 'Add New %s', 'pmi-mega-menu' ), $singular ),
			'edit_item'          => sprintf( __( 'Edit %s', 'pmi-mega-menu' ), $singular ),
			'new_item'           => sprintf( __( 'New %s', 'pmi-mega-menu' ), $singular ),
			'view_item'          => sprintf( __( 'View %s', 'pmi-mega-menu' ), $singular ),
			'search_items'       => sprintf( __( 'Search %s', 'pmi-mega-menu' ), $plural ),
			'not_found'          => sprintf( __( 'No %s found.', 'pmi-mega-menu' ), strtolower( $plural ) ),
			'not_found_in_trash' => sprintf( __( 'No %s found in Trash.', 'pmi-mega-menu' ), strtolower( $plural ) ),
		);
	}

	/**
	 * Get default arguments.
	 *
	 * @since 0.3.0
	 * @return array
	 */
	protected function get_default_args() {
		return array(
			'public'              => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
			'has_archive'        => false,
			'exclude_from_search'=> true,
			'supports'           => array( 'title', 'editor', 'revisions' ),
			'show_in_rest'      => true,
		);
	}

	/**
	 * Filter arguments before registration.
	 *
	 * @since 0.3.0
	 * @param array $args CPT arguments.
	 * @return array
	 */
	protected function filter_args( $args ) {
		return apply_filters( 'pmi_mm_cpt_args', $args, $this->post_type );
	}
}
