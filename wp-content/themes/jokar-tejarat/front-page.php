<?php
/**
 * Front page — home design (index.html).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$jokar_nav_current = 'home';

get_header();

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- converted markup from trusted theme file.
echo jokar_tejarat_get_home_content_html();

get_footer();
