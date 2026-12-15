<?php
/**
 * Title: Fitness: memberships (opening a page)
 * Slug: unapp/fitness-memberships-h1
 * Inserter: no
 * Categories: unapp, unapp_fitness, unapp_pricing, pricing
 * Viewport Width: 1400
 * Description: Page introduction with a single main heading and editable blocks.
 *
 * @package Unapp
 */

$unapp_fitness_plans = array(
	array(
		'name'     => _x( 'Off-peak', 'Membership name', 'unapp' ),
		'price'    => _x( '39', 'Membership price', 'unapp' ),
		'note'     => _x( 'Weekdays before 16:00 and all weekend.', 'Membership note', 'unapp' ),
		'cta'      => _x( 'Ask about off-peak', 'Membership button', 'unapp' ),
		'featured' => false,
		'features' => array( _x( 'Every off-peak class', 'Membership feature', 'unapp' ), _x( 'Open gym whenever we are open', 'Membership feature', 'unapp' ), _x( 'Programme reviewed each month', 'Membership feature', 'unapp' ) ),
	),
	array(
		'name'     => _x( 'Full', 'Membership name', 'unapp' ),
		'price'    => _x( '59', 'Membership price', 'unapp' ),
		'note'     => _x( 'Any class, any hour we are open.', 'Membership note', 'unapp' ),
		'cta'      => _x( 'Ask about full membership', 'Membership button', 'unapp' ),
		'featured' => true,
		'features' => array( _x( 'Every class on the timetable', 'Membership feature', 'unapp' ), _x( 'Open gym whenever we are open', 'Membership feature', 'unapp' ), _x( 'Programme reviewed each month', 'Membership feature', 'unapp' ), _x( 'Bring a friend once a month', 'Membership feature', 'unapp' ) ),
	),
	array(
		'name'     => _x( 'Coached', 'Membership name', 'unapp' ),
		'price'    => _x( '120', 'Membership price', 'unapp' ),
		'note'     => _x( 'Small-group coaching, four to a coach.', 'Membership note', 'unapp' ),
		'cta'      => _x( 'Talk to a coach', 'Membership button', 'unapp' ),
		'featured' => false,
		'features' => array( _x( 'Everything in Full', 'Membership feature', 'unapp' ), _x( 'Two coached sessions a week', 'Membership feature', 'unapp' ), _x( 'Written programme, updated fortnightly', 'Membership feature', 'unapp' ), _x( 'Video review of your lifts', 'Membership feature', 'unapp' ) ),
	),
);
?>
<!-- wp:group {"align":"full","className":"is-style-section-soft unapp-opening unapp-page-fitness","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"},"anchor":"memberships"} -->
<div class="wp-block-group alignfull unapp-opening unapp-page-fitness is-style-section-soft" id="memberships" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide">
<!-- wp:column {"verticalAlignment":"center","width":"60%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%;">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"align":"center","textColor":"primary","fontFamily":"heading","fontSize":"small","style":{"typography":{"fontWeight":"600","letterSpacing":"0.12em","textTransform":"uppercase"}}} -->
<p class="has-text-align-center has-primary-color has-text-color has-heading-font-family has-small-font-size" style="font-weight:600;letter-spacing:0.12em;text-transform:uppercase;"><?php echo esc_html_x( 'Memberships', 'Section eyebrow label', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"textAlign":"center","fontSize":"xx-large","style":{"typography":{"lineHeight":"1.2"}}} -->
<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size" style="line-height:1.2;"><?php esc_html_e( 'Three ways to train here', 'unapp' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"large"} -->
<p class="has-text-align-center has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Monthly rolling, cancel with a month\'s notice, no joining fee and no twelve-month contract to sign.', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"40%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%;">
<!-- wp:image {"width":"100%","aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"unapp-art-slice"} -->
<figure class="wp-block-image size-full is-resized unapp-art-slice"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/showcase/fitness-community.webp' ) ); ?>" alt="<?php esc_attr_e( 'A group training together under the brick arches', 'unapp' ); ?>" style="aspect-ratio:4/3;object-fit:cover;width:100%;height:auto"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:group {"align":"wide","className":"unapp-grid-3","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3}} -->
<div class="wp-block-group alignwide unapp-grid-3">
<?php foreach ( $unapp_fitness_plans as $unapp_fitness_plan ) : ?>
<?php if ( $unapp_fitness_plan['featured'] ) : ?>
<!-- wp:group {"className":"is-style-elevated","style":{"border":{"radius":"20px"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group is-style-elevated" style="border-radius:20px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $unapp_fitness_plan['name'] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $unapp_fitness_plan['note'] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"horizontal","verticalAlignment":"bottom"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"fontSize":"xxx-large","style":{"typography":{"fontWeight":"700","lineHeight":"1"}}} -->
<p class="has-xxx-large-font-size" style="font-weight:700;line-height:1;"><?php echo esc_html( sprintf( /* translators: %s: monthly price, a number. */ _x( '£%s', 'Membership price with currency', 'unapp' ), $unapp_fitness_plan['price'] ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'a month', 'Membership period', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:list {"className":"is-style-checklist"} -->
<ul class="wp-block-list is-style-checklist">
<?php foreach ( $unapp_fitness_plan['features'] as $unapp_fitness_feature ) : ?>
<!-- wp:list-item -->
<li><?php echo esc_html( $unapp_fitness_feature ); ?></li>
<!-- /wp:list-item -->
<?php endforeach; ?>
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group">
<?php if ( $unapp_fitness_plan['featured'] ) : ?>
<!-- wp:paragraph {"textColor":"primary","fontSize":"small","style":{"typography":{"fontWeight":"600","letterSpacing":"0.06em","textTransform":"uppercase"}}} -->
<p class="has-primary-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.06em;text-transform:uppercase;"><?php echo esc_html_x( 'Most members choose this', 'Highlighted membership badge', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"width":100} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( 'mailto:hello@archtwelve.example?subject=' . rawurlencode( sprintf( /* translators: %s: membership name. */ _x( 'Membership: %s', 'Email subject line', 'unapp' ), $unapp_fitness_plan['name'] ) ) ); ?>"><?php echo esc_html( $unapp_fitness_plan['cta'] ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<?php else : ?>
<!-- wp:group {"className":"is-style-card","style":{"border":{"radius":"20px"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group is-style-card" style="border-radius:20px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $unapp_fitness_plan['name'] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $unapp_fitness_plan['note'] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"horizontal","verticalAlignment":"bottom"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"fontSize":"xxx-large","style":{"typography":{"fontWeight":"700","lineHeight":"1"}}} -->
<p class="has-xxx-large-font-size" style="font-weight:700;line-height:1;"><?php echo esc_html( sprintf( /* translators: %s: monthly price, a number. */ _x( '£%s', 'Membership price with currency', 'unapp' ), $unapp_fitness_plan['price'] ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'a month', 'Membership period', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:list {"className":"is-style-checklist"} -->
<ul class="wp-block-list is-style-checklist">
<?php foreach ( $unapp_fitness_plan['features'] as $unapp_fitness_feature ) : ?>
<!-- wp:list-item -->
<li><?php echo esc_html( $unapp_fitness_feature ); ?></li>
<!-- /wp:list-item -->
<?php endforeach; ?>
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group">
<?php if ( $unapp_fitness_plan['featured'] ) : ?>
<!-- wp:paragraph {"textColor":"primary","fontSize":"small","style":{"typography":{"fontWeight":"600","letterSpacing":"0.06em","textTransform":"uppercase"}}} -->
<p class="has-primary-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.06em;text-transform:uppercase;"><?php echo esc_html_x( 'Most members choose this', 'Highlighted membership badge', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"width":100} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( 'mailto:hello@archtwelve.example?subject=' . rawurlencode( sprintf( /* translators: %s: membership name. */ _x( 'Membership: %s', 'Email subject line', 'unapp' ), $unapp_fitness_plan['name'] ) ) ); ?>"><?php echo esc_html( $unapp_fitness_plan['cta'] ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<?php endif; ?>
<?php endforeach; ?>
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Students, NHS staff and over-65s take 20% off any membership — just ask at the desk.', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
