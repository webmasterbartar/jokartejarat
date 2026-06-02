<?php
/**
 * Customs / clearance cost estimator for trucks.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configurable rates (filterable; merged with admin settings when saved).
 *
 * @return array<string, float|int>
 */
function jokar_calc_get_rates() {
	$defaults = array(
		'freight_pct'       => 0.045,
		'insurance_pct'     => 0.01,
		'clearance_pct'     => 0.025,
		'clearance_min'     => 1200,
		'broker_flat'       => 1800,
		'registration_flat' => 650,
		'vat_pct'           => 0.09,
		'eur_to_irr'        => 75000000,
	);

	if ( function_exists( 'jokar_calc_get_settings' ) ) {
		$settings = jokar_calc_get_settings();
		foreach ( array_keys( $defaults ) as $key ) {
			if ( isset( $settings[ $key ] ) && is_numeric( $settings[ $key ] ) ) {
				$defaults[ $key ] = (float) $settings[ $key ];
			}
		}
	}

	return apply_filters( 'jokar_calc_rates', $defaults );
}

/**
 * Calculator disclaimer text.
 *
 * @return string
 */
function jokar_calc_get_disclaimer() {
	if ( function_exists( 'jokar_calc_get_settings' ) ) {
		$settings = jokar_calc_get_settings();
		if ( ! empty( $settings['disclaimer'] ) ) {
			return (string) $settings['disclaimer'];
		}
	}

	return __( 'این برآورد بر اساس نرخ‌های تقریبی گمرک و حمل است و جایگزین استعلام رسمی نمی‌شود.', 'jokar-tejarat' );
}

/**
 * Built-in duty rate (fallback when year not in admin map).
 *
 * @param int $year Model year.
 * @return float
 */
function jokar_calc_default_duty_rate_for_year( $year ) {
	$year = (int) $year;
	$map  = array(
		2025 => 0.24,
		2024 => 0.26,
		2023 => 0.28,
		2022 => 0.30,
		2021 => 0.32,
		2020 => 0.34,
		2019 => 0.36,
		2018 => 0.38,
	);

	if ( isset( $map[ $year ] ) ) {
		return (float) $map[ $year ];
	}

	if ( $year >= 2025 ) {
		return 0.24;
	}

	if ( $year <= 2018 ) {
		return 0.40;
	}

	return 0.34;
}

/**
 * Duty rate by model year (admin map + fallback).
 *
 * @param int $year Model year.
 * @return float
 */
function jokar_calc_duty_rate_for_year( $year ) {
	$year = (int) $year;
	$key  = (string) $year;

	if ( function_exists( 'jokar_calc_get_duty_map' ) ) {
		$map = jokar_calc_get_duty_map();
		if ( isset( $map[ $key ] ) ) {
			return (float) $map[ $key ];
		}
	}

	return jokar_calc_default_duty_rate_for_year( $year );
}

/**
 * Parse user-entered euro amount (supports Persian digits and separators).
 *
 * @param string|float|int $raw Raw value.
 * @return float
 */
function jokar_calc_parse_euro_price( $raw ) {
	if ( is_numeric( $raw ) ) {
		return max( 0, (float) $raw );
	}

	$raw = (string) $raw;
	$raw = str_replace(
		array( '€', 'EUR', 'eur', ' ', "\u{00A0}" ),
		'',
		$raw
	);

	$persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	$latin   = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$raw     = str_replace( $persian, $latin, $raw );
	$raw     = str_replace( ',', '', $raw );
	$raw     = preg_replace( '/[^\d.]/', '', $raw );

	if ( '' === $raw || ! is_numeric( $raw ) ) {
		return 0.0;
	}

	return max( 0, (float) $raw );
}

/**
 * Truck models for the calculator select.
 *
 * @return array<int, array{key: string, label: string, price: float}>
 */
function jokar_calc_get_models() {
	$models = array(
		array(
			'key'   => 'volvo-fh-500',
			'label' => 'Volvo FH 500',
			'price' => 85000,
		),
		array(
			'key'   => 'scania-r-450',
			'label' => 'Scania R 450',
			'price' => 72000,
		),
		array(
			'key'   => 'daf-xf-480',
			'label' => 'DAF XF 480',
			'price' => 95000,
		),
		array(
			'key'   => 'man-tgx-510',
			'label' => 'MAN TGX 510',
			'price' => 99800,
		),
		array(
			'key'   => 'mercedes-actros',
			'label' => 'Mercedes-Benz Actros',
			'price' => 89000,
		),
		array(
			'key'   => 'renault-t-high',
			'label' => 'Renault T High 520',
			'price' => 75200,
		),
	);

	if ( function_exists( 'wc_get_products' ) ) {
		$products = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => 24,
				'orderby' => 'date',
				'order'   => 'DESC',
			)
		);

		$seen = array();
		foreach ( $models as $row ) {
			$seen[ $row['key'] ] = true;
		}

		foreach ( $products as $product ) {
			if ( ! $product instanceof WC_Product ) {
				continue;
			}

			$key = 'product-' . $product->get_id();
			if ( isset( $seen[ $key ] ) ) {
				continue;
			}

			$price_raw = $product->get_price();
			$price     = is_numeric( $price_raw ) ? (float) $price_raw : 0;
			if ( $price > 500000 ) {
				$price = round( $price / 1000 );
			}

			$models[] = array(
				'key'   => $key,
				'label' => $product->get_name(),
				'price' => $price > 0 ? $price : 75000,
			);
			$seen[ $key ] = true;
		}
	}

	return apply_filters( 'jokar_calc_models', $models );
}

/**
 * Find model row by key.
 *
 * @param string $key Model key.
 * @return array{key: string, label: string, price: float}|null
 */
function jokar_calc_get_model_by_key( $key ) {
	$key = sanitize_title( (string) $key );
	if ( '' === $key ) {
		return null;
	}

	foreach ( jokar_calc_get_models() as $model ) {
		if ( $model['key'] === $key ) {
			return $model;
		}
	}

	return null;
}

/**
 * Available build years.
 *
 * @return int[]
 */
function jokar_calc_get_years() {
	$current = (int) gmdate( 'Y' );
	$years   = range( $current, $current - 8 );

	return apply_filters( 'jokar_calc_years', $years );
}

/**
 * Format euro amounts for display.
 *
 * @param float $amount Amount.
 * @return string
 */
function jokar_calc_format_euro( $amount ) {
	return '€ ' . number_format_i18n( max( 0, (float) $amount ), 0 );
}

/**
 * Format IRR amounts for display.
 *
 * @param float $amount Amount in IRR.
 * @return string
 */
function jokar_calc_format_irr( $amount ) {
	return number_format_i18n( max( 0, (float) $amount ), 0 ) . ' تومان';
}

/**
 * Run clearance estimate.
 *
 * @param array<string, mixed> $input brand, year, price.
 * @return array<string, mixed>
 */
function jokar_calc_estimate( $input ) {
	$model_key = isset( $input['brand'] ) ? sanitize_title( (string) $input['brand'] ) : '';
	$model     = jokar_calc_get_model_by_key( $model_key );

	$year = isset( $input['year'] ) ? (int) $input['year'] : (int) gmdate( 'Y' );
	if ( ! in_array( $year, jokar_calc_get_years(), true ) ) {
		$year = (int) gmdate( 'Y' );
	}

	$price = isset( $input['price'] ) ? jokar_calc_parse_euro_price( $input['price'] ) : 0;
	if ( $price <= 0 && $model ) {
		$price = (float) $model['price'];
	}

	$rates = jokar_calc_get_rates();

	$purchase   = max( 0, $price );
	$freight    = $purchase * (float) $rates['freight_pct'];
	$insurance  = $purchase * (float) $rates['insurance_pct'];
	$cif        = $purchase + $freight + $insurance;
	$duty_pct   = jokar_calc_duty_rate_for_year( $year );
	$duty       = $cif * $duty_pct;
	$vat        = ( $cif + $duty ) * (float) $rates['vat_pct'];
	$clearance  = max( (float) $rates['clearance_min'], $cif * (float) $rates['clearance_pct'] );
	$broker     = (float) $rates['broker_flat'];
	$registration = (float) $rates['registration_flat'];
	$total_eur  = $cif + $duty + $vat + $clearance + $broker + $registration;
	$total_irr  = $total_eur * (float) $rates['eur_to_irr'];

	$rows = array(
		array(
			'label' => __( 'قیمت خرید در مبدأ', 'jokar-tejarat' ),
			'value' => jokar_calc_format_euro( $purchase ),
		),
		array(
			'label' => __( 'حمل و بیمه تا گمرک', 'jokar-tejarat' ),
			'value' => jokar_calc_format_euro( $freight + $insurance ),
		),
		array(
			'label' => __( 'ارزش گمرکی (CIF)', 'jokar-tejarat' ),
			'value' => jokar_calc_format_euro( $cif ),
		),
		array(
			'label' => sprintf(
				/* translators: %s: duty percent */
				__( 'عوارض گمرکی (حدود %s)', 'jokar-tejarat' ),
				number_format_i18n( $duty_pct * 100, 0 ) . '%'
			),
			'value' => jokar_calc_format_euro( $duty ),
		),
		array(
			'label' => __( 'مالیات بر ارزش افزوده', 'jokar-tejarat' ),
			'value' => jokar_calc_format_euro( $vat ),
		),
		array(
			'label' => __( 'ترخیص، کارگزار و ثبت', 'jokar-tejarat' ),
			'value' => jokar_calc_format_euro( $clearance + $broker + $registration ),
		),
	);

	return array(
		'model_key'   => $model_key,
		'model_label' => $model ? $model['label'] : '',
		'year'        => $year,
		'price'       => $purchase,
		'rows'        => $rows,
		'total_eur'   => $total_eur,
		'total_irr'   => $total_irr,
		'total_eur_fmt' => jokar_calc_format_euro( $total_eur ),
		'total_irr_fmt' => jokar_calc_format_irr( $total_irr ),
		'has_input'   => $purchase > 0,
	);
}

/**
 * Read calculator input from request.
 *
 * @return array<string, mixed>
 */
function jokar_calc_get_request_input() {
	$model = '';
	if ( isset( $_GET['calc_model'] ) ) {
		$model = sanitize_title( wp_unslash( $_GET['calc_model'] ) );
	} elseif ( isset( $_GET['brand'] ) ) {
		$model = sanitize_title( wp_unslash( $_GET['brand'] ) );
	}

	$year = (int) gmdate( 'Y' );
	if ( isset( $_GET['calc_year'] ) ) {
		$year = (int) wp_unslash( $_GET['calc_year'] );
	} elseif ( isset( $_GET['year'] ) ) {
		$year = (int) wp_unslash( $_GET['year'] );
	}

	$price = '';
	if ( isset( $_GET['calc_price'] ) ) {
		$price = sanitize_text_field( wp_unslash( $_GET['calc_price'] ) );
	} elseif ( isset( $_GET['price'] ) ) {
		$price = sanitize_text_field( wp_unslash( $_GET['price'] ) );
	}

	return array(
		'brand' => $model,
		'year'  => $year,
		'price' => $price,
	);
}
