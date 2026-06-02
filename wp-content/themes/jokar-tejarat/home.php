<?php
/**
 * Blog posts index (Reading → Posts page).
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
