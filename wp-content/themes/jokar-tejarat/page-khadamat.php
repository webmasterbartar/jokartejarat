<?php
/**
 * Services page (/khadamat/).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$jokar_nav_current = 'services';

get_header();

get_template_part(
	'template-parts/services/page',
	null,
	array(
		'data' => jokar_get_services_page_data(),
	)
);

get_footer();
