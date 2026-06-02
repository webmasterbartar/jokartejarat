<?php
/**
 * Contact page (/tamass/).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$jokar_nav_current = 'contact';

get_header();

get_template_part(
	'template-parts/contact/page',
	null,
	array(
		'data' => jokar_get_contact_page_data(),
	)
);

get_footer();
