<?php
/**
 * Site footer.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nav_items = jokar_get_nav_items();
$home_url  = jokar_page_url( 'home' );
$logo_id   = get_theme_mod( 'custom_logo' );
?>
<footer class="jt-footer" role="contentinfo">
	<div class="jt-footer__cta">
		<div class="jt-footer__container jt-footer__cta-inner">
			<div class="jt-footer__cta-text">
				<h2 class="jt-footer__cta-title">آماده شروع مسیر واردات کشنده هستید؟</h2>
				<p class="jt-footer__cta-lead">مشاوره رایگان، برآورد هزینه و راهنمایی انتخاب مدل متناسب با قوانین روز.</p>
			</div>
			<div class="jt-footer__cta-actions">
				<a class="jt-footer__btn jt-footer__btn--primary" href="<?php echo esc_url( jokar_page_url( 'contact' ) ); ?>">
					<span class="material-symbols-outlined" aria-hidden="true">support_agent</span>
					<span>مشاوره رایگان</span>
				</a>
				<a class="jt-footer__btn jt-footer__btn--ghost" href="<?php echo esc_url( jokar_page_url( 'abzar' ) ); ?>">
					<span class="material-symbols-outlined" aria-hidden="true">calculate</span>
					<span>محاسبه گمرکی</span>
				</a>
			</div>
		</div>
	</div>

	<div class="jt-footer__main">
		<div class="jt-footer__container">
			<div class="jt-footer__grid">
				<div class="jt-footer__col jt-footer__col--brand">
					<a class="jt-footer__brand" href="<?php echo esc_url( $home_url ); ?>">
						<?php if ( $logo_id ) : ?>
							<span class="jt-footer__logo"><?php echo wp_get_attachment_image( $logo_id, 'medium', false, array( 'class' => 'jt-footer__logo-img', 'alt' => '' ) ); ?></span>
						<?php else : ?>
							<span class="jt-footer__mark" aria-hidden="true">
								<svg width="36" height="36" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect width="40" height="40" rx="10" fill="currentColor" fill-opacity="0.14"/>
									<path d="M10 24h20l-2.2 5H12.2L10 24zm2.4-7 1.8-4h11.6l1.8 4H12.4z" fill="currentColor"/>
									<circle cx="14" cy="29" r="2.2" fill="currentColor"/>
									<circle cx="26" cy="29" r="2.2" fill="currentColor"/>
								</svg>
							</span>
						<?php endif; ?>
						<span class="jt-footer__brand-name">جوکار تجارت</span>
					</a>
					<p class="jt-footer__about">
						همراه مطمئن شما در واردات مستقیم کشنده‌های اروپایی؛ از انتخاب در مبدأ تا ترخیص در گمرک بازرگان با شفافیت در هزینه و زمان.
					</p>
					<ul class="jt-footer__trust" aria-label="مزایا">
						<li>
							<span class="material-symbols-outlined" aria-hidden="true">verified</span>
							<span>قرارداد شفاف</span>
						</li>
						<li>
							<span class="material-symbols-outlined" aria-hidden="true">public</span>
							<span>شبکه تأمین اروپا</span>
						</li>
						<li>
							<span class="material-symbols-outlined" aria-hidden="true">schedule</span>
							<span>پیگیری مرحله‌به‌مرحله</span>
						</li>
					</ul>
					<div class="jt-footer__social" aria-label="شبکه‌های اجتماعی">
						<?php foreach ( jokar_get_footer_social_links() as $social ) : ?>
							<a
								class="jt-footer__social-link"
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

				<div class="jt-footer__col">
					<h3 class="jt-footer__heading">دسترسی سریع</h3>
					<ul class="jt-footer__links">
						<?php foreach ( $nav_items as $item ) : ?>
							<li>
								<a href="<?php echo esc_url( jokar_page_url( $item['key'] ) ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="jt-footer__col">
					<h3 class="jt-footer__heading">خدمات کلیدی</h3>
					<ul class="jt-footer__links">
						<?php foreach ( jokar_get_footer_services() as $service ) : ?>
							<li>
								<a href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['label'] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="jt-footer__col jt-footer__col--contact">
					<h3 class="jt-footer__heading">تماس با ما</h3>
					<ul class="jt-footer__contact">
						<?php foreach ( jokar_get_footer_contact_rows() as $row ) : ?>
							<li class="jt-footer__contact-item">
								<span class="material-symbols-outlined jt-footer__contact-icon" aria-hidden="true"><?php echo esc_html( $row['icon'] ); ?></span>
								<div class="jt-footer__contact-body">
									<span class="jt-footer__contact-label"><?php echo esc_html( $row['label'] ); ?></span>
									<a class="jt-footer__contact-value" href="<?php echo esc_url( $row['href'] ); ?>"><?php echo esc_html( $row['value'] ); ?></a>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		</div>
	</div>

	<div class="jt-footer__bottom">
		<div class="jt-footer__container jt-footer__bottom-inner">
			<p class="jt-footer__copy">
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> جوکار تجارت. تمامی حقوق محفوظ است.
			</p>
			<nav class="jt-footer__legal" aria-label="لینک‌های حقوقی">
				<a href="<?php echo esc_url( jokar_page_url( 'about' ) ); ?>">درباره ما</a>
				<a href="<?php echo esc_url( jokar_page_url( 'contact' ) ); ?>">تماس</a>
				<a href="<?php echo esc_url( jokar_page_url( 'blog' ) ); ?>">وبلاگ</a>
			</nav>
		</div>
	</div>
</footer>
