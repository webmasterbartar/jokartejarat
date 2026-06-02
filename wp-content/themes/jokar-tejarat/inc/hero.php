<?php
/**
 * Home hero configuration.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hero background image URL.
 *
 * @return string
 */
function jokar_hero_image_url() {
	$default = 'https://lh3.googleusercontent.com/aida-public/AB6AXuAXCWYCHmdZQVGz3FgG95X-PRcQfeXg6f2sBGeufZMwJKAzcHe2fBvNY2KtCJMt9pbM4KopN6hjXtaHiUGkEB_0yZZKEE7ihIW2CPJkHTmVaYiNm1YIHUnEuENDG6syXMzm-_wDDYwRxHoPg_rHTx9Dl77-WWSqZPUTTJ_6Tm4V4xHJs-c2GYpPvvUhcfKT7P_T369gzt4jElGdADsPjA9oidkS8uluyPPfQbC_8y_WjiOvL6sQuAdWCgvftG0DQc2VFWIoWoazFEs';

	return apply_filters( 'jokar_hero_image_url', $default );
}

/**
 * Trust eyebrow line.
 *
 * @return string
 */
function jokar_hero_eyebrow() {
	return apply_filters( 'jokar_hero_eyebrow', 'واردات مستقیم از اروپا • ترخیص در گمرک بازرگان' );
}

/**
 * Hero headline.
 *
 * @return string
 */
function jokar_hero_title() {
	return apply_filters( 'jokar_hero_title', 'واردات مستقیم کشنده اروپایی تا ترخیص در بازرگان' );
}

/**
 * Hero lead paragraph.
 *
 * @return string
 */
function jokar_hero_lead() {
	return apply_filters(
		'jokar_hero_lead',
		'برآورد هزینه شفاف، بازرسی فنی در مبدأ و پیگیری مرحله‌به‌مرحله تا تحویل — بدون واسطه‌های نامشخص.'
	);
}

/**
 * Note under CTAs.
 *
 * @return string
 */
function jokar_hero_action_note() {
	return apply_filters( 'jokar_hero_action_note', 'مشاوره اولیه رایگان • پاسخ در کمتر از ۲۴ ساعت' );
}

/**
 * Stat blocks for hero.
 *
 * @return array<int, array{value: string, label: string}>
 */
function jokar_hero_stats() {
	$stats = array(
		array(
			'value' => '+۱۲۰',
			'label' => 'ترخیص',
		),
		array(
			'value' => '۴۵–۹۰',
			'label' => 'روز کاری',
		),
		array(
			'value' => '۶+',
			'label' => 'برند',
		),
		array(
			'value' => '۲۴/۷',
			'label' => 'پیگیری',
		),
	);

	return apply_filters( 'jokar_hero_stats', $stats );
}

/**
 * Brand names strip.
 *
 * @return string[]
 */
function jokar_hero_brands() {
	$brands = array( 'Volvo', 'Scania', 'DAF', 'Mercedes', 'MAN', 'Iveco' );

	return apply_filters( 'jokar_hero_brands', $brands );
}
