<?php
/**
 * PMI Mega Menu - Transient Cache Handler
 *
 * @package PMI_Mega_Menu
 * @subpackage Core
 */

namespace PMI_Mega_Menu\Core;

use PMI_Mega_Menu\Core\Interfaces\Cacheable_Interface;

/**
 * WordPress Transient-based cache handler.
 *
 * @since 0.3.0
 */
class Transient_Cache implements Cacheable_Interface {

	/**
	 * Cache prefix.
	 *
	 * @since 0.3.0
	 * @var string
	 */
	private $prefix = 'pmi_mm_';

	/**
	 * Default time to live.
	 *
	 * @since 0.3.0
	 * @var int
	 */
	private $default_ttl = 43200; // 12 hours

	/**
	 * Constructor.
	 *
	 * @since 0.3.0
	 * @param string $prefix Cache key prefix.
	 * @param int    $default_ttl Default TTL in seconds.
	 */
	public function __construct( $prefix = 'pmi_mm_', $default_ttl = 43200 ) {
		$this->prefix     = $prefix;
		$this->default_ttl = $default_ttl;
	}

	/**
	 * Get cached data.
	 *
	 * @since 0.3.0
	 * @param string $key Cache key.
	 * @return mixed
	 */
	public function get( $key ) {
		$cached = get_transient( $this->prefix . $key );
		return $cached;
	}

	/**
	 * Set cached data.
	 *
	 * @since 0.3.0
	 * @param string $key   Cache key.
	 * @param mixed  $value Value to cache.
	 * @param int    $ttl   Time to live in seconds.
	 * @return bool
	 */
	public function set( $key, $value, $ttl = 0 ) {
		$ttl = $ttl > 0 ? $ttl : $this->default_ttl;
		return set_transient( $this->prefix . $key, $value, $ttl );
	}

	/**
	 * Delete cached data.
	 *
	 * @since 0.3.0
	 * @param string $key Cache key.
	 * @return bool
	 */
	public function delete( $key ) {
		return delete_transient( $this->prefix . $key );
	}

	/**
	 * Check if cache key exists.
	 *
	 * @since 0.3.0
	 * @param string $key Cache key.
	 * @return bool
	 */
	public function has( $key ) {
		return false !== get_transient( $this->prefix . $key );
	}

	/**
	 * Clear all cached data with prefix.
	 *
	 * @since 0.3.0
	 * @return bool
	 */
	public function clear() {
		global $wpdb;

		$deleted = $wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
				$wpdb->esc_like( '_transient_' . $this->prefix ) . '%'
			)
		);

		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
				$wpdb->esc_like( '_transient_timeout_' . $this->prefix ) . '%'
			)
		);

		return $deleted > 0;
	}

	/**
	 * Get cache key with theme variation.
	 *
	 * @since 0.3.0
	 * @param int    $id     Unique identifier.
	 * @param string $suffix Additional suffix.
	 * @return string
	 */
	public function get_key( $id, $suffix = '' ) {
		$theme = wp_get_theme();
		$stylesheet = $theme ? $theme->get_stylesheet() : 'default';

		return $id . '_' . md5( $stylesheet . $suffix );
	}
}
