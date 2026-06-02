<?php
/**
 * Blog category archive.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$jokar_nav_current = 'blog';

get_header();
get_template_part( 'template-parts/blog/archive', 'shell' );
get_footer();
