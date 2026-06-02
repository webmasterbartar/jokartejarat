<?php
/**
 * Services page data helpers.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the current request is the services page.
 *
 * @return bool
 */
function jokar_is_services_page() {
	if ( ! is_page() ) {
		return false;
	}

	$slug = get_post_field( 'post_name', get_queried_object_id() );
	if ( 'khadamat' === $slug ) {
		return true;
	}

	$map = jokar_get_page_slugs();
	return isset( $map['services'] ) && $map['services'] === $slug;
}

/**
 * Document title for services page (matches khadamat.html mock).
 *
 * @param array<string, string> $title Title parts.
 * @return array<string, string>
 */
function jokar_services_document_title( $title ) {
	if ( ! jokar_is_services_page() ) {
		return $title;
	}

	$title['title'] = __( 'خدمات جوکار تجارت — واردات و ترخیص ناوگان سنگین', 'jokar-tejarat' );
	$title['site']  = '';
	$title['tagline'] = '';

	return $title;
}
add_filter( 'document_title_parts', 'jokar_services_document_title' );

/**
 *
 * @return string
 */
function jokar_get_services_hero_image_url() {
	return apply_filters(
		'jokar_services_hero_image_url',
		'https://lh3.googleusercontent.com/aida-public/AB6AXuA7InGJnUdCBF9crurhMHtH753iqGIE8iJeNZacBMHfiEbIFGoCiP5oEfjZ9fyq87PxjzFl8FiVSTpD-sN5WrMV-K3xHu_dmWHf2eEus_pUi-Q0lQvC7MC2ncqOHtES0PeiOu5-QHWmMm6l6Qw8cURjq8kW4PH1jyG41_R-7qe5CpPx8cDhODwPZPun_A5B90dw1a7y2l4CSVouYqWGsUsUEbGVRzbQvWY1DGy9eMI3b9JGrIRgLEFJrD-Te-W8MbzNu1bVpQWL6mc'
	);
}

/**
 * Default featured service image URL.
 *
 * @return string
 */
function jokar_get_services_feature_image_url() {
	return apply_filters(
		'jokar_services_feature_image_url',
		'https://lh3.googleusercontent.com/aida-public/AB6AXuBUqZoY3ql8BCJTP-jXrQ_ZFg-ttWgFUBEtjlD798lAgUSnWwSFHDZjFGdMVi8EkjG4WofHE36DPDT06SGoSCp9C90Sy9D9IDTJUjJSt1bvUzi0Q67XzUsZMZYqVw3CCRlQLYLc_Zb5eUDTK22r5MMEkpVto9MDpR0jlJ7LNx4cUkbp4nxsu4phyU2cCa6WlYzU5dXv0NV5cZm-xKfBYgaouupLNjdD-jWe2d-bi9T72Itu1u4VUSDu6B-e-fKCNRP9Kaial5IRo1o'
	);
}

/**
 * Featured service block.
 *
 * @return array<string, mixed>
 */
function jokar_get_services_featured() {
	$contact_url = jokar_page_url( 'contact' );

	return apply_filters(
		'jokar_services_featured',
		array(
			'icon'        => 'badge',
			'title'       => __( 'واردات با کارت هوشمند راننده', 'jokar-tejarat' ),
			'description' => __(
				'سرویس ویژه و اختصاصی جوکار تجارت برای رانندگان حرفه‌ای. با استفاده از این خدمت، می‌توانید خودروی سنگین مورد نظر خود را با شرایط تسهیل‌شده و مستقیماً وارد ناوگان کشور کنید.',
				'jokar-tejarat'
			),
			'benefits'    => array(
				__( 'فرآیند سریع و شفاف قانونی', 'jokar-tejarat' ),
				__( 'بهره‌مندی از معافیت‌های اختصاصی', 'jokar-tejarat' ),
				__( 'مشاوره تخصصی در انتخاب ناوگان', 'jokar-tejarat' ),
			),
			'cta'         => array(
				'label' => __( 'درخواست مشاوره', 'jokar-tejarat' ),
				'url'   => $contact_url,
			),
			'image_url'   => jokar_get_services_feature_image_url(),
			'image_alt'   => __( 'راننده کامیون در حال بررسی مدارک', 'jokar-tejarat' ),
		)
	);
}

/**
 * Secondary service cards.
 *
 * @return array<int, array<string, mixed>>
 */
function jokar_get_services_cards() {
	$contact_url = jokar_page_url( 'contact' );

	$cards = array(
		array(
			'icon'  => 'assured_workload',
			'tone'  => 'info',
			'title' => __( 'ترخیص از گمرک بازرگان', 'jokar-tejarat' ),
			'text'  => __(
				'انجام کلیه تشریفات گمرکی در مرز بازرگان با تیمی مجرب. تسریع در روند ترخیص و کاهش هزینه‌های توقف در مرز.',
				'jokar-tejarat'
			),
			'link'  => array(
				'label' => __( 'جزئیات بیشتر', 'jokar-tejarat' ),
				'url'   => $contact_url,
			),
		),
		array(
			'icon'  => 'recycling',
			'tone'  => 'gold',
			'title' => __( 'اسقاط کامیون فرسوده', 'jokar-tejarat' ),
			'text'  => __(
				'طرح‌های ویژه جایگزینی ناوگان فرسوده. مدیریت کامل فرآیند اسقاط و تخصیص سهمیه واردات خودروهای مدرن.',
				'jokar-tejarat'
			),
			'link'  => array(
				'label' => __( 'جزئیات بیشتر', 'jokar-tejarat' ),
				'url'   => $contact_url,
			),
		),
		array(
			'icon'  => 'domain_verification',
			'tone'  => 'success',
			'title' => __( 'واردات با کارت بازرگانی و سهمیه جانبازان', 'jokar-tejarat' ),
			'text'  => __(
				'مشاوره و اجرای تخصصی واردات با استفاده از ظرفیت‌های قانونی کارت‌های بازرگانی و سهمیه‌های خاص جانبازان.',
				'jokar-tejarat'
			),
			'link'  => array(
				'label' => __( 'جزئیات بیشتر', 'jokar-tejarat' ),
				'url'   => $contact_url,
			),
		),
	);

	return apply_filters( 'jokar_services_cards', $cards );
}

/**
 * Bottom CTA block.
 *
 * @return array<string, mixed>
 */
function jokar_get_services_cta() {
	$contact_url = jokar_page_url( 'contact' );

	return apply_filters(
		'jokar_services_cta',
		array(
			'title'     => __( 'نیاز به راهنمایی تخصصی دارید؟', 'jokar-tejarat' ),
			'lead'      => __(
				'کارشناسان مجرب جوکار تجارت آماده ارائه مشاوره دقیق و کاربردی برای تمامی نیازهای لجستیکی و وارداتی شما هستند.',
				'jokar-tejarat'
			),
			'primary'   => array(
				'label' => __( 'تماس و مشاوره', 'jokar-tejarat' ),
				'url'   => $contact_url,
			),
			'secondary' => array(
				'label' => __( 'ثبت درخواست آنلاین', 'jokar-tejarat' ),
				'url'   => $contact_url,
			),
		)
	);
}

/**
 * Full services page payload.
 *
 * @return array<string, mixed>
 */
function jokar_get_services_page_data() {
	return array(
		'hero'     => array(
			'title'      => __( 'خدمات جامع لجستیک', 'jokar-tejarat' ),
			'lead'       => __(
				'ارائه راهکارهای تخصصی، سریع و ایمن در حوزه واردات، ترخیص و نوسازی ناوگان حمل‌ونقل سنگین با استانداردهای اروپایی.',
				'jokar-tejarat'
			),
			'image_url'  => jokar_get_services_hero_image_url(),
			'image_alt'  => __( 'ناوگان سنگین در محوطه لجستیک', 'jokar-tejarat' ),
		),
		'featured' => jokar_get_services_featured(),
		'grid'     => array(
			'title' => __( 'سایر خدمات تخصصی', 'jokar-tejarat' ),
			'cards' => jokar_get_services_cards(),
		),
		'cta'      => jokar_get_services_cta(),
	);
}
