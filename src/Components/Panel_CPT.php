<?php
/**
 * PMI Mega Menu - Panel CPT
 *
 * @package PMI_Mega_Menu
 * @subpackage Components
 */

namespace PMI_Mega_Menu\Components;

use PMI_Mega_Menu\Core\Abstract_CPT;

/**
 * Panel Custom Post Type handler.
 *
 * @since 0.3.0
 */
class Panel_CPT extends Abstract_CPT {

	/**
	 * Constructor.
	 *
	 * @since 0.3.0
	 */
	public function __construct() {
		parent::__construct();
	}

	/**
	 * Initialize the CPT.
	 *
	 * @since 0.3.0
	 */
	protected function init() {
		$this->post_type = 'pmi_mega_panel';

		$this->labels = $this->get_default_labels(
			__( 'Mega Menu Panel', 'pmi-mega-menu' ),
			__( 'Mega Menu Panels', 'pmi-mega-menu' )
		);
		$this->labels['menu_name'] = __( 'Mega Menu', 'pmi-mega-menu' );

		$this->args = array_merge(
			$this->get_default_args(),
			array(
				'labels'        => $this->labels,
				'menu_position' => 58,
				'menu_icon'    => 'dashicons-screenoptions',
			)
		);

		$this->args = $this->filter_args( $this->args );
	}
}
