<?php
/**
 * Blog archive shell (index, category, tag).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;

$term            = null;
$archive         = null;
$current_term_id = 0;
$crumb_current   = '';

if ( is_category() || is_tag() ) {
	$queried = get_queried_object();
	if ( $queried instanceof WP_Term && function_exists( 'jokar_get_blog_term_archive_data' ) ) {
		$term            = $queried;
		$archive         = jokar_get_blog_term_archive_data( $term );
		$current_term_id = (int) $term->term_id;
		$crumb_current   = $term->name;
	}
} elseif ( function_exists( 'jokar_is_blog_listing_page' ) && jokar_is_blog_listing_page() && function_exists( 'jokar_get_blog_posts_index_data' ) ) {
	$archive       = jokar_get_blog_posts_index_data();
	$crumb_current = $archive['title'];
}

if ( empty( $archive ) ) {
	return;
}

$sidebar = function_exists( 'jokar_get_blog_sidebar_data' )
	? jokar_get_blog_sidebar_data(
		array(
			'current_term_id' => $current_term_id,
		)
	)
	: array();

$paged = function_exists( 'jokar_get_blog_archive_paged' ) ? jokar_get_blog_archive_paged() : 1;
$total = (int) $wp_query->max_num_pages;

$cards = array();
while ( have_posts() ) {
	the_post();
	$card = function_exists( 'jokar_get_blog_archive_card_data' )
		? jokar_get_blog_archive_card_data( get_the_ID() )
		: null;
	if ( $card ) {
		$cards[] = $card;
	}
}

$featured = ( 1 === $paged && ! empty( $cards ) ) ? array_shift( $cards ) : null;
?>
<header class="shell-hero shell-hero--accent" aria-labelledby="blog-archive-title">
	<div class="shell-hero__glow shell-hero__glow--1" aria-hidden="true"></div>
	<div class="shell-hero__glow shell-hero__glow--2" aria-hidden="true"></div>
	<div class="shell-hero__inner">
		<p class="shell-hero__eyebrow"><?php echo esc_html( $archive['eyebrow'] ); ?></p>
		<h1 id="blog-archive-title" class="shell-hero__title"><?php echo esc_html( $archive['title'] ); ?></h1>
		<p class="shell-hero__lead"><?php echo esc_html( $archive['description'] ); ?></p>
		<?php if ( ! empty( $archive['count'] ) ) : ?>
			<p class="blog-archive__count text-body-main">
				<?php
				printf(
					/* translators: %s: formatted post count */
					esc_html( _n( '%s مطلب', '%s مطلب', (int) $archive['count'], 'jokar-tejarat' ) ),
					esc_html( number_format_i18n( (int) $archive['count'] ) )
				);
				?>
			</p>
		<?php endif; ?>
	</div>
</header>

<main class="blog-archive">
	<div class="blog-archive__wrap">
		<nav class="blog-single__breadcrumb text-body-main" aria-label="<?php esc_attr_e( 'مسیر صفحه', 'jokar-tejarat' ); ?>">
			<a href="<?php echo esc_url( $archive['home_url'] ); ?>"><?php esc_html_e( 'خانه', 'jokar-tejarat' ); ?></a>
			<span class="blog-single__crumb-sep" aria-hidden="true">/</span>
			<?php if ( $term ) : ?>
				<a href="<?php echo esc_url( $archive['blog_url'] ); ?>"><?php esc_html_e( 'وبلاگ', 'jokar-tejarat' ); ?></a>
				<span class="blog-single__crumb-sep" aria-hidden="true">/</span>
				<span class="blog-single__crumb-current"><?php echo esc_html( $crumb_current ); ?></span>
			<?php else : ?>
				<span class="blog-single__crumb-current"><?php echo esc_html( $crumb_current ); ?></span>
			<?php endif; ?>
		</nav>

		<div class="blog-archive__layout">
			<div class="blog-archive__main">
				<?php if ( empty( $featured ) && empty( $cards ) ) : ?>
					<div class="blog-archive__empty">
						<p class="text-body-main"><?php esc_html_e( 'فعلاً مطلبی در این بخش منتشر نشده است.', 'jokar-tejarat' ); ?></p>
						<a class="btn btn--gold" href="<?php echo esc_url( $archive['blog_url'] ); ?>"><?php esc_html_e( 'بازگشت به وبلاگ', 'jokar-tejarat' ); ?></a>
					</div>
				<?php else : ?>
					<?php
					if ( $featured ) {
						get_template_part(
							'template-parts/blog/featured',
							'card',
							array( 'card' => $featured )
						);
					}
					?>

					<?php if ( ! empty( $cards ) ) : ?>
						<section class="shell-section shell-section--tight" aria-labelledby="blog-archive-list-title">
							<div class="shell-section__head">
								<h2 id="blog-archive-list-title" class="shell-section__title">
									<?php echo $featured ? esc_html__( 'سایر مطالب', 'jokar-tejarat' ) : esc_html__( 'آخرین مطالب', 'jokar-tejarat' ); ?>
								</h2>
							</div>
							<div class="blog-archive__grid">
								<?php
								foreach ( $cards as $card ) {
									get_template_part(
										'template-parts/blog/archive',
										'card',
										array( 'card' => $card )
									);
								}
								?>
							</div>
						</section>
					<?php endif; ?>

					<?php
					get_template_part(
						'template-parts/blog/pagination',
						null,
						array(
							'current' => $paged,
							'total'   => $total,
						)
					);
					?>

					<section class="shell-cta blog-archive__cta" aria-labelledby="blog-archive-cta-title">
						<div class="shell-cta__inner">
							<h2 id="blog-archive-cta-title" class="shell-cta__title"><?php esc_html_e( 'سؤالی درباره واردات دارید؟', 'jokar-tejarat' ); ?></h2>
							<p class="shell-cta__lead"><?php esc_html_e( 'کارشناسان ما آماده پاسخ‌گویی درباره گمرک، انتخاب مدل و موجودی هستند.', 'jokar-tejarat' ); ?></p>
							<div class="shell-cta__actions">
								<a class="btn btn--gold tamas" href="<?php echo esc_url( jokar_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'تماس با ما', 'jokar-tejarat' ); ?></a>
								<a class="btn btn--outline-gray" href="<?php echo esc_url( $archive['home_url'] ); ?>"><?php esc_html_e( 'بازگشت به خانه', 'jokar-tejarat' ); ?></a>
							</div>
						</div>
					</section>
				<?php endif; ?>
			</div>

			<?php
			if ( ! empty( $sidebar ) ) {
				get_template_part(
					'template-parts/blog/sidebar',
					null,
					array(
						'sidebar' => $sidebar,
					)
				);
			}
			?>
		</div>
	</div>
</main>
