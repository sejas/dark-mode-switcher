<?php
/**
 * Plugin Name: Dark Mode Switcher
 * Description: Adds a light/dark toggle to the navigation block. Preference persists in localStorage; the sejas theme's preset color vars are overridden under html.dark.
 * Version: 2.0.1
 * Author: Antonio Sejas
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: dark-mode-switcher
 * Requires at least: 6.0
 * Requires PHP: 8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DARK_MODE_SWITCHER_VERSION', '2.0.1' );
define( 'DARK_MODE_SWITCHER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

class DarkModeSwitcher {

	private $toggle_added = false;

	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_filter( 'render_block', array( $this, 'add_toggle_to_navigation_block' ), 10, 2 );
		add_action( 'wp_head', array( $this, 'print_fouc_guard' ), 0 );
	}

	private function labels() {
		$es = str_starts_with( get_locale(), 'es' );
		return array(
			'toDark'  => $es ? 'Cambiar a modo oscuro' : 'Switch to dark mode',
			'toLight' => $es ? 'Cambiar a modo claro' : 'Switch to light mode',
		);
	}

	public function enqueue_assets() {
		if ( is_admin() ) {
			return;
		}

		wp_enqueue_script(
			'dark-mode-switcher-js',
			DARK_MODE_SWITCHER_PLUGIN_URL . 'assets/js/dark-mode-switcher.js',
			array(),
			DARK_MODE_SWITCHER_VERSION,
			true
		);

		wp_enqueue_style(
			'dark-mode-switcher-css',
			DARK_MODE_SWITCHER_PLUGIN_URL . 'assets/css/dark-mode-switcher.css',
			array(),
			DARK_MODE_SWITCHER_VERSION
		);

		wp_localize_script( 'dark-mode-switcher-js', 'darkModeSwitcher', $this->labels() );
	}

	/**
	 * Applies the saved preference before first paint. Must print at wp_head
	 * priority 0, ahead of any stylesheet-dependent rendering.
	 */
	public function print_fouc_guard() {
		echo '<script>(function(){try{if(localStorage.getItem("sejas-theme")==="dark"){document.documentElement.classList.add("dark");}}catch(e){}})();</script>' . "\n";
	}

	public function add_toggle_to_navigation_block( $block_content, $block ) {
		if ( 'core/navigation' !== $block['blockName'] || is_admin() || $this->toggle_added ) {
			return $block_content;
		}
		if ( strpos( $block_content, 'dark-mode-toggle' ) !== false ) {
			return $block_content;
		}
		if ( strpos( $block_content, 'wp-block-navigation__container' ) === false ) {
			return $block_content;
		}
		$last_ul_pos = strrpos( $block_content, '</ul>' );
		if ( false === $last_ul_pos ) {
			return $block_content;
		}
		$block_content      = substr_replace( $block_content, $this->get_toggle_html() . '</ul>', $last_ul_pos, 5 );
		$this->toggle_added = true;
		return $block_content;
	}

	private function get_toggle_html() {
		$labels = $this->labels();
		$sun    = '<svg class="dms-icon dms-icon-sun" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.93 4.93l1.77 1.77M17.3 17.3l1.77 1.77M4.93 19.07l1.77-1.77M17.3 6.7l1.77-1.77"/></svg>';
		$moon   = '<svg class="dms-icon dms-icon-moon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.5 14.08A8.5 8.5 0 0 1 9.92 3.5a8.5 8.5 0 1 0 10.58 10.58Z"/></svg>';

		return '<li class="wp-block-navigation-item dark-mode-toggle-item">'
			. '<button id="dark-mode-toggle" class="dark-mode-toggle" type="button"'
			. ' aria-label="' . esc_attr( $labels['toDark'] ) . '"'
			. ' data-label-to-dark="' . esc_attr( $labels['toDark'] ) . '"'
			. ' data-label-to-light="' . esc_attr( $labels['toLight'] ) . '">'
			. $moon . $sun
			. '</button></li>';
	}
}

new DarkModeSwitcher();
