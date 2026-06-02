<?php
/**
 * Footer configuration and helpers.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Footer service highlights.
 *
 * @return array<int, array{label: string, url: string}>
 */
function jokar_get_footer_services() {
	$items = array(
		array(
			'label' => 'مشاوره تخصصی واردات',
			'url'   => jokar_page_url( 'services' ),
		),
		array(
			'label' => 'بازرسی فنی پیش از خرید',
			'url'   => jokar_page_url( 'services' ),
		),
		array(
			'label' => 'ترخیص و امور گمرکی',
			'url'   => jokar_page_url( 'services' ),
		),
		array(
			'label' => 'حمل بین‌المللی ناوگان',
			'url'   => jokar_page_url( 'services' ),
		),
	);

	return apply_filters( 'jokar_footer_services', $items );
}

/**
 * Footer contact rows.
 *
 * @return array<int, array{icon: string, label: string, value: string, href: string}>
 */
function jokar_get_footer_contact_rows() {
	$rows = array(
		array(
			'icon'  => 'call',
			'label' => 'تلفن',
			'value' => jokar_header_phone_display(),
			'href'  => jokar_header_phone_href(),
		),
		array(
			'icon'  => 'mail',
			'label' => 'ایمیل',
			'value' => jokar_get_site_email(),
			'href'  => 'mailto:' . jokar_get_site_email(),
		),
		array(
			'icon'  => 'location_on',
			'label' => 'دفتر مرکزی',
			'value' => jokar_get_site_address(),
			'href'  => jokar_page_url( 'contact' ),
		),
		array(
			'icon'  => 'schedule',
			'label' => 'ساعت کاری',
			'value' => jokar_get_site_hours(),
			'href'  => jokar_page_url( 'contact' ),
		),
	);

	return apply_filters( 'jokar_footer_contact_rows', $rows );
}

/**
 * Social links.
 *
 * @return array<int, array{icon: string, label: string, url: string}>
 */
function jokar_get_footer_social_links() {
	$links = array(
		array(
			'icon'  => 'mail',
			'label' => __( 'ایمیل', 'jokar-tejarat' ),
			'url'   => 'mailto:' . jokar_get_site_email(),
		),
		array(
			'icon'  => 'call',
			'label' => __( 'تماس', 'jokar-tejarat' ),
			'url'   => jokar_get_site_phone_href(),
		),
	);

	return apply_filters( 'jokar_footer_social_links', $links );
}
