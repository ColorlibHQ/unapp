<?php
/**
 * Title: Courses: the timetable (opening a page)
 * Slug: unapp/education-courses-h1
 * Inserter: no
 * Categories: unapp, unapp_education, unapp_content
 * Viewport Width: 1400
 * Description: Page introduction with a single main heading and editable blocks.
 *
 * @package Unapp
 */

$unapp_courses = array(
	array(
		'name'   => _x( "Woodwork: the first joint", 'Course name', 'unapp' ),
		'length' => _x( '6 evenings', 'Course length', 'unapp' ),
		'price'  => _x( '£320', 'Course price', 'unapp' ),
		'text'   => _x( "Hand tools only. You leave with a stool you made and did not glue in a panic.", 'Course description', 'unapp' ),
	),
	array(
		'name'   => _x( "Letterpress", 'Course name', 'unapp' ),
		'length' => _x( '2 days', 'Course length', 'unapp' ),
		'price'  => _x( '£210', 'Course price', 'unapp' ),
		'text'   => _x( "Setting metal type, mixing ink and printing a run of fifty cards to take home.", 'Course description', 'unapp' ),
	),
	array(
		'name'   => _x( "Wheel-thrown ceramics", 'Course name', 'unapp' ),
		'length' => _x( '8 evenings', 'Course length', 'unapp' ),
		'price'  => _x( '£420', 'Course price', 'unapp' ),
		'text'   => _x( "Throwing, trimming and glazing. Everything you make gets fired.", 'Course description', 'unapp' ),
	),
	array(
		'name'   => _x( "Bookbinding", 'Course name', 'unapp' ),
		'length' => _x( '1 day', 'Course length', 'unapp' ),
		'price'  => _x( '£140', 'Course price', 'unapp' ),
		'text'   => _x( "Two sewn bindings in a day, in the good cloth rather than the practice stuff.", 'Course description', 'unapp' ),
	),
);
?>
<!-- wp:group {"align":"full","className":"unapp-course-list unapp-opening unapp-page-education","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"},"anchor":"courses"} -->
<div class="wp-block-group alignfull unapp-opening unapp-page-education unapp-course-list" id="courses" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide">
<!-- wp:column {"verticalAlignment":"center","width":"40%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%;">
<!-- wp:image {"width":"100%","aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"unapp-art-print"} -->
<figure class="wp-block-image size-full is-resized unapp-art-print"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/showcase/course-workshop.webp' ) ); ?>" alt="<?php esc_attr_e( 'A hand plane and stool on a workshop bench', 'unapp' ); ?>" style="aspect-ratio:4/3;object-fit:cover;width:100%;height:auto"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"60%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%;">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"align":"center","textColor":"primary","fontFamily":"heading","fontSize":"small","style":{"typography":{"fontWeight":"600","letterSpacing":"0.12em","textTransform":"uppercase"}}} -->
<p class="has-text-align-center has-primary-color has-text-color has-heading-font-family has-small-font-size" style="font-weight:600;letter-spacing:0.12em;text-transform:uppercase;"><?php echo esc_html_x( 'This term', 'Section eyebrow label', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"textAlign":"center","fontSize":"xx-large","style":{"typography":{"lineHeight":"1.2"}}} -->
<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size" style="line-height:1.2;"><?php esc_html_e( 'Four courses, and a waiting list for two of them', 'unapp' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"large"} -->
<p class="has-text-align-center has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Everything is capped at eight people, because that is how many benches there are.', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group">
<?php foreach ( $unapp_courses as $unapp_course ) : ?>
<!-- wp:columns {"verticalAlignment":"top","isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns are-vertically-aligned-top is-not-stacked-on-mobile">
<!-- wp:column {"verticalAlignment":"top","width":"62%","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:62%;">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $unapp_course['name'] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $unapp_course['text'] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"top","width":"38%","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:38%;">
<!-- wp:paragraph {"textColor":"primary","fontSize":"small","style":{"typography":{"fontWeight":"600","letterSpacing":"0.06em","textTransform":"uppercase"}}} -->
<p class="has-primary-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.06em;text-transform:uppercase;"><?php echo esc_html( $unapp_course['length'] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"large","style":{"typography":{"fontWeight":"700"}}} -->
<p class="has-large-font-size" style="font-weight:700;"><?php echo esc_html( $unapp_course['price'] ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:separator {"className":"is-style-wide","backgroundColor":"border"} -->
<hr class="wp-block-separator has-text-color has-border-color has-border-border-color has-alpha-channel-opacity has-border-background-color has-background is-style-wide"/>
<!-- /wp:separator -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
