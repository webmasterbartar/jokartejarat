<?php
/**
 * Archive (inventory) page — queries and card data.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JOKAR_ARCHIVE_FILTER_TERMS_TRANSIENT', 'jokar_archive_filter_terms_v1' );
define( 'JOKAR_ARCHIVE_FILTER_TERMS_TTL', 12 * HOUR_IN_SECONDS );

/**
 * Whether the current request is the inventory archive page.
 *
 * @return bool
 */
function jokar_is_inventory_page() {
	static $is_inventory = null;

	if ( null !== $is_inventory ) {
		return $is_inventory;
	}

	if ( ! is_page() ) {
		$is_inventory = false;
		return false;
	}

	$page = get_queried_object();
	if ( ! ( $page instanceof WP_Post ) ) {
		$is_inventory = false;
		return false;
	}

	$is_inventory = 'page-inventory.php' === get_page_template_slug( $page->ID ) || 'inventory' === $page->post_name;

	return $is_inventory;
}

/**
 * Clear cached archive filter terms.
 */
function jokar_archive_invalidate_filter_terms_cache() {
	delete_transient( JOKAR_ARCHIVE_FILTER_TERMS_TRANSIENT );
}

/**
 * @param int    $term_id  Term ID.
 * @param int    $tt_id    Term taxonomy ID.
 * @param string $taxonomy Taxonomy slug.
 */
function jokar_archive_maybe_invalidate_filter_terms_cache( $term_id, $tt_id, $taxonomy ) {
	unset( $term_id, $tt_id );

	if ( is_string( $taxonomy ) && 0 === strpos( $taxonomy, 'pa_' ) ) {
		jokar_archive_invalidate_filter_terms_cache();
	}
}

/**
 * @param int    $object_id  Object ID.
 * @param array  $terms      Term IDs.
 * @param array  $tt_ids     Term taxonomy IDs.
 * @param string $taxonomy   Taxonomy slug.
 */
function jokar_archive_invalidate_filter_terms_cache_on_terms( $object_id, $terms, $tt_ids, $taxonomy ) {
	unset( $object_id, $terms, $tt_ids );

	if ( is_string( $taxonomy ) && 0 === strpos( $taxonomy, 'pa_' ) ) {
		jokar_archive_invalidate_filter_terms_cache();
	}
}

add_action( 'save_post_product', 'jokar_archive_invalidate_filter_terms_cache' );
add_action( 'edited_term', 'jokar_archive_maybe_invalidate_filter_terms_cache', 10, 3 );
add_action( 'set_object_terms', 'jokar_archive_invalidate_filter_terms_cache_on_terms', 10, 4 );

/**
 * Products per archive page.
 *
 * @return int
 */
function jokar_archive_per_page() {
	return (int) apply_filters( 'jokar_archive_per_page', 9 );
}

/**
 * Parse a list-style query parameter (comma-separated or array).
 *
 * @param string $key     Query key.
 * @param string $legacy  Legacy query key.
 * @return string[]
 */
function jokar_archive_parse_list_param( $key, $legacy = '' ) {
	$raw = null;

	if ( isset( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$raw = wp_unslash( $_GET[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	} elseif ( $legacy && isset( $_GET[ $legacy ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$raw = wp_unslash( $_GET[ $legacy ] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}

	if ( null === $raw ) {
		return array();
	}

	if ( is_string( $raw ) ) {
		$parts = array_map( 'trim', explode( ',', $raw ) );
		return array_values( array_filter( array_map( 'sanitize_title', $parts ) ) );
	}

	if ( ! is_array( $raw ) ) {
		return array();
	}

	return array_values( array_filter( array_map( 'sanitize_title', $raw ) ) );
}

/**
 * Archive filter groups mapped to WooCommerce product attributes.
 *
 * @return array<int, array{param: string, attribute: string, label: string, legacy_param?: string, order?: string}>
 */
function jokar_archive_filter_config() {
	static $config = null;

	if ( null !== $config ) {
		return $config;
	}

	$definitions = function_exists( 'jokar_get_product_attribute_definitions' )
		? jokar_get_product_attribute_definitions()
		: array();

	$config = array(
		array(
			'param'        => 'brand',
			'attribute'    => 'brand',
			'label'        => isset( $definitions['brand']['label'] ) ? $definitions['brand']['label'] : __( 'برند', 'jokar-tejarat' ),
			'legacy_param' => 'jt_brand',
			'order'        => 'ASC',
		),
		array(
			'param'        => 'status',
			'attribute'    => 'import-status',
			'label'        => isset( $definitions['import-status']['label'] ) ? $definitions['import-status']['label'] : __( 'وضعیت واردات', 'jokar-tejarat' ),
			'legacy_param' => 'jt_import',
			'order'        => 'menu_order',
		),
		array(
			'param'     => 'year',
			'attribute' => 'model-year',
			'label'     => isset( $definitions['model-year']['label'] ) ? $definitions['model-year']['label'] : __( 'سال مدل', 'jokar-tejarat' ),
			'order'     => 'DESC',
		),
		array(
			'param'     => 'transmission',
			'attribute' => 'transmission',
			'label'     => isset( $definitions['transmission']['label'] ) ? $definitions['transmission']['label'] : __( 'گیربکس', 'jokar-tejarat' ),
			'order'     => 'ASC',
		),
		array(
			'param'     => 'euro',
			'attribute' => 'euro-norm',
			'label'     => isset( $definitions['euro-norm']['label'] ) ? $definitions['euro-norm']['label'] : __( 'استاندارد Euro', 'jokar-tejarat' ),
			'order'     => 'ASC',
		),
	);

	$config = apply_filters( 'jokar_archive_filter_config', $config );

	return $config;
}

/**
 * Inventory tab definitions (archive type switcher).
 *
 * @return array<string, array{label: string, term: string}>
 */
function jokar_archive_get_inventory_types() {
	return apply_filters(
		'jokar_archive_inventory_types',
		array(
			'european' => array(
				'label' => __( 'کامیون‌های اروپایی', 'jokar-tejarat' ),
				'term'  => 'european',
			),
			'used'     => array(
				'label' => __( 'کامیون‌های کارکرده', 'jokar-tejarat' ),
				'term'  => 'used',
			),
		)
	);
}

/**
 * Active inventory tab slug from ?type=.
 *
 * @return string
 */
function jokar_archive_get_active_type() {
	static $active = null;

	if ( null !== $active ) {
		return $active;
	}

	$types = jokar_archive_get_inventory_types();
	$slug  = isset( $_GET['type'] ) ? sanitize_title( wp_unslash( (string) $_GET['type'] ) ) : '';

	if ( $slug && isset( $types[ $slug ] ) ) {
		$active = $slug;
		return $active;
	}

	$active = 'european';

	return $active;
}

/**
 * URL for clearing sidebar filters while keeping the active tab.
 *
 * @return string
 */
function jokar_archive_clear_filters_url() {
	$overrides = array( 'paged' => 1 );

	foreach ( jokar_archive_filter_config() as $filter ) {
		$overrides[ $filter['param'] ] = array();
	}

	return jokar_archive_build_url( $overrides );
}

/**
 * Read active filter values from request (keyed by URL param).
 *
 * @return array<string, string[]>
 */
function jokar_archive_get_filter_state() {
	static $state = null;

	if ( null !== $state ) {
		return $state;
	}

	$state = array();

	foreach ( jokar_archive_filter_config() as $filter ) {
		$legacy = isset( $filter['legacy_param'] ) ? $filter['legacy_param'] : '';
		$state[ $filter['param'] ] = jokar_archive_parse_list_param( $filter['param'], $legacy );
	}

	return $state;
}

/**
 * Whether any archive filter is active.
 *
 * @param array<string, string[]>|null $state Optional state.
 * @return bool
 */
function jokar_archive_has_active_filters( $state = null ) {
	if ( null === $state ) {
		$state = jokar_archive_get_filter_state();
	}

	foreach ( $state as $values ) {
		if ( ! empty( $values ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Filter config row by URL param.
 *
 * @param string $param URL param key.
 * @return array<string, mixed>|null
 */
function jokar_archive_get_filter_by_param( $param ) {
	foreach ( jokar_archive_filter_config() as $filter ) {
		if ( $filter['param'] === $param ) {
			return $filter;
		}
	}

	return null;
}

/**
 * Fetch filter terms for one attribute (uncached DB read).
 *
 * @param string $attribute_slug Attribute slug without pa_.
 * @param string $order          Sort order.
 * @return WP_Term[]
 */
function jokar_archive_fetch_attribute_filter_terms( $attribute_slug, $order = 'ASC' ) {
	$taxonomy = jokar_product_attribute_taxonomy( $attribute_slug );

	if ( ! taxonomy_exists( $taxonomy ) ) {
		return array();
	}

	$orderby = 'model-year' === $attribute_slug ? 'slug' : 'name';

	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
			'orderby'    => $orderby,
			'order'      => $order,
			'fields'     => 'all',
		)
	);

	if ( is_wp_error( $terms ) || ! is_array( $terms ) ) {
		return array();
	}

	if ( 'import-status' === $attribute_slug && function_exists( 'jokar_get_product_attribute_definitions' ) ) {
		$definitions = jokar_get_product_attribute_definitions();
		if ( ! empty( $definitions['import-status']['terms'] ) ) {
			$order_slugs = array_keys( $definitions['import-status']['terms'] );
			usort(
				$terms,
				static function ( $a, $b ) use ( $order_slugs ) {
					$pos_a = array_search( $a->slug, $order_slugs, true );
					$pos_b = array_search( $b->slug, $order_slugs, true );
					$pos_a = false === $pos_a ? PHP_INT_MAX : $pos_a;
					$pos_b = false === $pos_b ? PHP_INT_MAX : $pos_b;

					return $pos_a <=> $pos_b;
				}
			);
		}
	}

	return $terms;
}

/**
 * All archive filter terms keyed by attribute slug (transient + request cache).
 *
 * @return array<string, WP_Term[]>
 */
function jokar_archive_get_all_filter_terms() {
	static $request_cache = null;

	if ( null !== $request_cache ) {
		return $request_cache;
	}

	$cached = get_transient( JOKAR_ARCHIVE_FILTER_TERMS_TRANSIENT );

	if ( is_array( $cached ) ) {
		$request_cache = $cached;
		return $request_cache;
	}

	$request_cache = array();

	foreach ( jokar_archive_filter_config() as $filter ) {
		$order = isset( $filter['order'] ) ? $filter['order'] : 'ASC';
		$request_cache[ $filter['attribute'] ] = jokar_archive_fetch_attribute_filter_terms( $filter['attribute'], $order );
	}

	set_transient( JOKAR_ARCHIVE_FILTER_TERMS_TRANSIENT, $request_cache, JOKAR_ARCHIVE_FILTER_TERMS_TTL );

	return $request_cache;
}

/**
 * Attribute terms used in archive filters (only terms assigned to products).
 *
 * @param string $attribute_slug Attribute slug without pa_.
 * @param string $order          ASC or DESC for name/slug ordering.
 * @return WP_Term[]
 */
function jokar_archive_get_attribute_filter_terms( $attribute_slug, $order = 'ASC' ) {
	$all = jokar_archive_get_all_filter_terms();

	if ( isset( $all[ $attribute_slug ] ) ) {
		return $all[ $attribute_slug ];
	}

	return jokar_archive_fetch_attribute_filter_terms( $attribute_slug, $order );
}

/**
 * Filter sidebar groups (config + terms) in one pass.
 *
 * @return array<int, array{config: array<string, mixed>, terms: WP_Term[]}>
 */
function jokar_archive_get_filter_sidebar_groups() {
	static $groups = null;

	if ( null !== $groups ) {
		return $groups;
	}

	$groups    = array();
	$all_terms = jokar_archive_get_all_filter_terms();

	foreach ( jokar_archive_filter_config() as $filter ) {
		$attribute = $filter['attribute'];
		if ( empty( $all_terms[ $attribute ] ) ) {
			continue;
		}

		$groups[] = array(
			'config' => $filter,
			'terms'  => $all_terms[ $attribute ],
		);
	}

	return $groups;
}

/**
 * Slug => name map for filter term labels.
 *
 * @return array<string, array<string, string>>
 */
function jokar_archive_get_term_label_map() {
	static $map = null;

	if ( null !== $map ) {
		return $map;
	}

	$map = array();

	foreach ( jokar_archive_get_all_filter_terms() as $attribute => $terms ) {
		$map[ $attribute ] = array();
		foreach ( $terms as $term ) {
			$map[ $attribute ][ $term->slug ] = $term->name;
		}
	}

	return $map;
}

/**
 * Preload term + meta caches for archive product cards.
 *
 * @param WC_Product[] $products Products on the current page.
 */
function jokar_archive_warm_product_caches( array $products ) {
	if ( empty( $products ) ) {
		return;
	}

	$product_ids = array();
	$image_ids   = array();
	$taxonomies  = array(
		'pa_listing-badge',
		'pa_model-year',
		'pa_transmission',
		'pa_import-status',
		'pa_inventory-type',
	);

	foreach ( jokar_archive_filter_config() as $filter ) {
		$taxonomies[] = jokar_product_attribute_taxonomy( $filter['attribute'] );
	}

	$taxonomies = array_values( array_unique( array_filter( $taxonomies ) ) );

	foreach ( $products as $product ) {
		if ( ! $product instanceof WC_Product ) {
			continue;
		}

		$product_ids[] = $product->get_id();
		$image_id      = $product->get_image_id();
		if ( $image_id ) {
			$image_ids[] = (int) $image_id;
		}
	}

	if ( empty( $product_ids ) ) {
		return;
	}

	update_meta_cache( 'post', $product_ids );
	update_object_term_cache( $product_ids, $taxonomies );

	if ( ! empty( $image_ids ) ) {
		update_meta_cache( 'post', array_values( array_unique( $image_ids ) ) );
	}
}

/**
 * Human-readable label for a filtered term.
 *
 * @param string $attribute_slug Attribute slug.
 * @param string $term_slug      Term slug.
 * @return string
 */
function jokar_archive_get_term_label( $attribute_slug, $term_slug ) {
	$map = jokar_archive_get_term_label_map();

	if ( isset( $map[ $attribute_slug ][ $term_slug ] ) ) {
		return $map[ $attribute_slug ][ $term_slug ];
	}

	return $term_slug;
}

/**
 * Brand filter options (attribute terms).
 *
 * @return WP_Term[]
 */
function jokar_archive_get_brand_terms() {
	return jokar_archive_get_attribute_filter_terms( 'brand', 'ASC' );
}

/**
 * Query published truck products for archive.
 *
 * @param int $page Page number.
 * @return array{products: WC_Product[], total: int, pages: int, page: int}
 */
function jokar_archive_query_products( $page = 1 ) {
	$empty = array(
		'products' => array(),
		'total'    => 0,
		'pages'    => 0,
		'page'     => max( 1, (int) $page ),
	);

	if ( ! function_exists( 'wc_get_products' ) ) {
		return $empty;
	}

	$page   = max( 1, (int) $page );
	$state  = jokar_archive_get_filter_state();
	$args   = array(
		'status'   => 'publish',
		'limit'    => jokar_archive_per_page(),
		'page'     => $page,
		'paginate' => true,
		'orderby'  => 'date',
		'order'    => 'DESC',
	);

	$tax_query = array();

	foreach ( jokar_archive_filter_config() as $filter ) {
		$param  = $filter['param'];
		$values = isset( $state[ $param ] ) ? $state[ $param ] : array();

		if ( empty( $values ) ) {
			continue;
		}

		$tax_query[] = array(
			'taxonomy' => jokar_product_attribute_taxonomy( $filter['attribute'] ),
			'field'    => 'slug',
			'terms'    => $values,
			'operator' => 'IN',
		);
	}

	$inventory_types = jokar_archive_get_inventory_types();
	$active_type     = jokar_archive_get_active_type();
	$inventory_tax   = jokar_product_attribute_taxonomy( 'inventory-type' );

	if ( taxonomy_exists( $inventory_tax ) && isset( $inventory_types[ $active_type ] ) ) {
		$tax_query[] = array(
			'taxonomy' => $inventory_tax,
			'field'    => 'slug',
			'terms'    => array( $inventory_types[ $active_type ]['term'] ),
			'operator' => 'IN',
		);
	}

	if ( count( $tax_query ) > 1 ) {
		$tax_query['relation'] = 'AND';
	}

	if ( ! empty( $tax_query ) ) {
		$args['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
	}

	$result = wc_get_products( $args );

	if ( ! is_object( $result ) || empty( $result->products ) ) {
		return array(
			'products' => is_object( $result ) && is_array( $result->products ) ? $result->products : array(),
			'total'    => is_object( $result ) ? (int) $result->total : 0,
			'pages'    => is_object( $result ) ? (int) $result->max_num_pages : 0,
			'page'     => $page,
		);
	}

	return array(
		'products' => $result->products,
		'total'    => (int) $result->total,
		'pages'    => (int) $result->max_num_pages,
		'page'     => $page,
	);
}

/**
 * Archive badge CSS modifier from import status slug.
 *
 * @param string $slug Import status slug.
 * @return string
 */
function jokar_archive_badge_class_from_import( $slug ) {
	$map = array(
		'ready-to-buy' => 'success',
		'customs'      => 'info',
		'in-transit'   => 'transit',
		'sold'         => 'info',
	);

	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'success';
}

/**
 * Display label for archive card badge.
 *
 * @param string   $slug Import status slug.
 * @param WP_Term|null $term Term if available.
 * @return string
 */
function jokar_archive_badge_label( $slug, $term = null ) {
	if ( $term instanceof WP_Term ) {
		if ( 'customs' === $slug ) {
			return 'در گمرک (بازرگان)';
		}
		if ( 'in-transit' === $slug ) {
			return 'در مسیر ترانزیت';
		}
		if ( 'ready-to-buy' === $slug ) {
			return 'آماده تحویل';
		}
		return $term->name;
	}

	$labels = array(
		'ready-to-buy' => 'آماده تحویل',
		'customs'      => 'در گمرک (بازرگان)',
		'in-transit'   => 'در مسیر ترانزیت',
	);

	return isset( $labels[ $slug ] ) ? $labels[ $slug ] : 'موجود';
}

/**
 * Build archive card display data from a product.
 *
 * @param int|WC_Product $product Product or ID.
 * @return array<string, mixed>|null
 */
function jokar_truck_get_archive_card_data( $product ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return null;
	}

	if ( is_numeric( $product ) ) {
		$product = wc_get_product( $product );
	}

	if ( ! $product instanceof WC_Product ) {
		return null;
	}

	$product_id = $product->get_id();

	$year_term = jokar_get_product_attribute_term( $product_id, 'model-year' );
	$euro_term = jokar_get_product_attribute_term( $product_id, 'euro-norm' );
	$transmission_term = jokar_get_product_attribute_term( $product_id, 'transmission' );
	$axle_term = jokar_get_product_attribute_term( $product_id, 'axle-config' );
	$import_term = jokar_get_product_attribute_term( $product_id, 'import-status' );

	$import_slug = $import_term ? $import_term->slug : 'ready-to-buy';

	$meta_parts = array();
	if ( $year_term ) {
		$meta_parts[] = 'مدل ' . $year_term->name;
	}
	$meta_parts[] = 'وارداتی';
	if ( $euro_term ) {
		$meta_parts[] = $euro_term->name;
	}
	$meta_line = implode( ' • ', $meta_parts );

	$mileage_raw = jokar_truck_get_meta( $product_id, 'mileage' );
	$mileage     = $mileage_raw ? number_format_i18n( (int) $mileage_raw ) . ' کیلومتر' : '';

	$transmission_label = $transmission_term ? $transmission_term->name : '';
	$axle_label         = $axle_term ? $axle_term->name : '';

	$price_raw = $product->get_price();
	$price_display = '';
	if ( '' !== $price_raw && is_numeric( $price_raw ) ) {
		$price_display = '€ ' . number_format_i18n( (float) $price_raw, 0 );
	}

	$progress = jokar_truck_get_meta( $product_id, 'import_progress' );
	if ( '' === $progress ) {
		$progress = 'in-transit' === $import_slug ? 45 : ( 'customs' === $import_slug ? 55 : 0 );
	}
	$progress = min( 100, max( 0, (int) $progress ) );

	$show_progress = $progress > 0 && in_array( $import_slug, array( 'customs', 'in-transit' ), true );
	$progress_class = 'in-transit' === $import_slug ? 'gold' : 'info';
	$progress_note  = '';
	if ( $show_progress ) {
		if ( 'customs' === $import_slug ) {
			$progress_note = sprintf( '%s٪ پیشرفت ترخیص', number_format_i18n( $progress ) );
		} else {
			$progress_note = sprintf( '%s٪ مسیر ترانزیت', number_format_i18n( $progress ) );
		}
	}

	$image_id  = $product->get_image_id();
	$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'large' ) : wc_placeholder_img_src( 'large' );

	return array(
		'id'               => $product_id,
		'url'              => get_permalink( $product_id ),
		'name'             => $product->get_name(),
		'image_url'        => $image_url,
		'image_alt'        => $product->get_name(),
		'badge_class'      => jokar_archive_badge_class_from_import( $import_slug ),
		'badge_label'      => jokar_archive_badge_label( $import_slug, $import_term ),
		'meta_line'        => $meta_line,
		'mileage'          => $mileage,
		'transmission'     => $transmission_label,
		'axle'             => $axle_label,
		'price_display'    => $price_display,
		'show_progress'    => $show_progress,
		'progress'         => $progress,
		'progress_class'   => $progress_class,
		'progress_note'    => $progress_note,
		'btn_class'        => 'in-transit' === $import_slug ? 'outline' : 'solid',
	);
}

/**
 * Build URL with archive filters applied.
 *
 * @param array<string, mixed> $overrides Query overrides.
 * @return string
 */
function jokar_archive_build_url( $overrides = array() ) {
	$base   = jokar_page_url( 'archive' );
	$state  = jokar_archive_get_filter_state();
	$params = array();

	foreach ( jokar_archive_filter_config() as $filter ) {
		$param = $filter['param'];
		if ( ! empty( $state[ $param ] ) ) {
			$params[ $param ] = implode( ',', $state[ $param ] );
		}
	}

	foreach ( jokar_archive_filter_config() as $filter ) {
		$param  = $filter['param'];
		$legacy = isset( $filter['legacy_param'] ) ? $filter['legacy_param'] : '';

		if ( ! isset( $overrides[ $param ] ) && ( ! $legacy || ! isset( $overrides[ $legacy ] ) ) ) {
			continue;
		}

		unset( $params[ $param ] );

		$raw = isset( $overrides[ $param ] ) ? $overrides[ $param ] : $overrides[ $legacy ];
		$raw = array_values( array_filter( array_map( 'sanitize_title', (array) $raw ) ) );

		if ( ! empty( $raw ) ) {
			$params[ $param ] = implode( ',', $raw );
		}

		unset( $overrides[ $param ] );
		if ( $legacy ) {
			unset( $overrides[ $legacy ] );
		}
	}

	if ( isset( $overrides['paged'] ) ) {
		$paged = max( 1, (int) $overrides['paged'] );
		if ( $paged > 1 ) {
			$params['paged'] = $paged;
		}
		unset( $overrides['paged'] );
	}

	$type = isset( $overrides['type'] ) ? sanitize_title( (string) $overrides['type'] ) : jokar_archive_get_active_type();
	unset( $overrides['type'] );

	$inventory_types = jokar_archive_get_inventory_types();
	if ( ! isset( $inventory_types[ $type ] ) ) {
		$type = 'european';
	}

	$params['type'] = $type;

	$params = array_merge( $params, $overrides );

	if ( isset( $params['paged'] ) && (int) $params['paged'] <= 1 ) {
		unset( $params['paged'] );
	}

	return add_query_arg( $params, $base );
}

/**
 * Current archive page number.
 *
 * @return int
 */
function jokar_archive_current_page() {
	if ( isset( $_GET['paged'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return max( 1, (int) $_GET['paged'] );
	}

	$paged = get_query_var( 'paged' );
	$page  = get_query_var( 'page' );

	return max( 1, (int) $paged, (int) $page );
}

/**
 * Disable WP canonical redirect that strips custom inventory pagination.
 *
 * @param string $redirect_url  Canonical URL.
 * @param string $requested_url Requested URL.
 * @return string|false
 */
function jokar_archive_disable_invalid_page_redirect( $redirect_url, $requested_url ) {
	if ( ! function_exists( 'jokar_is_inventory_page' ) || ! jokar_is_inventory_page() ) {
		return $redirect_url;
	}

	if ( isset( $_GET['page'] ) && (int) $_GET['page'] > 1 ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return false;
	}

	return $redirect_url;
}
add_filter( 'redirect_canonical', 'jokar_archive_disable_invalid_page_redirect', 10, 2 );
