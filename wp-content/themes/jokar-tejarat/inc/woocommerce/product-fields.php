<?php
/**
 * WooCommerce product fields for truck inventory cards.
 * Filterable specs use global attributes (see attributes.php).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta key prefix (only non-attribute card fields).
 */
function jokar_truck_meta_key( $field ) {
	return '_jokar_truck_' . $field;
}

/**
 * Register product data tab.
 *
 * @param array<string, array<string, mixed>> $tabs Tabs.
 * @return array<string, array<string, mixed>>
 */
function jokar_truck_product_data_tab( $tabs ) {
	$tabs['jokar_truck'] = array(
		'label'    => __( 'کارت موجودی', 'jokar-tejarat' ),
		'target'   => 'jokar_truck_product_data',
		'class'    => array( 'show_if_simple', 'show_if_variable' ),
		'priority' => 21,
	);

	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'jokar_truck_product_data_tab' );

/**
 * Render product data panel.
 */
function jokar_truck_product_data_panel() {
	global $post;

	$product_id = $post instanceof WP_Post ? (int) $post->ID : 0;

	$mileage         = get_post_meta( $product_id, jokar_truck_meta_key( 'mileage' ), true );
	$import_progress = get_post_meta( $product_id, jokar_truck_meta_key( 'import_progress' ), true );
	$show_on_home    = get_post_meta( $product_id, jokar_truck_meta_key( 'show_on_home' ), true );

	if ( '' === $import_progress && '0' !== (string) $import_progress ) {
		$import_progress = 25;
	}
	if ( '' === $show_on_home ) {
		$show_on_home = 'yes';
	}

	?>
	<div id="jokar_truck_product_data" class="panel woocommerce_options_panel hidden">
		<div class="options_group jokar-truck-panel">
			<p class="form-field jokar-truck-panel__intro">
				<?php
				esc_html_e(
					'برند، مدل، سال، گیربکس، برچسب کارت و وضعیت واردات را از تب «ویژگی‌ها» انتخاب کنید. قیمت تخمینی = قیمت عادی محصول (یورو). تصویر شاخص = عکس کارت.',
					'jokar-tejarat'
				);
				?>
			</p>

			<?php
			woocommerce_wp_text_input(
				array(
					'id'                => jokar_truck_meta_key( 'mileage' ),
					'label'             => __( 'کارکرد (کیلومتر)', 'jokar-tejarat' ),
					'value'             => $mileage,
					'type'              => 'number',
					'placeholder'       => '125000',
					'custom_attributes' => array(
						'min'  => '0',
						'step' => '1',
					),
					'desc_tip'          => true,
					'description'       => __( 'عدد خام — در کارت با km نمایش داده می‌شود.', 'jokar-tejarat' ),
				)
			);

			woocommerce_wp_text_input(
				array(
					'id'                => jokar_truck_meta_key( 'import_progress' ),
					'label'             => __( 'درصد پیشرفت واردات', 'jokar-tejarat' ),
					'value'             => $import_progress,
					'type'              => 'number',
					'custom_attributes' => array(
						'min'  => '0',
						'max'  => '100',
						'step' => '1',
					),
					'desc_tip'          => true,
					'description'       => __( 'عرض نوار پیشرفت (۰–۱۰۰). رنگ از ویژگی «وضعیت واردات».', 'jokar-tejarat' ),
				)
			);

			woocommerce_wp_checkbox(
				array(
					'id'          => jokar_truck_meta_key( 'show_on_home' ),
					'label'       => __( 'نمایش در کاروسل صفحه اصلی', 'jokar-tejarat' ),
					'value'       => 'yes' === $show_on_home ? 'yes' : 'no',
					'description' => __( 'بخش «جدیدترین موجودی‌ها».', 'jokar-tejarat' ),
				)
			);
			?>
		</div>

		<div class="options_group jokar-truck-panel">
			<p class="form-field jokar-truck-panel__attributes">
				<strong><?php esc_html_e( 'ویژگی‌های پیشنهادی محصول', 'jokar-tejarat' ); ?></strong><br />
				<?php esc_html_e( 'برند • مدل • سال مدل • گیربکس • برچسب کارت • وضعیت واردات • Euro • کشور مبدأ • نوع کابین • تنظیم محور • نوع سوخت', 'jokar-tejarat' ); ?>
			</p>
		</div>
	</div>
	<?php
}
add_action( 'woocommerce_product_data_panels', 'jokar_truck_product_data_panel' );

/**
 * Save product meta.
 *
 * @param int $product_id Product ID.
 */
function jokar_truck_save_product_meta( $product_id ) {
	if ( ! current_user_can( 'edit_post', $product_id ) ) {
		return;
	}

	$mileage = isset( $_POST[ jokar_truck_meta_key( 'mileage' ) ] )
		? absint( wp_unslash( $_POST[ jokar_truck_meta_key( 'mileage' ) ] ) )
		: 0;
	update_post_meta( $product_id, jokar_truck_meta_key( 'mileage' ), $mileage );

	$import_progress = isset( $_POST[ jokar_truck_meta_key( 'import_progress' ) ] )
		? absint( wp_unslash( $_POST[ jokar_truck_meta_key( 'import_progress' ) ] ) )
		: 0;
	$import_progress = min( 100, $import_progress );
	update_post_meta( $product_id, jokar_truck_meta_key( 'import_progress' ), $import_progress );

	$show_on_home = isset( $_POST[ jokar_truck_meta_key( 'show_on_home' ) ] ) ? 'yes' : 'no';
	update_post_meta( $product_id, jokar_truck_meta_key( 'show_on_home' ), $show_on_home );
}
add_action( 'woocommerce_process_product_meta', 'jokar_truck_save_product_meta' );

/**
 * Admin styles for truck panel.
 *
 * @param string $hook Hook suffix.
 */
function jokar_truck_admin_styles( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'product' !== $screen->post_type ) {
		return;
	}

	wp_add_inline_style(
		'woocommerce_admin_styles',
		'.jokar-truck-panel__intro,.jokar-truck-panel__attributes{padding:12px 12px 0!important;color:#50575e;font-size:13px;line-height:1.65}'
	);
}
add_action( 'admin_enqueue_scripts', 'jokar_truck_admin_styles' );

/**
 * Get raw meta for a product.
 *
 * @param int    $product_id Product ID.
 * @param string $field      Field suffix.
 * @return string
 */
function jokar_truck_get_meta( $product_id, $field ) {
	return (string) get_post_meta( $product_id, jokar_truck_meta_key( $field ), true );
}

/**
 * Build card display data from a product.
 *
 * @param int|WC_Product $product Product or ID.
 * @return array<string, mixed>|null
 */
function jokar_truck_get_card_data( $product ) {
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

	$badge_term = jokar_get_product_attribute_term( $product_id, 'listing-badge' );
	$badge_slug = $badge_term ? $badge_term->slug : 'in-europe';
	$badge_style = jokar_listing_badge_style_from_slug( $badge_slug );
	$badge_label = $badge_term ? $badge_term->name : 'موجود در اروپا';

	$year_term = jokar_get_product_attribute_term( $product_id, 'model-year' );
	$year_label = $year_term ? $year_term->name : '';

	$transmission_term = jokar_get_product_attribute_term( $product_id, 'transmission' );
	$transmission_label = $transmission_term ? $transmission_term->name : 'اتوماتیک';

	if ( $year_label ) {
		$meta_line = sprintf( 'مدل %s • %s', $year_label, $transmission_label );
	} else {
		$meta_line = $transmission_label;
	}

	$mileage_raw = jokar_truck_get_meta( $product_id, 'mileage' );
	$mileage     = $mileage_raw ? number_format_i18n( (int) $mileage_raw ) . ' km' : '';

	$price_raw = $product->get_price();
	$price_display = '';
	if ( '' !== $price_raw && is_numeric( $price_raw ) ) {
		$price_display = '€ ' . number_format_i18n( (float) $price_raw, 0 );
	}

	$import_term = jokar_get_product_attribute_term( $product_id, 'import-status' );
	$import_slug = $import_term ? $import_term->slug : 'ready-to-buy';
	$import_style = jokar_import_status_style_from_slug( $import_slug );
	$import_status_text = $import_term ? $import_term->name : 'آماده خرید';

	$progress = jokar_truck_get_meta( $product_id, 'import_progress' );
	if ( '' === $progress ) {
		$progress = 'in-transit' === $import_slug ? 60 : 25;
	}
	$progress = min( 100, max( 0, (int) $progress ) );

	$image_id  = $product->get_image_id();
	$image_size = apply_filters( 'jokar_truck_card_image_size', 'medium_large' );
	$image_url = $image_id ? wp_get_attachment_image_url( $image_id, $image_size ) : wc_placeholder_img_src( $image_size );

	return array(
		'id'                 => $product_id,
		'url'                => get_permalink( $product_id ),
		'name'               => $product->get_name(),
		'image_url'          => $image_url,
		'image_alt'          => $product->get_name(),
		'badge_style'        => $badge_style,
		'badge_label'        => $badge_label,
		'meta_line'          => $meta_line,
		'mileage'            => $mileage,
		'price_display'      => $price_display,
		'import_style'       => $import_style,
		'import_status_text' => $import_status_text,
		'import_progress'    => $progress,
	);
}

/**
 * Query products for home inventory carousel.
 *
 * @param int $limit Max products.
 * @return WC_Product[]
 */
function jokar_get_home_inventory_products( $limit = 12 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$limit = max( 1, (int) $limit );

	$flagged = wc_get_products(
		array(
			'status'     => 'publish',
			'limit'      => $limit,
			'orderby'    => 'date',
			'order'      => 'DESC',
			'meta_query' => array(
				array(
					'key'   => jokar_truck_meta_key( 'show_on_home' ),
					'value' => 'yes',
				),
			),
		)
	);

	$products = is_array( $flagged ) ? $flagged : array();

	if ( count( $products ) >= $limit ) {
		return array_slice( $products, 0, $limit );
	}

	$exclude = array();
	foreach ( $products as $product ) {
		if ( $product instanceof WC_Product ) {
			$exclude[] = $product->get_id();
		}
	}

	$remaining = $limit - count( $products );
	$recent    = wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => $remaining,
			'orderby'  => 'date',
			'order'    => 'DESC',
			'exclude'  => $exclude,
		)
	);

	if ( is_array( $recent ) && ! empty( $recent ) ) {
		$products = array_merge( $products, $recent );
	}

	return $products;
}
