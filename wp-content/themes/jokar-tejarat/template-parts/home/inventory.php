<?php
/**
 * Home inventory carousel from WooCommerce products.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jokar_get_home_inventory_products' ) ) {
	return;
}

$products = jokar_get_home_inventory_products( 12 );

if ( empty( $products ) ) {
	return;
}

if ( function_exists( 'jokar_archive_warm_product_caches' ) ) {
	jokar_archive_warm_product_caches( $products );
}

$cards = array();
foreach ( $products as $product ) {
	$card = jokar_truck_get_card_data( $product );
	if ( $card ) {
		$cards[] = $card;
	}
}

if ( empty( $cards ) ) {
	return;
}

$slides = array_chunk( $cards, 2 );
?>
<section class="home-inv" aria-labelledby="home-inv-title">
	<div class="home-inv__inner">
		<div class="home-inv__header">
			<div class="home-inv__titles">
				<h2 id="home-inv-title" class="home-inv__heading"><?php esc_html_e( 'جدیدترین موجودی‌ها', 'jokar-tejarat' ); ?></h2>
				<p class="home-inv__subtitle"><?php esc_html_e( 'آماده بارگیری و ارسال از گمرکات اروپا', 'jokar-tejarat' ); ?></p>
			</div>
			<a class="home-inv__all" href="<?php echo esc_url( jokar_inventory_url() ); ?>">
				<?php esc_html_e( 'مشاهده همه', 'jokar-tejarat' ); ?>
				<span class="material-symbols-outlined material-symbols-outlined--sm" aria-hidden="true">chevron_left</span>
			</a>
		</div>
		<div class="home-inv__viewport" data-home-inv-carousel>
			<div class="home-inv__track">
				<div
					class="home-inv__carousel home-inv__grid home-inv__grid--products"
					data-home-inv-track
					role="region"
					aria-label="<?php esc_attr_e( 'جدیدترین کشنده‌های موجود', 'jokar-tejarat' ); ?>"
				>
					<?php foreach ( $slides as $slide_cards ) : ?>
						<div class="home-inv__slide">
							<?php
							foreach ( $slide_cards as $card ) {
								get_template_part(
									'template-parts/woocommerce/inventory-card',
									null,
									array(
										'card' => $card,
									)
								);
							}
							?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
