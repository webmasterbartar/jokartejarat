<?php
/**
 * Customs calculator — admin settings.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default calculator settings (mirrors code defaults).
 *
 * @return array<string, mixed>
 */
function jokar_calc_get_default_settings() {
	$years = range( (int) gmdate( 'Y' ), (int) gmdate( 'Y' ) - 8 );
	$duty  = array();

	foreach ( $years as $year ) {
		$duty[ (string) $year ] = jokar_calc_default_duty_rate_for_year( (int) $year );
	}

	return array(
		'freight_pct'       => 0.045,
		'insurance_pct'     => 0.01,
		'clearance_pct'     => 0.025,
		'clearance_min'     => 1200,
		'broker_flat'       => 1800,
		'registration_flat' => 650,
		'vat_pct'           => 0.09,
		'eur_to_irr'        => 75000000,
		'duty_by_year'      => $duty,
		'disclaimer'        => __(
			'این برآورد بر اساس نرخ‌های تقریبی گمرک و حمل است و جایگزین استعلام رسمی نمی‌شود.',
			'jokar-tejarat'
		),
	);
}

/**
 * Saved calculator settings merged with defaults.
 *
 * @return array<string, mixed>
 */
function jokar_calc_get_settings() {
	$defaults = jokar_calc_get_default_settings();
	$saved    = get_option( 'jokar_calc_settings', array() );

	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	foreach ( array( 'freight_pct', 'insurance_pct', 'clearance_pct', 'clearance_min', 'broker_flat', 'registration_flat', 'vat_pct', 'eur_to_irr' ) as $key ) {
		if ( isset( $saved[ $key ] ) && is_numeric( $saved[ $key ] ) ) {
			$defaults[ $key ] = (float) $saved[ $key ];
		}
	}

	if ( ! empty( $saved['disclaimer'] ) ) {
		$defaults['disclaimer'] = sanitize_textarea_field( $saved['disclaimer'] );
	}

	if ( ! empty( $saved['duty_by_year'] ) && is_array( $saved['duty_by_year'] ) ) {
		foreach ( $saved['duty_by_year'] as $year => $rate ) {
			if ( is_numeric( $rate ) ) {
				$defaults['duty_by_year'][ (string) (int) $year ] = (float) $rate;
			}
		}
	}

	return $defaults;
}

/**
 * Duty map for calculator (year => decimal rate).
 *
 * @return array<string, float>
 */
function jokar_calc_get_duty_map() {
	$settings = jokar_calc_get_settings();
	$map      = isset( $settings['duty_by_year'] ) && is_array( $settings['duty_by_year'] )
		? $settings['duty_by_year']
		: array();

	return apply_filters( 'jokar_calc_duty_map', $map );
}

/**
 * Admin settings page.
 */
function jokar_admin_calculator_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'دسترسی مجاز نیست.', 'jokar-tejarat' ) );
	}

	$message = '';

	if ( isset( $_POST['jokar_save_calc_settings'] ) && check_admin_referer( 'jokar_save_calc_settings' ) ) {
		$settings = jokar_calc_get_default_settings();

		$float_keys = array(
			'freight_pct',
			'insurance_pct',
			'clearance_pct',
			'clearance_min',
			'broker_flat',
			'registration_flat',
			'vat_pct',
			'eur_to_irr',
		);

		foreach ( $float_keys as $key ) {
			if ( isset( $_POST[ $key ] ) && is_numeric( wp_unslash( $_POST[ $key ] ) ) ) {
				$settings[ $key ] = (float) wp_unslash( $_POST[ $key ] );
			}
		}

		if ( isset( $_POST['disclaimer'] ) ) {
			$settings['disclaimer'] = sanitize_textarea_field( wp_unslash( $_POST['disclaimer'] ) );
		}

		$duty_raw = isset( $_POST['duty_by_year'] ) && is_array( $_POST['duty_by_year'] )
			? wp_unslash( $_POST['duty_by_year'] )
			: array();

		$duty_clean = array();
		foreach ( $duty_raw as $year => $rate ) {
			if ( is_numeric( $rate ) ) {
				$duty_clean[ (string) (int) $year ] = (float) $rate;
			}
		}
		$settings['duty_by_year'] = ! empty( $duty_clean ) ? $duty_clean : $settings['duty_by_year'];

		update_option( 'jokar_calc_settings', $settings, false );
		$message = __( 'تنظیمات محاسبه‌گر ذخیره شد.', 'jokar-tejarat' );
	}

	$s = jokar_calc_get_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'تنظیمات محاسبه‌گر گمرکی', 'jokar-tejarat' ); ?></h1>
		<?php if ( $message ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $message ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'نرخ‌ها در صفحه محاسبه‌گر (خانه و /abzar/) اعمال می‌شوند. درصدها را به صورت اعشاری وارد کنید؛ مثلاً 0.045 یعنی 4.5%.', 'jokar-tejarat' ); ?></p>

		<form method="post">
			<?php wp_nonce_field( 'jokar_save_calc_settings' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="freight_pct"><?php esc_html_e( 'درصد حمل', 'jokar-tejarat' ); ?></label></th>
					<td><input name="freight_pct" id="freight_pct" type="number" step="0.001" class="regular-text" value="<?php echo esc_attr( $s['freight_pct'] ); ?>"/></td>
				</tr>
				<tr>
					<th scope="row"><label for="insurance_pct"><?php esc_html_e( 'درصد بیمه', 'jokar-tejarat' ); ?></label></th>
					<td><input name="insurance_pct" id="insurance_pct" type="number" step="0.001" class="regular-text" value="<?php echo esc_attr( $s['insurance_pct'] ); ?>"/></td>
				</tr>
				<tr>
					<th scope="row"><label for="clearance_pct"><?php esc_html_e( 'درصد ترخیص', 'jokar-tejarat' ); ?></label></th>
					<td><input name="clearance_pct" id="clearance_pct" type="number" step="0.001" class="regular-text" value="<?php echo esc_attr( $s['clearance_pct'] ); ?>"/></td>
				</tr>
				<tr>
					<th scope="row"><label for="clearance_min"><?php esc_html_e( 'حداقل هزینه ترخیص (یورو)', 'jokar-tejarat' ); ?></label></th>
					<td><input name="clearance_min" id="clearance_min" type="number" step="1" class="regular-text" value="<?php echo esc_attr( $s['clearance_min'] ); ?>"/></td>
				</tr>
				<tr>
					<th scope="row"><label for="broker_flat"><?php esc_html_e( 'کارمزد کارگزار (یورو)', 'jokar-tejarat' ); ?></label></th>
					<td><input name="broker_flat" id="broker_flat" type="number" step="1" class="regular-text" value="<?php echo esc_attr( $s['broker_flat'] ); ?>"/></td>
				</tr>
				<tr>
					<th scope="row"><label for="registration_flat"><?php esc_html_e( 'هزینه ثبت (یورو)', 'jokar-tejarat' ); ?></label></th>
					<td><input name="registration_flat" id="registration_flat" type="number" step="1" class="regular-text" value="<?php echo esc_attr( $s['registration_flat'] ); ?>"/></td>
				</tr>
				<tr>
					<th scope="row"><label for="vat_pct"><?php esc_html_e( 'مالیات بر ارزش افزوده', 'jokar-tejarat' ); ?></label></th>
					<td><input name="vat_pct" id="vat_pct" type="number" step="0.001" class="regular-text" value="<?php echo esc_attr( $s['vat_pct'] ); ?>"/></td>
				</tr>
				<tr>
					<th scope="row"><label for="eur_to_irr"><?php esc_html_e( 'نرخ تبدیل یورو به تومان', 'jokar-tejarat' ); ?></label></th>
					<td><input name="eur_to_irr" id="eur_to_irr" type="number" step="1" class="regular-text" value="<?php echo esc_attr( $s['eur_to_irr'] ); ?>"/></td>
				</tr>
				<tr>
					<th scope="row"><label for="disclaimer"><?php esc_html_e( 'متن سلب مسئولیت', 'jokar-tejarat' ); ?></label></th>
					<td><textarea name="disclaimer" id="disclaimer" class="large-text" rows="3"><?php echo esc_textarea( $s['disclaimer'] ?? '' ); ?></textarea></td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'عوارض گمرکی بر اساس سال ساخت', 'jokar-tejarat' ); ?></h2>
			<p class="description"><?php esc_html_e( 'مقدار اعشاری؛ 0.26 یعنی 26%.', 'jokar-tejarat' ); ?></p>
			<table class="widefat striped" style="max-width:32rem">
				<thead>
					<tr>
						<th><?php esc_html_e( 'سال', 'jokar-tejarat' ); ?></th>
						<th><?php esc_html_e( 'نرخ عوارض', 'jokar-tejarat' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php
					$duty_map = isset( $s['duty_by_year'] ) && is_array( $s['duty_by_year'] ) ? $s['duty_by_year'] : array();
					krsort( $duty_map, SORT_NUMERIC );
					foreach ( $duty_map as $year => $rate ) :
						?>
						<tr>
							<td><?php echo esc_html( $year ); ?></td>
							<td>
								<input type="number" step="0.01" name="duty_by_year[<?php echo esc_attr( $year ); ?>]" value="<?php echo esc_attr( $rate ); ?>" class="small-text"/>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<p class="submit">
				<button type="submit" name="jokar_save_calc_settings" class="button button-primary" value="1"><?php esc_html_e( 'ذخیره تنظیمات', 'jokar-tejarat' ); ?></button>
			</p>
		</form>
	</div>
	<?php
}
