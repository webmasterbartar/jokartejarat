<?php
/**
 * Ensure core design pages exist in WordPress.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Core pages used by jokar_page_url().
 *
 * @return array<string, string> slug => title
 */
function jokar_get_core_page_definitions() {
	$pages = array(
		'inventory'  => 'موجودی خودروها',
		'abzar'      => 'محاسبه گمرکی',
		'khadamat'   => 'خدمات ما',
		'blog'       => 'وبلاگ',
		'darbare-ma' => 'درباره ما',
		'tamass'     => 'تماس با ما',
	);

	return apply_filters( 'jokar_core_pages', $pages );
}

/**
 * Rename legacy core pages to standard slugs.
 */
function jokar_migrate_legacy_page_slugs() {
	$migrations = jokar_get_legacy_page_slugs();

	foreach ( $migrations as $old_slug => $new_slug ) {
		$old_page = get_page_by_path( $old_slug );
		if ( ! $old_page instanceof WP_Post ) {
			continue;
		}

		$new_page = get_page_by_path( $new_slug );
		if ( $new_page instanceof WP_Post && (int) $new_page->ID !== (int) $old_page->ID ) {
			continue;
		}

		wp_update_post(
			array(
				'ID'        => $old_page->ID,
				'post_name' => $new_slug,
			)
		);
	}
}

/**
 * Keep WooCommerce shop page separate from custom inventory page.
 */
function jokar_sync_woocommerce_shop_page() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	$inventory = get_page_by_path( 'inventory' );
	if ( ! $inventory instanceof WP_Post ) {
		return;
	}

	$shop_id = (int) get_option( 'woocommerce_shop_page_id', 0 );
	if ( $shop_id === (int) $inventory->ID ) {
		update_option( 'woocommerce_shop_page_id', 0 );
	}
}

/**
 * Create a published page if missing.
 *
 * @param string $slug  Page slug.
 * @param string $title Page title.
 * @return int Page ID or 0.
 */
function jokar_ensure_page( $slug, $title ) {
	$slug = sanitize_title( $slug );
	if ( '' === $slug ) {
		return 0;
	}

	$existing = get_page_by_path( $slug );
	if ( $existing instanceof WP_Post ) {
		return (int) $existing->ID;
	}

	$page_id = wp_insert_post(
		array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		),
		true
	);

	if ( is_wp_error( $page_id ) ) {
		return 0;
	}

	return (int) $page_id;
}

/**
 * Create all core pages.
 */
function jokar_ensure_core_pages() {
	foreach ( jokar_get_core_page_definitions() as $slug => $title ) {
		jokar_ensure_page( $slug, $title );
	}

	jokar_sync_blog_reading_settings();
}

/**
 * Posts page = /blog/, front page = designed home (front-page.php).
 */
function jokar_sync_blog_reading_settings() {
	$blog = get_page_by_path( 'blog' );
	if ( ! $blog instanceof WP_Post ) {
		return;
	}

	if ( (int) get_option( 'page_for_posts' ) !== (int) $blog->ID ) {
		update_option( 'page_for_posts', $blog->ID );
	}

	if ( 'posts' === get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );

		$front_id = (int) get_option( 'page_on_front' );
		if ( $front_id <= 0 ) {
			$home_id = jokar_ensure_page( 'home', 'خانه' );
			if ( $home_id > 0 ) {
				update_option( 'page_on_front', $home_id );
			}
		}
	}
}

/**
 * Run once after theme setup if pages are missing.
 */
function jokar_maybe_ensure_core_pages() {
	$ready_version = get_option( 'jokar_core_pages_ready' );
	if ( $ready_version === JOKAR_TEJARAT_VERSION && get_option( 'jokar_blog_reading_ready' ) === JOKAR_TEJARAT_VERSION ) {
		return;
	}

	jokar_migrate_legacy_page_slugs();
	jokar_ensure_core_pages();
	jokar_sync_woocommerce_shop_page();
	flush_rewrite_rules( false );

	update_option( 'jokar_core_pages_ready', JOKAR_TEJARAT_VERSION );
	update_option( 'jokar_blog_reading_ready', JOKAR_TEJARAT_VERSION );
}
add_action( 'init', 'jokar_maybe_ensure_core_pages', 12 );

/**
 * Create core pages and refresh permalinks after theme activation.
 */
function jokar_on_theme_activation() {
	jokar_migrate_legacy_page_slugs();
	jokar_ensure_core_pages();
	jokar_sync_woocommerce_shop_page();
	update_option( 'jokar_core_pages_ready', JOKAR_TEJARAT_VERSION );
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'jokar_on_theme_activation' );
