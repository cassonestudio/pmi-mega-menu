<?php
/**
 * PMI Mega Menu - Cacheable Interface
 *
 * @package PMI_Mega_Menu
 * @subpackage Core\Interfaces
 */

namespace PMI_Mega_Menu\Core\Interfaces;

/**
 * Cacheable interface for plugin components.
 *
 * @since 0.3.0
 */
interface Cacheable_Interface {

	/**
	 * Get cached data.
	 *
	 * @since 0.3.0
	 * @param string $key Cache key.
	 * @return mixed
	 */
	public function get( $key );

	/**
	 * Set cached data.
	 *
	 * @since 0.3.0
	 * @param string $key   Cache key.
	 * @param mixed  $value Value to cache.
	 * @param int    $ttl   Time to live in seconds.
	 * @return bool
	 */
	public function set( $key, $value, $ttl = 0 );

	/**
	 * Delete cached data.
	 *
	 * @since 0.3.0
	 * @param string $key Cache key.
	 * @return bool
	 */
	public function delete( $key );

	/**
	 * Check if cache key exists.
	 *
	 * @since 0.3.0
	 * @param string $key Cache key.
	 * @return bool
	 */
	public function has( $key );

	/**
	 * Clear all cached data.
	 *
	 * @since 0.3.0
	 * @return bool
	 */
	public function clear();
}
