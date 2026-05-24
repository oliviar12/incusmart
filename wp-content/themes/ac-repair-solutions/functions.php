<?php
/**
 * AC Repair Solutions functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @subpackage AC Repair Solutions
 * @since AC Repair Solutions 1.0
 */

if ( ! function_exists( 'ac_repair_solutions_setup' ) ) :
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which runs
 * before the init hook. The init hook is too late for some features, such as indicating
 * support post thumbnails.
 */
function ac_repair_solutions_setup() {
	load_theme_textdomain( 'ac-repair-solutions', get_template_directory() . '/languages' );
}
endif;
add_action( 'after_setup_theme', 'ac_repair_solutions_setup' );

function ac_repair_solutions_block_assets(){
	wp_enqueue_style( 'fontawesome', get_template_directory_uri() . '/assets/font-awesome/css/all.css', array(), '7.1.0' );
	wp_enqueue_style( 'animatecss', get_template_directory_uri() . '/assets/css/animate.css');
	wp_enqueue_style( 'owlcarousel-css', get_template_directory_uri() . '/assets/css/owl.carousel.css');
	wp_enqueue_style( 'ac-repair-solutions-style', get_template_directory_uri() . '/style.css', array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script('wow-script', get_template_directory_uri() . '/assets/js/wow.js', array('jquery'));
	wp_enqueue_script('owlcarousel-js', get_template_directory_uri() . '/assets/js/owl.carousel.js', array('jquery'));
	wp_enqueue_script('ac-repair-solutions-script', get_template_directory_uri() . '/assets/js/script.js', array('jquery'), '1.0.0', true);
	wp_style_add_data( 'ac-repair-solutions-style', 'rtl', 'replace' );
}
add_action('enqueue_block_assets', 'ac_repair_solutions_block_assets');

/**
 * Load TGM.
 */
require get_template_directory() . '/inc/tgm/tgm.php';

/**
 * Notice.
 */
require_once get_template_directory() . '/inc/notice/notice.php';

/**
 * Theme Info Page.
 */
require get_template_directory() . '/inc/addon.php';

/**
 * Customizer
 */
require get_template_directory() . '/inc/customizer.php';

function ac_repair_solutions_setup_theme() {
	if ( ! defined( 'AC_REPAIR_SOLUTIONS_PREMIUM_PAGE' ) ) {
		define('AC_REPAIR_SOLUTIONS_PREMIUM_PAGE',__('https://www.theclassictemplates.com/products/ac-repair-wordpress-theme','ac-repair-solutions'));
	}
	if ( ! defined( 'AC_REPAIR_SOLUTIONS_PRO_NAME' ) ) {
		define( 'AC_REPAIR_SOLUTIONS_PRO_NAME', __( 'About AC Repair Solutions', 'ac-repair-solutions' ));
	}
	if ( ! defined( 'AC_REPAIR_SOLUTIONS_THEME_PAGE' ) ) {
		define('AC_REPAIR_SOLUTIONS_THEME_PAGE',__('https://www.theclassictemplates.com/collections/best-wordpress-templates','ac-repair-solutions'));
	}
	if ( ! defined( 'AC_REPAIR_SOLUTIONS_SUPPORT' ) ) {
		define('AC_REPAIR_SOLUTIONS_SUPPORT',__('https://wordpress.org/support/theme/ac-repair-solutions/','ac-repair-solutions'));
	}
	if ( ! defined( 'AC_REPAIR_SOLUTIONS_REVIEW' ) ) {
		define('AC_REPAIR_SOLUTIONS_REVIEW',__('https://wordpress.org/support/theme/ac-repair-solutions/reviews/','ac-repair-solutions'));
	}
	if ( ! defined( 'AC_REPAIR_SOLUTIONS_PRO_DEMO' ) ) {
		define('AC_REPAIR_SOLUTIONS_PRO_DEMO',__('https://live.theclassictemplates.com/ac-repair-solutions/','ac-repair-solutions'));
	}
	if ( ! defined( 'AC_REPAIR_SOLUTIONS_THEME_DOCUMENTATION' ) ) {
		define('AC_REPAIR_SOLUTIONS_THEME_DOCUMENTATION',__('https://live.theclassictemplates.com/demo/docs/ac-repair-solutions-free/','ac-repair-solutions'));
	}
	if ( ! defined( 'AC_REPAIR_SOLUTIONS_BUNDLE_PAGE' ) ) {
		define('AC_REPAIR_SOLUTIONS_BUNDLE_PAGE',__('https://www.theclassictemplates.com/products/wordpress-theme-bundle','ac-repair-solutions'));
	}
}
add_action('after_setup_theme', 'ac_repair_solutions_setup_theme');

function ac_repair_solutions_enqueue_admin_script($hook) {
    // Enqueue admin JS for notices
    wp_enqueue_script('ac-repair-solutions-welcome-notice', get_template_directory_uri() . '/inc/notice/notice.js', array('jquery'), '', true);
    
    // Localize script to pass data to JavaScript
    wp_localize_script('ac-repair-solutions-welcome-notice', 'ac_repair_solutions_localize', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('ac_repair_solutions_welcome_nonce'),
        'dismiss_nonce' => wp_create_nonce('ac_repair_solutions_welcome_nonce'), 
        'redirect_url' => admin_url('themes.php?page=ac-repair-solutions')
    ));
}
add_action('admin_enqueue_scripts', 'ac_repair_solutions_enqueue_admin_script');