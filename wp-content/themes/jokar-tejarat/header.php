<?php
/**
 * Site header wrapper.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
if ( ! isset( $jokar_nav_current ) ) {
	$jokar_nav_current = is_front_page() ? 'home' : '';
}
get_template_part( 'template-parts/site/header', null, array( 'current' => $jokar_nav_current ) );
