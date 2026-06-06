<?php
/**
 * Single truck product page (sigle.html layout).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$data = function_exists( 'jokar_truck_get_single_data' )
	? jokar_truck_get_single_data( get_the_ID() )
	: null;

if ( empty( $data ) ) {
	return;
}

$images       = $data['images'];
$hero         = $images[0];
$image_count  = count( $images );
$gallery_json = wp_json_encode(
	array_map(
		static function ( $image ) {
			return array(
				'url'   => $image['url'],
				'thumb' => $image['thumb'],
				'alt'   => $image['alt'],
			);
		},
		$images
	)
);
$spec_groups = $data['spec_groups'];
?>
<main class="product-single">
	<div class="product-single__wrap">
		<nav class="product-single__breadcrumb text-body-main" aria-label="<?php esc_attr_e( 'مسیر صفحه', 'jokar-tejarat' ); ?>">
			<a href="<?php echo esc_url( $data['home_url'] ); ?>"><?php esc_html_e( 'خانه', 'jokar-tejarat' ); ?></a>
			<span class="product-single__crumb-sep" aria-hidden="true">/</span>
			<a href="<?php echo esc_url( $data['inventory_url'] ); ?>"><?php esc_html_e( 'موجودی خودروها', 'jokar-tejarat' ); ?></a>
			<span class="product-single__crumb-sep" aria-hidden="true">/</span>
			<span class="product-single__crumb-current"><?php echo esc_html( $data['name'] ); ?></span>
		</nav>

		<div class="product-single__hero">
			<div
				class="product-single__gallery"
				data-product-gallery
				data-gallery-images="<?php echo esc_attr( $gallery_json ); ?>"
			>
				<div class="product-single__hero-media" data-gallery-stage>
					<?php if ( $image_count > 1 ) : ?>
						<button
							type="button"
							class="product-single__hero-nav product-single__hero-nav--prev"
							data-gallery-prev
							aria-label="<?php esc_attr_e( 'تصویر قبلی', 'jokar-tejarat' ); ?>"
						>
							<span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
						</button>
						<button
							type="button"
							class="product-single__hero-nav product-single__hero-nav--next"
							data-gallery-next
							aria-label="<?php esc_attr_e( 'تصویر بعدی', 'jokar-tejarat' ); ?>"
						>
							<span class="material-symbols-outlined" aria-hidden="true">chevron_left</span>
						</button>
					<?php endif; ?>

					<button
						type="button"
						class="product-single__hero-zoom"
						data-gallery-open
						aria-label="<?php esc_attr_e( 'بزرگ‌نمایی تصویر', 'jokar-tejarat' ); ?>"
					>
						<span class="material-symbols-outlined" aria-hidden="true">zoom_in</span>
					</button>

					<?php if ( $image_count > 1 ) : ?>
						<span class="product-single__hero-counter text-caption-xs" data-gallery-counter aria-live="polite">
							<?php
							printf(
								/* translators: 1: current slide, 2: total slides */
								esc_html__( '%1$d از %2$d', 'jokar-tejarat' ),
								1,
								$image_count
							);
							?>
						</span>
					<?php endif; ?>

					<img
						class="product-single__hero-img"
						data-product-gallery-hero
						src="<?php echo esc_url( $hero['url'] ); ?>"
						alt="<?php echo esc_attr( $hero['alt'] ); ?>"
						width="<?php echo esc_attr( (string) $hero['width'] ); ?>"
						height="<?php echo esc_attr( (string) $hero['height'] ); ?>"
						loading="eager"
						fetchpriority="high"
						decoding="async"
					/>
				</div>

				<?php if ( $image_count > 1 ) : ?>
					<div class="product-single__thumbs-scroller">
						<div class="product-single__thumbs" role="tablist" aria-label="<?php esc_attr_e( 'گالری تصاویر محصول', 'jokar-tejarat' ); ?>">
							<?php foreach ( $images as $index => $image ) : ?>
								<button
									type="button"
									class="product-single__thumb"
									data-product-gallery-thumb
									data-index="<?php echo esc_attr( (string) $index ); ?>"
									data-full-src="<?php echo esc_url( $image['url'] ); ?>"
									data-full-alt="<?php echo esc_attr( $image['alt'] ); ?>"
									role="tab"
									id="product-gallery-tab-<?php echo esc_attr( (string) $index ); ?>"
									aria-controls="product-gallery-panel"
									aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
									aria-label="<?php echo esc_attr( sprintf( __( 'تصویر %d', 'jokar-tejarat' ), $index + 1 ) ); ?>"
									<?php echo 0 === $index ? ' aria-current="true"' : ''; ?>
								>
									<img
										alt=""
										width="160"
										height="160"
										loading="lazy"
										decoding="async"
										src="<?php echo esc_url( $image['thumb'] ); ?>"
									/>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<div class="product-single-lightbox" data-product-lightbox hidden>
					<div class="product-single-lightbox__backdrop" data-gallery-close tabindex="-1" aria-hidden="true"></div>
					<div class="product-single-lightbox__dialog" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'گالری تصاویر', 'jokar-tejarat' ); ?>">
						<button type="button" class="product-single-lightbox__close" data-gallery-close aria-label="<?php esc_attr_e( 'بستن', 'jokar-tejarat' ); ?>">
							<span class="material-symbols-outlined" aria-hidden="true">close</span>
						</button>
						<?php if ( $image_count > 1 ) : ?>
							<button type="button" class="product-single-lightbox__nav product-single-lightbox__nav--prev" data-gallery-lightbox-prev aria-label="<?php esc_attr_e( 'تصویر قبلی', 'jokar-tejarat' ); ?>">
								<span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
							</button>
							<button type="button" class="product-single-lightbox__nav product-single-lightbox__nav--next" data-gallery-lightbox-next aria-label="<?php esc_attr_e( 'تصویر بعدی', 'jokar-tejarat' ); ?>">
								<span class="material-symbols-outlined" aria-hidden="true">chevron_left</span>
							</button>
							<span class="product-single-lightbox__counter text-caption-xs" data-gallery-lightbox-counter aria-live="polite"></span>
						<?php endif; ?>
						<div class="product-single-lightbox__stage">
							<img class="product-single-lightbox__img" data-gallery-lightbox-img alt="" decoding="async"/>
						</div>
					</div>
				</div>
			</div>

			<div class="product-single__summary">
				<div class="product-single__badges">
					<span class="product-single__badge product-single__badge--<?php echo esc_attr( $data['badge_class'] ); ?>">
						<?php echo esc_html( $data['badge_label'] ); ?>
					</span>
					<?php if ( ! empty( $data['year_label'] ) ) : ?>
						<span class="product-single__badge product-single__badge--muted">
							<?php
							printf(
								/* translators: %s: model year label */
								esc_html__( 'مدل %s', 'jokar-tejarat' ),
								$data['year_label']
							);
							?>
						</span>
					<?php endif; ?>
				</div>

				<h1 class="product-single__title text-display-hero"><?php echo esc_html( $data['name'] ); ?></h1>
				<p class="product-single__lead text-body-main"><?php echo esc_html( $data['lead'] ); ?></p>

				<?php if ( ! empty( $data['price_eur'] ) || ! empty( $data['price_rial'] ) ) : ?>
					<div class="product-single__price-card">
						<div class="product-single__price-accent" aria-hidden="true"></div>
						<div class="product-single__price-rows">
							<?php if ( ! empty( $data['price_eur'] ) ) : ?>
								<div class="product-single__price-row">
									<span class="product-single__price-label text-body-main"><?php esc_html_e( 'قیمت ارزی', 'jokar-tejarat' ); ?></span>
									<span class="product-single__price-value text-headline-section" dir="ltr"><?php echo esc_html( $data['price_eur'] ); ?></span>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $data['price_rial'] ) ) : ?>
								<div class="product-single__price-row">
									<span class="product-single__price-label text-body-main"><?php esc_html_e( 'قیمت ریالی (تومان)', 'jokar-tejarat' ); ?></span>
									<span class="product-single__price-value text-headline-section" dir="ltr"><?php echo esc_html( $data['price_rial'] ); ?></span>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<div class="product-single__actions">
					<a class="btn btn--gold product-single__btn" href="<?php echo esc_url( $data['phone_href'] ); ?>">
						<span class="material-symbols-outlined" aria-hidden="true">call</span>
						<?php esc_html_e( 'تماس با کارشناس', 'jokar-tejarat' ); ?>
					</a>
					<a class="btn product-single__btn product-single__btn--outline tamas" href="<?php echo esc_url( $data['contact_url'] ); ?>">
						<span class="material-symbols-outlined" aria-hidden="true">forum</span>
						<?php esc_html_e( 'استعلام آنلاین', 'jokar-tejarat' ); ?>
					</a>
				</div>
			</div>
		</div>

		<?php if ( ! empty( $data['features'] ) ) : ?>
			<section class="product-single__features" aria-labelledby="product-features-title">
				<h2 id="product-features-title" class="visually-hidden"><?php esc_html_e( 'ویژگی‌های کلیدی', 'jokar-tejarat' ); ?></h2>
				<div class="product-single__feature-grid">
					<?php foreach ( $data['features'] as $feature ) : ?>
						<div class="product-single__feature">
							<span class="material-symbols-outlined product-single__feature-icon" aria-hidden="true"><?php echo esc_html( $feature['icon'] ); ?></span>
							<span class="product-single__feature-value text-body-bold"><?php echo esc_html( $feature['value'] ); ?></span>
							<span class="product-single__feature-label text-caption-xs"><?php echo esc_html( $feature['label'] ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<div class="product-single__split">
			<section class="product-single__specs" aria-labelledby="product-specs-title">
				<h2 id="product-specs-title" class="product-single__section-title text-headline-section">
					<span class="material-symbols-outlined product-single__section-icon" aria-hidden="true">build</span>
					<?php esc_html_e( 'مشخصات فنی دقیق', 'jokar-tejarat' ); ?>
				</h2>

				<div class="product-single__spec-card">
					<div class="product-single__spec-accent" aria-hidden="true"></div>
					<div class="product-single__spec-body">
						<?php foreach ( $spec_groups as $group_index => $group ) : ?>
							<div class="product-single__spec-group<?php echo $group_index > 0 ? ' product-single__spec-group--divider' : ''; ?>">
								<h3 class="product-single__spec-heading text-body-bold">
									<span class="product-single__spec-heading-icon" aria-hidden="true">
										<span class="material-symbols-outlined" aria-hidden="true"><?php echo esc_html( $group['icon'] ); ?></span>
									</span>
									<span class="product-single__spec-heading-text"><?php echo esc_html( $group['heading'] ); ?></span>
								</h3>
								<dl class="product-single__spec-grid">
									<?php foreach ( $group['rows'] as $row ) : ?>
										<?php
										$row_class = 'product-single__spec-row';
										if ( ! empty( $row['highlight'] ) && empty( $row['empty'] ) ) {
											$row_class .= ' product-single__spec-row--highlight';
										}
										if ( ! empty( $row['empty'] ) ) {
											$row_class .= ' product-single__spec-row--empty';
										}
										?>
										<div class="<?php echo esc_attr( $row_class ); ?>">
											<dt class="product-single__spec-key text-body-main"><?php echo esc_html( $row['label'] ); ?></dt>
											<dd class="product-single__spec-val text-body-bold"><?php echo esc_html( $row['value'] ); ?></dd>
										</div>
									<?php endforeach; ?>
								</dl>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<?php if ( ! empty( $data['description_html'] ) ) : ?>
					<div class="product-single__spec-note">
						<h3 class="product-single__spec-note-title text-body-bold"><?php esc_html_e( 'توضیحات تکمیلی', 'jokar-tejarat' ); ?></h3>
						<div class="product-single__description entry-content">
							<?php echo wp_kses_post( $data['description_html'] ); ?>
						</div>
					</div>
				<?php endif; ?>
			</section>

			<aside class="product-single__services" aria-labelledby="product-services-title">
				<h2 id="product-services-title" class="product-single__section-title text-headline-section">
					<span class="material-symbols-outlined product-single__section-icon" aria-hidden="true">local_shipping</span>
					<?php esc_html_e( 'خدمات واردات', 'jokar-tejarat' ); ?>
				</h2>
				<div class="product-single__service-list">
					<div class="product-single__service-card">
						<div class="product-single__service-icon-wrap product-single__service-icon-wrap--info">
							<span class="material-symbols-outlined" aria-hidden="true">gavel</span>
						</div>
						<div>
							<h3 class="product-single__service-title text-body-bold"><?php esc_html_e( 'ترخیص گمرکی', 'jokar-tejarat' ); ?></h3>
							<p class="product-single__service-text text-caption-xs"><?php esc_html_e( 'انجام کلیه امور گمرکی و ترخیص کالا با سریع‌ترین زمان ممکن توسط تیم مجرب.', 'jokar-tejarat' ); ?></p>
						</div>
					</div>
					<div class="product-single__service-card">
						<div class="product-single__service-icon-wrap product-single__service-icon-wrap--gold">
							<span class="material-symbols-outlined" aria-hidden="true">recycling</span>
						</div>
						<div>
							<h3 class="product-single__service-title text-body-bold"><?php esc_html_e( 'اسقاط و نوسازی', 'jokar-tejarat' ); ?></h3>
							<p class="product-single__service-text text-caption-xs"><?php esc_html_e( 'مشاوره و اجرای طرح‌های جایگزینی ناوگان فرسوده با شرایط ویژه.', 'jokar-tejarat' ); ?></p>
						</div>
					</div>
					<div class="product-single__service-card">
						<div class="product-single__service-icon-wrap product-single__service-icon-wrap--success">
							<span class="material-symbols-outlined" aria-hidden="true">description</span>
						</div>
						<div>
							<h3 class="product-single__service-title text-body-bold"><?php esc_html_e( 'شماره‌گذاری و اسناد', 'jokar-tejarat' ); ?></h3>
							<p class="product-single__service-text text-caption-xs"><?php esc_html_e( 'اخذ پلاک ملی و صدور کلیه اسناد قانونی مالکیت.', 'jokar-tejarat' ); ?></p>
						</div>
					</div>
				</div>
			</aside>
		</div>
	</div>
</main>
