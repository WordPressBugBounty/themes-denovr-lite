<?php
/**
 * Pattern content.
 */
return array(
	'title'      => __( 'Denovr Lite Home Core Blog', 'denovr-lite' ),
	'categories' => array( 'denovr-lite-core' ),
	'content'    => '<!-- wp:group {"tagName":"section","className":"denovr-lite-blog","style":{"spacing":{"padding":{"right":"64px","left":"64px","top":"240px","bottom":"240px"},"blockGap":"64px"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group denovr-lite-blog" style="padding-top:240px;padding-right:64px;padding-bottom:240px;padding-left:64px"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:heading {"style":{"elements":{"link":{"color":{"text":"var:preset|color|gv-color-text-primary"}}},"typography":{"lineHeight":"1.4","letterSpacing":"-0.02em","fontStyle":"normal","fontWeight":"500"},"layout":{"selfStretch":"fixed","flexSize":"560px"}},"textColor":"gv-color-text-primary","fontSize":"huge"} -->
<h2 class="wp-block-heading has-gv-color-text-primary-color has-text-color has-link-color has-huge-font-size" style="font-style:normal;font-weight:500;letter-spacing:-0.02em;line-height:1.4">Explore Our Insightful Journal &amp; Articles</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":102,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"metadata":{"categories":["posts"],"patternName":"core/query-grid-posts","name":"Grid"}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"grid","columnCount":2}} -->
<!-- wp:group {"className":"denovr-lite-post-block","style":{"spacing":{"padding":{"bottom":"40px"},"blockGap":"32px"},"border":{"bottom":{"color":"var:preset|color|gv-color-border","width":"1px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
<div class="wp-block-group denovr-lite-post-block" style="border-bottom-color:var(--wp--preset--color--gv-color-border);border-bottom-width:1px;padding-bottom:40px"><!-- wp:post-featured-image {"aspectRatio":"3/2","className":"w-50"} /-->

<!-- wp:group {"className":"w-50","layout":{"type":"flex","orientation":"vertical","verticalAlignment":"center"}} -->
<div class="wp-block-group w-50"><!-- wp:post-terms {"term":"category","style":{"typography":{"fontStyle":"normal","fontWeight":"500"},"elements":{"link":{"color":{"text":"var:preset|color|gv-color-text-placeholder"}}}},"textColor":"gv-color-text-placeholder","fontSize":"big"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"fontStyle":"normal","fontWeight":"500"},"elements":{"link":{"color":{"text":"var:preset|color|gv-color-text-primary"},":hover":{"color":{"text":"var:preset|color|gv-color-text-secondary"}}}}},"textColor":"gv-color-text-primary","fontSize":"mega"} /-->

<!-- wp:post-excerpt {"excerptLength":17} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->',
	'is_sync' => false,
);
