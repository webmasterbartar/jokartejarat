<?php
/**
 * Front-end performance tweaks (theme-level).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether WooCommerce cart/checkout UI assets are required.
 *
 * @return bool
 */
function jokar_needs_wc_cart_assets() {
	if ( ! function_exists( 'is_cart' ) ) {
		return false;
	}

	return is_cart() || is_checkout() || is_account_page();
}

/**
 * Dequeue WooCommerce CSS/JS where the custom theme layout does not use them.
 */
function jokar_tejarat_dequeue_woocommerce_assets() {
	if ( is_admin() || jokar_needs_wc_cart_assets() ) {
		return;
	}

	$styles = array(
		'woocommerce-general',
		'woocommerce-layout',
		'woocommerce-smallscreen',
		'wc-blocks-style',
		'wc-blocks-vendor-style',
	);

	foreach ( $styles as $handle ) {
		wp_dequeue_style( $handle );
		wp_deregister_style( $handle );
	}

	wp_dequeue_script( 'wc-cart-fragments' );
	wp_deregister_script( 'wc-cart-fragments' );

	if ( function_exists( 'is_product' ) && is_product() ) {
		return;
	}

	$scripts = array(
		'woocommerce',
		'wc-add-to-cart',
		'zoom',
		'flexslider',
		'photoswipe-ui-default',
		'photoswipe',
	);

	foreach ( $scripts as $handle ) {
		wp_dequeue_script( $handle );
		wp_deregister_script( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'jokar_tejarat_dequeue_woocommerce_assets', 99 );

/**
 * Remove wp-embed and emoji scripts/styles on the public site.
 */
function jokar_tejarat_disable_embeds_and_emojis() {
	if ( is_admin() ) {
		return;
	}

	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

	wp_deregister_script( 'wp-embed' );
}
add_action( 'init', 'jokar_tejarat_disable_embeds_and_emojis' );

/**
 * Dashicons are only needed in the admin bar for logged-in users.
 *
 * @return void
 */
function jokar_tejarat_dequeue_dashicons_for_guests() {
	if ( is_user_logged_in() ) {
		return;
	}

	wp_deregister_style( 'dashicons' );
}
add_action( 'wp_enqueue_scripts', 'jokar_tejarat_dequeue_dashicons_for_guests', 100 );

/**
 * Defer non-critical theme scripts.
 *
 * @param string $tag    Script tag.
 * @param string $handle Handle.
 * @param string $src    Source URL.
 * @return string
 */
function jokar_tejarat_defer_theme_scripts( $tag, $handle, $src ) {
	unset( $src );

	$defer_handles = array(
		'jokar-tejarat-header',
		'jokar-tejarat-calculator',
		'jokar-tejarat-archive-filters',
		'jokar-tejarat-product-single',
	);

	if ( in_array( $handle, $defer_handles, true ) && false === strpos( $tag, ' defer' ) ) {
		return str_replace( ' src', ' defer src', $tag );
	}

	return $tag;
}
add_filter( 'script_loader_tag', 'jokar_tejarat_defer_theme_scripts', 10, 3 );

/**
 * Preload primary text font (regular weight) for faster first paint.
 */
function jokar_tejarat_preload_fonts() {
	if ( is_admin() ) {
		return;
	}

	$regular = JOKAR_TEJARAT_URI . '/assets/fonts/YekanBakhFaNum-Regular.woff2';
	?>
	<link rel="preload" href="<?php echo esc_url( $regular ); ?>" as="font" type="font/woff2" crossorigin="anonymous"/>
	<?php
}
add_action( 'wp_head', 'jokar_tejarat_preload_fonts', 1 );

/**
 * Transient key for cached home static HTML (content.html converted).
 *
 * @return string
 */
function jokar_home_static_html_cache_key() {
	$file = JOKAR_TEJARAT_DIR . '/template-parts/home/content.html';
	$mtime = is_readable( $file ) ? (string) filemtime( $file ) : '0';

	return 'jokar_home_static_' . JOKAR_TEJARAT_VERSION . '_' . $mtime;
}

/**
 * Bust home static HTML cache when theme version changes.
 */
function jokar_tejarat_flush_home_static_cache() {
	delete_transient( jokar_home_static_html_cache_key() );
}
add_action( 'after_switch_theme', 'jokar_tejarat_flush_home_static_cache' );

/**
 * Load converted home markup (without dynamic sections).
 *
 * @return string
 */
function jokar_tejarat_get_home_static_html() {
	$key    = jokar_home_static_html_cache_key();
	$cached = get_transient( $key );

	if ( is_string( $cached ) && '' !== $cached ) {
		return $cached;
	}

	$file = JOKAR_TEJARAT_DIR . '/template-parts/home/content.html';

	if ( ! is_readable( $file ) ) {
		return '';
	}

	$html = file_get_contents( $file );

	if ( false === $html ) {
		return '';
	}

	$html = jokar_convert_design_links( $html );

	set_transient( $key, $html, DAY_IN_SECONDS );

	return $html;
}
