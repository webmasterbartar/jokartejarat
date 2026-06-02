<?php
/**
 * Front page hero with integrated customs calculator.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$archive_url = jokar_inventory_url();
$contact_url = jokar_page_url( 'contact' );
$image_url   = jokar_hero_image_url();
$calc_input  = jokar_calc_get_request_input();
?>
<section class="jt-hero" aria-labelledby="jt-hero-title">
	<div class="jt-hero__media" aria-hidden="true">
		<img
			class="jt-hero__img"
			src="<?php echo esc_url( $image_url ); ?>"
			alt="<?php esc_attr_e( 'کشنده اروپایی در بزرگراه', 'jokar-tejarat' ); ?>"
			width="1920"
			height="1080"
			fetchpriority="high"
			decoding="async"
		/>
		<div class="jt-hero__overlay"></div>
	</div>

	<div class="jt-hero__container">
		<div class="jt-hero__grid">
			<div class="jt-hero__content">
				<div class="jt-hero__intro">
					<h1 id="jt-hero-title" class="jt-hero__title"><?php echo esc_html( jokar_hero_title() ); ?></h1>
					<p class="jt-hero__lead"><?php echo esc_html( jokar_hero_lead() ); ?></p>

					<div class="jt-hero__actions">
						<a class="btn btn--gold jt-hero__btn jt-hero__btn--consult" href="<?php echo esc_url( $contact_url ); ?>">
							<span class="material-symbols-outlined jt-hero__btn-icon" aria-hidden="true">support_agent</span>
							<span class="jt-hero__btn-text"><?php esc_html_e( 'مشاوره رایگان', 'jokar-tejarat' ); ?></span>
						</a>
						<a class="btn btn--glass jt-hero__btn jt-hero__btn--inventory" href="<?php echo esc_url( $archive_url ); ?>">
							<span class="material-symbols-outlined jt-hero__btn-icon" aria-hidden="true">local_shipping</span>
							<span class="jt-hero__btn-text"><?php esc_html_e( 'مشاهده موجودی', 'jokar-tejarat' ); ?></span>
						</a>
					</div>
					<p class="jt-hero__note"><?php echo esc_html( jokar_hero_action_note() ); ?></p>
				</div>

				<div class="jt-hero__trust-panel">
					<ul class="jt-hero__stats">
						<?php foreach ( jokar_hero_stats() as $stat ) : ?>
							<li class="jt-hero__stat">
								<span class="jt-hero__stat-value"><?php echo esc_html( $stat['value'] ); ?></span>
								<span class="jt-hero__stat-label"><?php echo esc_html( $stat['label'] ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>

					<?php
					$hero_brands = jokar_hero_brands();
					if ( ! empty( $hero_brands ) ) :
						?>
					<div class="jt-hero__brands" aria-label="<?php esc_attr_e( 'برندهای تحت پوشش', 'jokar-tejarat' ); ?>">
						<div class="jt-hero__brands-track">
							<?php for ( $copy = 0; $copy < 2; $copy++ ) : ?>
								<div class="jt-hero__brands-group" role="list"<?php echo 1 === $copy ? ' aria-hidden="true"' : ''; ?>>
									<?php foreach ( $hero_brands as $brand ) : ?>
										<span class="jt-hero__brand" role="listitem"><?php echo esc_html( $brand ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endfor; ?>
						</div>
					</div>
						<?php
					endif;
					?>
				</div>
			</div>

			<aside class="jt-hero__aside" aria-labelledby="jt-hero-calc-title">
				<?php
				get_template_part(
					'template-parts/calculator/panel',
					null,
					array(
						'form_id' => 'jt-hero-calc-form',
						'compact' => true,
						'inline'  => true,
						'input'   => $calc_input,
					)
				);
				?>
			</aside>
		</div>
	</div>
</section>
