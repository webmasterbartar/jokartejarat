<?php
/**
 * Services page layout.
 *
 * @package Jokar_Tejarat
 *
 * @var array<string, mixed> $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$data = array();
if ( isset( $args ) && is_array( $args ) && ! empty( $args['data'] ) && is_array( $args['data'] ) ) {
	$data = $args['data'];
}

if ( empty( $data ) ) {
	return;
}

$hero     = $data['hero'] ?? array();
$featured = $data['featured'] ?? array();
$grid     = $data['grid'] ?? array();
$cta      = $data['cta'] ?? array();
?>
<main class="khadamat-page">
	<section class="khadamat-hero" aria-labelledby="khadamat-hero-title">
		<div
			class="khadamat-hero__bg"
			role="img"
			aria-label="<?php echo esc_attr( $hero['image_alt'] ?? '' ); ?>"
			style="background-image: url('<?php echo esc_url( $hero['image_url'] ?? '' ); ?>')"
		></div>
		<div class="khadamat-hero__overlay" aria-hidden="true"></div>
		<div class="khadamat-hero__content">
			<h1 id="khadamat-hero-title" class="khadamat-hero__title"><?php echo esc_html( $hero['title'] ?? '' ); ?></h1>
			<?php if ( ! empty( $hero['lead'] ) ) : ?>
				<p class="khadamat-hero__lead"><?php echo esc_html( $hero['lead'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( ! empty( $featured ) ) : ?>
		<section class="khadamat-feature" aria-labelledby="khadamat-feature-title">
			<div class="khadamat-feature__wrap">
				<div class="khadamat-feature__row">
					<div class="khadamat-feature__text">
						<div class="khadamat-feature__head">
							<?php if ( ! empty( $featured['icon'] ) ) : ?>
								<div class="khadamat-feature__icon-wrap" aria-hidden="true">
									<span class="material-symbols-outlined khadamat-feature__icon"><?php echo esc_html( $featured['icon'] ); ?></span>
								</div>
							<?php endif; ?>
							<h2 id="khadamat-feature-title" class="khadamat-feature__title"><?php echo esc_html( $featured['title'] ?? '' ); ?></h2>
						</div>
						<?php if ( ! empty( $featured['description'] ) ) : ?>
							<p class="khadamat-feature__desc"><?php echo esc_html( $featured['description'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $featured['benefits'] ) ) : ?>
							<ul class="khadamat-feature__list">
								<?php foreach ( (array) $featured['benefits'] as $benefit ) : ?>
									<li>
										<span class="material-symbols-outlined khadamat-feature__check" aria-hidden="true">check_circle</span>
										<span class="khadamat-feature__list-text"><?php echo esc_html( $benefit ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( ! empty( $featured['cta']['url'] ) ) : ?>
							<a class="btn khadamat-feature__cta" href="<?php echo esc_url( $featured['cta']['url'] ); ?>">
								<span><?php echo esc_html( $featured['cta']['label'] ?? __( 'درخواست مشاوره', 'jokar-tejarat' ) ); ?></span>
								<span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
							</a>
						<?php endif; ?>
					</div>
					<div class="khadamat-feature__media">
						<img
							class="khadamat-feature__img"
							src="<?php echo esc_url( $featured['image_url'] ?? '' ); ?>"
							alt="<?php echo esc_attr( $featured['image_alt'] ?? '' ); ?>"
							width="800"
							height="600"
							loading="lazy"
							decoding="async"
						/>
						<div class="khadamat-feature__media-shade" aria-hidden="true"></div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $grid['cards'] ) ) : ?>
		<section class="khadamat-grid-section" aria-labelledby="khadamat-grid-title">
			<div class="khadamat-grid-section__inner">
				<h3 id="khadamat-grid-title" class="khadamat-grid-section__heading"><?php echo esc_html( $grid['title'] ?? '' ); ?></h3>
				<div class="khadamat-cards">
					<?php foreach ( $grid['cards'] as $card ) : ?>
						<?php
						$tone = sanitize_html_class( $card['tone'] ?? 'info' );
						?>
						<article class="khadamat-card">
							<?php if ( ! empty( $card['icon'] ) ) : ?>
								<div class="khadamat-card__icon khadamat-card__icon--<?php echo esc_attr( $tone ); ?>" aria-hidden="true">
									<span class="material-symbols-outlined"><?php echo esc_html( $card['icon'] ); ?></span>
								</div>
							<?php endif; ?>
							<h4 class="khadamat-card__title"><?php echo esc_html( $card['title'] ?? '' ); ?></h4>
							<?php if ( ! empty( $card['text'] ) ) : ?>
								<p class="khadamat-card__text"><?php echo esc_html( $card['text'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $card['link']['url'] ) ) : ?>
								<a class="khadamat-card__link khadamat-card__link--<?php echo esc_attr( $tone ); ?>" href="<?php echo esc_url( $card['link']['url'] ); ?>">
									<span><?php echo esc_html( $card['link']['label'] ?? __( 'جزئیات بیشتر', 'jokar-tejarat' ) ); ?></span>
									<span class="material-symbols-outlined khadamat-card__link-icon" aria-hidden="true">arrow_back_ios</span>
								</a>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $cta ) ) : ?>
		<section class="khadamat-cta" aria-labelledby="khadamat-cta-title">
			<div class="khadamat-cta__inner">
				<h3 id="khadamat-cta-title" class="khadamat-cta__title"><?php echo esc_html( $cta['title'] ?? '' ); ?></h3>
				<?php if ( ! empty( $cta['lead'] ) ) : ?>
					<p class="khadamat-cta__lead"><?php echo esc_html( $cta['lead'] ); ?></p>
				<?php endif; ?>
				<div class="khadamat-cta__actions">
					<?php if ( ! empty( $cta['primary']['url'] ) ) : ?>
						<a class="btn btn--gold khadamat-cta__btn" href="<?php echo esc_url( $cta['primary']['url'] ); ?>">
							<?php echo esc_html( $cta['primary']['label'] ?? '' ); ?>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $cta['secondary']['url'] ) ) : ?>
						<a class="btn khadamat-cta__btn khadamat-cta__btn--ghost" href="<?php echo esc_url( $cta['secondary']['url'] ); ?>">
							<?php echo esc_html( $cta['secondary']['label'] ?? '' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>
