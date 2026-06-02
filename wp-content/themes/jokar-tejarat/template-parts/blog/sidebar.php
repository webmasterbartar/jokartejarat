<?php
/**
 * Single blog post sidebar.
 *
 * @package Jokar_Tejarat
 *
 * @var array<string, mixed> $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sidebar = array();
if ( isset( $args ) && is_array( $args ) && ! empty( $args['sidebar'] ) && is_array( $args['sidebar'] ) ) {
	$sidebar = $args['sidebar'];
}

if ( empty( $sidebar ) ) {
	return;
}

$tools = array(
	array(
		'icon'  => 'calculate',
		'label' => __( 'محاسبه گمرکی', 'jokar-tejarat' ),
		'text'  => __( 'برآورد هزینه ترخیص', 'jokar-tejarat' ),
		'url'   => $sidebar['abzar_url'] ?? '',
		'class' => 'blog-sidebar__tool--gold',
	),
	array(
		'icon'  => 'local_shipping',
		'label' => __( 'موجودی کشنده‌ها', 'jokar-tejarat' ),
		'text'  => __( 'مشاهده ناوگان وارداتی', 'jokar-tejarat' ),
		'url'   => $sidebar['inventory_url'] ?? '',
		'class' => '',
	),
	array(
		'icon'  => 'handshake',
		'label' => __( 'خدمات واردات', 'jokar-tejarat' ),
		'text'  => __( 'ترخیص و مشاوره', 'jokar-tejarat' ),
		'url'   => $sidebar['services_url'] ?? '',
		'class' => '',
	),
);
?>
<aside class="blog-sidebar" aria-label="<?php esc_attr_e( 'ابزارها و مطالب مرتبط', 'jokar-tejarat' ); ?>">
	<div class="blog-sidebar__cta">
		<div class="blog-sidebar__cta-accent" aria-hidden="true"></div>
		<div class="blog-sidebar__cta-body">
			<span class="material-symbols-outlined blog-sidebar__cta-icon" aria-hidden="true">support_agent</span>
			<h2 class="blog-sidebar__cta-title text-body-bold"><?php esc_html_e( 'نیاز به مشاوره دارید؟', 'jokar-tejarat' ); ?></h2>
			<p class="blog-sidebar__cta-text text-caption-xs"><?php esc_html_e( 'کارشناسان جوکار تجارت در واردات کشنده و ترخیص گمرکی همراه شما هستند.', 'jokar-tejarat' ); ?></p>
			<div class="blog-sidebar__cta-actions">
				<a class="btn btn--gold blog-sidebar__cta-btn" href="<?php echo esc_url( $sidebar['phone_href'] ?? '#' ); ?>">
					<span class="material-symbols-outlined" aria-hidden="true">call</span>
					<?php esc_html_e( 'تماس فوری', 'jokar-tejarat' ); ?>
				</a>
				<a class="btn blog-sidebar__cta-btn blog-sidebar__cta-btn--outline tamas" href="<?php echo esc_url( $sidebar['contact_url'] ?? '#' ); ?>">
					<span class="material-symbols-outlined" aria-hidden="true">forum</span>
					<?php esc_html_e( 'استعلام آنلاین', 'jokar-tejarat' ); ?>
				</a>
			</div>
			<?php if ( ! empty( $sidebar['phone_display'] ) ) : ?>
				<p class="blog-sidebar__cta-phone text-body-bold" dir="ltr"><?php echo esc_html( $sidebar['phone_display'] ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<section class="blog-sidebar__panel" aria-labelledby="blog-sidebar-tools-title">
		<h2 id="blog-sidebar-tools-title" class="blog-sidebar__title text-body-bold">
			<span class="material-symbols-outlined blog-sidebar__title-icon" aria-hidden="true">build</span>
			<?php esc_html_e( 'ابزارهای کاربردی', 'jokar-tejarat' ); ?>
		</h2>
		<div class="blog-sidebar__tools">
			<?php foreach ( $tools as $tool ) : ?>
				<?php if ( empty( $tool['url'] ) ) : ?>
					<?php continue; ?>
				<?php endif; ?>
				<a class="blog-sidebar__tool <?php echo esc_attr( $tool['class'] ); ?>" href="<?php echo esc_url( $tool['url'] ); ?>">
					<span class="blog-sidebar__tool-icon" aria-hidden="true">
						<span class="material-symbols-outlined"><?php echo esc_html( $tool['icon'] ); ?></span>
					</span>
					<span class="blog-sidebar__tool-text">
						<span class="blog-sidebar__tool-label text-body-bold"><?php echo esc_html( $tool['label'] ); ?></span>
						<span class="blog-sidebar__tool-desc text-caption-xs"><?php echo esc_html( $tool['text'] ); ?></span>
					</span>
					<span class="material-symbols-outlined blog-sidebar__tool-arrow" aria-hidden="true">chevron_left</span>
				</a>
			<?php endforeach; ?>
		</div>
	</section>

	<?php if ( ! empty( $sidebar['recent'] ) ) : ?>
		<section class="blog-sidebar__panel" aria-labelledby="blog-sidebar-recent-title">
			<h2 id="blog-sidebar-recent-title" class="blog-sidebar__title text-body-bold">
				<span class="material-symbols-outlined blog-sidebar__title-icon" aria-hidden="true">article</span>
				<?php echo esc_html( $sidebar['recent_title'] ?? __( 'آخرین مطالب', 'jokar-tejarat' ) ); ?>
			</h2>
			<ul class="blog-sidebar__recent">
				<?php foreach ( $sidebar['recent'] as $card ) : ?>
					<li class="blog-sidebar__recent-item">
						<a class="blog-sidebar__recent-link" href="<?php echo esc_url( $card['url'] ); ?>">
							<span class="blog-sidebar__recent-thumb">
								<img src="<?php echo esc_url( $card['image_url'] ); ?>" alt="" width="72" height="48" loading="lazy" decoding="async"/>
							</span>
							<span class="blog-sidebar__recent-body">
								<?php if ( ! empty( $card['category'] ) ) : ?>
									<span class="blog-sidebar__recent-cat text-caption-xs"><?php echo esc_html( $card['category'] ); ?></span>
								<?php endif; ?>
								<span class="blog-sidebar__recent-title text-body-bold"><?php echo esc_html( wp_trim_words( $card['title'], 10, '…' ) ); ?></span>
								<span class="blog-sidebar__recent-meta text-caption-xs"><?php echo esc_html( $card['read_time'] ); ?></span>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $sidebar['categories'] ) ) : ?>
		<section class="blog-sidebar__panel" aria-labelledby="blog-sidebar-cats-title">
			<h2 id="blog-sidebar-cats-title" class="blog-sidebar__title text-body-bold">
				<span class="material-symbols-outlined blog-sidebar__title-icon" aria-hidden="true">folder</span>
				<?php esc_html_e( 'دسته‌بندی‌ها', 'jokar-tejarat' ); ?>
			</h2>
			<ul class="blog-sidebar__cats">
				<li>
					<a class="blog-sidebar__cat<?php echo empty( $sidebar['current_term_id'] ) ? ' blog-sidebar__cat--active' : ''; ?>" href="<?php echo esc_url( $sidebar['blog_url'] ?? jokar_blog_url() ); ?>">
						<span><?php esc_html_e( 'همه مطالب', 'jokar-tejarat' ); ?></span>
					</a>
				</li>
				<?php foreach ( $sidebar['categories'] as $cat ) : ?>
					<li>
						<a class="blog-sidebar__cat<?php echo ! empty( $cat['active'] ) ? ' blog-sidebar__cat--active' : ''; ?>" href="<?php echo esc_url( $cat['url'] ); ?>">
							<span><?php echo esc_html( $cat['name'] ); ?></span>
							<span class="blog-sidebar__cat-count"><?php echo esc_html( number_format_i18n( $cat['count'] ) ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
</aside>
