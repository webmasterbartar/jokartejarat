<?php
/**
 * Featured blog card for archive first page.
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

$has_image = ! empty( $card['image_url'] ) && false === strpos( $card['image_url'], 'blog-placeholder.svg' );
?>
<article class="blog-featured blog-featured--linked">
	<a class="blog-featured__media<?php echo $has_image ? ' blog-featured__media--photo' : ''; ?>" href="<?php echo esc_url( $card['url'] ); ?>">
		<?php if ( $has_image ) : ?>
			<img
				class="blog-featured__img"
				src="<?php echo esc_url( $card['image_url'] ); ?>"
				alt="<?php echo esc_attr( $card['image_alt'] ); ?>"
				width="640"
				height="360"
				loading="eager"
				fetchpriority="high"
			/>
		<?php else : ?>
			<span class="material-symbols-outlined blog-featured__icon" aria-hidden="true">local_shipping</span>
		<?php endif; ?>
	</a>
	<div class="blog-featured__body">
		<div class="blog-meta">
			<?php if ( ! empty( $card['category'] ) ) : ?>
				<span class="blog-pill blog-pill--gold"><?php echo esc_html( $card['category'] ); ?></span>
			<?php else : ?>
				<span class="blog-pill blog-pill--gold"><?php esc_html_e( 'ویژه', 'jokar-tejarat' ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $card['date_iso'] ) ) : ?>
				<time class="blog-meta__time" datetime="<?php echo esc_attr( $card['date_iso'] ); ?>"><?php echo esc_html( $card['date'] ); ?></time>
			<?php endif; ?>
		</div>
		<h2 class="blog-featured__title">
			<a href="<?php echo esc_url( $card['url'] ); ?>"><?php echo esc_html( $card['title'] ); ?></a>
		</h2>
		<?php if ( ! empty( $card['excerpt'] ) ) : ?>
			<p class="blog-featured__excerpt"><?php echo esc_html( $card['excerpt'] ); ?></p>
		<?php endif; ?>
		<div class="blog-featured__foot">
			<span class="blog-read-hint"><?php echo esc_html( $card['read_time'] ); ?></span>
			<a class="btn btn--gold blog-featured__btn" href="<?php echo esc_url( $card['url'] ); ?>">
				<span><?php esc_html_e( 'مطالعه مقاله', 'jokar-tejarat' ); ?></span>
				<span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
			</a>
		</div>
	</div>
</article>
