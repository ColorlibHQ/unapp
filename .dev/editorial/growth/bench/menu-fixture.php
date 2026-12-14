<?php
/** Render a nested page list without leaving any extra pages in the fixture. */
if ( 'cli' !== PHP_SAPI || ! is_file( 'site/wp-config.php' ) || ! str_contains( file_get_contents( 'site/wp-config.php' ), "define('DB_NAME','bench')" ) ) {
	exit( 1 );
}
$_SERVER['HTTP_HOST']   = '127.0.0.1:18864';
$_SERVER['SERVER_NAME'] = '127.0.0.1';
$_SERVER['REQUEST_URI'] = '/';
define( 'WP_USE_THEMES', true );
require 'site/wp-load.php';
if ( 'unapp' !== get_stylesheet() || 2 !== (int) get_option( 'page_on_front' ) ) {
	exit( 1 );
}
global $wpdb;
$wpdb->query( 'START TRANSACTION' );
try {
	$child = wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_parent' => 2,
			'post_title'  => 'Studio projects',
		),
		true
	);
	if ( is_wp_error( $child ) ) {
		throw new RuntimeException( $child->get_error_message() );
	}
	wp();
	$template = get_front_page_template() ?: get_page_template();
	if ( ! $template ) {
		throw new RuntimeException( 'No page template in the fixture.' );
	}
	require $template;
} finally {
	$wpdb->query( 'ROLLBACK' );
	wp_cache_flush();
}
