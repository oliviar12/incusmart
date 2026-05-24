<?php
/**
 * Title: Contact Section
 * Slug: ac-repair-solutions/contact-section
 * Categories: ac-repair-solutions
 * Keywords: contact-section
 * Block Types: core/post-content
 * Post Types: page, wp_template
 */
?>

<!-- wp:group {"className":"contact-section","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group contact-section" style="margin-top:0;margin-bottom:0"><!-- wp:group {"align":"full","style":{"spacing":{"padding":{"right":"0","left":"0"}}},"layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group alignfull" style="padding-right:0;padding-left:0"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"0"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"id":1888,"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/contact-img1.png" alt="" class="wp-image-1888"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"id":1889,"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/contact-img2.png" alt="" class="wp-image-1889"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"className":"contact-content","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"primary","layout":{"type":"constrained"}} -->
<div class="wp-block-group contact-content has-primary-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":3,"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"28px","fontStyle":"normal","fontWeight":"600"}},"textColor":"base","fontFamily":"body"} -->
<h3 class="wp-block-heading has-base-color has-text-color has-link-color has-body-font-family" style="font-size:28px;font-style:normal;font-weight:600"><?php echo esc_html__( 'Need AC Repair Solutions?', 'ac-repair-solutions' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"contact-info","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group contact-info"><!-- wp:html -->
<i class="fa-solid fa-location-dot"></i>
<!-- /wp:html -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"500"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"base","fontFamily":"body"} -->
<p class="has-base-color has-text-color has-link-color has-body-font-family" style="margin-top:0;margin-bottom:0;font-size:18px;font-style:normal;font-weight:500"><?php echo esc_html__( 'Address: 245 Sunset Cooling Street, USA', 'ac-repair-solutions' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"contact-info","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group contact-info"><!-- wp:html -->
<i class="fa-solid fa-phone"></i>
<!-- /wp:html -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"500"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"base","fontFamily":"body"} -->
<p class="has-base-color has-text-color has-link-color has-body-font-family" style="margin-top:0;margin-bottom:0;font-size:18px;font-style:normal;font-weight:500"><a href="tel:1234567890"><?php echo esc_html__( '+1234567890', 'ac-repair-solutions' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"contact-info","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group contact-info"><!-- wp:html -->
<i class="fa-solid fa-envelope"></i>
<!-- /wp:html -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"500"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"base","fontFamily":"body"} -->
<p class="has-base-color has-text-color has-link-color has-body-font-family" style="margin-top:0;margin-bottom:0;font-size:18px;font-style:normal;font-weight:500"><a href="mailto:CoolBreezePro@example.com"><?php echo esc_html__( 'CoolBreezePro@example.com', 'ac-repair-solutions' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:button {"backgroundColor":"secondary","textColor":"primary","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontSize":"17px","fontStyle":"normal","fontWeight":"500"},"border":{"radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"}},"spacing":{"padding":{"left":"var:preset|spacing|40","right":"var:preset|spacing|40","top":"var:preset|spacing|10","bottom":"var:preset|spacing|10"}}},"fontFamily":"body"} -->
<div class="wp-block-button"><a href="#" class="wp-block-button__link has-primary-color has-secondary-background-color has-text-color has-background has-link-color has-body-font-family has-custom-font-size wp-element-button" style="border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:0px;padding-top:var(--wp--preset--spacing--10);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--40);font-size:17px;font-style:normal;font-weight:500"><?php echo esc_html__( 'Call Now', 'ac-repair-solutions' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->