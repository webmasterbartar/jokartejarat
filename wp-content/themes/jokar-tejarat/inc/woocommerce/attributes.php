<?php
/**
 * WooCommerce global product attributes (Persian labels, English slugs).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Attribute registry version (bump to refresh terms).
 */
define( 'JOKAR_WC_ATTRIBUTES_VERSION', '1.1.0' );

/**
 * Global attribute definitions.
 *
 * @return array<string, array{label: string, terms: array<string, string>}>
 */
function jokar_get_product_attribute_definitions() {
	$attributes = array(
		'brand'          => array(
			'label' => 'برند',
			'terms' => array(
				'volvo'         => 'Volvo',
				'scania'        => 'Scania',
				'daf'           => 'DAF',
				'mercedes-benz' => 'Mercedes-Benz',
				'man'           => 'MAN',
				'iveco'         => 'Iveco',
				'renault'       => 'Renault',
			),
		),
		'truck-model'    => array(
			'label' => 'مدل',
			'terms' => array(
				'fh-500'      => 'FH 500',
				'fh-540'      => 'FH 540',
				'fm-460'      => 'FM 460',
				'r-450'       => 'R 450',
				's-500'       => 'S 500',
				'xf-480'      => 'XF 480',
				'xg-530'      => 'XG+ 530',
				'actros'      => 'Actros',
				'arocs-3348'  => 'Arocs 3348',
				'tgx-510'     => 'TGX 510',
				's-way-490'   => 'S-Way 490',
				't-high-520'  => 'T High 520',
				'g-410'       => 'G 410',
				'cf-450'      => 'CF 450',
				'stralis-xp'  => 'Stralis XP',
				'actros-l'    => 'Actros L',
				'tgs-41440'   => 'TGS 41.440',
				'c-480'       => 'C 480',
				'p-410'       => 'P 410',
				'fmx-460'     => 'FMX 460',
			),
		),
		'model-year'     => array(
			'label' => 'سال مدل',
			'terms' => array(
				'2024' => '۲۰۲۴',
				'2023' => '۲۰۲۳',
				'2022' => '۲۰۲۲',
				'2021' => '۲۰۲۱',
				'2020' => '۲۰۲۰',
				'2019' => '۲۰۱۹',
			),
		),
		'transmission'   => array(
			'label' => 'گیربکس',
			'terms' => array(
				'automatic' => 'اتوماتیک',
				'manual'    => 'دنده دستی',
			),
		),
		'listing-badge'  => array(
			'label' => 'برچسب کارت',
			'terms' => array(
				'in-europe'      => 'موجود در اروپا',
				'customs-route'  => 'در مسیر گمرک',
				'special-offer'  => 'پیشنهاد ویژه',
			),
		),
		'inventory-type' => array(
			'label' => 'نوع موجودی',
			'terms' => array(
				'european' => 'کامیون اروپایی',
				'used'     => 'کارکرده',
			),
		),
		'import-status'  => array(
			'label' => 'وضعیت واردات',
			'terms' => array(
				'ready-to-buy' => 'آماده خرید',
				'in-transit'   => 'در حال حمل',
				'customs'      => 'در گمرک',
				'sold'         => 'فروخته شد',
			),
		),
		'euro-norm'      => array(
			'label' => 'استاندارد Euro',
			'terms' => array(
				'euro-5' => 'Euro 5',
				'euro-6' => 'Euro 6',
			),
		),
		'origin-country' => array(
			'label' => 'کشور مبدأ',
			'terms' => array(
				'germany'     => 'آلمان',
				'netherlands' => 'هلند',
				'sweden'      => 'سوئد',
				'france'      => 'فرانسه',
				'italy'       => 'ایتالیا',
				'belgium'     => 'بلژیک',
				'poland'      => 'لهستان',
			),
		),
		'cab-type'       => array(
			'label' => 'نوع کابین',
			'terms' => array(
				'sleeper' => 'کابین خواب',
				'day-cab' => 'کابین روز',
				'globetrotter' => 'Globetrotter',
			),
		),
		'axle-config'    => array(
			'label' => 'تنظیم محور',
			'terms' => array(
				'4x2' => '4×2',
				'6x2' => '6×2',
				'6x4' => '6×4',
				'8x4' => '8×4',
			),
		),
		'fuel-type'      => array(
			'label' => 'نوع سوخت',
			'terms' => array(
				'diesel' => 'دیزل',
				'lng'    => 'LNG',
			),
		),
	);

	return apply_filters( 'jokar_product_attribute_definitions', $attributes );
}

/**
 * Taxonomy name for attribute slug.
 *
 * @param string $slug Attribute slug without pa_.
 * @return string
 */
function jokar_product_attribute_taxonomy( $slug ) {
	return 'pa_' . $slug;
}

/**
 * Ensure one global attribute exists.
 *
 * @param string $slug  English slug.
 * @param string $label Persian admin label.
 * @return int Attribute ID or 0.
 */
function jokar_ensure_wc_attribute( $slug, $label ) {
	if ( ! function_exists( 'wc_create_attribute' ) ) {
		return 0;
	}

	$existing_id = wc_attribute_taxonomy_id_by_name( $slug );
	if ( $existing_id ) {
		return (int) $existing_id;
	}

	$attribute_id = wc_create_attribute(
		array(
			'name'         => $label,
			'slug'         => $slug,
			'type'         => 'select',
			'order_by'     => 'menu_order',
			'has_archives' => true,
		)
	);

	if ( is_wp_error( $attribute_id ) ) {
		return 0;
	}

	delete_transient( 'wc_attribute_taxonomies' );

	if ( class_exists( 'WC_Post_Types' ) ) {
		WC_Post_Types::register_taxonomies();
	}

	return (int) $attribute_id;
}

/**
 * Ensure attribute terms exist.
 *
 * @param string               $slug  Attribute slug.
 * @param array<string,string> $terms Term slug => label.
 */
function jokar_ensure_wc_attribute_terms( $slug, $terms ) {
	$taxonomy = jokar_product_attribute_taxonomy( $slug );

	if ( ! taxonomy_exists( $taxonomy ) ) {
		return;
	}

	foreach ( $terms as $term_slug => $term_name ) {
		$existing = term_exists( $term_slug, $taxonomy );

		if ( $existing ) {
			wp_update_term(
				(int) $existing['term_id'],
				$taxonomy,
				array(
					'name' => $term_name,
					'slug' => $term_slug,
				)
			);
			continue;
		}

		wp_insert_term(
			$term_name,
			$taxonomy,
			array(
				'slug' => $term_slug,
			)
		);
	}
}

/**
 * Create or update all truck product attributes.
 */
function jokar_install_product_attributes() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return false;
	}

	foreach ( jokar_get_product_attribute_definitions() as $slug => $config ) {
		jokar_ensure_wc_attribute( $slug, $config['label'] );
		jokar_ensure_wc_attribute_terms( $slug, $config['terms'] );
	}

	update_option( 'jokar_wc_attributes_version', JOKAR_WC_ATTRIBUTES_VERSION, false );

	if ( function_exists( 'jokar_archive_invalidate_filter_terms_cache' ) ) {
		jokar_archive_invalidate_filter_terms_cache();
	}

	return true;
}

/**
 * Run install when version changes.
 */
function jokar_maybe_install_product_attributes() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	$installed = get_option( 'jokar_wc_attributes_version', '' );
	if ( JOKAR_WC_ATTRIBUTES_VERSION === $installed ) {
		return;
	}

	jokar_install_product_attributes();
}
add_action( 'init', 'jokar_maybe_install_product_attributes', 5 );

/**
 * Assign inventory-type terms from model year (one-time per attribute version).
 */
function jokar_assign_product_inventory_types() {
	if ( ! function_exists( 'wc_get_products' ) || ! function_exists( 'jokar_get_product_attribute_term' ) ) {
		return;
	}

	$taxonomy = jokar_product_attribute_taxonomy( 'inventory-type' );
	if ( ! taxonomy_exists( $taxonomy ) ) {
		return;
	}

	$definitions = jokar_get_product_attribute_definitions();
	if ( ! empty( $definitions['inventory-type']['terms'] ) ) {
		jokar_ensure_wc_attribute_terms( 'inventory-type', $definitions['inventory-type']['terms'] );
	}

	$product_ids = wc_get_products(
		array(
			'status' => 'publish',
			'limit'  => -1,
			'return' => 'ids',
		)
	);

	if ( empty( $product_ids ) ) {
		return;
	}

	foreach ( $product_ids as $product_id ) {
		$year_term = jokar_get_product_attribute_term( (int) $product_id, 'model-year' );
		$year      = ( $year_term && is_numeric( $year_term->slug ) ) ? (int) $year_term->slug : 0;
		$slug      = ( $year >= 2023 ) ? 'european' : ( $year > 0 ? 'used' : 'european' );
		$term      = get_term_by( 'slug', $slug, $taxonomy );

		if ( ! ( $term instanceof WP_Term ) ) {
			continue;
		}

		wp_set_object_terms( (int) $product_id, (int) $term->term_id, $taxonomy, false );
	}
}

/**
 * Whether published products still need inventory-type assignment.
 *
 * @return bool
 */
function jokar_products_missing_inventory_type() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return false;
	}

	$taxonomy = jokar_product_attribute_taxonomy( 'inventory-type' );
	if ( ! taxonomy_exists( $taxonomy ) ) {
		return true;
	}

	$product_ids = wc_get_products(
		array(
			'status' => 'publish',
			'limit'  => 1,
			'return' => 'ids',
		)
	);

	if ( empty( $product_ids ) ) {
		return false;
	}

	$terms = wp_get_post_terms( (int) $product_ids[0], $taxonomy, array( 'fields' => 'ids' ) );

	return empty( $terms ) || is_wp_error( $terms );
}

/**
 * Run inventory-type assignment after attributes are installed.
 */
function jokar_maybe_assign_product_inventory_types() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	if (
		get_option( 'jokar_inventory_type_assigned', '' ) === JOKAR_WC_ATTRIBUTES_VERSION
		&& ! jokar_products_missing_inventory_type()
	) {
		return;
	}

	if ( JOKAR_WC_ATTRIBUTES_VERSION !== get_option( 'jokar_wc_attributes_version', '' ) ) {
		return;
	}

	jokar_assign_product_inventory_types();

	if ( ! jokar_products_missing_inventory_type() ) {
		update_option( 'jokar_inventory_type_assigned', JOKAR_WC_ATTRIBUTES_VERSION, false );
	}
}
add_action( 'init', 'jokar_maybe_assign_product_inventory_types', 25 );

/**
 * Get first assigned attribute term for a product.
 *
 * @param int    $product_id Product ID.
 * @param string $slug       Attribute slug without pa_.
 * @return WP_Term|null
 */
function jokar_get_product_attribute_term( $product_id, $slug ) {
	$taxonomy = jokar_product_attribute_taxonomy( $slug );

	if ( ! taxonomy_exists( $taxonomy ) ) {
		return null;
	}

	$terms = wc_get_product_terms(
		$product_id,
		$taxonomy,
		array(
			'fields' => 'all',
		)
	);

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return null;
	}

	return $terms[0];
}

/**
 * Listing badge slug to card CSS modifier.
 *
 * @param string $slug Term slug.
 * @return string
 */
function jokar_listing_badge_style_from_slug( $slug ) {
	$map = array(
		'in-europe'     => 'navy',
		'customs-route' => 'info',
		'special-offer' => 'gold',
	);

	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'navy';
}

/**
 * Import status slug to progress bar style.
 *
 * @param string $slug Term slug.
 * @return string
 */
function jokar_import_status_style_from_slug( $slug ) {
	$map = array(
		'ready-to-buy' => 'ok',
		'in-transit'   => 'info',
		'customs'      => 'info',
		'sold'         => 'accent',
	);

	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'ok';
}
