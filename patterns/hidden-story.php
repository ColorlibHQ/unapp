<?php
/**
 * Title: Article opening
 * Slug: unapp/hidden-story
 * Inserter: no
 * Categories: posts
 * Keywords: journal
 * Viewport Width: 1400
 * Description: A title, byline and featured image in the starter’s journal layout.
 *
 * @package Unapp
 */

$unapp_view = unapp_starter_journal()['pattern'];
?>
<?php if ( 'unapp/hidden-posts-gallery' === $unapp_view ) : ?>
<!-- wp:post-featured-image {"aspectRatio":"16/9","align":"wide"} /-->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-group">
<!-- wp:post-terms {"term":"category","textAlign":"center"} /-->
<!-- wp:post-title {"textAlign":"center","level":1} /-->
<!-- wp:pattern {"slug":"unapp/hidden-post-meta"} /-->
</div>
<!-- /wp:group -->
<?php elseif ( 'unapp/hidden-posts-rows' === $unapp_view && has_post_thumbnail() ) : ?>
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide">
<!-- wp:column {"verticalAlignment":"center","width":"55%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%;">
<!-- wp:post-terms {"term":"category","textAlign":"center"} /-->
<!-- wp:post-title {"textAlign":"center","level":1} /-->
<!-- wp:pattern {"slug":"unapp/hidden-post-meta"} /-->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"45%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%;">
<!-- wp:post-featured-image {"aspectRatio":"4/3","style":{"border":{"radius":"12px"}}} /-->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<?php else : ?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-group">
<!-- wp:post-terms {"term":"category","textAlign":"center"} /-->
<!-- wp:post-title {"textAlign":"center","level":1} /-->
<!-- wp:pattern {"slug":"unapp/hidden-post-meta"} /-->
</div>
<!-- /wp:group -->
<!-- wp:post-featured-image {"aspectRatio":"16/9","align":"wide","style":{"border":{"radius":"16px"}}} /-->
<?php endif; ?>
