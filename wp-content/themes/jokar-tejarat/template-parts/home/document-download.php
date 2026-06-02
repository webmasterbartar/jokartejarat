<?php
/**
 * Home page document download block.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'jokar_get_home_featured_document' ) ) {
	return;
}

$doc = jokar_get_home_featured_document();
if ( ! $doc ) {
	return;
}

$doc_id    = $doc['id'] ?? '';
$file_url  = jokar_get_home_document_file_url( $doc );
$has_file  = '' !== $file_url;
$error     = isset( $_GET['doc_error'] ) ? sanitize_key( wp_unslash( $_GET['doc_error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>
<section class="home-doc" aria-labelledby="home-doc-title">
	<div class="home-doc__deco" aria-hidden="true"></div>
	<div class="home-doc__inner">
		<div class="home-doc__icon-wrap" aria-hidden="true">
			<span class="material-symbols-outlined material-symbols-outlined--lg home-doc__icon">picture_as_pdf</span>
		</div>
		<h2 id="home-doc-title" class="home-doc__title"><?php echo esc_html( $doc['title'] ?? '' ); ?></h2>
		<?php if ( ! empty( $doc['lead'] ) ) : ?>
			<p class="home-doc__lead"><?php echo esc_html( $doc['lead'] ); ?></p>
		<?php endif; ?>

		<?php if ( $error ) : ?>
			<p class="home-doc__notice home-doc__notice--error" role="alert">
				<?php
				if ( 'mobile' === $error ) {
					esc_html_e( 'لطفاً شماره موبایل را وارد کنید.', 'jokar-tejarat' );
				} elseif ( 'file' === $error ) {
					esc_html_e( 'فایل هنوز در پیشخوان آپلود نشده است.', 'jokar-tejarat' );
				} else {
					esc_html_e( 'دریافت فایل با خطا مواجه شد. دوباره تلاش کنید.', 'jokar-tejarat' );
				}
				?>
			</p>
		<?php endif; ?>

		<?php if ( $has_file ) : ?>
			<form class="home-doc__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="jokar_download_document"/>
				<input type="hidden" name="doc_id" value="<?php echo esc_attr( $doc_id ); ?>"/>
				<?php wp_nonce_field( 'jokar_download_document_' . $doc_id, 'jokar_download_nonce' ); ?>
				<?php if ( ! empty( $doc['require_mobile'] ) ) : ?>
					<input
						class="home-doc__input"
						type="tel"
						name="mobile"
						inputmode="numeric"
						autocomplete="tel"
						placeholder="<?php esc_attr_e( '۰۹۱۲۳۴۵۶۷۸۹', 'jokar-tejarat' ); ?>"
						dir="ltr"
						required
					/>
				<?php endif; ?>
				<button class="btn home-doc__btn" type="submit">
					<span><?php esc_html_e( 'دریافت فایل', 'jokar-tejarat' ); ?></span>
					<span class="material-symbols-outlined material-symbols-outlined--sm" aria-hidden="true">download</span>
				</button>
			</form>
		<?php else : ?>
			<p class="home-doc__notice"><?php esc_html_e( 'فایل به‌زودی در دسترس قرار می‌گیرد.', 'jokar-tejarat' ); ?></p>
		<?php endif; ?>
	</div>
</section>
