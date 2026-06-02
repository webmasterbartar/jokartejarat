<?php
/**
 * WooCommerce single product — custom truck layout.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$jokar_nav_current = 'archive';

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/woocommerce/single', 'product' );
endwhile;

get_footer();
