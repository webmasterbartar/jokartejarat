<?php
/**
 * Customs calculator page (abzar).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$jokar_nav_current = 'abzar';

get_header();

$input  = jokar_calc_get_request_input();
$result = jokar_calc_estimate( $input );
?>
<main class="shell-main abzar-page">
	<section class="shell-hero shell-hero--accent" aria-labelledby="abzar-hero-title">
		<div class="shell-hero__glow shell-hero__glow--1" aria-hidden="true"></div>
		<div class="shell-hero__glow shell-hero__glow--2" aria-hidden="true"></div>
		<div class="shell-hero__inner">
			<p class="shell-hero__eyebrow"><?php esc_html_e( 'ابزارهای واردات', 'jokar-tejarat' ); ?></p>
			<h1 id="abzar-hero-title" class="shell-hero__title"><?php esc_html_e( 'محاسبه‌گر هوشمند ترخیص', 'jokar-tejarat' ); ?></h1>
			<p class="shell-hero__lead">
				<?php esc_html_e( 'برآورد سریع هزینه واردات کشنده بر اساس قیمت خرید در اروپا، سال ساخت و عوارض گمرکی.', 'jokar-tejarat' ); ?>
			</p>
		</div>
	</section>

	<section class="abzar-page__calc" aria-labelledby="abzar-calc-title">
		<div class="abzar-page__inner">
			<h2 id="abzar-calc-title" class="screen-reader-text"><?php esc_html_e( 'فرم محاسبه', 'jokar-tejarat' ); ?></h2>
			<?php
			get_template_part(
				'template-parts/calculator/panel',
				null,
				array(
					'form_id' => 'jokar-calc-page-form',
					'input'   => $input,
					'result'  => $result,
				)
			);
			?>
		</div>
	</section>

	<section class="abzar-page__cta">
		<div class="abzar-page__cta-inner">
			<h2 class="abzar-page__cta-title"><?php esc_html_e( 'به استعلام دقیق‌تر نیاز دارید؟', 'jokar-tejarat' ); ?></h2>
			<p class="abzar-page__cta-lead">
				<?php esc_html_e( 'کارشناسان جوکار تجارت مدارک، کوتا و زمان‌بندی ترخیص را برای مدل انتخابی شما بررسی می‌کنند.', 'jokar-tejarat' ); ?>
			</p>
			<div class="abzar-page__cta-actions">
				<a class="btn btn--gold" href="<?php echo esc_url( jokar_page_url( 'contact' ) ); ?>">
					<?php esc_html_e( 'مشاوره رایگان', 'jokar-tejarat' ); ?>
				</a>
				<a class="btn btn--glass" href="<?php echo esc_url( jokar_inventory_url() ); ?>">
					<?php esc_html_e( 'مشاهده موجودی', 'jokar-tejarat' ); ?>
				</a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
