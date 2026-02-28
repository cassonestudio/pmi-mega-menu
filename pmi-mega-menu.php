<?php
/**
 * Plugin Name: PMI Mega Menu
 * Plugin URI: https://cassonestudio.com.br/plugins/pmi-mega-menu/
 * GitHub Plugin URI: https://github.com/cassonestudio/pmi-mega-menu
 * Description: Transforme o menu do seu WordPress em um Mega Menu premium, editável diretamente no Gutenberg, com foco em mobile e acessibilidade.
 * Version: 0.2.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Cassone Studio
 * Author URI: https://cassonestudio.com.br/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: pmi-mega-menu
 * Domain Path: /languages
 * Tags: mega menu, menu, navigation, gutenberg, mobile-first, accessible
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PMI_MM_VERSION', '0.2.0' );
define( 'PMI_MM_DIR', plugin_dir_path( __FILE__ ) );
define( 'PMI_MM_URI', plugin_dir_url( __FILE__ ) );

define( 'PMI_MM_PANEL_POST_TYPE', 'pmi_mega_panel' );

define( 'PMI_MM_META_ENABLED', '_pmi_mm_enabled' );
define( 'PMI_MM_META_PANEL_ID', '_pmi_mm_panel_id' );
define( 'PMI_MM_META_WIDTH', '_pmi_mm_width' );
define( 'PMI_MM_META_CUSTOM_WIDTH', '_pmi_mm_custom_width' );
define( 'PMI_MM_META_COLS_DESKTOP', '_pmi_mm_cols_desktop' );
define( 'PMI_MM_META_COLS_TABLET', '_pmi_mm_cols_tablet' );
define( 'PMI_MM_META_ALIGN', '_pmi_mm_align' );
define( 'PMI_MM_META_TRIGGER_DESKTOP', '_pmi_mm_trigger_desktop' );
define( 'PMI_MM_META_ICON', '_pmi_mm_icon' );
define( 'PMI_MM_META_ICON_POSITION', '_pmi_mm_icon_position' );
define( 'PMI_MM_META_BADGE', '_pmi_mm_badge' );
define( 'PMI_MM_META_BADGE_COLOR', '_pmi_mm_badge_color' );
define( 'PMI_MM_META_BADGE_POSITION', '_pmi_mm_badge_position' );
define( 'PMI_MM_META_IMAGE', '_pmi_mm_image' );
define( 'PMI_MM_META_SUBTITLE', '_pmi_mm_subtitle' );
define( 'PMI_MM_META_ANIMATION', '_pmi_mm_animation' );

define( 'PMI_MM_NONCE_FIELD', '_pmi_mm_nonce' );
define( 'PMI_MM_NONCE_ACTION', 'pmi_mm_save_menu_item' );

define( 'PMI_MM_CACHE_DURATION', 12 * HOUR_IN_SECONDS );

define( 'PMI_MM_DEFAULT_COLS_DESKTOP', 4 );
define( 'PMI_MM_DEFAULT_COLS_TABLET', 2 );
define( 'PMI_MM_DEFAULT_WIDTH', 'container' );
define( 'PMI_MM_DEFAULT_ALIGN', 'left' );
define( 'PMI_MM_DEFAULT_TRIGGER', 'both' );
define( 'PMI_MM_DEFAULT_ICON_POSITION', 'left' );
define( 'PMI_MM_DEFAULT_BADGE_POSITION', 'right' );
define( 'PMI_MM_DEFAULT_ANIMATION', 'fade' );

define( 'PMI_MM_WIDTH_OPTIONS', array( 'auto', 'container', 'full', 'custom' ) );
define( 'PMI_MM_ALIGN_OPTIONS', array( 'left', 'center', 'right' ) );
define( 'PMI_MM_TRIGGER_OPTIONS', array( 'both', 'click', 'hover' ) );
define( 'PMI_MM_ICON_POSITION_OPTIONS', array( 'left', 'right', 'top' ) );
define( 'PMI_MM_BADGE_POSITION_OPTIONS', array( 'left', 'right', 'top-left', 'top-right' ) );
define( 'PMI_MM_ANIMATION_OPTIONS', array( 'none', 'fade', 'fade-up', 'fade-down', 'slide-up', 'slide-down', 'scale' ) );

require_once PMI_MM_DIR . 'inc/class-pmi-mega-menu.php';
require_once PMI_MM_DIR . 'inc/admin-page.php';
