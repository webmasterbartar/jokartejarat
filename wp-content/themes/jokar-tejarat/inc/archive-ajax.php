<?php
/**
 * Fast AJAX filtering for inventory archive.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Apply REST/query params to $_GET for shared archive helpers.
 *
 * @param array<string, mixed> $params Query parameters.
 */
function jokar_archive_hydrate_request_from_params( array $params ) {
	foreach ( $params as $key => $value ) {
		$key = sanitize_key( (string) $key );

		if ( '' === $key || 'paged' === $key ) {
			continue;
		}

		if ( is_array( $value ) ) {
			$_GET[ $key ] = array_map( 'sanitize_title', $value ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			continue;
		}

		$_GET[ $key ] = sanitize_text_field( wp_unslash( (string) $value ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
}

/**
 * Render toolbar + tags + grid + pagination HTML.
 *
 * @param int $page Page number.
 * @return string
 */
function jokar_archive_render_live_region_html( $page = 1 ) {
	$page  = max( 1, (int) $page );
	$query = jokar_archive_query_products( $page );

	ob_start();
	get_template_part(
		'template-parts/archive/live-region',
		null,
		array(
			'query' => $query,
		)
	);

	return (string) ob_get_clean();
}

/**
 * REST: inventory archive fragment.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function jokar_rest_inventory_archive( WP_REST_Request $request ) {
	if ( ! function_exists( 'jokar_archive_query_products' ) ) {
		return new WP_Error( 'jokar_no_wc', __( 'WooCommerce در دسترس نیست.', 'jokar-tejarat' ), array( 'status' => 503 ) );
	}

	jokar_archive_hydrate_request_from_params( $request->get_query_params() );

	$paged = max( 1, (int) $request->get_param( 'paged' ), (int) $request->get_param( 'page' ) );

	$html = jokar_archive_render_live_region_html( $paged );
	$url  = jokar_archive_build_url(
		array(
			'paged' => $paged,
			'type'  => jokar_archive_get_active_type(),
		)
	);

	return new WP_REST_Response(
		array(
			'html' => $html,
			'url'  => $url,
		),
		200
	);
}

/**
 * Register REST route for live archive filtering.
 */
function jokar_register_archive_rest_routes() {
	register_rest_route(
		'jokar/v1',
		'/inventory',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'jokar_rest_inventory_archive',
			'permission_callback' => '__return_true',
			'args'                => array(
				'type' => array(
					'type' => 'string',
				),
				'paged' => array(
					'type' => 'integer',
				),
				'page' => array(
					'type' => 'integer',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'jokar_register_archive_rest_routes' );
