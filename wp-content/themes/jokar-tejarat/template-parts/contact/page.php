<?php
/**
 * Contact page layout.
 *
 * @package Jokar_Tejarat
 *
 * @var array<string, mixed> $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$data = array();
if ( isset( $args ) && is_array( $args ) && ! empty( $args['data'] ) && is_array( $args['data'] ) ) {
	$data = $args['data'];
}

if ( empty( $data ) ) {
	return;
}

$hero        = $data['hero'] ?? array();
$cards       = $data['cards'] ?? array();
$quick_links = $data['quick_links'] ?? array();
$form        = $data['form'] ?? array();
$values      = $form['values'] ?? array();
$topics      = $form['topics'] ?? array();
$form_status = $form['status'] ?? '';
?>
<header class="shell-hero shell-hero--accent" aria-labelledby="contact-hero-title">
	<div class="shell-hero__glow shell-hero__glow--1" aria-hidden="true"></div>
	<div class="shell-hero__glow shell-hero__glow--2" aria-hidden="true"></div>
	<div class="shell-hero__inner">
		<?php if ( ! empty( $hero['eyebrow'] ) ) : ?>
			<p class="shell-hero__eyebrow"><?php echo esc_html( $hero['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1 id="contact-hero-title" class="shell-hero__title"><?php echo esc_html( $hero['title'] ?? '' ); ?></h1>
		<?php if ( ! empty( $hero['lead'] ) ) : ?>
			<p class="shell-hero__lead"><?php echo esc_html( $hero['lead'] ); ?></p>
		<?php endif; ?>
	</div>
</header>

<main class="shell-main contact-page">
	<div class="contact-layout">
		<div class="contact-aside">
			<?php foreach ( $cards as $card ) : ?>
				<article class="contact-card<?php echo ! empty( $card['wide'] ) ? ' contact-card--wide' : ''; ?>">
					<?php if ( ! empty( $card['icon'] ) ) : ?>
						<div class="contact-card__icon" aria-hidden="true">
							<span class="material-symbols-outlined"><?php echo esc_html( $card['icon'] ); ?></span>
						</div>
					<?php endif; ?>
					<h2 class="contact-card__title"><?php echo esc_html( $card['title'] ?? '' ); ?></h2>
					<?php if ( ! empty( $card['text'] ) ) : ?>
						<p class="contact-card__text"><?php echo esc_html( $card['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $card['link'] ) && is_array( $card['link'] ) ) : ?>
						<a class="contact-card__link" href="<?php echo esc_url( $card['link']['href'] ?? '#' ); ?>">
							<?php echo esc_html( $card['link']['label'] ?? '' ); ?>
						</a>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>

		<section class="contact-form-card" aria-labelledby="contact-form-title">
			<h2 id="contact-form-title" class="contact-form-card__title"><?php esc_html_e( 'درخواست مشاوره', 'jokar-tejarat' ); ?></h2>
			<p class="contact-form-card__lead">
				<?php esc_html_e( 'فرم را پر کنید تا کارشناسان ما در اولین فرصت با شما تماس بگیرند.', 'jokar-tejarat' ); ?>
			</p>

			<?php if ( $form_status && ! empty( $form['message'] ) ) : ?>
				<div class="contact-form__notice contact-form__notice--<?php echo esc_attr( $form_status ); ?>" role="status">
					<?php echo esc_html( $form['message'] ); ?>
				</div>
			<?php endif; ?>

			<form class="contact-form" action="<?php echo esc_url( $form['action'] ?? '' ); ?>" method="post">
				<input type="hidden" name="action" value="jokar_contact_submit"/>
				<?php wp_nonce_field( 'jokar_contact_submit', 'jokar_contact_nonce' ); ?>

				<div class="contact-form__row">
					<label class="contact-form__field">
						<span class="contact-form__label"><?php esc_html_e( 'نام و نام‌خانوادگی', 'jokar-tejarat' ); ?></span>
						<input
							class="contact-form__input"
							type="text"
							name="name"
							autocomplete="name"
							required
							value="<?php echo esc_attr( $values['name'] ?? '' ); ?>"
							placeholder="<?php esc_attr_e( 'مثلاً علی رضایی', 'jokar-tejarat' ); ?>"
						/>
					</label>
				</div>

				<div class="contact-form__row contact-form__row--2">
					<label class="contact-form__field">
						<span class="contact-form__label"><?php esc_html_e( 'شماره موبایل', 'jokar-tejarat' ); ?></span>
						<input
							class="contact-form__input contact-form__input--ltr"
							type="tel"
							name="mobile"
							inputmode="numeric"
							autocomplete="tel"
							dir="ltr"
							required
							value="<?php echo esc_attr( $values['mobile'] ?? '' ); ?>"
							placeholder="<?php esc_attr_e( '۰۹۱۲…', 'jokar-tejarat' ); ?>"
						/>
					</label>
					<label class="contact-form__field">
						<span class="contact-form__label"><?php esc_html_e( 'موضوع', 'jokar-tejarat' ); ?></span>
						<select class="contact-form__input contact-form__select" name="topic">
							<?php foreach ( $topics as $topic_key => $topic_label ) : ?>
								<option value="<?php echo esc_attr( $topic_key ); ?>" <?php selected( $values['topic'] ?? 'import', $topic_key ); ?>>
									<?php echo esc_html( $topic_label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</label>
				</div>

				<label class="contact-form__field">
					<span class="contact-form__label"><?php esc_html_e( 'توضیحات', 'jokar-tejarat' ); ?></span>
					<textarea
						class="contact-form__input contact-form__textarea"
						name="message"
						rows="4"
						placeholder="<?php esc_attr_e( 'مدل مدنظر، بودجه تقریبی یا سؤال شما…', 'jokar-tejarat' ); ?>"
					><?php echo esc_textarea( $values['message'] ?? '' ); ?></textarea>
				</label>

				<div class="contact-form__actions">
					<button class="btn btn--gold contact-form__submit" type="submit">
						<span><?php esc_html_e( 'ارسال درخواست', 'jokar-tejarat' ); ?></span>
						<span class="material-symbols-outlined" aria-hidden="true">send</span>
					</button>
				</div>
			</form>
		</section>
	</div>

	<?php if ( ! empty( $quick_links ) ) : ?>
		<section class="shell-section shell-section--tight" aria-labelledby="contact-links-title">
			<h2 id="contact-links-title" class="shell-section__title visually-hidden"><?php esc_html_e( 'میانبرهای مفید', 'jokar-tejarat' ); ?></h2>
			<div class="contact-quick-links">
				<?php foreach ( $quick_links as $link ) : ?>
					<a class="contact-quick-links__item" href="<?php echo esc_url( $link['url'] ?? '#' ); ?>">
						<span class="material-symbols-outlined" aria-hidden="true"><?php echo esc_html( $link['icon'] ?? '' ); ?></span>
						<span><?php echo esc_html( $link['label'] ?? '' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>
</main>
