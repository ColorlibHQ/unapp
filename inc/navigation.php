<?php
/**
 * Use a native browser dialog for a single flat mobile menu. Core still renders
 * the block and owns its saved markup, styles, labels, links and editor UI.
 *
 * @package Unapp
 */

defined( 'ABSPATH' ) || exit;

/**
 * Check the final menu, including any page-list or saved menu WordPress resolved.
 * A static footer needs no handler. Unknown interactive markup stays with core.
 */
function unapp_is_simple_menu( $html, $attrs ) {
	if ( 'mobile' !== ( $attrs['overlayMenu'] ?? 'mobile' ) || ! empty( $attrs['overlay'] ) ) {
		return false;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( ! $tags->next_tag( 'nav' ) || ! $tags->has_class( 'is-responsive' )
		|| 'core/navigation' !== $tags->get_attribute( 'data-wp-interactive' ) ) {
		return false;
	}
	$prefix = 'wp-block-navigation__responsive-container';
	if ( ! $tags->next_tag( 'button' ) || ! $tags->has_class( $prefix . '-open' )
		|| ! $tags->next_tag( 'div' ) || ! $tags->has_class( $prefix ) || ! $tags->get_attribute( 'id' )
		|| $tags->has_class( 'disable-default-overlay' ) || $tags->has_class( 'hidden-by-default' )
		|| ! $tags->next_tag( 'button' ) || ! $tags->has_class( $prefix . '-close' )
		|| ! $tags->next_tag( 'div' ) || ! $tags->has_class( $prefix . '-content' ) ) {
		return false;
	}
	$links = 0;
	while ( $tags->next_tag() ) {
		if ( ! in_array( $tags->get_tag(), array( 'UL', 'LI', 'A', 'SPAN' ), true )
			|| $tags->has_class( 'has-child' ) || $tags->get_attribute_names_with_prefix( 'data-wp-' ) ) {
			return false;
		}
		if ( 'A' === $tags->get_tag() && $tags->get_attribute( 'href' ) ) {
			++$links;
		}
	}
	return $links > 0;
}

/**
 * Block themes render their template before wp_head. Decide only when all
 * menus and script modules are known. Any second interactive menu opts out.
 */
function unapp_track_navigation( $html, $block ) {
	static $seen = false;
	if ( did_action( 'wp_head' ) || ! method_exists( wp_script_modules(), 'get_registered' ) ) {
		return $html;
	}
	if ( false === strpos( $html, 'data-wp-interactive' ) && false === strpos( $html, 'wp-block-navigation__responsive-container' ) ) {
		return $html;
	}
	if ( ! $seen && unapp_is_simple_menu( $html, $block['attrs'] ?? array() ) ) {
		add_action( 'wp_head', 'unapp_simple_navigation', 9 );
	} else {
		remove_action( 'wp_head', 'unapp_simple_navigation', 9 );
	}
	$seen = true;
	return $html;
}
add_filter( 'render_block_core/navigation', 'unapp_track_navigation', PHP_INT_MAX, 2 );

/** Only replace the standalone core controller on supported front ends. */
function unapp_simple_navigation() {
	if ( is_admin() || is_customize_preview() || is_child_theme() || is_user_logged_in() || is_preview()
		|| ! apply_filters( 'unapp_use_simple_navigation', true ) ) {
		return;
	}
	$modules = wp_script_modules();
	$nav     = '@wordpress/block-library/navigation/view';
	if ( ! method_exists( $modules, 'get_registered' ) || ! method_exists( $modules, 'get_queue' )
		|| array( $nav ) !== $modules->get_queue() ) {
		return;
	}
	$module = $modules->get_registered( $nav );
	$core   = $modules->get_registered( '@wordpress/interactivity' );
	$sources = array(
		includes_url( 'js/dist/script-modules/block-library/navigation/view.min.js' ),
		includes_url( 'js/dist/script-modules/block-library/navigation/view.js' ),
	);
	if ( empty( $module['in_footer'] ) || 'low' !== ( $module['fetchpriority'] ?? '' )
		|| ! $core || ! empty( $core['dependencies'] )
		|| array( '@wordpress/interactivity' ) !== array_column( $module['dependencies'] ?? array(), 'id' )
		|| ! in_array( $module['src'], $sources, true ) ) {
		return;
	}
	wp_dequeue_script_module( $nav );
	wp_enqueue_script(
		'unapp-simple-navigation',
		get_parent_theme_file_uri( 'assets/js/simple-navigation.js' ),
		array(),
		UNAPP_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
