<?php
/** Included inside the rollback-only import test after registering patterns. */
$photo = get_template_directory_uri() . '/assets/images/showcase/niche-photographer.webp';
$img   = '<img src="' . $photo . '" alt="Cliffs">';
$image = array( 'blockName' => 'core/image' );
$tags  = new WP_HTML_Tag_Processor( unapp_theme_image_size( $img, $image ) );
$expect( $tags->next_tag( 'img' ) && 'Cliffs' === $tags->get_attribute( 'alt' ) && $photo === $tags->get_attribute( 'src' ), 'photo fallback and alt text survive' );
$expect( false !== strpos( $tags->get_attribute( 'srcset' ), '480w' ) && false !== strpos( $tags->get_attribute( 'srcset' ), '800w' ), 'bundled photo has two smaller candidates' );
$expect( false !== strpos( $tags->get_attribute( 'sizes' ), '1200px' ), 'standalone photos allow full width' );
foreach ( array( 'srcset="https://example.test/other.webp 800w"', 'sizes="75vw"', 'width="1200" height="900"' ) as $attribute ) {
	$markup = str_replace( '<img ', '<img ' . $attribute . ' ', $img );
	$html   = unapp_theme_image_size( $markup, $image );
	$expect( false !== strpos( $html, $attribute ) && false === strpos( $html, '/showcase/sizes/' ), 'respect owner attributes ' . $attribute );
}
foreach ( array( 'https://example.test/photo.webp', get_template_directory_uri() . '/assets/images/../photo.webp', wp_get_upload_dir()['baseurl'] . '/niche-photographer.webp' ) as $url ) {
	$markup = str_replace( $photo, $url, $img );
	$expect( $markup === unapp_theme_image_size( $markup, $image ), 'ignore non-bundled image' );
}
$expect( false === strpos( unapp_theme_image_size( str_replace( '.webp', '.webp?edited', $img ), $image ), 'srcset' ), 'do not bypass image URL modifiers' );
$expect( false === strpos( unapp_theme_image_size( $img ), 'srcset' ), 'cover images retain their own sizing' );

unapp_block_styles();
$expect( in_array( 'assets/css/starter.css', $GLOBALS['editor_styles'], true ), 'starter styles available before first editor insertion' );
foreach ( array( 'image' => 'device', 'button' => 'arrow', 'list' => 'steps', 'quote' => 'testimonial', 'separator' => 'gradient', 'details' => 'faq-card', 'table' => 'compare' ) as $type => $variation ) {
	$handle = 'unapp-' . $type . '-styles';
	$filter = 'render_block_core/' . $type;
	apply_filters( $filter, '<div></div>', array( 'attrs' => array( 'className' => 'is-style-' . $variation . '-other' ) ) );
	$expect( ! wp_style_is( $handle ), 'skip unused ' . $variation );
	apply_filters( $filter, '<div></div>', array( 'attrs' => array( 'className' => 'extra is-style-' . $variation ) ) );
	$expect( wp_style_is( $handle ), 'load selected ' . $variation );
}

// Check the resolved markup, including page lists, without changing saved blocks.
$flat = '<nav class="is-responsive" data-wp-interactive="core/navigation">'
	. '<button class="wp-block-navigation__responsive-container-open"></button>'
	. '<div class="wp-block-navigation__responsive-container" id="modal-1">'
	. '<button class="wp-block-navigation__responsive-container-close"></button>'
	. '<div class="wp-block-navigation__responsive-container-content">'
	. '<ul><li><a href="/about"><span>About</span></a></li></ul></div></div></nav>';
$expect( unapp_is_simple_menu( $flat, array() ), 'plain menu is eligible' );
foreach ( array( 'overlay' => 'theme//overlay', 'overlayMenu' => 'always' ) as $key => $value ) {
	$expect( ! unapp_is_simple_menu( $flat, array( $key => $value ) ), 'preserve explicit ' . $key );
}
foreach ( array( '<li class="has-child">', '<li data-wp-context="{}">', '<li><button></button>', '<li><form></form>' ) as $element ) {
	$expect( ! unapp_is_simple_menu( str_replace( '<li>', $element, $flat ), array() ), 'keep core behavior for ' . $element );
}
$expect( ! unapp_is_simple_menu( str_replace( '-close', '-unknown', $flat ), array() ), 'unrecognized markup keeps core navigation' );

if ( method_exists( wp_script_modules(), 'get_registered' ) && ! is_admin() ) {
	$original_modules = wp_script_modules();
	$original_user    = get_current_user_id();
	$queue            = new WP_Script_Modules();
	$nav_id           = '@wordpress/block-library/navigation/view';
	$runtime          = '@wordpress/interactivity';
	$GLOBALS['wp_script_modules'] = $queue;
	try {
		$queue->register( $runtime, '/runtime.js' );
		$queue->enqueue( $nav_id, includes_url( 'js/dist/script-modules/block-library/navigation/view.min.js' ), array( $runtime ), false, array( 'in_footer' => true, 'fetchpriority' => 'low' ) );
		unapp_simple_navigation();
		$expect( array( $nav_id ) === $queue->get_queue(), 'logged-in users keep WordPress controls' );
		wp_set_current_user( 0 );
		$queue->enqueue( 'test/other', '/other.js', array( $runtime ) );
		unapp_simple_navigation();
		$expect( array( $nav_id, 'test/other' ) === $queue->get_queue(), 'preserve shared module queues' );
		$queue->dequeue( 'test/other' );
		add_filter( 'unapp_use_simple_navigation', '__return_false' );
		unapp_simple_navigation();
		remove_filter( 'unapp_use_simple_navigation', '__return_false' );
		$expect( array( $nav_id ) === $queue->get_queue(), 'honor the site opt-out' );
		unapp_simple_navigation();
		$expect( ! $queue->get_queue() && wp_script_is( 'unapp-simple-navigation' ), 'replace only a standalone flat menu controller' );
		$expect( $queue->get_registered( $nav_id ) && $queue->get_registered( $runtime ), 'native modules remain registered' );
	} finally {
		wp_dequeue_script( 'unapp-simple-navigation' );
		wp_set_current_user( $original_user );
		$GLOBALS['wp_script_modules'] = $original_modules;
	}
}
