<?php
/**
 * Customs calculator panel (form + results).
 *
 * @package Jokar_Tejarat
 *
 * @var array<string, mixed> $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = isset( $args ) && is_array( $args ) ? $args : array();

$form_id     = ! empty( $args['form_id'] ) ? (string) $args['form_id'] : 'jokar-calc-form';
$form_action = ! empty( $args['action'] ) ? (string) $args['action'] : jokar_page_url( 'abzar' );
$compact     = ! empty( $args['compact'] );
$inline      = ! empty( $args['inline'] );
$input       = ! empty( $args['input'] ) && is_array( $args['input'] ) ? $args['input'] : jokar_calc_get_request_input();
$result      = ! empty( $args['result'] ) && is_array( $args['result'] ) ? $args['result'] : jokar_calc_estimate( $input );

$selected_brand = isset( $input['brand'] ) ? (string) $input['brand'] : '';
$selected_year  = isset( $input['year'] ) ? (int) $input['year'] : (int) gmdate( 'Y' );
$price_value    = isset( $input['price'] ) ? (string) $input['price'] : '';

if ( '' === $price_value && $result['price'] > 0 ) {
	$price_value = number_format_i18n( $result['price'], 0 );
}

$panel_class = 'calculator-panel';
if ( $compact ) {
	$panel_class .= ' calculator-panel--compact';
}
if ( $inline ) {
	$panel_class .= ' calculator-panel--inline';
}
?>
<div class="<?php echo esc_attr( $panel_class ); ?>" data-jokar-calculator>
	<form
		id="<?php echo esc_attr( $form_id ); ?>"
		class="calculator-panel__form"
		action="<?php echo $inline ? '#' : esc_url( $form_action ); ?>"
		method="<?php echo $inline ? 'post' : 'get'; ?>"
		data-jokar-calc-form
		<?php echo $inline ? ' data-jokar-calc-inline' : ''; ?>
	>
		<?php if ( $compact ) : ?>
			<div class="calculator-panel__hero-head">
				<span class="material-symbols-outlined material-symbols-outlined--lg calculator-panel__hero-icon" aria-hidden="true">calculate</span>
				<div>
					<h2 id="jt-hero-calc-title" class="calculator-panel__hero-title"><?php esc_html_e( 'محاسبه‌گر هوشمند ترخیص', 'jokar-tejarat' ); ?></h2>
					<p class="calculator-panel__hero-sub"><?php esc_html_e( 'برآورد سریع هزینه بر اساس مدل و قیمت خرید', 'jokar-tejarat' ); ?></p>
				</div>
			</div>
		<?php endif; ?>

		<div class="form-grid">
			<div class="form-field">
				<label class="form-field__label" for="<?php echo esc_attr( $form_id ); ?>-brand">
					<?php esc_html_e( 'برند و مدل', 'jokar-tejarat' ); ?>
				</label>
				<select
					class="form-field__select"
					id="<?php echo esc_attr( $form_id ); ?>-brand"
					name="calc_model"
					data-jokar-calc-brand
				>
					<option value=""><?php esc_html_e( 'انتخاب کنید...', 'jokar-tejarat' ); ?></option>
					<?php foreach ( jokar_calc_get_models() as $model ) : ?>
						<option
							value="<?php echo esc_attr( $model['key'] ); ?>"
							data-price="<?php echo esc_attr( (string) (int) $model['price'] ); ?>"
							<?php selected( $selected_brand, $model['key'] ); ?>
						>
							<?php echo esc_html( $model['label'] ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="form-field">
				<label class="form-field__label" for="<?php echo esc_attr( $form_id ); ?>-year">
					<?php esc_html_e( 'سال ساخت', 'jokar-tejarat' ); ?>
				</label>
				<select class="form-field__select" id="<?php echo esc_attr( $form_id ); ?>-year" name="calc_year" data-jokar-calc-year>
					<?php foreach ( jokar_calc_get_years() as $year ) : ?>
						<option value="<?php echo esc_attr( (string) $year ); ?>" <?php selected( $selected_year, $year ); ?>>
							<?php echo esc_html( (string) $year ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="form-field">
				<label class="form-field__label" for="<?php echo esc_attr( $form_id ); ?>-price">
					<?php esc_html_e( 'قیمت خرید (یورو)', 'jokar-tejarat' ); ?>
				</label>
				<input
					class="form-field__input"
					id="<?php echo esc_attr( $form_id ); ?>-price"
					name="calc_price"
					type="text"
					inputmode="decimal"
					placeholder="<?php esc_attr_e( 'مثلا ۸۵,۰۰۰', 'jokar-tejarat' ); ?>"
					dir="ltr"
					value="<?php echo esc_attr( $price_value ); ?>"
					data-jokar-calc-price
				/>
			</div>

			<div class="form-field form-field--submit">
				<label class="form-field__label form-field__label--hidden" for="<?php echo esc_attr( $form_id ); ?>-submit">
					<?php esc_html_e( 'محاسبه', 'jokar-tejarat' ); ?>
				</label>
				<button
					class="btn btn--gold calculator-panel__submit"
					id="<?php echo esc_attr( $form_id ); ?>-submit"
					type="<?php echo $inline ? 'button' : 'submit'; ?>"
					<?php echo $inline ? ' data-jokar-calc-submit' : ''; ?>
				>
					<span><?php echo $inline ? esc_html__( 'محاسبه', 'jokar-tejarat' ) : esc_html__( 'محاسبه آنلاین', 'jokar-tejarat' ); ?></span>
					<span class="material-symbols-outlined" aria-hidden="true">calculate</span>
				</button>
			</div>
		</div>

		<?php if ( ! $compact ) : ?>
			<p class="calculator-panel__note">
				<?php echo esc_html( jokar_calc_get_disclaimer() ); ?>
			</p>
		<?php endif; ?>
	</form>

	<?php if ( ! $compact || $inline ) : ?>
	<div
		class="results-card<?php echo $inline ? ' results-card--hero is-empty' : ''; ?>"
		data-jokar-calc-results
		aria-live="polite"
	>
		<?php if ( ! $inline ) : ?>
		<div class="results-card__glow" aria-hidden="true"></div>
		<h2 class="results-card__title"><?php esc_html_e( 'برآورد هزینه ترخیص', 'jokar-tejarat' ); ?></h2>
		<?php endif; ?>

		<?php if ( $inline ) : ?>
				<p class="results-card__hero-placeholder" data-jokar-calc-placeholder>
					<?php esc_html_e( 'مدل و قیمت را وارد کنید، سپس محاسبه را بزنید.', 'jokar-tejarat' ); ?>
				</p>
				<p class="results-card__meta" data-jokar-calc-meta hidden></p>

				<div class="results-card__total">
					<div class="results-card__total-inner">
						<span class="results-card__total-label"><?php esc_html_e( 'جمع تقریبی تا ترخیص', 'jokar-tejarat' ); ?></span>
						<div class="results-card__total-value" dir="ltr" data-jokar-calc-total-eur>—</div>
						<div class="results-card__total-irr" data-jokar-calc-total-irr></div>
					</div>
				</div>

				<p class="results-card__hero-note">
					<?php echo esc_html( jokar_calc_get_disclaimer() ); ?>
				</p>
		<?php elseif ( empty( $result['has_input'] ) ) : ?>
			<p class="results-card__empty">
				<?php esc_html_e( 'مدل، سال ساخت و قیمت خرید را وارد کنید تا برآورد را ببینید.', 'jokar-tejarat' ); ?>
			</p>
		<?php else : ?>
				<?php if ( ! empty( $result['model_label'] ) ) : ?>
					<p class="results-card__meta" data-jokar-calc-meta>
						<?php
						echo esc_html(
							sprintf(
								/* translators: 1: model, 2: year */
								__( '%1$s — مدل %2$s', 'jokar-tejarat' ),
								$result['model_label'],
								$result['year']
							)
						);
						?>
					</p>
				<?php else : ?>
					<p class="results-card__meta" data-jokar-calc-meta hidden></p>
				<?php endif; ?>

				<div class="results-card__rows">
					<?php foreach ( $result['rows'] as $row ) : ?>
						<div class="results-row">
							<span class="results-row__label"><?php echo esc_html( $row['label'] ); ?></span>
							<span class="results-row__value" dir="ltr"><?php echo esc_html( $row['value'] ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="results-card__total">
					<div class="results-card__total-inner">
						<span class="results-card__total-label"><?php esc_html_e( 'جمع تقریبی تا ترخیص', 'jokar-tejarat' ); ?></span>
						<div class="results-card__total-value" dir="ltr" data-jokar-calc-total-eur>
							<?php echo esc_html( $result['total_eur_fmt'] ); ?>
						</div>
						<div class="results-card__total-irr" data-jokar-calc-total-irr>
							<?php echo esc_html( $result['total_irr_fmt'] ); ?>
						</div>
					</div>
				</div>
		<?php endif; ?>
	</div>
	<?php endif; ?>
</div>
