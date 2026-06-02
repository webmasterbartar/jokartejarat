<?php
/**
 * About page data helpers.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Key stats for the about page.
 *
 * @return array<int, array{value: string, label: string}>
 */
function jokar_get_about_stats() {
	$stats = array(
		array(
			'value' => '۱۰+',
			'label' => __( 'سال تجربه در زنجیره واردات', 'jokar-tejarat' ),
		),
		array(
			'value' => '۲۴/۷',
			'label' => __( 'پیگیری وضعیت سفارش برای مشتریان', 'jokar-tejarat' ),
		),
		array(
			'value' => '۱ مسیر',
			'label' => __( 'از قرارداد تا ترخیص با یک هماهنگ‌کننده', 'jokar-tejarat' ),
		),
	);

	return apply_filters( 'jokar_about_stats', $stats );
}

/**
 * Mission block copy.
 *
 * @return array{title: string, paragraphs: string[], quote: string, icon: string}
 */
function jokar_get_about_mission() {
	return apply_filters(
		'jokar_about_mission',
		array(
			'title'      => __( 'ماموریت ما', 'jokar-tejarat' ),
			'paragraphs' => array(
				__(
					'کاهش ابهام در هزینه تمام‌شده و ریسک‌های گمرکی برای صاحبان ناوگان؛ با ابزارهای آنلاین مثل محاسبه گمرکی و آرشیو شفاف موجودی.',
					'jokar-tejarat'
				),
				__(
					'معتقدیم تصمیم خرید باید روی اعداد روشن و پشتیبانی پس از تحویل استوار باشد، نه فقط قیمت لحظه‌ای در آگهی.',
					'jokar-tejarat'
				),
			),
			'quote'      => __( 'همراهی تا بعد از پلاک‌گذاری.', 'jokar-tejarat' ),
			'icon'       => 'handshake',
		)
	);
}

/**
 * Core values cards.
 *
 * @return array<int, array{icon: string, title: string, text: string}>
 */
function jokar_get_about_values() {
	$values = array(
		array(
			'icon'  => 'visibility',
			'title' => __( 'شفافیت', 'jokar-tejarat' ),
			'text'  => __( 'شکستن هزینه‌ها به اجزای قابل پیگیری و توضیح مراحل گمرک بدون اصطلاح مبهم.', 'jokar-tejarat' ),
		),
		array(
			'icon'  => 'timer',
			'title' => __( 'زمان‌بندی', 'jokar-tejarat' ),
			'text'  => __( 'به‌روزرسانی منظم وضعیت حمل و ترخیص تا بلاتکلیفی طولانی نداشته باشید.', 'jokar-tejarat' ),
		),
		array(
			'icon'  => 'build',
			'title' => __( 'پشتیبانی فنی', 'jokar-tejarat' ),
			'text'  => __( 'راهنمایی در نگهداری و تهیه قطعات در هم‌راستا با استاندارد ناوگان وارداتی.', 'jokar-tejarat' ),
		),
	);

	return apply_filters( 'jokar_about_values', $values );
}

/**
 * Import journey steps.
 *
 * @return array<int, array{step: string, title: string, text: string, icon: string}>
 */
function jokar_get_about_process_steps() {
	$steps = array(
		array(
			'step'  => '۱',
			'icon'  => 'support_agent',
			'title' => __( 'مشاوره و انتخاب', 'jokar-tejarat' ),
			'text'  => __( 'بررسی نیاز ناوگان، بودجه و انطباق مدل با آیین‌نامه روز.', 'jokar-tejarat' ),
		),
		array(
			'step'  => '۲',
			'icon'  => 'fact_check',
			'title' => __( 'بازرسی و قرارداد', 'jokar-tejarat' ),
			'text'  => __( 'بازرسی فنی در اروپا، تثبیت قیمت خرید و تنظیم قرارداد شفاف.', 'jokar-tejarat' ),
		),
		array(
			'step'  => '۳',
			'icon'  => 'local_shipping',
			'title' => __( 'حمل بین‌المللی', 'jokar-tejarat' ),
			'text'  => __( 'هماهنگی حمل، بیمه و رهگیری محموله تا ورود به گمرک.', 'jokar-tejarat' ),
		),
		array(
			'step'  => '۴',
			'icon'  => 'gavel',
			'title' => __( 'ترخیص گمرکی', 'jokar-tejarat' ),
			'text'  => __( 'پیگیری پرونده، پرداخت عوارض و تکمیل مدارک با کارگزار مجاز.', 'jokar-tejarat' ),
		),
		array(
			'step'  => '۵',
			'icon'  => 'key',
			'title' => __( 'تحویل و پشتیبانی', 'jokar-tejarat' ),
			'text'  => __( 'تحویل خودرو، راهنمای پلاک‌گذاری و پشتیبانی پس از تحویل.', 'jokar-tejarat' ),
		),
	);

	return apply_filters( 'jokar_about_process_steps', $steps );
}

/**
 * Capability highlights with links.
 *
 * @return array<int, array{icon: string, title: string, text: string, url: string, label: string}>
 */
function jokar_get_about_capabilities() {
	$items = array(
		array(
			'icon'  => 'calculate',
			'title' => __( 'محاسبه گمرکی', 'jokar-tejarat' ),
			'text'  => __( 'برآورد سریع هزینه تمام‌شده بر اساس قیمت خرید، سال ساخت و عوارض.', 'jokar-tejarat' ),
			'url'   => jokar_page_url( 'abzar' ),
			'label' => __( 'ورود به ابزار', 'jokar-tejarat' ),
		),
		array(
			'icon'  => 'garage',
			'title' => __( 'موجودی زنده', 'jokar-tejarat' ),
			'text'  => __( 'فهرست به‌روز کشنده‌های اروپایی با فیلتر برند، وضعیت و مرحله واردات.', 'jokar-tejarat' ),
			'url'   => jokar_inventory_url(),
			'label' => __( 'مشاهده موجودی', 'jokar-tejarat' ),
		),
		array(
			'icon'  => 'home_repair_service',
			'title' => __( 'خدمات یکپارچه', 'jokar-tejarat' ),
			'text'  => __( 'از مشاوره و بازرسی تا ترخیص و حمل؛ همه در یک مسیر هماهنگ.', 'jokar-tejarat' ),
			'url'   => jokar_page_url( 'services' ),
			'label' => __( 'خدمات ما', 'jokar-tejarat' ),
		),
		array(
			'icon'  => 'article',
			'title' => __( 'مجله تخصصی', 'jokar-tejarat' ),
			'text'  => __( 'راهنماهای عملی درباره گمرک، استاندارد Euro و مدیریت هزینه واردات.', 'jokar-tejarat' ),
			'url'   => jokar_page_url( 'blog' ),
			'label' => __( 'خواندن وبلاگ', 'jokar-tejarat' ),
		),
	);

	return apply_filters( 'jokar_about_capabilities', $items );
}

/**
 * Bottom CTA block.
 *
 * @return array{title: string, lead: string, primary: array{label: string, url: string}, secondary: array{label: string, url: string}}
 */
function jokar_get_about_cta() {
	return apply_filters(
		'jokar_about_cta',
		array(
			'title'     => __( 'آماده شروع مسیر واردات هستید؟', 'jokar-tejarat' ),
			'lead'      => __( 'یک تماس کوتاه یا فرم درخواست؛ کارشناس ما مسیر را با شما مرور می‌کند.', 'jokar-tejarat' ),
			'primary'   => array(
				'label' => __( 'تماس با ما', 'jokar-tejarat' ),
				'url'   => jokar_page_url( 'contact' ),
			),
			'secondary' => array(
				'label' => __( 'مطالعه وبلاگ', 'jokar-tejarat' ),
				'url'   => jokar_page_url( 'blog' ),
			),
		)
	);
}

/**
 * Full about page payload.
 *
 * @return array<string, mixed>
 */
function jokar_get_about_page_data() {
	return array(
		'hero'         => array(
			'eyebrow' => __( 'مسیر شفاف از اروپا تا تحویل', 'jokar-tejarat' ),
			'title'   => __( 'درباره جوکار تجارت', 'jokar-tejarat' ),
			'lead'    => __(
				'تیمی متمرکز بر واردات، ترخیص و همراهی فنی برای کشنده‌های سنگین اروپایی؛ با تمرکز بر شفافیت هزینه و زمان‌بندی قابل اتکا.',
				'jokar-tejarat'
			),
		),
		'stats'        => jokar_get_about_stats(),
		'mission'      => jokar_get_about_mission(),
		'values'       => jokar_get_about_values(),
		'process'      => array(
			'title' => __( 'مسیر همکاری با ما', 'jokar-tejarat' ),
			'lead'  => __( 'پنج مرحله مشخص از اولین تماس تا تحویل خودرو و پشتیبانی پس از آن.', 'jokar-tejarat' ),
			'steps' => jokar_get_about_process_steps(),
		),
		'capabilities' => array(
			'title' => __( 'ابزارها و توانمندی‌ها', 'jokar-tejarat' ),
			'lead'  => __( 'همه چیز برای تصمیم‌گیری آگاهانه در یک جا.', 'jokar-tejarat' ),
			'items' => jokar_get_about_capabilities(),
		),
		'cta'          => jokar_get_about_cta(),
	);
}
