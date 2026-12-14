<?php
/**
 * Title: Footer
 * Slug: unapp/hidden-default-footer
 * Inserter: no
 * Categories: footer
 * Keywords: footer
 * Viewport Width: 1400
 * Description: Site footer.
 *
 * @package Unapp
 */

$unapp_setup         = get_option( 'unapp_front_page_setup', array() );
$unapp_site          = get_option( 'unapp_active_starter', array() );
$unapp_legacy_footer = ! empty( $unapp_setup['home'] )
	&& 'saas' === ( $unapp_site['slug'] ?? 'saas' )
	&& version_compare( $unapp_setup['version'] ?? '0', '2.6.1-rc.1', '<' );
?>
<?php if ( $unapp_legacy_footer ) : ?>
<!-- wp:pattern {"slug":"unapp/footer"} /-->
<?php else : ?>
<!-- wp:pattern {"slug":"unapp/footer-bar"} /-->
<?php endif; ?>
