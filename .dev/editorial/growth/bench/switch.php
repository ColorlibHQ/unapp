<?php
// Only run from a dedicated local fixture outside any web root.
if ( PHP_SAPI !== 'cli' || ! is_file( 'site/wp-config.php' ) || ! str_contains( file_get_contents( 'site/wp-config.php' ), "define('DB_NAME','bench')" ) ) {
    exit( 1 );
}
$_SERVER['HTTP_HOST']='127.0.0.1:18864';
require 'site/wp-load.php';
switch_theme($argv[1]);
update_option('show_on_front','page');
update_option('page_on_front',2);
if ( get_option( 'active_plugins' ) ) { throw new RuntimeException( 'Deactivate all plugins in the fixture.' ); }
echo wp_json_encode( array(
	'stylesheet' => get_option( 'stylesheet' ),
	'version'    => wp_get_theme()->get( 'Version' ),
	'wordpress'  => get_bloginfo( 'version' ),
) );
