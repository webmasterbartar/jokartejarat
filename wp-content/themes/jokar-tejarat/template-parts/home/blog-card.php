<?php
/**
 * Blog card for home carousel.
 *
 * @package Jokar_Tejarat
 *
 * @var array<string, mixed> $args Template arguments.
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
?>
<article class="home-blog-card">
	<a class="home-blog-card__link" href="<?php echo esc_url( $card['url'] ); ?>">
		<div class="home-blog-card__media">
			<img
				class="home-blog-card__img"
				src="<?php echo esc_url( $card['image_url'] ); ?>"
				alt="<?php echo esc_attr( $card['image_alt'] ); ?>"
				width="640"
				height="360"
				loading="lazy"
				decoding="async"
			/>
		</div>
		<div class="home-blog-card__body">
			<div class="home-blog-card__meta">
				<?php if ( ! empty( $card['category'] ) ) : ?>
					<span class="blog-pill blog-pill--gold"><?php echo esc_html( $card['category'] ); ?></span>
				<?php endif; ?>
				<span class="blog-meta__time" dir="ltr"><?php echo esc_html( $card['read_time'] ); ?></span>
			</div>
			<h3 class="home-blog-card__title"><?php echo esc_html( $card['title'] ); ?></h3>
			<span class="home-blog-card__more">
				<?php esc_html_e( 'ادامه مطلب', 'jokar-tejarat' ); ?>
				<span class="material-symbols-outlined material-symbols-outlined--sm" aria-hidden="true">chevron_left</span>
			</span>
		</div>
	</a>
</article>
