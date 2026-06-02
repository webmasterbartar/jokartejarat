<?php
/**
 * Site header — professional navigation.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current   = isset( $args['current'] ) && '' !== $args['current'] ? (string) $args['current'] : jokar_get_current_nav_key();
$nav_items = jokar_get_nav_items();
$home_url  = jokar_page_url( 'home' );
$logo_id   = get_theme_mod( 'custom_logo' );
?>
<header class="jt-header" data-jt-header>
	<div class="jt-header__utility" aria-label="اطلاعات تماس سریع">
		<div class="jt-header__container jt-header__container--utility">
			<p class="jt-header__utility-text">
				<span class="material-symbols-outlined jt-header__utility-icon" aria-hidden="true">verified</span>
				<span>واردات مستقیم کشنده اروپایی — همراهی از انتخاب تا ترخیص</span>
			</p>
			<a class="jt-header__utility-phone" href="<?php echo esc_url( jokar_header_phone_href() ); ?>">
				<span class="material-symbols-outlined" aria-hidden="true">call</span>
				<span dir="ltr"><?php echo esc_html( jokar_header_phone_display() ); ?></span>
			</a>
		</div>
	</div>

	<div class="jt-header__bar">
		<div class="jt-header__container jt-header__container--bar">
			<a class="jt-header__brand" href="<?php echo esc_url( $home_url ); ?>">
				<?php if ( $logo_id ) : ?>
					<span class="jt-header__logo"><?php echo wp_get_attachment_image( $logo_id, 'medium', false, array( 'class' => 'jt-header__logo-img', 'alt' => '' ) ); ?></span>
				<?php else : ?>
					<span class="jt-header__mark" aria-hidden="true">
						<svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="40" height="40" rx="10" fill="currentColor" fill-opacity="0.14"/>
							<path d="M10 24h20l-2.2 5H12.2L10 24zm2.4-7 1.8-4h11.6l1.8 4H12.4z" fill="currentColor"/>
							<circle cx="14" cy="29" r="2.2" fill="currentColor"/>
							<circle cx="26" cy="29" r="2.2" fill="currentColor"/>
						</svg>
					</span>
				<?php endif; ?>
				<span class="jt-header__brand-text">
					<span class="jt-header__brand-name">جوکار تجارت</span>
					<span class="jt-header__brand-tagline">واردات ناوگان سنگین</span>
				</span>
			</a>

			<button
				type="button"
				class="jt-header__toggle"
				data-jt-nav-toggle
				aria-controls="jt-site-navigation"
				aria-expanded="false"
				aria-label="باز و بسته کردن منو"
			>
				<span class="jt-header__toggle-box" aria-hidden="true">
					<span class="jt-header__toggle-line"></span>
					<span class="jt-header__toggle-line"></span>
					<span class="jt-header__toggle-line"></span>
				</span>
			</button>

			<div class="jt-header__actions" aria-label="اقدام‌های سریع">
				<a class="jt-header__btn jt-header__btn--ghost jt-header__btn--desktop" href="<?php echo esc_url( jokar_page_url( 'abzar' ) ); ?>">
					<span class="material-symbols-outlined" aria-hidden="true">calculate</span>
					<span>محاسبه گمرکی</span>
				</a>
				<a class="jt-header__btn jt-header__btn--primary jt-header__btn--desktop" href="<?php echo esc_url( jokar_page_url( 'contact' ) ); ?>">
					<span class="material-symbols-outlined" aria-hidden="true">support_agent</span>
					<span>مشاوره رایگان</span>
				</a>
			</div>
		</div>
	</div>

	<nav
		id="jt-site-navigation"
		class="jt-header__nav"
		data-jt-nav
		aria-label="ناوبری اصلی"
	>
		<div class="jt-header__drawer">
					<div class="jt-header__drawer-head">
						<a class="jt-header__drawer-brand" href="<?php echo esc_url( $home_url ); ?>">
							<?php if ( $logo_id ) : ?>
								<span class="jt-header__drawer-logo"><?php echo wp_get_attachment_image( $logo_id, 'thumbnail', false, array( 'class' => 'jt-header__drawer-logo-img', 'alt' => '' ) ); ?></span>
							<?php else : ?>
								<span class="jt-header__mark jt-header__drawer-mark" aria-hidden="true">
									<svg width="32" height="32" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
										<rect width="40" height="40" rx="10" fill="currentColor" fill-opacity="0.14"/>
										<path d="M10 24h20l-2.2 5H12.2L10 24zm2.4-7 1.8-4h11.6l1.8 4H12.4z" fill="currentColor"/>
										<circle cx="14" cy="29" r="2.2" fill="currentColor"/>
										<circle cx="26" cy="29" r="2.2" fill="currentColor"/>
									</svg>
								</span>
							<?php endif; ?>
							<span class="jt-header__drawer-brand-text">
								<span class="jt-header__drawer-brand-name">جوکار تجارت</span>
								<span class="jt-header__drawer-brand-tag">منوی اصلی</span>
							</span>
						</a>
						<button type="button" class="jt-header__nav-close" data-jt-nav-close aria-label="بستن منو">
							<span class="material-symbols-outlined" aria-hidden="true">close</span>
						</button>
					</div>

					<a class="jt-header__nav-call" href="<?php echo esc_url( jokar_header_phone_href() ); ?>">
						<span class="jt-header__nav-call-icon" aria-hidden="true">
							<span class="material-symbols-outlined">call</span>
						</span>
						<span class="jt-header__nav-call-text">
							<span class="jt-header__nav-call-label">تماس مستقیم</span>
							<span class="jt-header__nav-call-value" dir="ltr"><?php echo esc_html( jokar_header_phone_display() ); ?></span>
						</span>
						<span class="material-symbols-outlined jt-header__nav-call-arrow" aria-hidden="true">north_west</span>
					</a>

					<div class="jt-header__nav-body">
						<ul class="jt-header__menu">
							<?php foreach ( $nav_items as $index => $item ) : ?>
								<?php $key = $item['key']; ?>
								<li class="jt-header__item" style="--jt-nav-i: <?php echo (int) $index; ?>">
									<a
										class="<?php echo esc_attr( jokar_nav_item_class( $key, $current ) ); ?>"
										href="<?php echo esc_url( jokar_page_url( $key ) ); ?>"
										<?php echo $key === $current ? 'aria-current="page"' : ''; ?>
									>
										<span class="jt-header__link-icon-wrap" aria-hidden="true">
											<span class="material-symbols-outlined jt-header__link-icon"><?php echo esc_html( $item['icon'] ); ?></span>
										</span>
										<span class="jt-header__link-label"><?php echo esc_html( $item['label'] ); ?></span>
										<span class="material-symbols-outlined jt-header__link-chevron" aria-hidden="true">chevron_left</span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>

					<div class="jt-header__nav-foot">
						<div class="jt-header__nav-actions">
							<a class="jt-header__btn jt-header__btn--primary" href="<?php echo esc_url( jokar_page_url( 'contact' ) ); ?>">
								<span class="material-symbols-outlined" aria-hidden="true">support_agent</span>
								<span>مشاوره رایگان</span>
							</a>
							<a class="jt-header__btn jt-header__btn--ghost" href="<?php echo esc_url( jokar_page_url( 'abzar' ) ); ?>">
								<span class="material-symbols-outlined" aria-hidden="true">calculate</span>
								<span>محاسبه گمرکی</span>
							</a>
						</div>
						<div class="jt-header__nav-social" aria-label="شبکه‌های اجتماعی">
							<?php foreach ( jokar_get_footer_social_links() as $social ) : ?>
								<a
									class="jt-header__nav-social-link"
									href="<?php echo esc_url( $social['url'] ); ?>"
									target="_blank"
									rel="noopener noreferrer"
									aria-label="<?php echo esc_attr( $social['label'] ); ?>"
								>
									<span class="material-symbols-outlined" aria-hidden="true"><?php echo esc_html( $social['icon'] ); ?></span>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
		</div>
	</nav>

	<button type="button" class="jt-header__backdrop" data-jt-backdrop hidden aria-label="بستن منو"></button>
</header>
