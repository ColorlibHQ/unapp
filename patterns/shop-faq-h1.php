<?php
/**
 * Title: Shop: delivery and returns (opening a page)
 * Slug: unapp/shop-faq-h1
 * Inserter: no
 * Categories: unapp, unapp_shop, unapp_utility, faq
 * Viewport Width: 1400
 * Description: Page introduction with a single main heading and editable blocks.
 *
 * @package Unapp
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-soft unapp-opening unapp-page-shop","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"},"anchor":"delivery"} -->
<div class="wp-block-group alignfull unapp-opening unapp-page-shop is-style-section-soft" id="delivery" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);">
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide">
<!-- wp:column {"verticalAlignment":"center","width":"60%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%;">
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"align":"center","textColor":"primary","fontFamily":"heading","fontSize":"small","style":{"typography":{"fontWeight":"600","letterSpacing":"0.12em","textTransform":"uppercase"}}} -->
<p class="has-text-align-center has-primary-color has-text-color has-heading-font-family has-small-font-size" style="font-weight:600;letter-spacing:0.12em;text-transform:uppercase;"><?php echo esc_html_x( 'Before you order', 'Section eyebrow label', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"textAlign":"center","fontSize":"xx-large","style":{"typography":{"lineHeight":"1.2"}}} -->
<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size" style="line-height:1.2;"><?php esc_html_e( 'Delivery, returns and repairs', 'unapp' ); ?></h1>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"40%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%;">
<!-- wp:image {"width":"100%","aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"unapp-art-inset"} -->
<figure class="wp-block-image size-full is-resized unapp-art-inset"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/showcase/shop-workbench.webp' ) ); ?>" alt="<?php esc_attr_e( 'Stitching canvas and leather at the workbench', 'unapp' ); ?>" style="aspect-ratio:4/3;object-fit:cover;width:100%;height:auto"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group">
<!-- wp:details {"summary":"<?php echo esc_html_x( 'When will it arrive?', 'FAQ question', 'unapp' ); ?>","className":"is-style-faq-card"} -->
<details class="wp-block-details is-style-faq-card"><summary><?php echo esc_html_x( 'When will it arrive?', 'FAQ question', 'unapp' ); ?></summary>
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html_x( 'Ordered before 2pm on a weekday, it leaves the same afternoon and usually lands the next day in the UK. Europe is three to five days, the rest of the world a week or so. Tracking goes out with the dispatch email.', 'FAQ answer', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details {"summary":"<?php echo esc_html_x( 'What if it is not right?', 'FAQ question', 'unapp' ); ?>","className":"is-style-faq-card"} -->
<details class="wp-block-details is-style-faq-card"><summary><?php echo esc_html_x( 'What if it is not right?', 'FAQ question', 'unapp' ); ?></summary>
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html_x( 'Send it back within sixty days, unworn and unwashed, and we refund the lot including what you paid to have it delivered. The return postage is on us.', 'FAQ answer', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details {"summary":"<?php echo esc_html_x( 'Do you repair things?', 'FAQ question', 'unapp' ); ?>","className":"is-style-faq-card"} -->
<details class="wp-block-details is-style-faq-card"><summary><?php echo esc_html_x( 'Do you repair things?', 'FAQ question', 'unapp' ); ?></summary>
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html_x( 'Yes, at cost, for as long as we are still here. Post it to the workshop with a note about what happened and we will quote before doing anything.', 'FAQ answer', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details {"summary":"<?php echo esc_html_x( 'Is it really made where you say?', 'FAQ question', 'unapp' ); ?>","className":"is-style-faq-card"} -->
<details class="wp-block-details is-style-faq-card"><summary><?php echo esc_html_x( 'Is it really made where you say?', 'FAQ question', 'unapp' ); ?></summary>
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html_x( 'Cut, stitched and finished in Leeds by four people whose names are on the About page. Materials come from Devon, Dundee and one German thread mill.', 'FAQ answer', 'unapp' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
