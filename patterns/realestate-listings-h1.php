<?php
/**
 * Title: Property: listings (opening a page)
 * Slug: unapp/realestate-listings-h1
 * Inserter: no
 * Categories: unapp, unapp_realestate, unapp_content
 * Viewport Width: 1400
 * Description: Page introduction with a single main heading and editable blocks.
 *
 * @package Unapp
 */

$unapp_listings = array(
	array(
		'image' => 'property-crescent',
		'name'  => _x( 'Lansdown Crescent', 'Property name', 'unapp' ),
		'price' => _x( '£1,250,000', 'Property price', 'unapp' ),
		'meta'  => _x( '4 bed · 2 bath · Grade I listed', 'Property details', 'unapp' ),
	),
	array(
		'image' => 'property-flat',
		'name'  => _x( 'Walcot Street', 'Property name', 'unapp' ),
		'price' => _x( '£465,000', 'Property price', 'unapp' ),
		'meta'  => _x( '2 bed · 1 bath · Top-floor flat', 'Property details', 'unapp' ),
	),
	array(
		'image' => 'property-mill',
		'name'  => _x( 'Bathford Mill', 'Property name', 'unapp' ),
		'price' => _x( '£720,000', 'Property price', 'unapp' ),
		'meta'  => _x( '3 bed · 2 bath · Converted mill', 'Property details', 'unapp' ),
	),
	array(
		'image' => 'property-terrace',
		'name'  => _x( 'Bear Flat', 'Property name', 'unapp' ),
		'price' => _x( '£389,000', 'Property price', 'unapp' ),
		'meta'  => _x( '2 bed · 1 bath · Victorian terrace', 'Property details', 'unapp' ),
	),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"},"anchor":"listings","className":"unapp-opening unapp-page-realestate unapp-index-realestate-listings"} -->
<div class="wp-block-group alignfull unapp-opening unapp-page-realestate unapp-index-realestate-listings" id="listings" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"align":"center","textColor":"primary","fontFamily":"heading","fontSize":"small","style":{"typography":{"fontWeight":"600","letterSpacing":"0.12em","textTransform":"uppercase"}}} -->
<p class="has-text-align-center has-primary-color has-text-color has-heading-font-family has-small-font-size" style="font-weight:600;letter-spacing:0.12em;text-transform:uppercase;"><?php echo esc_html_x( 'For sale', 'Section eyebrow label', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"textAlign":"center","fontSize":"xx-large","style":{"typography":{"lineHeight":"1.2"}}} -->
<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size" style="line-height:1.2;"><?php esc_html_e( 'On the books this week', 'unapp' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"large"} -->
<p class="has-text-align-center has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Everything we are selling, with the price on it. No \'guide price on application\'.', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"wide","className":"unapp-grid-4","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":4}} -->
<div class="wp-block-group alignwide unapp-grid-4">
<?php foreach ( $unapp_listings as $unapp_listing ) : ?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:image {"width":"100%","aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"20px"}}} -->
<figure class="wp-block-image size-full is-resized has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/showcase/' . $unapp_listing['image'] . '.webp' ) ); ?>" alt="<?php echo esc_attr( $unapp_listing['name'] ); ?>" style="border-radius:20px;aspect-ratio:4/3;object-fit:cover;width:100%;height:auto"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $unapp_listing['name'] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"primary","style":{"typography":{"fontWeight":"700"}}} -->
<p class="has-primary-color has-text-color" style="font-weight:700;"><?php echo esc_html( $unapp_listing['price'] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $unapp_listing['meta'] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
