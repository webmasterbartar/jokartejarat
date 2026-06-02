<?php
/**
 * Single blog post template.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$jokar_nav_current = 'blog';

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/blog/single', 'article' );
endwhile;

get_footer();
