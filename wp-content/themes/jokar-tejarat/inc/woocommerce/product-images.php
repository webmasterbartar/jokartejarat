<?php
/**
 * Download truck photos, convert to WebP, upload to media library.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JOKAR_TRUCK_IMAGES_VERSION', '1.0.0' );

/**
 * Allow WebP uploads.
 *
 * @param array<string, string> $mimes MIME types.
 * @return array<string, string>
 */
function jokar_allow_webp_uploads( $mimes ) {
	$mimes['webp'] = 'image/webp';
	return $mimes;
}
add_filter( 'upload_mimes', 'jokar_allow_webp_uploads' );

/**
 * Build a Pexels CDN URL (free license — pexels.com).
 *
 * @param int $photo_id Pexels photo ID.
 * @return string
 */
function jokar_pexels_truck_image_url( $photo_id ) {
	return sprintf(
		'https://images.pexels.com/photos/%1$d/pexels-photo-%1$d.jpeg?auto=compress&cs=tinysrgb&w=1400',
		(int) $photo_id
	);
}

/**
 * Curated semi-truck photos (Pexels — free to use).
 *
 * @return array<string, string[]>
 */
function jokar_get_truck_image_sources() {
	$pool_ids = array( 4484078, 11087830, 2449444, 3802508, 1118448, 572897, 1220280, 906494, 1149137, 1114012 );
	$pool     = array_map( 'jokar_pexels_truck_image_url', $pool_ids );

	$sources = array(
		'volvo'         => array(
			jokar_pexels_truck_image_url( 4484078 ),
			jokar_pexels_truck_image_url( 1220280 ),
		),
		'scania'        => array(
			jokar_pexels_truck_image_url( 11087830 ),
			jokar_pexels_truck_image_url( 2449444 ),
		),
		'daf'           => array(
			jokar_pexels_truck_image_url( 3802508 ),
			jokar_pexels_truck_image_url( 1118448 ),
		),
		'mercedes-benz' => array(
			jokar_pexels_truck_image_url( 572897 ),
			jokar_pexels_truck_image_url( 906494 ),
		),
		'man'           => array(
			jokar_pexels_truck_image_url( 1149137 ),
			jokar_pexels_truck_image_url( 1114012 ),
		),
		'iveco'         => array(
			jokar_pexels_truck_image_url( 2449444 ),
			jokar_pexels_truck_image_url( 3802508 ),
		),
		'renault'       => array(
			jokar_pexels_truck_image_url( 11087830 ),
			jokar_pexels_truck_image_url( 4484078 ),
		),
		'pool'          => $pool,
	);

	return apply_filters( 'jokar_truck_image_sources', $sources );
}

/**
 * Pick image URL for a product.
 *
 * @param int    $product_id Product ID.
 * @param int    $index      Fallback index.
 * @return string
 */
function jokar_pick_truck_image_url( $product_id, $index = 0 ) {
	$sources = jokar_get_truck_image_sources();
	$pool    = $sources['pool'];
	$brand   = '';

	$brand_term = jokar_get_product_attribute_term( $product_id, 'brand' );
	if ( $brand_term ) {
		$brand = $brand_term->slug;
	}

	if ( $brand && ! empty( $sources[ $brand ] ) ) {
		$brand_urls = $sources[ $brand ];
		return $brand_urls[ $index % count( $brand_urls ) ];
	}

	return $pool[ $index % count( $pool ) ];
}

/**
 * Download remote image to temp file.
 *
 * @param string $url Remote URL.
 * @return string|WP_Error Temp path.
 */
function jokar_download_image_to_temp( $url ) {
	if ( ! function_exists( 'wp_tempnam' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
	}

	$response = wp_remote_get(
		$url,
		array(
			'timeout'    => 90,
			'user-agent' => 'JokarTejarat/1.0 WordPress',
			'sslverify'  => false,
		)
	);

	if ( is_wp_error( $response ) ) {
		return $response;
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	if ( 200 !== $code ) {
		return new WP_Error( 'jokar_http', sprintf( 'HTTP %d for %s', $code, $url ) );
	}

	$body = wp_remote_retrieve_body( $response );
	if ( '' === $body ) {
		return new WP_Error( 'jokar_empty', 'Empty image body' );
	}

	$tmp = wp_tempnam( 'jokar-truck-dl' );
	if ( ! $tmp ) {
		return new WP_Error( 'jokar_temp', 'Could not create temp file' );
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	if ( false === file_put_contents( $tmp, $body ) ) {
		return new WP_Error( 'jokar_write', 'Could not write temp file' );
	}

	return $tmp;
}

/**
 * Convert image file to WebP via GD.
 *
 * @param string $source_path Source path.
 * @param int    $quality     WebP quality 1-100.
 * @return string|WP_Error WebP path.
 */
function jokar_convert_file_to_webp( $source_path, $quality = 82 ) {
	if ( ! function_exists( 'imagewebp' ) ) {
		return new WP_Error( 'jokar_webp', 'GD WebP not available' );
	}

	$info = function_exists( 'wp_getimagesize' ) ? wp_getimagesize( $source_path ) : getimagesize( $source_path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	if ( false === $info ) {
		return new WP_Error( 'jokar_image', 'Invalid image file' );
	}

	$mime = $info['mime'];

	switch ( $mime ) {
		case 'image/webp':
			return $source_path;
		case 'image/jpeg':
			$image = imagecreatefromjpeg( $source_path );
			break;
		case 'image/png':
			$image = imagecreatefrompng( $source_path );
			if ( $image ) {
				imagepalettetotruecolor( $image );
				imagealphablending( $image, true );
				imagesavealpha( $image, true );
			}
			break;
		case 'image/gif':
			$image = imagecreatefromgif( $source_path );
			break;
		default:
			return new WP_Error( 'jokar_mime', 'Unsupported mime: ' . $mime );
	}

	if ( ! $image ) {
		return new WP_Error( 'jokar_gd', 'GD could not load image' );
	}

	$webp_path = preg_replace( '/\.[^.]+$/', '', $source_path ) . '.webp';
	$saved     = imagewebp( $image, $webp_path, min( 100, max( 1, (int) $quality ) ) );
	imagedestroy( $image );

	if ( ! $saved || ! file_exists( $webp_path ) ) {
		return new WP_Error( 'jokar_webp_save', 'WebP save failed' );
	}

	if ( $webp_path !== $source_path ) {
		wp_delete_file( $source_path );
	}

	return $webp_path;
}

/**
 * Import WebP into media library and set product thumbnail.
 *
 * @param int    $product_id Product ID.
 * @param string $webp_path  Local WebP path.
 * @param string $title      Attachment title.
 * @return int|WP_Error Attachment ID.
 */
function jokar_upload_webp_attachment( $product_id, $webp_path, $title ) {
	if ( ! file_exists( $webp_path ) ) {
		return new WP_Error( 'jokar_missing', 'WebP file missing' );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$sku      = get_post_meta( $product_id, '_sku', true );
	$filename = sanitize_file_name( ( $sku ? $sku : 'truck-' . $product_id ) . '.webp' );

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$contents = file_get_contents( $webp_path );
	if ( false === $contents ) {
		return new WP_Error( 'jokar_read', 'Could not read WebP' );
	}

	$upload = wp_upload_bits( $filename, null, $contents );
	wp_delete_file( $webp_path );

	if ( ! empty( $upload['error'] ) ) {
		return new WP_Error( 'jokar_upload', $upload['error'] );
	}

	$attachment = array(
		'post_mime_type' => 'image/webp',
		'post_title'     => $title,
		'post_content'   => '',
		'post_status'    => 'inherit',
		'post_parent'    => $product_id,
	);

	$attach_id = wp_insert_attachment( $attachment, $upload['file'], $product_id );
	if ( is_wp_error( $attach_id ) || ! $attach_id ) {
		return new WP_Error( 'jokar_attach', 'Could not create attachment' );
	}

	$metadata = wp_generate_attachment_metadata( (int) $attach_id, $upload['file'] );
	if ( ! is_wp_error( $metadata ) && ! empty( $metadata ) ) {
		wp_update_attachment_metadata( (int) $attach_id, $metadata );
	}

	update_post_meta( (int) $attach_id, '_wp_attachment_image_alt', $title );

	set_post_thumbnail( $product_id, (int) $attach_id );
	update_post_meta( $product_id, '_jokar_truck_image_version', JOKAR_TRUCK_IMAGES_VERSION );

	return (int) $attach_id;
}

/**
 * Full pipeline: download → WebP → media library → thumbnail.
 *
 * @param int    $product_id Product ID.
 * @param string $url        Image URL.
 * @param string $title      Product title.
 * @return int|WP_Error Attachment ID.
 */
function jokar_import_truck_image_webp( $product_id, $url, $title ) {
	$tmp = jokar_download_image_to_temp( $url );
	if ( is_wp_error( $tmp ) ) {
		return $tmp;
	}

	$webp = jokar_convert_file_to_webp( $tmp );
	if ( is_wp_error( $webp ) ) {
		wp_delete_file( $tmp );
		return $webp;
	}

	return jokar_upload_webp_attachment( $product_id, $webp, $title );
}

/**
 * Replace product thumbnail with WebP truck photo.
 *
 * @param int  $product_id Product ID.
 * @param int  $index      Image pool index.
 * @param bool $force      Replace existing thumbnail.
 * @return int|WP_Error|false Attachment ID, error, or false if skipped.
 */
function jokar_assign_truck_product_image( $product_id, $index = 0, $force = false ) {
	if ( ! $force && get_post_thumbnail_id( $product_id ) ) {
		$version = get_post_meta( $product_id, '_jokar_truck_image_version', true );
		if ( JOKAR_TRUCK_IMAGES_VERSION === $version ) {
			return false;
		}
	}

	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		return new WP_Error( 'jokar_product', 'Product not found' );
	}

	$url   = jokar_pick_truck_image_url( $product_id, $index );
	$title = $product->get_name();

	return jokar_import_truck_image_webp( $product_id, $url, $title );
}

/**
 * Import WebP images for all published truck products.
 *
 * @param bool $force Replace existing images.
 * @return array{ok: int, skip: int, fail: int, errors: string[]}
 */
function jokar_sync_all_truck_product_images( $force = false ) {
	@set_time_limit( 600 );

	$result = array(
		'ok'     => 0,
		'skip'   => 0,
		'fail'   => 0,
		'errors' => array(),
	);

	$product_ids = wc_get_products(
		array(
			'status' => 'publish',
			'limit'  => -1,
			'return' => 'ids',
			'type'   => 'simple',
		)
	);

	if ( ! is_array( $product_ids ) ) {
		return $result;
	}

	foreach ( $product_ids as $i => $product_id ) {
		$product_id = (int) $product_id;
		$outcome    = jokar_assign_truck_product_image( $product_id, (int) $i, $force );

		if ( false === $outcome ) {
			++$result['skip'];
			continue;
		}

		if ( is_wp_error( $outcome ) ) {
			++$result['fail'];
			$result['errors'][] = sprintf( '#%d: %s', $product_id, $outcome->get_error_message() );
			continue;
		}

		++$result['ok'];
	}

	return $result;
}

/**
 * Admin tools page.
 */
function jokar_truck_images_admin_menu() {
	add_management_page(
		__( 'تصاویر WebP کشنده‌ها', 'jokar-tejarat' ),
		__( 'تصاویر WebP کشنده‌ها', 'jokar-tejarat' ),
		'manage_woocommerce',
		'jokar-truck-images',
		'jokar_truck_images_admin_page'
	);
}
add_action( 'admin_menu', 'jokar_truck_images_admin_menu' );

/**
 * Admin page UI.
 */
function jokar_truck_images_admin_page() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( esc_html__( 'دسترسی مجاز نیست.', 'jokar-tejarat' ) );
	}

	$message = '';
	$errors  = array();

	if ( isset( $_POST['jokar_sync_truck_images'] ) && check_admin_referer( 'jokar_sync_truck_images' ) ) {
		$force  = ! empty( $_POST['jokar_images_force'] );
		$result = jokar_sync_all_truck_product_images( $force );
		$message = sprintf(
			/* translators: 1: success count, 2: skipped, 3: failed */
			__( 'انجام شد: %1$d موفق، %2$d رد شده، %3$d خطا.', 'jokar-tejarat' ),
			(int) $result['ok'],
			(int) $result['skip'],
			(int) $result['fail']
		);
		$errors = $result['errors'];
	}

	$without = 0;
	$ids     = wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'return' => 'ids' ) );
	foreach ( $ids as $id ) {
		if ( ! get_post_thumbnail_id( $id ) ) {
			++$without;
		}
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'واردات تصاویر کشنده (WebP)', 'jokar-tejarat' ); ?></h1>
		<?php if ( $message ) : ?>
			<div class="notice notice-success"><p><?php echo esc_html( $message ); ?></p></div>
		<?php endif; ?>
		<?php if ( ! empty( $errors ) ) : ?>
			<div class="notice notice-warning">
				<ul>
					<?php foreach ( array_slice( $errors, 0, 10 ) as $err ) : ?>
						<li><?php echo esc_html( $err ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
		<p>
			<?php
			printf(
				/* translators: %d: count */
				esc_html__( 'محصولات بدون تصویر شاخص: %d', 'jokar-tejarat' ),
				(int) $without
			);
			?>
		</p>
		<p><?php esc_html_e( 'تصاویر از منابع رایگان دانلود، به WebP تبدیل و در مخزن وردپرس ذخیره می‌شوند.', 'jokar-tejarat' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'jokar_sync_truck_images' ); ?>
			<p>
				<label>
					<input type="checkbox" name="jokar_images_force" value="1" />
					<?php esc_html_e( 'جایگزینی تصاویر موجود', 'jokar-tejarat' ); ?>
				</label>
			</p>
			<button type="submit" name="jokar_sync_truck_images" class="button button-primary">
				<?php esc_html_e( 'دانلود و آپلود WebP برای همه محصولات', 'jokar-tejarat' ); ?>
			</button>
		</form>
	</div>
	<?php
}
