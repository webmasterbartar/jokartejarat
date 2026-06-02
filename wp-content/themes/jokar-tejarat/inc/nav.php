<?php
/**
 * Navigation configuration and helpers.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Primary navigation items.
 *
 * @return array<int, array<string, mixed>>
 */
function jokar_get_nav_items() {
	$items = array(
		array(
			'key'   => 'home',
			'label' => 'خانه',
			'icon'  => 'home',
		),
		array(
			'key'   => 'archive',
			'label' => 'موجودی خودروها',
			'icon'  => 'local_shipping',
		),
		array(
			'key'   => 'abzar',
			'label' => 'محاسبه گمرکی',
			'icon'  => 'calculate',
		),
		array(
			'key'   => 'services',
			'label' => 'خدمات ما',
			'icon'  => 'handshake',
		),
		array(
			'key'   => 'blog',
			'label' => 'وبلاگ',
			'icon'  => 'article',
		),
		array(
			'key'   => 'about',
			'label' => 'درباره ما',
			'icon'  => 'groups',
		),
		array(
			'key'   => 'contact',
			'label' => 'تماس با ما',
			'icon'  => 'call',
		),
	);

	return apply_filters( 'jokar_nav_items', $items );
}

/**
 * Detect current nav key from WordPress query.
 *
 * @return string
 */
function jokar_get_current_nav_key() {
	if ( is_front_page() ) {
		return 'home';
	}

	$slug = get_query_var( 'pagename' );

	if ( ! $slug && is_singular( 'page' ) ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
	}

	if ( ! $slug ) {
		return '';
	}

	$map = array_flip( jokar_get_page_slugs() );

	return isset( $map[ $slug ] ) ? (string) $map[ $slug ] : '';
}

/**
 * Nav link CSS classes.
 *
 * @param string $page    Item key.
 * @param string $current Active key.
 * @return string
 */
function jokar_nav_item_class( $page, $current ) {
	$classes = array( 'jt-header__link' );

	if ( $page === $current ) {
		$classes[] = 'jt-header__link--active';
	}

	return implode( ' ', $classes );
}

/**
 * Header phone display text.
 *
 * @return string
 */
function jokar_header_phone_display() {
	return jokar_get_site_phone_display();
}

/**
 * Header phone tel href.
 *
 * @return string
 */
function jokar_header_phone_href() {
	return jokar_get_site_phone_href();
}
