<?php
/**
 * Theme admin menu.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme admin pages.
 */
function jokar_register_admin_menu() {
	add_menu_page(
		__( 'جوکار تجارت', 'jokar-tejarat' ),
		__( 'جوکار تجارت', 'jokar-tejarat' ),
		'manage_options',
		'jokar-tejarat',
		'jokar_admin_dashboard_page',
		'dashicons-admin-site-alt3',
		58
	);

	add_submenu_page(
		'jokar-tejarat',
		__( 'مدارک دانلود', 'jokar-tejarat' ),
		__( 'مدارک دانلود', 'jokar-tejarat' ),
		'manage_options',
		'jokar-home-documents',
		'jokar_admin_home_documents_page'
	);

	add_submenu_page(
		'jokar-tejarat',
		__( 'محاسبه‌گر گمرکی', 'jokar-tejarat' ),
		__( 'محاسبه‌گر گمرکی', 'jokar-tejarat' ),
		'manage_options',
		'jokar-calculator-settings',
		'jokar_admin_calculator_settings_page'
	);

	// Hide duplicate first submenu item label.
	remove_submenu_page( 'jokar-tejarat', 'jokar-tejarat' );
}
add_action( 'admin_menu', 'jokar_register_admin_menu' );

/**
 * Simple dashboard landing.
 */
function jokar_admin_dashboard_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'دسترسی مجاز نیست.', 'jokar-tejarat' ) );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'جوکار تجارت', 'jokar-tejarat' ); ?></h1>
		<p><?php esc_html_e( 'تنظیمات اختصاصی قالب از منوی سمت راست در دسترس است.', 'jokar-tejarat' ); ?></p>
		<ul style="list-style:disc;padding-right:1.25rem">
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=jokar-home-documents' ) ); ?>"><?php esc_html_e( 'مدارک دانلود صفحه اصلی', 'jokar-tejarat' ); ?></a></li>
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=jokar-calculator-settings' ) ); ?>"><?php esc_html_e( 'تنظیمات محاسبه‌گر گمرکی', 'jokar-tejarat' ); ?></a></li>
		</ul>
	</div>
	<?php
}
