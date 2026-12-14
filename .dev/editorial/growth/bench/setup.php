<?php
// Only run from a dedicated local fixture outside any web root.
if ( PHP_SAPI !== 'cli' || ! is_file( 'site/wp-config.php' ) || ! str_contains( file_get_contents( 'site/wp-config.php' ), "define('DB_NAME','bench')" ) ) {
    exit( 1 );
}
define('WP_INSTALLING',true);
define( 'WP_DEFAULT_THEME', is_dir( 'site/wp-content/themes/generatepress' ) ? 'generatepress' : 'unapp' );
$_SERVER['HTTP_HOST']='127.0.0.1:18864';
require 'site/wp-load.php';
require ABSPATH.'wp-admin/includes/upgrade.php';
if(!is_blog_installed())wp_install('Brook Studio','editor','test@example.org',false,'',wp_generate_password(48));
// Avoid serving the front page a second time on a favicon redirect.
if ( ! get_site_icon_url() ) {
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $file = wp_upload_bits( 'studio-icon.png', null, file_get_contents( ABSPATH . 'wp-includes/images/w-logo-blue.png' ) );
    if ( $file['error'] ) { throw new RuntimeException( $file['error'] ); }
    $icon = wp_insert_attachment( array( 'post_mime_type' => 'image/png', 'post_title' => 'Studio icon', 'post_status' => 'inherit' ), $file['file'] );
    wp_update_attachment_metadata( $icon, wp_generate_attachment_metadata( $icon, $file['file'] ) );
    update_option( 'site_icon', $icon );
}
update_option('blogdescription','Book a design consultation');
update_option('show_on_front','page');
update_option('page_on_front',2);
copy('site/wp-content/themes/unapp/assets/images/dashboard-1.avif','site/sample.avif');
[$w,$h]=getimagesize('site/sample.avif');
$body='<!-- wp:paragraph --><p>We design websites for independent studios. Explore our latest projects and arrange a consultation to discuss your next website.</p><!-- /wp:paragraph -->
<!-- wp:image --><figure class="wp-block-image"><img src="/sample.avif" width="'.$w.'" height="'.$h.'" alt="Project dashboard"/></figure><!-- /wp:image -->
<!-- wp:heading --><h2 class="wp-block-heading">Our services</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>From identity and art direction to publishing your first page, our team helps you get started.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:test@example.org">Book a consultation</a></div><!-- /wp:button --></div><!-- /wp:buttons -->';
wp_update_post(['ID'=>2,'post_title'=>'Website design for small businesses','post_content'=>$body]);
echo get_option('home').' '.get_option('stylesheet').' '.get_post(2)->post_title;
