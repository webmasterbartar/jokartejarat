<?php
/**
 * Single truck product page data and WooCommerce cleanup.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Listing badge slug to single-page badge modifier.
 *
 * @param string $slug Term slug.
 * @return string
 */
function jokar_listing_badge_single_class( $slug ) {
	$map = array(
		'in-europe'     => 'success',
		'customs-route' => 'muted',
		'special-offer' => 'gold',
	);

	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'muted';
}

/**
 * Fixed spec groups/rows for every truck single page (filterable).
 *
 * @return array<int, array{heading: string, icon: string, rows: array<int, array<string, mixed>>}>
 */
function jokar_truck_get_single_spec_schema() {
	$schema = array(
		array(
			'heading' => __( 'مشخصات خودرو', 'jokar-tejarat' ),
			'icon'    => 'local_shipping',
			'rows'    => array(
				array(
					'type'  => 'attribute',
					'slug'  => 'brand',
					'label' => __( 'برند', 'jokar-tejarat' ),
				),
				array(
					'type'  => 'attribute',
					'slug'  => 'truck-model',
					'label' => __( 'مدل', 'jokar-tejarat' ),
				),
				array(
					'type'  => 'attribute',
					'slug'  => 'model-year',
					'label' => __( 'سال مدل', 'jokar-tejarat' ),
				),
				array(
					'type'  => 'meta',
					'key'   => 'mileage',
					'label' => __( 'کارکرد', 'jokar-tejarat' ),
				),
			),
		),
		array(
			'heading' => __( 'موتور و گیربکس', 'jokar-tejarat' ),
			'icon'    => 'settings',
			'rows'    => array(
				array(
					'type'  => 'attribute',
					'slug'  => 'transmission',
					'label' => __( 'گیربکس', 'jokar-tejarat' ),
				),
				array(
					'type'  => 'attribute',
					'slug'  => 'euro-norm',
					'label' => __( 'استاندارد آلایندگی', 'jokar-tejarat' ),
				),
				array(
					'type'  => 'attribute',
					'slug'  => 'fuel-type',
					'label' => __( 'نوع سوخت', 'jokar-tejarat' ),
				),
			),
		),
		array(
			'heading' => __( 'کابین و پیکربندی', 'jokar-tejarat' ),
			'icon'    => 'airline_seat_recline_extra',
			'rows'    => array(
				array(
					'type'  => 'attribute',
					'slug'  => 'cab-type',
					'label' => __( 'نوع کابین', 'jokar-tejarat' ),
				),
				array(
					'type'  => 'attribute',
					'slug'  => 'axle-config',
					'label' => __( 'تنظیم محور', 'jokar-tejarat' ),
				),
				array(
					'type'  => 'attribute',
					'slug'  => 'origin-country',
					'label' => __( 'کشور مبدأ', 'jokar-tejarat' ),
				),
			),
		),
		array(
			'heading' => __( 'وضعیت واردات', 'jokar-tejarat' ),
			'icon'    => 'sync_alt',
			'rows'    => array(
				array(
					'type'      => 'attribute',
					'slug'      => 'import-status',
					'label'     => __( 'مرحله فعلی', 'jokar-tejarat' ),
					'highlight' => true,
				),
			),
		),
	);

	return apply_filters( 'jokar_truck_single_spec_schema', $schema );
}

/**
 * Resolve one spec row value from product data.
 *
 * @param int                  $product_id Product ID.
 * @param array<string, mixed> $row        Row definition.
 * @return string
 */
function jokar_truck_resolve_spec_row_value( $product_id, $row ) {
	$empty = apply_filters( 'jokar_truck_single_spec_empty_value', '—', $product_id, $row );

	if ( 'attribute' === ( $row['type'] ?? '' ) && ! empty( $row['slug'] ) ) {
		$term = jokar_get_product_attribute_term( $product_id, $row['slug'] );
		return $term ? $term->name : $empty;
	}

	if ( 'meta' === ( $row['type'] ?? '' ) && 'mileage' === ( $row['key'] ?? '' ) ) {
		$mileage_raw = jokar_truck_get_meta( $product_id, 'mileage' );
		if ( $mileage_raw ) {
			return number_format_i18n( (int) $mileage_raw ) . ' km';
		}
		return $empty;
	}

	return $empty;
}

/**
 * Build spec groups for template (same structure on every product).
 *
 * @param int $product_id Product ID.
 * @return array<int, array{heading: string, icon: string, rows: array<int, array{label: string, value: string, empty: bool, highlight?: bool}>}>
 */
function jokar_truck_get_single_spec_groups( $product_id ) {
	$built = array();

	foreach ( jokar_truck_get_single_spec_schema() as $group ) {
		$rows = array();

		foreach ( $group['rows'] as $row_def ) {
			$value = jokar_truck_resolve_spec_row_value( $product_id, $row_def );
			$rows[] = array(
				'label'     => $row_def['label'],
				'value'     => $value,
				'empty'     => $value === apply_filters( 'jokar_truck_single_spec_empty_value', '—', $product_id, $row_def ),
				'highlight' => ! empty( $row_def['highlight'] ),
			);
		}

		$built[] = array(
			'heading' => $group['heading'],
			'icon'    => $group['icon'],
			'rows'    => $rows,
		);
	}

	return $built;
}

/**
 * Key feature tiles (up to four) for the highlight grid.
 *
 * @param int $product_id Product ID.
 * @return array<int, array{icon: string, value: string, label: string}>
 */
function jokar_truck_get_single_features( $product_id ) {
	$features = array();

	$euro = jokar_get_product_attribute_term( $product_id, 'euro-norm' );
	if ( $euro ) {
		$features[] = array(
			'icon'  => 'co2',
			'value' => $euro->name,
			'label' => __( 'استاندارد آلایندگی', 'jokar-tejarat' ),
		);
	}

	$mileage_raw = jokar_truck_get_meta( $product_id, 'mileage' );
	if ( $mileage_raw ) {
		$features[] = array(
			'icon'  => 'speed',
			'value' => number_format_i18n( (int) $mileage_raw ) . ' km',
			'label' => __( 'کارکرد', 'jokar-tejarat' ),
		);
	} else {
		$features[] = array(
			'icon'  => 'speed',
			'value' => __( '۰ کیلومتر', 'jokar-tejarat' ),
			'label' => __( 'کارکرد', 'jokar-tejarat' ),
		);
	}

	$transmission = jokar_get_product_attribute_term( $product_id, 'transmission' );
	if ( $transmission ) {
		$features[] = array(
			'icon'  => 'settings',
			'value' => $transmission->name,
			'label' => __( 'گیربکس', 'jokar-tejarat' ),
		);
	}

	$fuel = jokar_get_product_attribute_term( $product_id, 'fuel-type' );
	if ( $fuel ) {
		$features[] = array(
			'icon'  => 'local_gas_station',
			'value' => $fuel->name,
			'label' => __( 'نوع سوخت', 'jokar-tejarat' ),
		);
	}

	$model = jokar_get_product_attribute_term( $product_id, 'truck-model' );
	if ( $model && count( $features ) < 4 ) {
		$features[] = array(
			'icon'  => 'local_shipping',
			'value' => $model->name,
			'label' => __( 'مدل', 'jokar-tejarat' ),
		);
	}

	return array_slice( $features, 0, 4 );
}

/**
 * Gallery images for hero + thumbnails.
 *
 * @param WC_Product $product Product.
 * @return array<int, array{id: int, url: string, alt: string, width: int, height: int}>
 */
function jokar_truck_get_single_gallery_images( $product ) {
	$size   = apply_filters( 'jokar_truck_single_image_size', 'large' );
	$thumb  = apply_filters( 'jokar_truck_single_thumb_size', 'woocommerce_thumbnail' );
	$images = array();
	$seen   = array();

	$add = function ( $attachment_id ) use ( &$images, &$seen, $size, $thumb, $product ) {
		$attachment_id = (int) $attachment_id;
		if ( $attachment_id < 1 || isset( $seen[ $attachment_id ] ) ) {
			return;
		}

		$url = wp_get_attachment_image_url( $attachment_id, $size );
		if ( ! $url ) {
			return;
		}

		$seen[ $attachment_id ] = true;
		$images[]               = array(
			'id'     => $attachment_id,
			'url'    => $url,
			'thumb'  => wp_get_attachment_image_url( $attachment_id, $thumb ) ?: $url,
			'alt'    => (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ?: $product->get_name(),
			'width'  => 1280,
			'height' => 720,
		);
	};

	$add( $product->get_image_id() );

	foreach ( $product->get_gallery_image_ids() as $gallery_id ) {
		$add( $gallery_id );
	}

	if ( empty( $images ) ) {
		$placeholder = wc_placeholder_img_src( $size );
		$images[]      = array(
			'id'     => 0,
			'url'    => $placeholder,
			'thumb'  => $placeholder,
			'alt'    => $product->get_name(),
			'width'  => 1280,
			'height' => 720,
		);
	}

	return $images;
}

/**
 * Build view-model for single product template.
 *
 * @param int|WC_Product $product Product or ID.
 * @return array<string, mixed>|null
 */
function jokar_truck_get_single_data( $product ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return null;
	}

	if ( is_numeric( $product ) ) {
		$product = wc_get_product( $product );
	}

	if ( ! $product instanceof WC_Product ) {
		return null;
	}

	$card = jokar_truck_get_card_data( $product );
	if ( ! $card ) {
		return null;
	}

	$product_id = $product->get_id();

	$badge_term  = jokar_get_product_attribute_term( $product_id, 'listing-badge' );
	$badge_slug  = $badge_term ? $badge_term->slug : 'in-europe';
	$badge_class = jokar_listing_badge_single_class( $badge_slug );

	$year_term  = jokar_get_product_attribute_term( $product_id, 'model-year' );
	$year_label = $year_term ? $year_term->name : '';

	$short = $product->get_short_description();
	$lead  = $short ? wp_strip_all_tags( $short ) : '';

	if ( ! $lead ) {
		$lead = sprintf(
			/* translators: %s: product title */
			__( 'جزئیات %s در ناوگان وارداتی جوکار تجارت؛ مشاوره واردات، ترخیص و تحویل.', 'jokar-tejarat' ),
			$product->get_name()
		);
	}

	$price_eur = '';
	$price_rial = '';
	$price_raw  = $product->get_price();

	if ( '' !== $price_raw && is_numeric( $price_raw ) ) {
		$eur        = (float) $price_raw;
		$price_eur  = number_format_i18n( $eur, 0 ) . ' €';
		$rates      = jokar_calc_get_rates();
		$price_rial = number_format_i18n( $eur * (float) $rates['eur_to_irr'], 0 );
	}

	$description_html = '';
	$description      = $product->get_description();
	if ( $description ) {
		$description_html = apply_filters( 'the_content', $description );
	}

	return array_merge(
		$card,
		array(
			'badge_class'       => $badge_class,
			'year_label'        => $year_label,
			'lead'              => $lead,
			'price_eur'         => $price_eur,
			'price_rial'        => $price_rial,
			'images'            => jokar_truck_get_single_gallery_images( $product ),
			'features'          => jokar_truck_get_single_features( $product_id ),
			'spec_groups'       => jokar_truck_get_single_spec_groups( $product_id ),
			'description_html'  => $description_html,
			'inventory_url'     => jokar_inventory_url(),
			'home_url'          => home_url( '/' ),
			'contact_url'       => jokar_page_url( 'contact' ),
			'phone_href'        => jokar_header_phone_href(),
			'phone_display'     => jokar_header_phone_display(),
		)
	);
}

/**
 * Remove default WooCommerce single-product chrome (custom template).
 */
function jokar_truck_disable_default_single_product_hooks() {
	if ( ! is_product() ) {
		return;
	}

	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'wp', 'jokar_truck_disable_default_single_product_hooks' );
