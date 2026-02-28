<?php
/**
 * PMI Mega Menu - Asset Manager
 *
 * @package PMI_Mega_Menu
 * @subpackage Core
 */

namespace PMI_Mega_Menu\Core;

/**
 * Asset Manager for enqueueing CSS and JS.
 *
 * @since 0.3.0
 */
class Asset_Manager {

	/**
	 * Assets configuration.
	 *
	 * @since 0.3.0
	 * @var array
	 */
	private $assets = array(
		'styles'  => array(),
		'scripts' => array(),
	);

	/**
	 * Plugin version.
	 *
	 * @since 0.3.0
	 * @var string
	 */
	private $version;

	/**
	 * Assets directory URL.
	 *
	 * @since 0.3.0
	 * @var string
	 */
	private $assets_url;

	/**
	 * Constructor.
	 *
	 * @since 0.3.0
	 * @param string $version   Plugin version.
	 * @param string $assets_url Assets directory URL.
	 */
	public function __construct( $version, $assets_url ) {
		$this->version    = $version;
		$this->assets_url = $assets_url;
	}

	/**
	 * Register a stylesheet.
	 *
	 * @since 0.3.0
	 * @param string $handle   Asset handle.
	 * @param string $file     File name (without extension).
	 * @param array  $deps     Dependencies.
	 * @param bool   $enqueue  Whether to enqueue immediately.
	 * @return self
	 */
	public function register_style( $handle, $file, $deps = array(), $enqueue = false ) {
		$src = $this->assets_url . 'css/' . $file . '.css';

		$this->assets['styles'][ $handle ] = array(
			'src'     => $src,
			'deps'    => $deps,
			'enqueue' => $enqueue,
		);

		return $this;
	}

	/**
	 * Register a script.
	 *
	 * @since 0.3.0
	 * @param string $handle   Asset handle.
	 * @param string $file     File name (without extension).
	 * @param array  $deps     Dependencies.
	 * @param bool   $enqueue  Whether to enqueue immediately.
	 * @param bool   $footer   Whether to enqueue in footer.
	 * @return self
	 */
	public function register_script( $handle, $file, $deps = array(), $enqueue = false, $footer = true ) {
		$src = $this->assets_url . 'js/' . $file . '.js';

		$this->assets['scripts'][ $handle ] = array(
			'src'     => $src,
			'deps'    => $deps,
			'enqueue' => $enqueue,
			'footer'  => $footer,
		);

		return $this;
	}

	/**
	 * Enqueue a registered stylesheet.
	 *
	 * @since 0.3.0
	 * @param string $handle Asset handle.
	 * @return self
	 */
	public function enqueue_style( $handle ) {
		if ( isset( $this->assets['styles'][ $handle ] ) ) {
			$this->assets['styles'][ $handle ]['enqueue'] = true;
		}
		return $this;
	}

	/**
	 * Enqueue a registered script.
	 *
	 * @since 0.3.0
	 * @param string $handle Asset handle.
	 * @return self
	 */
	public function enqueue_script( $handle ) {
		if ( isset( $this->assets['scripts'][ $handle ] ) ) {
			$this->assets['scripts'][ $handle ]['enqueue'] = true;
		}
		return $this;
	}

	/**
	 * Enqueue all registered assets.
	 *
	 * @since 0.3.0
	 * @return void
	 */
	public function enqueue_all() {
		foreach ( $this->assets['styles'] as $handle => $data ) {
			if ( $data['enqueue'] ) {
				wp_enqueue_style( $handle, $data['src'], $data['deps'], $this->version );
			}
		}

		foreach ( $this->assets['scripts'] as $handle => $data ) {
			if ( $data['enqueue'] ) {
				wp_enqueue_script( $handle, $data['src'], $data['deps'], $this->version, $data['footer'] );
			}
		}
	}

	/**
	 * Register all default assets.
	 *
	 * @since 0.3.0
	 * @return self
	 */
	public function register_defaults() {
		$this->register_style( 'pmi-mega-menu', 'mega-menu' );
		$this->register_style( 'pmi-mega-menu-admin', 'admin' );

		$this->register_script( 'pmi-mega-menu', 'mega-menu', array(), false, true );

		return $this;
	}

	/**
	 * Add inline styles.
	 *
	 * @since 0.3.0
	 * @param string $handle Style handle.
	 * @param string $style  CSS code.
	 * @param string $position 'after' or 'before'.
	 * @return self
	 */
	public function add_inline_style( $handle, $style, $position = 'after' ) {
		if ( isset( $this->assets['styles'][ $handle ] ) ) {
			wp_add_inline_style( $handle, $style );
		}
		return $this;
	}

	/**
	 * Localize script with data.
	 *
	 * @since 0.3.0
	 * @param string $handle Script handle.
	 * @param string $name    Object name.
	 * @param array  $data   Data to localize.
	 * @return self
	 */
	public function localize( $handle, $name, $data ) {
		if ( isset( $this->assets['scripts'][ $handle ] ) ) {
			wp_localize_script( $handle, $name, $data );
		}
		return $this;
	}
}
