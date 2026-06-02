<?php
/**
 * Single blog post layout.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = get_the_ID();
$data    = function_exists( 'jokar_get_single_post_data' )
	? jokar_get_single_post_data( $post_id )
	: null;

if ( empty( $data ) ) {
	return;
}

$sidebar  = function_exists( 'jokar_get_single_post_sidebar_data' )
	? jokar_get_single_post_sidebar_data( $post_id )
	: array();
$adjacent = function_exists( 'jokar_get_single_post_adjacent' )
	? jokar_get_single_post_adjacent( $post_id )
	: array( 'prev' => null, 'next' => null );
?>
<main class="blog-single">
	<div class="blog-single__wrap">
		<nav class="blog-single__breadcrumb text-body-main" aria-label="<?php esc_attr_e( 'مسیر صفحه', 'jokar-tejarat' ); ?>">
			<a href="<?php echo esc_url( $data['home_url'] ); ?>"><?php esc_html_e( 'خانه', 'jokar-tejarat' ); ?></a>
			<span class="blog-single__crumb-sep" aria-hidden="true">/</span>
			<a href="<?php echo esc_url( $data['blog_url'] ); ?>"><?php esc_html_e( 'وبلاگ', 'jokar-tejarat' ); ?></a>
			<span class="blog-single__crumb-sep" aria-hidden="true">/</span>
			<span class="blog-single__crumb-current"><?php echo esc_html( wp_trim_words( $data['title'], 8, '…' ) ); ?></span>
		</nav>

		<div class="blog-single__layout">
			<article class="blog-single__article" itemscope itemtype="https://schema.org/Article">
				<header class="blog-single__header">
					<div class="blog-meta blog-single__meta">
						<?php if ( ! empty( $data['category'] ) ) : ?>
							<a class="blog-pill blog-pill--gold" href="<?php echo esc_url( $data['category_url'] ); ?>"><?php echo esc_html( $data['category'] ); ?></a>
						<?php endif; ?>
						<time class="blog-meta__time" datetime="<?php echo esc_attr( $data['date_iso'] ); ?>" itemprop="datePublished"><?php echo esc_html( $data['date'] ); ?></time>
						<span class="blog-meta__time"><?php echo esc_html( $data['read_time'] ); ?></span>
					</div>

					<h1 class="blog-single__title text-display-hero" itemprop="headline"><?php echo esc_html( $data['title'] ); ?></h1>

					<?php if ( ! empty( $data['excerpt'] ) ) : ?>
						<p class="blog-single__lead text-body-main" itemprop="description"><?php echo esc_html( $data['excerpt'] ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $data['author'] ) ) : ?>
						<p class="blog-single__byline text-body-main">
							<span class="material-symbols-outlined blog-single__byline-icon" aria-hidden="true">person</span>
							<?php
							printf(
								/* translators: %s: author name */
								esc_html__( 'نویسنده: %s', 'jokar-tejarat' ),
								esc_html( $data['author'] )
							);
							?>
						</p>
					<?php endif; ?>
				</header>

				<div class="blog-single__hero-media">
					<img
						class="blog-single__hero-img"
						src="<?php echo esc_url( $data['image_url'] ); ?>"
						alt="<?php echo esc_attr( $data['image_alt'] ); ?>"
						width="1280"
						height="720"
						loading="eager"
						fetchpriority="high"
						itemprop="image"
					/>
				</div>

				<div class="blog-single__content entry-content" itemprop="articleBody">
					<?php echo $data['content']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content filter. ?>
				</div>

				<?php if ( ! empty( $data['tags'] ) ) : ?>
					<footer class="blog-single__tags">
						<span class="blog-single__tags-label text-body-bold"><?php esc_html_e( 'برچسب‌ها:', 'jokar-tejarat' ); ?></span>
						<div class="blog-single__tags-list">
							<?php foreach ( $data['tags'] as $tag ) : ?>
								<a class="blog-pill" href="<?php echo esc_url( $tag['url'] ); ?>"><?php echo esc_html( $tag['name'] ); ?></a>
							<?php endforeach; ?>
						</div>
					</footer>
				<?php endif; ?>

				<?php if ( ! empty( $adjacent['prev'] ) || ! empty( $adjacent['next'] ) ) : ?>
					<nav class="blog-single__nav" aria-label="<?php esc_attr_e( 'مقالات قبلی و بعدی', 'jokar-tejarat' ); ?>">
						<?php if ( ! empty( $adjacent['prev'] ) ) : ?>
							<a class="blog-single__nav-link blog-single__nav-link--prev" href="<?php echo esc_url( $adjacent['prev']['url'] ); ?>">
								<span class="blog-single__nav-kicker"><?php esc_html_e( 'مقاله قبلی', 'jokar-tejarat' ); ?></span>
								<span class="blog-single__nav-title text-body-bold"><?php echo esc_html( $adjacent['prev']['title'] ); ?></span>
							</a>
						<?php else : ?>
							<span class="blog-single__nav-spacer" aria-hidden="true"></span>
						<?php endif; ?>

						<?php if ( ! empty( $adjacent['next'] ) ) : ?>
							<a class="blog-single__nav-link blog-single__nav-link--next" href="<?php echo esc_url( $adjacent['next']['url'] ); ?>">
								<span class="blog-single__nav-kicker"><?php esc_html_e( 'مقاله بعدی', 'jokar-tejarat' ); ?></span>
								<span class="blog-single__nav-title text-body-bold"><?php echo esc_html( $adjacent['next']['title'] ); ?></span>
							</a>
						<?php endif; ?>
					</nav>
				<?php endif; ?>
			</article>

			<?php
			get_template_part(
				'template-parts/blog/sidebar',
				null,
				array(
					'sidebar' => $sidebar,
				)
			);
			?>
		</div>
	</div>
</main>
