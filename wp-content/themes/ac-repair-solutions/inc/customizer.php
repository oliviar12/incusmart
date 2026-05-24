<?php
/**
 * AC Repair Solutions: Customizer
 *
 * @subpackage AC Repair Solutions
 * @since 1.0
 */

 function ac_repair_solutions_upgrade_pro_options( $wp_customize ) {

	wp_enqueue_style('customizercustom_css', esc_url( get_template_directory_uri() ). '/assets/css/customize-controls.css');

	$wp_customize->add_section(
		'upgrade_premium',
		array(
			'title'    => esc_html__( 'About AC Repair Solutions', 'ac-repair-solutions' ),
			'priority' => 1,
		)
	);

	class AC_Repair_Solutions_Pro_Button_Customize_Control extends WP_Customize_Control {
		public $type = 'upgrade_premium';

		function render_content() {
			?>
			<div class="pro_info">
				<ul>
					<li><a class="upgrade-to-pro pro-btn" href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_PREMIUM_PAGE ); ?>" target="_blank"><i class="dashicons dashicons-cart"></i><?php esc_html_e( 'Upgrade Pro', 'ac-repair-solutions' ); ?> </a></li>

					<li><a class="upgrade-to-pro" href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_PRO_DEMO ); ?>" target="_blank"><i class="dashicons dashicons-awards"></i><?php esc_html_e( 'Premium Demo', 'ac-repair-solutions' ); ?> </a></li>
					
					<li><a class="upgrade-to-pro" href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_REVIEW ); ?>" target="_blank"><i class="dashicons dashicons-star-filled"></i><?php esc_html_e( 'Rate Us', 'ac-repair-solutions' ); ?> </a></li>
					
					<li><a class="upgrade-to-pro" href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_SUPPORT ); ?>" target="_blank"><i class="dashicons dashicons-lightbulb"></i><?php esc_html_e( 'Support Forum', 'ac-repair-solutions' ); ?> </a></li>	
					
					<li><a class="upgrade-to-pro" href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_THEME_PAGE ); ?>" target="_blank"><i class="dashicons dashicons-admin-appearance"></i><?php esc_html_e( 'Theme Page', 'ac-repair-solutions' ); ?> </a></li>
				
					<li><a class="upgrade-to-pro" href="<?php echo esc_url( AC_REPAIR_SOLUTIONS_THEME_DOCUMENTATION ); ?>" target="_blank"><i class="dashicons dashicons-visibility"></i><?php esc_html_e( 'Theme Documentation', 'ac-repair-solutions' ); ?> </a></li>
				</ul>
			</div>
			<?php
		}
	}

	$wp_customize->add_setting(
		'pro_info_buttons',
		array(
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => 'ac_repair_solutions_sanitize_text',
		)
	);

	$wp_customize->add_control(
		new AC_Repair_Solutions_Pro_Button_Customize_Control(
			$wp_customize,
			'pro_info_buttons',
			array(
				'section' => 'upgrade_premium',
			)
		)
	);
}
add_action( 'customize_register', 'ac_repair_solutions_upgrade_pro_options' );