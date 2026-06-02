<?php
/**
 * Truck inventory card (home / archive).
 *
 * @package Jokar_Tejarat
 *
 * @var array<string, mixed> $args Template arguments (WP 6.9+).
 */

if ( ! defined( 'ABSPATH' ) ) {
	return;
}

$card = array();
if ( isset( $args ) && is_array( $args ) && ! empty( $args['card'] ) && is_array( $args['card'] ) ) {
	$card = $args['card'];
}

if ( empty( $card ) ) {
	return;
}

$badge_class = 'home-inv-card__badge home-inv-card__badge--' . esc_attr( $card['badge_style'] );
$status_class = 'home-inv-card__progress-status home-inv-card__progress-status--' . esc_attr( $card['import_style'] );
$bar_class = 'home-inv-card__bar-fill home-inv-card__bar-fill--' . esc_attr( $card['import_style'] );

?>
<a class="home-inv-card" href="<?php echo esc_url( $card['url'] ); ?>">
	<div class="home-inv-card__media">
		<img
			class="home-inv-card__img"
			src="<?php echo esc_url( $card['image_url'] ); ?>"
			alt="<?php echo esc_attr( $card['image_alt'] ); ?>"
			width="640"
			height="360"
			loading="lazy"
		/>
		<span class="<?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $card['badge_label'] ); ?></span>
	</div>
	<div class="home-inv-card__body">
		<h3 class="home-inv-card__name"><?php echo esc_html( $card['name'] ); ?></h3>
		<?php if ( ! empty( $card['meta_line'] ) ) : ?>
			<p class="home-inv-card__meta"><?php echo esc_html( $card['meta_line'] ); ?></p>
		<?php endif; ?>
		<div class="home-inv-card__stats">
			<?php if ( ! empty( $card['mileage'] ) ) : ?>
				<div class="home-inv-card__stat">
					<span class="home-inv-card__stat-label"><?php esc_html_e( 'کارکرد', 'jokar-tejarat' ); ?></span>
					<span class="home-inv-card__stat-value" dir="ltr"><?php echo esc_html( $card['mileage'] ); ?></span>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $card['price_display'] ) ) : ?>
				<div class="home-inv-card__stat home-inv-card__stat--end">
					<span class="home-inv-card__stat-label"><?php esc_html_e( 'قیمت تخمینی', 'jokar-tejarat' ); ?></span>
					<span class="home-inv-card__stat-value home-inv-card__stat-value--gold" dir="ltr"><?php echo esc_html( $card['price_display'] ); ?></span>
				</div>
			<?php endif; ?>
		</div>
		<div class="home-inv-card__progress-block">
			<div class="home-inv-card__progress-head">
				<span class="home-inv-card__progress-label"><?php esc_html_e( 'وضعیت واردات', 'jokar-tejarat' ); ?></span>
				<span class="<?php echo esc_attr( $status_class ); ?>"><?php echo esc_html( $card['import_status_text'] ); ?></span>
			</div>
			<div class="home-inv-card__bar" role="presentation">
				<span class="<?php echo esc_attr( $bar_class ); ?>" style="width:<?php echo esc_attr( (string) $card['import_progress'] ); ?>%"></span>
			</div>
		</div>
	</div>
</a>
