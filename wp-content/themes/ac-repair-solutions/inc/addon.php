<?php
/*
 * @package AC Repair Solutions
 */


 function ac_repair_solutions_admin_enqueue_scripts() {
    wp_enqueue_style( 'ac-repair-solutions-admin-style', esc_url( get_template_directory_uri() ).'/assets/css/addon.css' );
}
add_action( 'admin_enqueue_scripts', 'ac_repair_solutions_admin_enqueue_scripts' );

function ac_repair_solutions_theme_info_menu_link() {

    $ac_repair_solutions_theme = wp_get_theme();
    add_theme_page(
        /* translators: 1: Theme name. */
        sprintf( esc_html__( 'Welcome to %1$s', 'ac-repair-solutions' ), $ac_repair_solutions_theme->get( 'Name' )),
        esc_html__( 'Theme Info', 'ac-repair-solutions' ),
        'edit_theme_options',
        'ac-repair-solutions',
        'ac_repair_solutions_theme_info_page'
    );
}
add_action( 'admin_menu', 'ac_repair_solutions_theme_info_menu_link' );

function ac_repair_solutions_theme_info_page() {

    $ac_repair_solutions_theme = wp_get_theme();
    ?>
<div class="wrap theme-info-wrap">
    <h1><?php printf( esc_html__( 'Welcome to %1$s', 'ac-repair-solutions' ), esc_html($ac_repair_solutions_theme->get( 'Name' ))); ?>
    </h1>
    <p class="theme-description">
    <?php esc_html_e( 'Do you want to configure this theme? Look no further, our easy-to-follow theme documentation will walk you through it.', 'ac-repair-solutions' ); ?>
    </p>
    <div class="columns-wrapper clearfix theme-demo">
        <div class="column column-quarter clearfix start-box"></div>
        <div class="column column-first clearfix">
            <div class="important-link">
                <div class="main-box columns-wrapper clearfix">

                    <div class="themelink column column-half column-border clearfix">
                        <p><strong><?php esc_html_e( 'Free Theme Documentation', 'ac-repair-solutions' ); ?></strong></p>
                        <p><?php esc_html_e( 'Need more details? Please check our complete and detailed documentation for full theme setup.', 'ac-repair-solutions' ); ?></p>
                        <a href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_THEME_DOCUMENTATION ); ?>" target="_blank">
                        <?php esc_html_e( 'Documentation', 'ac-repair-solutions' ); ?>
                        </a>
                    </div>

                    <div class="themelink column column-half column-padding clearfix">
                        <p><strong><?php esc_html_e( 'Need Help?', 'ac-repair-solutions' ); ?></strong></p>
                        <p><?php esc_html_e( 'Go to our support forum to help you out in case of queries and doubts regarding our theme.', 'ac-repair-solutions' ); ?></p>
                        <a href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_SUPPORT ); ?>" target="_blank">
                        <?php esc_html_e( 'Contact Us', 'ac-repair-solutions' ); ?>
                        </a>
                    </div>
                </div>
                <hr>
                <div class="main-box columns-wrapper clearfix">

                    <div class="themelink column column-half column-border clearfix">
                        <p><strong><?php esc_html_e( 'Pro version of our theme', 'ac-repair-solutions' ); ?></strong></p>
                        <p><?php esc_html_e( 'Are you excited for our theme? Then we will proceed for pro version of theme.', 'ac-repair-solutions' ); ?></p>
                        <a class="get-premium" href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_PREMIUM_PAGE ); ?>" target="_blank">
                        <?php esc_html_e( 'Get Premium', 'ac-repair-solutions' ); ?>
                        </a>
                    </div>

                    <div class="themelink column column-half column-padding clearfix">
                        <p><strong><?php esc_html_e( 'Leave us a review', 'ac-repair-solutions' ); ?></strong></p>
                        <p><?php esc_html_e( 'Are you enjoying our theme? We would love to hear your feedback.', 'ac-repair-solutions' ); ?></p>
                        <a href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_REVIEW ); ?>" target="_blank">
                        <?php esc_html_e( 'Rate This Theme', 'ac-repair-solutions' ); ?>
                        </a>
                    </div>

                </div>
            </div>
        </div>
        <div class="column column-quarter clearfix start-box"> 
            <div class="bundle-info">
                <img src="<?php echo esc_url( get_template_directory_uri().'/assets/images/bundle.png'); ?>" alt="<?php echo esc_attr( 'screenshot', 'ac-repair-solutions'); ?>" class="bundle-image"/>
                <div class="bundle-content themelink">
                    <h3><?php esc_html_e( 'WordPress Theme Bundle', 'ac-repair-solutions' ); ?></h3>
                    <small><b><?php esc_html_e( 'Get access to a collection of 100+ stunning WordPress themes for just $99 — featuring designs for every business niche!', 'ac-repair-solutions' ); ?></small></b>

                    <div class="bundle-bottom">
                        <div class="coupon-box">
                            <span class="discount"><?php esc_html_e( 'Get 20% Flat Discount', 'ac-repair-solutions' ); ?></span>
                            <span class="coupon"><?php esc_html_e( 'Use Coupon : CLASSIC20', 'ac-repair-solutions' ); ?></span>
                        </div>
                        <a class="get-premium" href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_BUNDLE_PAGE ); ?>" target="_blank">
                        <?php esc_html_e( 'Get Bundle', 'ac-repair-solutions' ); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="getting-started">
        <div class="section">
            <h3><?php 
            /* translators: %s: Theme name. */
            printf( esc_html__( 'Getting started with %s', 'ac-repair-solutions' ),
            esc_html($ac_repair_solutions_theme->get( 'Name' ))); ?></h3>
            <div class="columns-wrapper clearfix">
                <div class="column column-half clearfix">
                    <div class="section themelink">
                        <div class="">
                            <a class="" href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_PREMIUM_PAGE ); ?>" target="_blank"><?php esc_html_e( 'Get Premium', 'ac-repair-solutions' ); ?></a>
                            <a href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_PRO_DEMO ); ?>" target="_blank"><?php esc_html_e( 'View Demo', 'ac-repair-solutions' ); ?></a>
                            <a class="get-premium" href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_BUNDLE_PAGE ); ?>" target="_blank"><?php esc_html_e( 'Bundle of 100+ Themes at $99', 'ac-repair-solutions' ); ?></a>
                        </div>
                        <div class="theme-description-1"><?php echo esc_html($ac_repair_solutions_theme->get( 'Description' )); ?></div>
                    </div>
                </div>
                <div class="column column-half clearfix">
                    <img src="<?php echo esc_url( $ac_repair_solutions_theme->get_screenshot() ); ?>" alt="<?php echo esc_attr( 'screenshot', 'ac-repair-solutions'); ?>"/>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div id="theme-author">
        <p><?php
        /* translators: 1: Theme name, 2: Author name, 3: Call to action text. */
        printf( esc_html__( '%1$s is proudly brought to you by %2$s. If you like this theme, %3$s :)', 'ac-repair-solutions' ),
            esc_html($ac_repair_solutions_theme->get( 'Name' )),
            '<a target="_blank" href="' . esc_url( 'https://www.theclassictemplates.com/', 'ac-repair-solutions' ) . '">classictemplate</a>',
            '<a target="_blank" href="' . esc_url(AC_REPAIR_SOLUTIONS_REVIEW ) . '" title="' . esc_attr__( 'Rate it', 'ac-repair-solutions' ) . '">' . esc_html_x( 'rate it', 'If you like this theme, rate it', 'ac-repair-solutions' ) . '</a>'
        );
        ?></p>
    </div>
</div>
<?php
}
?>