<?php
/**
 * Title: Restaurant: menu (opening a page)
 * Slug: unapp/restaurant-menu-h1
 * Inserter: no
 * Categories: unapp, unapp_restaurant, unapp_features, text
 * Viewport Width: 1400
 * Description: Page introduction with a single main heading and editable blocks.
 *
 * @package Unapp
 */

$unapp_menu = array(
	array(
		'course' => _x( 'To start', 'Menu course', 'unapp' ),
		'dishes' => array( array( 'dish' => _x( "Sourdough, cultured butter", 'Menu dish', 'unapp' ), 'price' => '5' ), array( 'dish' => _x( "Devilled egg, brown crab", 'Menu dish', 'unapp' ), 'price' => '9' ), array( 'dish' => _x( "Chicory, pear, blue cheese", 'Menu dish', 'unapp' ), 'price' => '11' ) ),
	),
	array(
		'course' => _x( 'Mains', 'Menu course', 'unapp' ),
		'dishes' => array( array( 'dish' => _x( "Hake, mussels, sea vegetables", 'Menu dish', 'unapp' ), 'price' => '24' ), array( 'dish' => _x( "Short rib, onions, bone marrow", 'Menu dish', 'unapp' ), 'price' => '27' ), array( 'dish' => _x( "Celeriac, hazelnut, sage", 'Menu dish', 'unapp' ), 'price' => '19' ) ),
	),
	array(
		'course' => _x( 'To finish', 'Menu course', 'unapp' ),
		'dishes' => array( array( 'dish' => _x( "Burnt custard, rhubarb", 'Menu dish', 'unapp' ), 'price' => '8' ), array( 'dish' => _x( "Chocolate, olive oil, salt", 'Menu dish', 'unapp' ), 'price' => '9' ), array( 'dish' => _x( "Three cheeses, oatcakes", 'Menu dish', 'unapp' ), 'price' => '12' ) ),
	),
);
?>
<!-- wp:group {"align":"full","className":"is-style-section-soft unapp-menu-card unapp-opening unapp-page-restaurant","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"},"anchor":"menu"} -->
<div class="wp-block-group alignfull unapp-opening unapp-page-restaurant is-style-section-soft unapp-menu-card" id="menu" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide">
<!-- wp:column {"verticalAlignment":"center","width":"32%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:32%;">
<!-- wp:image {"width":"100%","aspectRatio":"1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"unapp-art-plate"} -->
<figure class="wp-block-image size-full is-resized unapp-art-plate"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/showcase/restaurant-seasonal.webp' ) ); ?>" alt="<?php esc_attr_e( 'Roasted fish with spring greens and herbs', 'unapp' ); ?>" style="aspect-ratio:1;object-fit:cover;width:100%;height:auto"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"68%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:68%;">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"align":"center","textColor":"primary","fontFamily":"heading","fontSize":"small","style":{"typography":{"fontWeight":"600","letterSpacing":"0.12em","textTransform":"uppercase"}}} -->
<p class="has-text-align-center has-primary-color has-text-color has-heading-font-family has-small-font-size" style="font-weight:600;letter-spacing:0.12em;text-transform:uppercase;"><?php echo esc_html_x( 'This week', 'Section eyebrow label', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"textAlign":"center","fontSize":"xx-large","style":{"typography":{"lineHeight":"1.2"}}} -->
<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size" style="line-height:1.2;"><?php esc_html_e( 'The menu changes on Wednesday', 'unapp' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"large"} -->
<p class="has-text-align-center has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Whatever the boats and the market gave us. Tell us about allergies when you book and we will work around them.', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:group {"align":"wide","className":"unapp-grid-3","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group alignwide unapp-grid-3">
<?php foreach ( $unapp_menu as $unapp_course ) : ?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"textColor":"primary","fontSize":"small","style":{"typography":{"fontWeight":"600","letterSpacing":"0.06em","textTransform":"uppercase"}}} -->
<p class="has-primary-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.06em;text-transform:uppercase;"><?php echo esc_html( $unapp_course['course'] ); ?></p>
<!-- /wp:paragraph -->
<?php foreach ( $unapp_course['dishes'] as $unapp_dish ) : ?>
<!-- wp:columns {"verticalAlignment":"top","isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|20"}}}} -->
<div class="wp-block-columns are-vertically-aligned-top is-not-stacked-on-mobile">
<!-- wp:column {"verticalAlignment":"top","width":"80%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:80%;">
<!-- wp:paragraph -->
<p><?php echo esc_html( $unapp_dish['dish'] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"top","width":"20%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:20%;">
<!-- wp:paragraph {"align":"right","textColor":"muted"} -->
<p class="has-text-align-right has-muted-color has-text-color"><?php echo esc_html( sprintf( /* translators: %s: price of the dish, a number. */ _x( '£%s', 'Menu price with currency', 'unapp' ), $unapp_dish['price'] ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Five courses at the chef\'s discretion, £48. The whole table, please.', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
