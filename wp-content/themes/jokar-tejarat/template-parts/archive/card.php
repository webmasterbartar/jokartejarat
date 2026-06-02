<?php
/**
 * Archive inventory card.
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

$badge_class = 'archive-card__badge archive-card__badge--' . esc_attr( $card['badge_class'] );
$btn_class   = 'archive-card__btn archive-card__btn--' . esc_attr( $card['btn_class'] );
?>
<a class="archive-card" href="<?php echo esc_url( $card['url'] ); ?>">
	<div class="archive-card__media">
		<img
			class="archive-card__img"
			src="<?php echo esc_url( $card['image_url'] ); ?>"
			alt="<?php echo esc_attr( $card['image_alt'] ); ?>"
			width="640"
			height="360"
			loading="lazy"
		/>
		<span class="<?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $card['badge_label'] ); ?></span>
	</div>
	<div class="archive-card__body">
		<h2 class="archive-card__title text-headline-section"><?php echo esc_html( $card['name'] ); ?></h2>
		<?php if ( ! empty( $card['meta_line'] ) ) : ?>
			<p class="archive-card__meta"><?php echo esc_html( $card['meta_line'] ); ?></p>
		<?php endif; ?>
		<dl class="archive-card__specs">
			<?php if ( ! empty( $card['mileage'] ) ) : ?>
				<div class="archive-card__spec-row">
					<dt class="archive-card__spec-label"><?php esc_html_e( 'کارکرد', 'jokar-tejarat' ); ?></dt>
					<dd class="archive-card__spec-value text-body-bold"><?php echo esc_html( $card['mileage'] ); ?></dd>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $card['transmission'] ) ) : ?>
				<div class="archive-card__spec-row">
					<dt class="archive-card__spec-label"><?php esc_html_e( 'گیربکس', 'jokar-tejarat' ); ?></dt>
					<dd class="archive-card__spec-value text-body-bold"><?php echo esc_html( $card['transmission'] ); ?></dd>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $card['axle'] ) ) : ?>
				<div class="archive-card__spec-row">
					<dt class="archive-card__spec-label"><?php esc_html_e( 'محور', 'jokar-tejarat' ); ?></dt>
					<dd class="archive-card__spec-value text-body-bold"><?php echo esc_html( $card['axle'] ); ?></dd>
				</div>
			<?php endif; ?>
		</dl>
		<?php if ( ! empty( $card['show_progress'] ) ) : ?>
			<div class="archive-card__progress">
				<div class="archive-card__progress-track" aria-hidden="true">
					<div
						class="archive-card__progress-fill archive-card__progress-fill--<?php echo esc_attr( $card['progress_class'] ); ?>"
						style="width: <?php echo esc_attr( (string) $card['progress'] ); ?>%"
					></div>
				</div>
				<p class="archive-card__progress-note text-caption-xs"><?php echo esc_html( $card['progress_note'] ); ?></p>
			</div>
		<?php endif; ?>
		<div class="archive-card__footer">
			<?php if ( ! empty( $card['price_display'] ) ) : ?>
				<div class="archive-card__price-row">
					<span class="text-label-sm archive-card__price-label"><?php esc_html_e( 'قیمت پایه (یورو)', 'jokar-tejarat' ); ?></span>
					<span class="text-price-large archive-card__price"><?php echo esc_html( $card['price_display'] ); ?></span>
				</div>
			<?php endif; ?>
			<span class="<?php echo esc_attr( $btn_class ); ?>"><?php esc_html_e( 'مشاهده جزئیات', 'jokar-tejarat' ); ?></span>
		</div>
	</div>
</a>
