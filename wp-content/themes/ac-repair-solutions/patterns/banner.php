<?php
/**
 * Title: Banner
 * Slug: ac-repair-solutions/banner
 * Categories: ac-repair-solutions
 * Keywords: banner
 * Block Types: core/post-content
 * Post Types: page, wp_template
 */
?>

<!-- wp:group {"className":"banner-section","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-group banner-section" style="margin-top:0;margin-bottom:0"><!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/banner-bg.png","id":1843,"dimRatio":90,"overlayColor":"secondary","isUserOverlayColor":true,"sizeSlug":"large","align":"full","style":{"spacing":{"padding":{"right":"0","left":"0","top":"var:preset|spacing|60","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-cover alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-right:0;padding-bottom:0;padding-left:0"><img class="wp-block-cover__image-background wp-image-1843 size-large" alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/banner-bg.png" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-secondary-background-color has-background-dim-90 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"verticalAlignment":"center","width":"70%","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|40"}}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-bottom:var(--wp--preset--spacing--40);flex-basis:70%"><!-- wp:group {"className":"banner-content","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group banner-content" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"40px","fontStyle":"normal","fontWeight":"600"}},"textColor":"base","fontFamily":"body"} -->
<h2 class="wp-block-heading has-base-color has-text-color has-link-color has-body-font-family" style="font-size:40px;font-style:normal;font-weight:600"><?php echo esc_html__( 'Super Fast AC Repair', 'ac-repair-solutions' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-primary-color"><?php echo esc_html__( 'Technicians', 'ac-repair-solutions' ); ?></mark></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"18px"},"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"textColor":"base","fontFamily":"body"} -->
<p class="has-base-color has-text-color has-link-color has-body-font-family" style="margin-top:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--20);font-size:18px"><?php echo esc_html__( 'Keeping your home & office cool with expert AC Repair Solutions, installation & maintenance services.', 'ac-repair-solutions' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"secondary","textColor":"primary","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontSize":"15px","fontStyle":"normal","fontWeight":"500","letterSpacing":"0px"},"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"},"width":"1px"},"spacing":{"padding":{"left":"var:preset|spacing|20","right":"var:preset|spacing|20","top":"10px","bottom":"10px"}}},"fontFamily":"body","borderColor":"primary"} -->
<div class="wp-block-button"><a href="#" class="wp-block-button__link has-primary-color has-secondary-background-color has-text-color has-background has-link-color has-border-color has-primary-border-color has-body-font-family has-custom-font-size wp-element-button" style="border-width:1px;border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:0px;padding-top:10px;padding-right:var(--wp--preset--spacing--20);padding-bottom:10px;padding-left:var(--wp--preset--spacing--20);font-size:15px;font-style:normal;font-weight:500;letter-spacing:0px"><?php echo esc_html__( 'Book AC Service', 'ac-repair-solutions' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%"><!-- wp:image {"id":1846,"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/banner-img.png" alt="" class="wp-image-1846"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->