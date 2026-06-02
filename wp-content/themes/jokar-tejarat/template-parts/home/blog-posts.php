<?php
/**
 * Home blog posts carousel.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jokar_get_home_blog_posts' ) ) {
	return;
}

$posts = jokar_get_home_blog_posts( 8 );

if ( empty( $posts ) ) {
	return;
}
?>
<section class="home-blog" aria-labelledby="home-blog-title">
	<div class="home-blog__inner">
		<div class="home-blog__header">
			<div class="home-blog__titles">
				<h2 id="home-blog-title" class="home-blog__heading"><?php esc_html_e( 'مقالات و راهنماها', 'jokar-tejarat' ); ?></h2>
				<p class="home-blog__subtitle"><?php esc_html_e( 'نکات واردات، گمرک و انتخاب کشنده', 'jokar-tejarat' ); ?></p>
			</div>
			<a class="home-blog__all" href="<?php echo esc_url( jokar_page_url( 'blog' ) ); ?>">
				<?php esc_html_e( 'مشاهده همه', 'jokar-tejarat' ); ?>
				<span class="material-symbols-outlined material-symbols-outlined--sm" aria-hidden="true">chevron_left</span>
			</a>
		</div>
		<div class="home-blog__viewport">
			<div class="home-blog__track">
				<div
					class="home-blog__carousel"
					tabindex="0"
					role="region"
					aria-label="<?php esc_attr_e( 'آخرین مقالات', 'jokar-tejarat' ); ?>"
				>
					<?php
					foreach ( $posts as $post ) {
						$card = jokar_get_home_blog_card_data( $post );
						if ( ! $card ) {
							continue;
						}
						get_template_part( 'template-parts/home/blog-card', null, array( 'card' => $card ) );
					}
					?>
				</div>
			</div>
		</div>
	</div>
</section>
