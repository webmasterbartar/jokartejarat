<?php
/**
 * URL helpers for design page slugs.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default path slugs for static design pages (create matching WP pages when ready).
 *
 * @return array<string, string>
 */
function jokar_get_page_slugs() {
	$slugs = array(
		'home'    => '',
		'archive' => 'inventory',
		'abzar'   => 'abzar',
		'services' => 'khadamat',
		'blog'    => 'blog',
		'about'   => 'darbare-ma',
		'contact' => 'tamass',
		'single'  => 'keshande',
	);

	return apply_filters( 'jokar_page_slugs', $slugs );
}

/**
 * Resolve URL for a design page key.
 *
 * @param string $page Page key.
 * @return string
 */
function jokar_page_url( $page ) {
	$slugs = jokar_get_page_slugs();

	if ( ! isset( $slugs[ $page ] ) ) {
		return home_url( '/' );
	}

	if ( 'home' === $page || '' === $slugs[ $page ] ) {
		return home_url( '/' );
	}

	$path = $slugs[ $page ];
	$page_obj = get_page_by_path( $path );

	if ( $page_obj instanceof WP_Post ) {
		return get_permalink( $page_obj );
	}

	return home_url( '/' . trim( $path, '/' ) . '/' );
}

/**
 * Inventory archive page URL (/inventory/).
 *
 * @return string
 */
function jokar_inventory_url() {
	return jokar_page_url( 'archive' );
}

/**
 * Nav link class for top navigation.
 *
 * @param string $page     Page key.
 * @param string $current  Active page key.
 * @return string
 */
function jokar_nav_link_class( $page, $current ) {
	$classes = array( 'top-nav__link' );

	if ( $page === $current ) {
		$classes[] = 'top-nav__link--active';
	}

	return implode( ' ', $classes );
}

/**
 * Replace static .html links from the design export with WordPress URLs.
 *
 * @param string $html Markup.
 * @return string
 */
function jokar_convert_design_links( $html ) {
	$map = array(
		'href="index.html"'  => 'href="' . esc_url( jokar_page_url( 'home' ) ) . '"',
		'href="archive.html"' => 'href="' . esc_url( jokar_inventory_url() ) . '"',
		'href="mojoodi.html"' => 'href="' . esc_url( jokar_inventory_url() ) . '"',
		'href="abzar.html"'   => 'href="' . esc_url( jokar_page_url( 'abzar' ) ) . '"',
		'href="khadamat.html"' => 'href="' . esc_url( jokar_page_url( 'services' ) ) . '"',
		'href="blog.html"'     => 'href="' . esc_url( jokar_page_url( 'blog' ) ) . '"',
		'href="darbare.html"'  => 'href="' . esc_url( jokar_page_url( 'about' ) ) . '"',
		'href="tamass.html"'   => 'href="' . esc_url( jokar_page_url( 'contact' ) ) . '"',
		'href="sigle.html"'    => 'href="' . esc_url( jokar_page_url( 'single' ) ) . '"',
		'action="abzar.html"'  => 'action="' . esc_url( jokar_page_url( 'abzar' ) ) . '"',
		'action="tamass.html"' => 'action="' . esc_url( jokar_page_url( 'contact' ) ) . '"',
	);

	return str_replace( array_keys( $map ), array_values( $map ), $html );
}

/**
 * Legacy page slugs redirected to current slugs.
 *
 * @return array<string, string> old => new
 */
function jokar_get_legacy_page_slugs() {
	return apply_filters(
		'jokar_legacy_page_slugs',
		array(
			'mojoodi' => 'inventory',
		)
	);
}

/**
 * 301 redirect from old page slugs and filter query keys.
 */
function jokar_redirect_legacy_urls() {
	if ( is_admin() ) {
		return;
	}

	global $wp;

	$request = isset( $wp->request ) ? trim( (string) $wp->request, '/' ) : '';
	if ( '' === $request ) {
		return;
	}

	$segments = explode( '/', $request );
	$slug     = $segments[0];

	$legacy = jokar_get_legacy_page_slugs();
	if ( ! isset( $legacy[ $slug ] ) ) {
		return;
	}

	$new_slug = $legacy[ $slug ];
	$target   = home_url( '/' . $new_slug . '/' );

	if ( count( $segments ) > 1 && ctype_digit( $segments[1] ) ) {
		$target = add_query_arg( 'paged', (int) $segments[1], $target );
	}

	$query = wp_unslash( $_GET ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( isset( $query['jt_brand'] ) ) {
		$query['brand'] = $query['jt_brand'];
		unset( $query['jt_brand'] );
	}
	if ( isset( $query['jt_import'] ) ) {
		$query['status'] = $query['jt_import'];
		unset( $query['jt_import'] );
	}

	if ( ! empty( $query ) ) {
		$target = add_query_arg( $query, $target );
	}

	wp_safe_redirect( $target, 301 );
	exit;
}
add_action( 'template_redirect', 'jokar_redirect_legacy_urls', 1 );
