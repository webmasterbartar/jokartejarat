<?php
/**
 * Site-wide contact information (single source of truth).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Office phone — display (Persian digits).
 *
 * @return string
 */
function jokar_get_site_phone_display() {
	return apply_filters( 'jokar_site_phone_display', '۰۲۱-۴۶۰۴۷۴۵۰' );
}

/**
 * Office phone — tel: link.
 *
 * @return string
 */
function jokar_get_site_phone_href() {
	return apply_filters( 'jokar_site_phone_href', 'tel:+982146047450' );
}

/**
 * Contact email.
 *
 * @return string
 */
function jokar_get_site_email() {
	return apply_filters( 'jokar_site_email', 'info@jokartejarat.com' );
}

/**
 * Office address (single line for cards; full for detail).
 *
 * @param bool $multiline Use line breaks between parts.
 * @return string
 */
function jokar_get_site_address( $multiline = false ) {
	$single = 'استان هرمزگان، بندر عباس، محله پشت شهر، بلوار صیادان';
	$lines  = "استان هرمزگان\nبندر عباس، محله پشت شهر، بلوار صیادان";

	$address = apply_filters( 'jokar_site_address', $single );

	if ( $multiline ) {
		return apply_filters( 'jokar_site_address_multiline', $lines );
	}

	return $address;
}

/**
 * Working hours text.
 *
 * @return string
 */
function jokar_get_site_hours() {
	return apply_filters(
		'jokar_site_hours',
		'شنبه تا پنجشنبه، ۸ صبح الی ۱۶'
	);
}

/**
 * Quick contact channels for floating modal / drawers.
 *
 * @return array<int, array{href: string, value: string, label: string, icon: string, external?: bool}>
 */
function jokar_get_site_quick_contacts() {
	$items = array(
		array(
			'href'   => jokar_get_site_phone_href(),
			'value'  => jokar_get_site_phone_display(),
			'label'  => __( 'تلفن دفتر مرکزی', 'jokar-tejarat' ),
			'icon'   => 'call',
			'external' => false,
		),
		array(
			'href'   => 'mailto:' . jokar_get_site_email(),
			'value'  => jokar_get_site_email(),
			'label'  => __( 'ایمیل', 'jokar-tejarat' ),
			'icon'   => 'mail',
			'external' => false,
		),
	);

	return apply_filters( 'jokar_site_quick_contacts', $items );
}
