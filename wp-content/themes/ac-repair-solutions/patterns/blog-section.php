<?php
/**
 * Title: Blog Section
 * Slug: ac-repair-solutions/blog-section
 * Categories: ac-repair-solutions
 * Keywords: blog-section
 * Block Types: core/post-content
 * Post Types: page, wp_template
 */
?>

<!-- wp:group {"metadata":{"name":"Blog Section"},"className":"blog-section","style":{"spacing":{"padding":{"right":"0px","left":"0px","top":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}},"border":{"radius":"15px"}},"gradient":"section-background","layout":{"type":"constrained","contentSize":"85%"}} -->
<div class="wp-block-group blog-section has-section-background-gradient-background has-background" style="border-radius:15px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-right:0px;padding-left:0px"><!-- wp:group {"className":"blog-head-box wow fadeInDown","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|20"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group blog-head-box wow fadeInDown" style="padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"primary","fontFamily":"body"} -->
<p class="has-text-align-center has-primary-color has-text-color has-link-color has-body-font-family" style="margin-top:0;margin-bottom:0;font-size:18px;font-style:normal;font-weight:600"><?php echo esc_html__( 'our blog', 'ac-repair-solutions' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":3,"style":{"elements":{"link":{"color":{"text":"var:preset|color|secondary"}}},"typography":{"fontSize":"30px","fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"var:preset|spacing|10","bottom":"0"}}},"textColor":"secondary","fontFamily":"body"} -->
<h3 class="wp-block-heading has-text-align-center has-secondary-color has-text-color has-link-color has-body-font-family" style="margin-top:var(--wp--preset--spacing--10);margin-bottom:0;font-size:30px;font-style:normal;font-weight:600"><?php echo esc_html__( 'Cooling Tips & AC Maintenance Guide', 'ac-repair-solutions' ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":12,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"metadata":{"categories":["posts"],"patternName":"core/query-standard-posts","name":"Standard"},"className":"blog-main-box wow fadeInUp"} -->
<div class="wp-block-query blog-main-box wow fadeInUp"><!-- wp:post-template {"className":"owl-carousel"} -->
<!-- wp:group {"className":"blog-box","style":{"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"},"width":"0px","style":"none"},"spacing":{"padding":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}}},"backgroundColor":"base","layout":{"type":"default"}} -->
<div class="wp-block-group blog-box has-base-background-color has-background" style="border-style:none;border-width:0px;border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:0px;padding-top:0px;padding-right:0px;padding-bottom:0px;padding-left:0px"><!-- wp:group {"align":"wide","className":"blog-img-box","style":{"color":{"background":"#d7d7d7"},"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"}},"dimensions":{"minHeight":"350px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide blog-img-box has-background" style="border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:0px;background-color:#d7d7d7;min-height:350px"><!-- wp:post-featured-image {"isLink":true,"height":"350px","align":"wide","className":"blog-img","style":{"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"}}}} /-->

<!-- wp:group {"className":"blog-date-box","style":{"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"}},"spacing":{"margin":{"top":"0px"}}},"backgroundColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group blog-date-box has-primary-background-color has-background" style="border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:0px;margin-top:0px"><!-- wp:post-date {"textAlign":"center","format":"j M","metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"blog-date","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"600"},"spacing":{"padding":{"top":"5px","bottom":"5px","left":"8px","right":"8px"}},"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"}}},"textColor":"base","fontFamily":"body"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"blog-content","style":{"spacing":{"margin":{"top":"0px"},"padding":{"top":"15px","bottom":"15px","left":"15px","right":"15px"}},"color":{"background":"#ffffffcc"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group blog-content has-background" style="background-color:#ffffffcc;margin-top:0px;padding-top:15px;padding-right:15px;padding-bottom:15px;padding-left:15px"><!-- wp:post-title {"isLink":true,"className":"blog-title","style":{"typography":{"fontSize":"20px","fontStyle":"normal","fontWeight":"600"},"elements":{"link":{"color":{"text":"var:preset|color|secondary"}}},"spacing":{"margin":{"top":"14px"}}},"textColor":"secondary","fontFamily":"body"} /-->

<!-- wp:post-excerpt {"moreText":"Read More","excerptLength":15,"className":"blog-excerpt","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|tertiary"}}},"spacing":{"margin":{"top":"12px"}}},"textColor":"tertiary"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->