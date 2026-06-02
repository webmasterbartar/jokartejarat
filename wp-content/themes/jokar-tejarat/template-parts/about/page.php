<?php
/**
 * About page layout.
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

$hero         = $data['hero'] ?? array();
$stats        = $data['stats'] ?? array();
$mission      = $data['mission'] ?? array();
$values       = $data['values'] ?? array();
$process      = $data['process'] ?? array();
$capabilities = $data['capabilities'] ?? array();
$cta          = $data['cta'] ?? array();
?>
<header class="shell-hero shell-hero--accent" aria-labelledby="about-hero-title">
	<div class="shell-hero__glow shell-hero__glow--1" aria-hidden="true"></div>
	<div class="shell-hero__glow shell-hero__glow--2" aria-hidden="true"></div>
	<div class="shell-hero__inner">
		<?php if ( ! empty( $hero['eyebrow'] ) ) : ?>
			<p class="shell-hero__eyebrow"><?php echo esc_html( $hero['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1 id="about-hero-title" class="shell-hero__title"><?php echo esc_html( $hero['title'] ?? '' ); ?></h1>
		<?php if ( ! empty( $hero['lead'] ) ) : ?>
			<p class="shell-hero__lead"><?php echo esc_html( $hero['lead'] ); ?></p>
		<?php endif; ?>
	</div>
</header>

<main class="shell-main about-page">
	<?php if ( ! empty( $stats ) ) : ?>
		<section class="about-stats" aria-label="<?php esc_attr_e( 'ارقام کلیدی', 'jokar-tejarat' ); ?>">
			<div class="about-stats__grid">
				<?php foreach ( $stats as $stat ) : ?>
					<div class="about-stat">
						<span class="about-stat__value"><?php echo esc_html( $stat['value'] ?? '' ); ?></span>
						<span class="about-stat__label"><?php echo esc_html( $stat['label'] ?? '' ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $mission ) ) : ?>
		<section class="about-split" aria-labelledby="about-mission-title">
			<div class="about-split__text">
				<h2 id="about-mission-title" class="about-split__title"><?php echo esc_html( $mission['title'] ?? '' ); ?></h2>
				<?php foreach ( (array) ( $mission['paragraphs'] ?? array() ) as $paragraph ) : ?>
					<p class="about-split__p"><?php echo esc_html( $paragraph ); ?></p>
				<?php endforeach; ?>
			</div>
			<div class="about-split__panel" aria-hidden="true">
				<?php if ( ! empty( $mission['icon'] ) ) : ?>
					<span class="material-symbols-outlined about-split__deco"><?php echo esc_html( $mission['icon'] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $mission['quote'] ) ) : ?>
					<p class="about-split__quote">«<?php echo esc_html( $mission['quote'] ); ?>»</p>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $values ) ) : ?>
		<section class="shell-section" aria-labelledby="about-values-title">
			<div class="shell-section__head">
				<h2 id="about-values-title" class="shell-section__title"><?php esc_html_e( 'ارزش‌های کاری', 'jokar-tejarat' ); ?></h2>
				<p class="shell-section__lead"><?php esc_html_e( 'سه اصل ثابت در همکاری با جوکار تجارت.', 'jokar-tejarat' ); ?></p>
			</div>
			<div class="about-values">
				<?php foreach ( $values as $value ) : ?>
					<article class="about-value-card">
						<?php if ( ! empty( $value['icon'] ) ) : ?>
							<div class="about-value-card__icon" aria-hidden="true">
								<span class="material-symbols-outlined"><?php echo esc_html( $value['icon'] ); ?></span>
							</div>
						<?php endif; ?>
						<h3 class="about-value-card__title"><?php echo esc_html( $value['title'] ?? '' ); ?></h3>
						<p class="about-value-card__text"><?php echo esc_html( $value['text'] ?? '' ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $process['steps'] ) ) : ?>
		<section class="shell-section about-process" aria-labelledby="about-process-title">
			<div class="shell-section__head">
				<h2 id="about-process-title" class="shell-section__title"><?php echo esc_html( $process['title'] ?? __( 'مسیر همکاری با ما', 'jokar-tejarat' ) ); ?></h2>
				<?php if ( ! empty( $process['lead'] ) ) : ?>
					<p class="shell-section__lead"><?php echo esc_html( $process['lead'] ); ?></p>
				<?php endif; ?>
			</div>
			<ol class="about-process__steps">
				<?php foreach ( $process['steps'] as $step ) : ?>
					<li class="about-process__step">
						<div class="about-process__step-head">
							<span class="about-process__step-num" aria-hidden="true"><?php echo esc_html( $step['step'] ?? '' ); ?></span>
							<?php if ( ! empty( $step['icon'] ) ) : ?>
								<span class="material-symbols-outlined about-process__step-icon" aria-hidden="true"><?php echo esc_html( $step['icon'] ); ?></span>
							<?php endif; ?>
						</div>
						<h3 class="about-process__step-title"><?php echo esc_html( $step['title'] ?? '' ); ?></h3>
						<p class="about-process__step-text"><?php echo esc_html( $step['text'] ?? '' ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $capabilities['items'] ) ) : ?>
		<section class="shell-section about-capabilities" aria-labelledby="about-capabilities-title">
			<div class="shell-section__head">
				<h2 id="about-capabilities-title" class="shell-section__title"><?php echo esc_html( $capabilities['title'] ?? '' ); ?></h2>
				<?php if ( ! empty( $capabilities['lead'] ) ) : ?>
					<p class="shell-section__lead"><?php echo esc_html( $capabilities['lead'] ); ?></p>
				<?php endif; ?>
			</div>
			<div class="about-capabilities__grid">
				<?php foreach ( $capabilities['items'] as $item ) : ?>
					<article class="about-capability-card">
						<?php if ( ! empty( $item['icon'] ) ) : ?>
							<div class="about-capability-card__icon" aria-hidden="true">
								<span class="material-symbols-outlined"><?php echo esc_html( $item['icon'] ); ?></span>
							</div>
						<?php endif; ?>
						<h3 class="about-capability-card__title"><?php echo esc_html( $item['title'] ?? '' ); ?></h3>
						<p class="about-capability-card__text"><?php echo esc_html( $item['text'] ?? '' ); ?></p>
						<?php if ( ! empty( $item['url'] ) ) : ?>
							<a class="about-capability-card__link" href="<?php echo esc_url( $item['url'] ); ?>">
								<?php echo esc_html( $item['label'] ?? __( 'بیشتر', 'jokar-tejarat' ) ); ?>
								<span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
							</a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $cta ) ) : ?>
		<section class="shell-cta" aria-labelledby="about-cta-title">
			<div class="shell-cta__inner">
				<h2 id="about-cta-title" class="shell-cta__title"><?php echo esc_html( $cta['title'] ?? '' ); ?></h2>
				<?php if ( ! empty( $cta['lead'] ) ) : ?>
					<p class="shell-cta__lead"><?php echo esc_html( $cta['lead'] ); ?></p>
				<?php endif; ?>
				<div class="shell-cta__actions">
					<?php if ( ! empty( $cta['primary']['url'] ) ) : ?>
						<a class="btn btn--gold" href="<?php echo esc_url( $cta['primary']['url'] ); ?>">
							<?php echo esc_html( $cta['primary']['label'] ?? '' ); ?>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $cta['secondary']['url'] ) ) : ?>
						<a class="btn btn--outline-gray" href="<?php echo esc_url( $cta['secondary']['url'] ); ?>">
							<?php echo esc_html( $cta['secondary']['label'] ?? '' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>
