<?php
/**
 * Blog archive and single-post helpers.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Rough reading time in minutes (Persian label).
 *
 * @param string $content Post content.
 * @return string
 */
function jokar_estimate_read_time( $content ) {
	$text  = wp_strip_all_tags( (string) $content );
	$words = preg_match_all( '/\p{L}+/u', $text, $m ) ? count( $m[0] ) : 0;
	$mins  = max( 1, (int) ceil( $words / 200 ) );

	/* translators: %d: minutes */
	return sprintf( _n( '%d دقیقه مطالعه', '%d دقیقه مطالعه', $mins, 'jokar-tejarat' ), $mins );
}

/**
 * Blog archive page URL (/blog/).
 *
 * @return string
 */
function jokar_blog_url() {
	return jokar_page_url( 'blog' );
}

/**
 * URL for the posts index (Reading → Posts page, or /blog/ fallback).
 *
 * @return string
 */
function jokar_blog_posts_url() {
	if ( 'posts' === get_option( 'show_on_front' ) ) {
		return home_url( '/' );
	}

	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page > 0 ) {
		return get_permalink( $posts_page );
	}

	return jokar_blog_url();
}

/**
 * Whether the current request should render the blog posts listing.
 *
 * @return bool
 */
function jokar_is_blog_listing_page() {
	if ( is_home() ) {
		return true;
	}

	if ( ! is_page() ) {
		return false;
	}

	$posts_page = (int) get_option( 'page_for_posts' );
	$page_id    = (int) get_queried_object_id();

	if ( $posts_page > 0 && $page_id === $posts_page ) {
		return true;
	}

	$page = get_queried_object();
	return $page instanceof WP_Post && 'blog' === $page->post_name;
}

/**
 * Current paged value for blog archive templates.
 *
 * @return int
 */
function jokar_get_blog_archive_paged() {
	$paged = (int) get_query_var( 'paged' );
	if ( $paged > 0 ) {
		return $paged;
	}

	return max( 1, (int) get_query_var( 'page' ) );
}

/**
 * Replace main query with published posts (for static /blog/ page template).
 */
function jokar_setup_blog_archive_query() {
	global $wp_query;

	$wp_query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => (int) get_option( 'posts_per_page', 10 ),
			'paged'               => jokar_get_blog_archive_paged(),
			'ignore_sticky_posts' => true,
		)
	);
}

/**
 * Base URL for blog listing pagination.
 *
 * @return string
 */
function jokar_blog_posts_base_url() {
	if ( 'posts' === get_option( 'show_on_front' ) ) {
		return home_url( '/' );
	}

	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page > 0 ) {
		return get_permalink( $posts_page );
	}

	$blog = get_page_by_path( 'blog' );
	if ( $blog instanceof WP_Post ) {
		return get_permalink( $blog );
	}

	return jokar_blog_url();
}

/**
 * Build view-model for single post article.
 *
 * @param int|WP_Post $post Post or ID.
 * @return array<string, mixed>|null
 */
function jokar_get_single_post_data( $post ) {
	$post = get_post( $post );
	if ( ! $post instanceof WP_Post || 'post' !== $post->post_type ) {
		return null;
	}

	$post_id = $post->ID;

	$categories = get_the_category( $post_id );
	$category   = null;
	if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
		$category = $categories[0];
	}

	$image_id  = get_post_thumbnail_id( $post_id );
	$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'large' ) : '';
	if ( ! $image_url ) {
		$image_url = JOKAR_TEJARAT_URI . '/assets/images/blog-placeholder.svg';
	}

	$excerpt = get_the_excerpt( $post );
	if ( ! $excerpt ) {
		$excerpt = wp_trim_words( wp_strip_all_tags( $post->post_content ), 32, '…' );
	}

	$tags = get_the_tags( $post_id );
	$tag_items = array();
	if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
		foreach ( $tags as $tag ) {
			$tag_items[] = array(
				'name' => $tag->name,
				'url'  => get_tag_link( $tag->term_id ),
			);
		}
	}

	return array(
		'id'            => $post_id,
		'title'         => get_the_title( $post_id ),
		'content'       => apply_filters( 'the_content', $post->post_content ),
		'excerpt'       => $excerpt,
		'permalink'     => get_permalink( $post_id ),
		'date'          => get_the_date( 'j F Y', $post ),
		'date_iso'      => get_the_date( 'c', $post ),
		'read_time'     => jokar_estimate_read_time( $post->post_content ),
		'category'      => $category ? $category->name : '',
		'category_url'  => $category ? get_category_link( $category->term_id ) : '',
		'category_slug' => $category ? $category->slug : '',
		'author'        => get_the_author_meta( 'display_name', (int) $post->post_author ),
		'image_url'     => $image_url,
		'image_alt'     => get_the_title( $post_id ),
		'tags'          => $tag_items,
		'home_url'      => home_url( '/' ),
		'blog_url'      => jokar_blog_posts_url(),
	);
}

/**
 * Related or recent posts for sidebar / footer of single.
 *
 * @param int $post_id Current post ID.
 * @param int $limit   Max posts.
 * @return WP_Post[]
 */
function jokar_get_related_blog_posts( $post_id, $limit = 4 ) {
	$post_id = (int) $post_id;
	$limit   = max( 1, (int) $limit );

	$categories = wp_get_post_categories( $post_id );
	$args       = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $limit,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);

	if ( ! empty( $categories ) ) {
		$args['category__in'] = $categories;
	}

	$posts = get_posts( $args );

	if ( count( $posts ) >= $limit ) {
		return $posts;
	}

	$exclude   = array( $post_id );
	foreach ( $posts as $p ) {
		if ( $p instanceof WP_Post ) {
			$exclude[] = $p->ID;
		}
	}

	$more = get_posts(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $limit - count( $posts ),
			'post__not_in'        => $exclude,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		)
	);

	return array_merge( $posts, is_array( $more ) ? $more : array() );
}

/**
 * Extended card data for blog archive grids.
 *
 * @param int|WP_Post $post Post or ID.
 * @return array<string, mixed>|null
 */
function jokar_get_blog_archive_card_data( $post ) {
	$card = jokar_get_home_blog_card_data( $post );
	if ( ! $card ) {
		return null;
	}

	$post = get_post( $post );
	if ( ! $post instanceof WP_Post ) {
		return null;
	}

	$excerpt = get_the_excerpt( $post );
	if ( ! $excerpt ) {
		$excerpt = wp_trim_words( wp_strip_all_tags( $post->post_content ), 22, '…' );
	}

	$card['excerpt']   = $excerpt;
	$card['date']      = get_the_date( 'j F Y', $post );
	$card['date_iso']  = get_the_date( 'c', $post );
	$card['featured']  = false;

	return $card;
}

/**
 * Category list for blog sidebar / filters.
 *
 * @param int $current_term_id Active term ID.
 * @return array<int, array{id: int, name: string, url: string, count: int, active: bool}>
 */
function jokar_get_blog_categories_nav( $current_term_id = 0 ) {
	$categories = array();
	$terms      = get_categories(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => true,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 12,
		)
	);

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return $categories;
	}

	$current_term_id = (int) $current_term_id;

	foreach ( $terms as $term ) {
		$categories[] = array(
			'id'     => (int) $term->term_id,
			'name'   => $term->name,
			'url'    => get_category_link( $term->term_id ),
			'count'  => (int) $term->count,
			'active' => $current_term_id === (int) $term->term_id,
		);
	}

	return $categories;
}

/**
 * Shared sidebar data for blog single and taxonomy archives.
 *
 * @param array<string, mixed> $args Options.
 * @return array<string, mixed>
 */
function jokar_get_blog_sidebar_data( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'current_term_id' => 0,
			'exclude_post_id' => 0,
			'recent_limit'    => 4,
		)
	);

	$recent_cards = array();
	$query_args   = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, (int) $args['recent_limit'] ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);

	if ( $args['exclude_post_id'] ) {
		$query_args['post__not_in'] = array( (int) $args['exclude_post_id'] );
	}

	foreach ( get_posts( $query_args ) as $related ) {
		if ( ! $related instanceof WP_Post ) {
			continue;
		}

		$card = jokar_get_home_blog_card_data( $related );
		if ( $card ) {
			$recent_cards[] = $card;
		}
	}

	return array(
		'contact_url'     => jokar_page_url( 'contact' ),
		'phone_href'      => jokar_header_phone_href(),
		'phone_display'   => jokar_header_phone_display(),
		'abzar_url'       => jokar_page_url( 'abzar' ),
		'inventory_url'   => function_exists( 'jokar_inventory_url' ) ? jokar_inventory_url() : home_url( '/' ),
		'services_url'    => jokar_page_url( 'services' ),
		'blog_url'        => jokar_blog_posts_url(),
		'current_term_id' => (int) $args['current_term_id'],
		'recent_title'    => $args['exclude_post_id']
			? __( 'مطالب مرتبط', 'jokar-tejarat' )
			: __( 'آخرین مطالب', 'jokar-tejarat' ),
		'recent'          => $recent_cards,
		'categories'      => jokar_get_blog_categories_nav( (int) $args['current_term_id'] ),
	);
}

/**
 * Sidebar data for single blog post.
 *
 * @param int $post_id Current post ID.
 * @return array<string, mixed>
 */
function jokar_get_single_post_sidebar_data( $post_id ) {
	return jokar_get_blog_sidebar_data(
		array(
			'exclude_post_id' => (int) $post_id,
		)
	);
}

/**
 * Hero / header data for category or tag archive.
 *
 * @param WP_Term $term Term object.
 * @return array<string, mixed>
 */
function jokar_get_blog_term_archive_data( WP_Term $term ) {
	$description = term_description( $term->term_id, $term->taxonomy );
	$description = $description ? wp_strip_all_tags( $description ) : '';

	if ( ! $description ) {
		if ( 'post_tag' === $term->taxonomy ) {
			$description = sprintf(
				/* translators: %s: tag name */
				__( 'مطالب برچسب‌خورده با «%s» در مجله جوکار تجارت.', 'jokar-tejarat' ),
				$term->name
			);
		} else {
			$description = sprintf(
				/* translators: %s: category name */
				__( 'راهنماها و مقالات دسته «%s» درباره واردات کشنده و ترخیص گمرکی.', 'jokar-tejarat' ),
				$term->name
			);
		}
	}

	$eyebrow = 'category' === $term->taxonomy
		? __( 'دسته‌بندی وبلاگ', 'jokar-tejarat' )
		: __( 'برچسب', 'jokar-tejarat' );

	return array(
		'term_id'     => (int) $term->term_id,
		'taxonomy'    => $term->taxonomy,
		'title'       => $term->name,
		'description' => $description,
		'count'       => (int) $term->count,
		'eyebrow'     => $eyebrow,
		'home_url'    => home_url( '/' ),
		'blog_url'    => jokar_blog_posts_url(),
	);
}

/**
 * Hero data for main blog posts index.
 *
 * @return array<string, mixed>
 */
function jokar_get_blog_posts_index_data() {
	$posts_page = (int) get_option( 'page_for_posts' );
	$title      = __( 'وبلاگ جوکار تجارت', 'jokar-tejarat' );
	$description = __(
		'راهنمای عملی برای گمرک، ترخیص کشنده‌های اروپایی و مدیریت هزینه واردات؛ مطالب به‌صورت دوره‌ای به‌روزرسانی می‌شوند.',
		'jokar-tejarat'
	);

	if ( $posts_page > 0 ) {
		$page = get_post( $posts_page );
		if ( $page instanceof WP_Post ) {
			$title = get_the_title( $page );
			if ( $page->post_excerpt ) {
				$description = wp_strip_all_tags( $page->post_excerpt );
			}
		}
	}

	$counts = wp_count_posts( 'post' );

	return array(
		'title'       => $title,
		'description' => $description,
		'eyebrow'     => __( 'مجله تخصصی واردات', 'jokar-tejarat' ),
		'count'       => isset( $counts->publish ) ? (int) $counts->publish : 0,
		'home_url'    => home_url( '/' ),
		'blog_url'    => jokar_blog_posts_url(),
	);
}

/**
 * Pagination URL for the main blog query.
 *
 * @param int $page Page number.
 * @return string
 */
function jokar_blog_pagination_url( $page ) {
	$page = max( 1, (int) $page );
	$base = trailingslashit( jokar_blog_posts_base_url() );

	if ( $page <= 1 ) {
		return $base;
	}

	return user_trailingslashit( $base . 'page/' . $page );
}


/**
 * Previous / next post navigation.
 *
 * @param int $post_id Current post ID.
 * @return array{prev: array<string, string>|null, next: array<string, string>|null}
 */
function jokar_get_single_post_adjacent( $post_id ) {
	$map = array(
		'prev' => null,
		'next' => null,
	);

	$prev = get_previous_post();
	if ( $prev instanceof WP_Post ) {
		$map['prev'] = array(
			'title' => get_the_title( $prev ),
			'url'   => get_permalink( $prev ),
		);
	}

	$next = get_next_post();
	if ( $next instanceof WP_Post ) {
		$map['next'] = array(
			'title' => get_the_title( $next ),
			'url'   => get_permalink( $next ),
		);
	}

	return $map;
}
