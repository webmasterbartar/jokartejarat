<?php
/**
 * Home page blog carousel helpers.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Latest posts for home carousel.
 *
 * @param int $limit Max posts.
 * @return WP_Post[]
 */
function jokar_get_home_blog_posts( $limit = 4 ) {
	$limit = max( 1, (int) $limit );

	$posts = get_posts(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $limit,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		)
	);

	return is_array( $posts ) ? $posts : array();
}

/**
 * Build card data for a blog post.
 *
 * @param int|WP_Post $post Post or ID.
 * @return array<string, mixed>|null
 */
function jokar_get_home_blog_card_data( $post ) {
	$post = get_post( $post );
	if ( ! $post instanceof WP_Post ) {
		return null;
	}

	$post_id = $post->ID;

	$categories = get_the_category( $post_id );
	$cat_name   = '';
	$cat_slug   = '';
	if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
		$cat_name = $categories[0]->name;
		$cat_slug = $categories[0]->slug;
	}

	$image_id  = get_post_thumbnail_id( $post_id );
	$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'medium_large' ) : '';
	if ( ! $image_url ) {
		$image_url = JOKAR_TEJARAT_URI . '/assets/images/blog-placeholder.svg';
	}

	return array(
		'id'          => $post_id,
		'url'         => get_permalink( $post_id ),
		'title'       => get_the_title( $post_id ),
		'date'        => get_the_date( 'j F Y', $post ),
		'read_time'   => jokar_estimate_read_time( $post->post_content ),
		'category'    => $cat_name,
		'category_slug' => $cat_slug,
		'image_url'   => $image_url,
		'image_alt'   => get_the_title( $post_id ),
	);
}

