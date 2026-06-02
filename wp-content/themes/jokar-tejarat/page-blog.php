<?php
/**
 * Blog posts listing when /blog/ is a static page (not Posts page in Reading).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$jokar_nav_current = 'blog';

if ( function_exists( 'jokar_setup_blog_archive_query' ) ) {
	jokar_setup_blog_archive_query();
}

get_header();

get_template_part( 'template-parts/blog/archive', 'shell' );

get_footer();

wp_reset_postdata();
