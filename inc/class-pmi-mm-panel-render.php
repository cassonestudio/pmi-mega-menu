<?php
/**
 * PMI Mega Menu - Panel Render Class
 *
 * @package PMI_Mega_Menu
 * @subpackage Includes
 */

/**
 * Panel rendering handler with caching.
 *
 * @since 0.2.0
 */
class PMI_MM_Panel_Render {

	/**
	 * Constructor.
	 *
	 * @since 0.2.0
	 */
	public function __construct() {
		add_action( 'save_post_' . PMI_MM_PANEL_POST_TYPE, array( $this, 'invalidate_cache' ), 10, 3 );
		add_action( 'deleted_post', array( $this, 'invalidate_cache_on_delete' ), 10, 1 );
	}

	/**
	 * Get panel HTML content.
	 *
	 * @since 0.2.0
	 * @param int $panel_id Panel post ID.
	 * @return string
	 */
	public function get_panel_html( $panel_id ) {
		$panel_id = absint( $panel_id );

		if ( ! $panel_id ) {
			return '';
		}

		$post = get_post( $panel_id );

		if ( ! $post || $post->post_type !== PMI_MM_PANEL_POST_TYPE || $post->post_status !== 'publish' ) {
			return '';
		}

		$cache_key = $this->get_cache_key( $panel_id );
		$cached    = get_transient( $cache_key );

		if ( is_string( $cached ) && $cached !== '' ) {
			return $cached;
		}

		$content = apply_filters( 'the_content', $post->post_content );

		$html = '<div class="pmi-mm-panel-content">' . $content . '</div>';

		$html = apply_filters( 'pmi_mm_panel_html', $html, $panel_id );

		set_transient( $cache_key, $html, PMI_MM_CACHE_DURATION );

		return $html;
	}

	/**
	 * Get cache key for panel.
	 *
	 * @since 0.2.0
	 * @param int $panel_id Panel ID.
	 * @return string
	 */
	public function get_cache_key( $panel_id ) {
		$panel_id = absint( $panel_id );
		$theme    = wp_get_theme();
		$stylesheet = $theme ? $theme->get_stylesheet() : '';

		return 'pmi_mm_panel_' . $panel_id . '_' . md5( (string) $stylesheet . '|' . PMI_MM_VERSION );
	}

	/**
	 * Invalidate panel cache on save.
	 *
	 * @since 0.2.0
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 * @param bool    $update  Whether this is an existing post being updated.
	 */
	public function invalidate_cache( $post_id, $post, $update ) {
		if ( ! defined( 'PMI_MM_PANEL_POST_TYPE' ) ) {
			return;
		}

		$post_id = absint( $post_id );

		if ( ! $post_id ) {
			return;
		}

		$cache_key = $this->get_cache_key( $post_id );
		delete_transient( $cache_key );

		do_action( 'pmi_mm_cache_invalidated', $post_id );
	}

	/**
	 * Invalidate panel cache on delete.
	 *
	 * @since 0.2.0
	 * @param int $post_id Post ID.
	 */
	public function invalidate_cache_on_delete( $post_id ) {
		$post_id = absint( $post_id );

		if ( ! $post_id ) {
			return;
		}

		$cache_key = $this->get_cache_key( $post_id );
		delete_transient( $cache_key );
	}

	/**
	 * Clear all panel caches.
	 *
	 * @since 0.2.0
	 * @return void
	 */
	public static function clear_all_caches() {
		global $wpdb;

		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
				$wpdb->esc_like( '_transient_pmi_mm_panel_' ) . '%'
			)
		);

		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",
				$wpdb->esc_like( '_transient_timeout_pmi_mm_panel_' ) . '%'
			)
		);

		do_action( 'pmi_mm_all_caches_cleared' );
	}
}
