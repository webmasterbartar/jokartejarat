<?php
/**
 * Contact page data and form handler.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Consultation form topic options.
 *
 * @return array<string, string>
 */
function jokar_get_contact_form_topics() {
	$topics = array(
		'import' => __( 'واردات و ترخیص', 'jokar-tejarat' ),
		'stock'  => __( 'موجودی و انتخاب مدل', 'jokar-tejarat' ),
		'calc'   => __( 'راهنمایی محاسبه گمرکی', 'jokar-tejarat' ),
		'other'  => __( 'سایر', 'jokar-tejarat' ),
	);

	return apply_filters( 'jokar_contact_form_topics', $topics );
}

/**
 * Contact aside cards.
 *
 * @return array<int, array<string, mixed>>
 */
function jokar_get_contact_info_cards() {
	$cards = array(
		array(
			'icon'  => 'call',
			'title' => __( 'تلفن', 'jokar-tejarat' ),
			'text'  => jokar_header_phone_display(),
			'link'  => array(
				'label' => __( 'تماس مستقیم', 'jokar-tejarat' ),
				'href'  => jokar_header_phone_href(),
			),
			'wide'  => false,
		),
		array(
			'icon'  => 'chat',
			'title' => __( 'ایمیل', 'jokar-tejarat' ),
			'text'  => jokar_get_site_email(),
			'link'  => array(
				'label' => __( 'ارسال ایمیل', 'jokar-tejarat' ),
				'href'  => 'mailto:' . jokar_get_site_email(),
			),
			'wide'  => false,
		),
		array(
			'icon'  => 'schedule',
			'title' => __( 'ساعت پاسخگویی', 'jokar-tejarat' ),
			'text'  => jokar_get_site_hours(),
			'link'  => null,
			'wide'  => false,
		),
		array(
			'icon'  => 'location_on',
			'title' => __( 'آدرس دفتر مرکزی', 'jokar-tejarat' ),
			'text'  => jokar_get_site_address(),
			'link'  => null,
			'wide'  => true,
		),
	);

	return apply_filters( 'jokar_contact_info_cards', $cards );
}

/**
 * Shortcut links below the contact form.
 *
 * @return array<int, array{icon: string, label: string, url: string}>
 */
function jokar_get_contact_quick_links() {
	$links = array(
		array(
			'icon'  => 'calculate',
			'label' => __( 'محاسبه گمرکی', 'jokar-tejarat' ),
			'url'   => jokar_page_url( 'abzar' ),
		),
		array(
			'icon'  => 'garage',
			'label' => __( 'موجودی خودروها', 'jokar-tejarat' ),
			'url'   => jokar_inventory_url(),
		),
		array(
			'icon'  => 'home_repair_service',
			'label' => __( 'خدمات ما', 'jokar-tejarat' ),
			'url'   => jokar_page_url( 'services' ),
		),
	);

	return apply_filters( 'jokar_contact_quick_links', $links );
}

/**
 * Prefill values for the contact form (GET redirect from home, etc.).
 *
 * @return array{name: string, mobile: string, topic: string, message: string}
 */
function jokar_get_contact_form_values() {
	$topics = jokar_get_contact_form_topics();
	$topic  = isset( $_GET['topic'] ) ? sanitize_key( wp_unslash( $_GET['topic'] ) ) : 'import'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! isset( $topics[ $topic ] ) ) {
		$topic = 'import';
	}

	return array(
		'name'    => isset( $_GET['name'] ) ? sanitize_text_field( wp_unslash( $_GET['name'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		'mobile'  => isset( $_GET['mobile'] ) ? sanitize_text_field( wp_unslash( $_GET['mobile'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		'topic'   => $topic,
		'message' => isset( $_GET['message'] ) ? sanitize_textarea_field( wp_unslash( $_GET['message'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	);
}

/**
 * Flash status after form submit.
 *
 * @return string sent|error|invalid|''
 */
function jokar_get_contact_form_status() {
	if ( ! isset( $_GET['contact'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return '';
	}

	$status = sanitize_key( wp_unslash( $_GET['contact'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( in_array( $status, array( 'sent', 'error', 'invalid' ), true ) ) {
		return $status;
	}

	return '';
}

/**
 * User-facing message for form status.
 *
 * @param string $status Status key.
 * @return string
 */
function jokar_get_contact_form_status_message( $status ) {
	switch ( $status ) {
		case 'sent':
			return __( 'درخواست شما ثبت شد. کارشناسان ما در ساعات کاری با شما تماس می‌گیرند.', 'jokar-tejarat' );
		case 'invalid':
			return __( 'لطفاً نام و شماره موبایل را کامل وارد کنید.', 'jokar-tejarat' );
		case 'error':
			return __( 'ارسال درخواست با خطا مواجه شد. لطفاً مستقیماً با شماره‌های تماس در ارتباط باشید.', 'jokar-tejarat' );
		default:
			return '';
	}
}

/**
 * Full contact page payload for templates.
 *
 * @return array<string, mixed>
 */
function jokar_get_contact_page_data() {
	return array(
		'hero'        => array(
			'eyebrow' => __( 'پاسخ در ساعات کاری', 'jokar-tejarat' ),
			'title'   => __( 'تماس و مشاوره رایگان', 'jokar-tejarat' ),
			'lead'    => __(
				'برای برآورد اولیه، انتخاب مدل یا هماهنگی ترخیص با ما در تماس باشید. فرم زیر را پر کنید یا از شماره‌های تماس استفاده کنید.',
				'jokar-tejarat'
			),
		),
		'cards'       => jokar_get_contact_info_cards(),
		'quick_links' => jokar_get_contact_quick_links(),
		'form'        => array(
			'action'  => admin_url( 'admin-post.php' ),
			'topics'  => jokar_get_contact_form_topics(),
			'values'  => jokar_get_contact_form_values(),
			'status'  => jokar_get_contact_form_status(),
			'message' => jokar_get_contact_form_status_message( jokar_get_contact_form_status() ),
		),
	);
}

/**
 * Handle contact form submission.
 */
function jokar_handle_contact_form_submit() {
	$redirect = jokar_page_url( 'contact' );

	if (
		! isset( $_POST['jokar_contact_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jokar_contact_nonce'] ) ), 'jokar_contact_submit' )
	) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
		exit;
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$mobile  = isset( $_POST['mobile'] ) ? sanitize_text_field( wp_unslash( $_POST['mobile'] ) ) : '';
	$topic   = isset( $_POST['topic'] ) ? sanitize_key( wp_unslash( $_POST['topic'] ) ) : 'other';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $name || '' === $mobile ) {
		wp_safe_redirect( add_query_arg( 'contact', 'invalid', $redirect ) );
		exit;
	}

	$topics = jokar_get_contact_form_topics();
	if ( ! isset( $topics[ $topic ] ) ) {
		$topic = 'other';
	}

	$to      = apply_filters( 'jokar_contact_form_recipient', jokar_get_site_email() );
	$subject = sprintf(
		/* translators: %s: consultation topic */
		__( '[جوکار تجارت] درخواست مشاوره — %s', 'jokar-tejarat' ),
		$topics[ $topic ]
	);

	$body_lines = array(
		sprintf( __( 'نام: %s', 'jokar-tejarat' ), $name ),
		sprintf( __( 'موبایل: %s', 'jokar-tejarat' ), $mobile ),
		sprintf( __( 'موضوع: %s', 'jokar-tejarat' ), $topics[ $topic ] ),
		'',
		__( 'توضیحات:', 'jokar-tejarat' ),
		$message ? $message : '—',
		'',
		sprintf( __( 'ارسال از: %s', 'jokar-tejarat' ), home_url( '/' ) ),
	);

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	$sent    = wp_mail( $to, $subject, implode( "\n", $body_lines ), $headers );

	wp_safe_redirect( add_query_arg( 'contact', $sent ? 'sent' : 'error', $redirect ) );
	exit;
}
add_action( 'admin_post_nopriv_jokar_contact_submit', 'jokar_handle_contact_form_submit' );
add_action( 'admin_post_jokar_contact_submit', 'jokar_handle_contact_form_submit' );
