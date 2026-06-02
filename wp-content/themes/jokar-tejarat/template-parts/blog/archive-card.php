<?php
/**
 * Blog archive grid card.
 *
 * @package Jokar_Tejarat
 *
 * @var array<string, mixed> $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$card = array();
if ( isset( $args ) && is_array( $args ) && ! empty( $args['card'] ) && is_array( $args['card'] ) ) {
	$card = $args['card'];
}

if ( empty( $card ) ) {
	return;
}
?>
<article class="blog-archive-card">
	<a class="blog-archive-card__media" href="<?php echo esc_url( $card['url'] ); ?>">
		<img
			class="blog-archive-card__img"
			src="<?php echo esc_url( $card['image_url'] ); ?>"
			alt="<?php echo esc_attr( $card['image_alt'] ); ?>"
			width="640"
			height="360"
			loading="lazy"
			decoding="async"
		/>
	</a>
	<div class="blog-archive-card__body">
		<div class="blog-archive-card__top">
			<?php if ( ! empty( $card['category'] ) ) : ?>
				<span class="blog-pill"><?php echo esc_html( $card['category'] ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $card['date_iso'] ) ) : ?>
				<time class="blog-meta__time" datetime="<?php echo esc_attr( $card['date_iso'] ); ?>"><?php echo esc_html( $card['date'] ); ?></time>
			<?php endif; ?>
		</div>
		<h3 class="blog-archive-card__title">
			<a href="<?php echo esc_url( $card['url'] ); ?>"><?php echo esc_html( $card['title'] ); ?></a>
		</h3>
		<?php if ( ! empty( $card['excerpt'] ) ) : ?>
			<p class="blog-archive-card__excerpt"><?php echo esc_html( $card['excerpt'] ); ?></p>
		<?php endif; ?>
		<div class="blog-archive-card__foot">
			<span class="blog-read-hint"><?php echo esc_html( $card['read_time'] ); ?></span>
			<a class="blog-archive-card__more" href="<?php echo esc_url( $card['url'] ); ?>"><?php esc_html_e( 'ادامه مطلب', 'jokar-tejarat' ); ?></a>
		</div>
	</div>
</article>
