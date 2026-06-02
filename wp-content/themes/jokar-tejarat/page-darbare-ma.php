<?php
/**
 * About page (/darbare-ma/).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$jokar_nav_current = 'about';

get_header();

get_template_part(
	'template-parts/about/page',
	null,
	array(
		'data' => jokar_get_about_page_data(),
	)
);

get_footer();
