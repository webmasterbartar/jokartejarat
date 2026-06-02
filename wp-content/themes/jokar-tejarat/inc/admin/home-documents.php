<?php
/**
 * Home page downloadable documents — admin + front.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default document shown until admin configures files.
 *
 * @return array<int, array<string, mixed>>
 */
function jokar_get_home_documents_defaults() {
	return array(
		array(
			'id'              => 'customs-checklist',
			'title'           => __( 'دانلود چک‌لیست مدارک گمرکی', 'jokar-tejarat' ),
			'lead'            => __(
				'برای دریافت فایل جامع راهنمای مدارک مورد نیاز جهت ترخیص کشنده از گمرک بازرگان، شماره موبایل خود را وارد کنید.',
				'jokar-tejarat'
			),
			'file_id'         => 0,
			'show_on_home'    => true,
			'require_mobile'  => true,
			'active'          => true,
		),
	);
}

/**
 * All configured documents.
 *
 * @return array<int, array<string, mixed>>
 */
function jokar_get_home_documents() {
	$saved = get_option( 'jokar_home_documents' );

	if ( ! is_array( $saved ) || empty( $saved ) ) {
		return jokar_get_home_documents_defaults();
	}

	return array_values(
		array_filter(
			$saved,
			static function ( $row ) {
				return is_array( $row ) && ! empty( $row['id'] );
			}
		)
	);
}

/**
 * Document by ID.
 *
 * @param string $doc_id Document ID.
 * @return array<string, mixed>|null
 */
function jokar_get_home_document_by_id( $doc_id ) {
	$doc_id = sanitize_key( $doc_id );
	if ( '' === $doc_id ) {
		return null;
	}

	foreach ( jokar_get_home_documents() as $doc ) {
		if ( isset( $doc['id'] ) && $doc['id'] === $doc_id ) {
			return $doc;
		}
	}

	return null;
}

/**
 * Primary document block for the home page.
 *
 * @return array<string, mixed>|null
 */
function jokar_get_home_featured_document() {
	foreach ( jokar_get_home_documents() as $doc ) {
		if ( empty( $doc['active'] ) || empty( $doc['show_on_home'] ) ) {
			continue;
		}
		return $doc;
	}

	return null;
}

/**
 * Download URL for a document file.
 *
 * @param array<string, mixed> $doc Document row.
 * @return string
 */
function jokar_get_home_document_file_url( $doc ) {
	$file_id = isset( $doc['file_id'] ) ? (int) $doc['file_id'] : 0;
	if ( $file_id <= 0 ) {
		return '';
	}

	$url = wp_get_attachment_url( $file_id );

	return is_string( $url ) ? $url : '';
}

/**
 * Sanitize documents from admin POST.
 *
 * @param array<int, array<string, mixed>> $raw Raw rows.
 * @return array<int, array<string, mixed>>
 */
function jokar_sanitize_home_documents( $raw ) {
	if ( ! is_array( $raw ) ) {
		return jokar_get_home_documents_defaults();
	}

	$clean = array();

	foreach ( $raw as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$id = sanitize_key( $row['id'] ?? '' );
		if ( '' === $id ) {
			$id = 'doc-' . wp_generate_password( 8, false, false );
		}

		$clean[] = array(
			'id'             => $id,
			'title'          => sanitize_text_field( $row['title'] ?? '' ),
			'lead'           => sanitize_textarea_field( $row['lead'] ?? '' ),
			'file_id'        => max( 0, (int) ( $row['file_id'] ?? 0 ) ),
			'show_on_home'   => ! empty( $row['show_on_home'] ),
			'require_mobile' => ! empty( $row['require_mobile'] ),
			'active'         => ! empty( $row['active'] ),
		);
	}

	if ( empty( $clean ) ) {
		return jokar_get_home_documents_defaults();
	}

	return $clean;
}

/**
 * Enqueue media on documents admin page.
 *
 * @param string $hook Admin hook.
 */
function jokar_admin_home_documents_assets( $hook ) {
	if ( 'jokar-tejarat_page_jokar-home-documents' !== $hook ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script(
		'jokar-admin-documents',
		JOKAR_TEJARAT_URI . '/assets/js/admin-documents.js',
		array( 'jquery' ),
		JOKAR_TEJARAT_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'jokar_admin_home_documents_assets' );

/**
 * Admin UI — manage downloadable documents.
 */
function jokar_admin_home_documents_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'دسترسی مجاز نیست.', 'jokar-tejarat' ) );
	}

	$message = '';

	if ( isset( $_POST['jokar_save_home_documents'] ) && check_admin_referer( 'jokar_save_home_documents' ) ) {
		$raw   = isset( $_POST['jokar_documents'] ) && is_array( $_POST['jokar_documents'] )
			? wp_unslash( $_POST['jokar_documents'] )
			: array();
		$clean = jokar_sanitize_home_documents( $raw );
		update_option( 'jokar_home_documents', $clean, false );
		delete_transient( jokar_home_static_html_cache_key() );
		$message = __( 'مدارک ذخیره شد.', 'jokar-tejarat' );
	}

	$documents = jokar_get_home_documents();
	if ( get_option( 'jokar_home_documents' ) === false ) {
		$documents = jokar_get_home_documents_defaults();
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'مدارک دانلود — صفحه اصلی', 'jokar-tejarat' ); ?></h1>
		<?php if ( $message ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $message ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'فایل PDF یا Word را از کتابخانه رسانه انتخاب کنید. اولین مدرک فعالِ «نمایش در صفحه اصلی» در خانه نشان داده می‌شود.', 'jokar-tejarat' ); ?></p>

		<form method="post" id="jokar-documents-form">
			<?php wp_nonce_field( 'jokar_save_home_documents' ); ?>
			<table class="widefat striped" id="jokar-documents-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'عنوان', 'jokar-tejarat' ); ?></th>
						<th><?php esc_html_e( 'توضیح کوتاه', 'jokar-tejarat' ); ?></th>
						<th><?php esc_html_e( 'فایل', 'jokar-tejarat' ); ?></th>
						<th><?php esc_html_e( 'صفحه اصلی', 'jokar-tejarat' ); ?></th>
						<th><?php esc_html_e( 'موبایل الزامی', 'jokar-tejarat' ); ?></th>
						<th><?php esc_html_e( 'فعال', 'jokar-tejarat' ); ?></th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $documents as $index => $doc ) : ?>
						<?php
						$file_id   = (int) ( $doc['file_id'] ?? 0 );
						$file_name = '';
						if ( $file_id > 0 ) {
							$file_name = basename( (string) get_attached_file( $file_id ) );
						}
						?>
						<tr class="jokar-doc-row">
							<td>
								<input type="hidden" name="jokar_documents[<?php echo (int) $index; ?>][id]" value="<?php echo esc_attr( $doc['id'] ?? '' ); ?>"/>
								<input type="text" class="regular-text" name="jokar_documents[<?php echo (int) $index; ?>][title]" value="<?php echo esc_attr( $doc['title'] ?? '' ); ?>"/>
							</td>
							<td>
								<textarea class="large-text" rows="2" name="jokar_documents[<?php echo (int) $index; ?>][lead]"><?php echo esc_textarea( $doc['lead'] ?? '' ); ?></textarea>
							</td>
							<td>
								<input type="hidden" class="jokar-doc-file-id" name="jokar_documents[<?php echo (int) $index; ?>][file_id]" value="<?php echo (int) $file_id; ?>"/>
								<button type="button" class="button jokar-doc-pick"><?php esc_html_e( 'انتخاب فایل', 'jokar-tejarat' ); ?></button>
								<button type="button" class="button jokar-doc-clear"><?php esc_html_e( 'حذف', 'jokar-tejarat' ); ?></button>
								<p class="description jokar-doc-file-name"><?php echo esc_html( $file_name ? $file_name : __( 'فایلی انتخاب نشده', 'jokar-tejarat' ) ); ?></p>
							</td>
							<td><label><input type="checkbox" name="jokar_documents[<?php echo (int) $index; ?>][show_on_home]" value="1" <?php checked( ! empty( $doc['show_on_home'] ) ); ?>/></label></td>
							<td><label><input type="checkbox" name="jokar_documents[<?php echo (int) $index; ?>][require_mobile]" value="1" <?php checked( ! empty( $doc['require_mobile'] ) ); ?>/></label></td>
							<td><label><input type="checkbox" name="jokar_documents[<?php echo (int) $index; ?>][active]" value="1" <?php checked( ! empty( $doc['active'] ) ); ?>/></label></td>
							<td><button type="button" class="button jokar-doc-remove"><?php esc_html_e( 'حذف ردیف', 'jokar-tejarat' ); ?></button></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p style="margin-top:1rem">
				<button type="button" class="button" id="jokar-doc-add"><?php esc_html_e( 'افزودن مدرک', 'jokar-tejarat' ); ?></button>
				<button type="submit" class="button button-primary" name="jokar_save_home_documents" value="1"><?php esc_html_e( 'ذخیره تغییرات', 'jokar-tejarat' ); ?></button>
			</p>
		</form>

		<script type="text/template" id="jokar-doc-row-template">
			<tr class="jokar-doc-row">
				<td>
					<input type="hidden" name="jokar_documents[{{index}}][id]" value="doc-{{index}}"/>
					<input type="text" class="regular-text" name="jokar_documents[{{index}}][title]" value=""/>
				</td>
				<td><textarea class="large-text" rows="2" name="jokar_documents[{{index}}][lead]"></textarea></td>
				<td>
					<input type="hidden" class="jokar-doc-file-id" name="jokar_documents[{{index}}][file_id]" value="0"/>
					<button type="button" class="button jokar-doc-pick"><?php esc_html_e( 'انتخاب فایل', 'jokar-tejarat' ); ?></button>
					<button type="button" class="button jokar-doc-clear"><?php esc_html_e( 'حذف', 'jokar-tejarat' ); ?></button>
					<p class="description jokar-doc-file-name"><?php esc_html_e( 'فایلی انتخاب نشده', 'jokar-tejarat' ); ?></p>
				</td>
				<td><label><input type="checkbox" name="jokar_documents[{{index}}][show_on_home]" value="1" checked/></label></td>
				<td><label><input type="checkbox" name="jokar_documents[{{index}}][require_mobile]" value="1" checked/></label></td>
				<td><label><input type="checkbox" name="jokar_documents[{{index}}][active]" value="1" checked/></label></td>
				<td><button type="button" class="button jokar-doc-remove"><?php esc_html_e( 'حذف ردیف', 'jokar-tejarat' ); ?></button></td>
			</tr>
		</script>
	</div>
	<?php
}

/**
 * Handle document download from home page form.
 */
function jokar_handle_home_document_download() {
	$redirect = home_url( '/' );
	$doc_id   = isset( $_POST['doc_id'] ) ? sanitize_key( wp_unslash( $_POST['doc_id'] ) ) : '';

	if (
		! isset( $_POST['jokar_download_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jokar_download_nonce'] ) ), 'jokar_download_document_' . $doc_id )
	) {
		wp_safe_redirect( add_query_arg( 'doc_error', '1', $redirect ) );
		exit;
	}

	$doc = jokar_get_home_document_by_id( $doc_id );
	if ( ! $doc || empty( $doc['active'] ) ) {
		wp_safe_redirect( add_query_arg( 'doc_error', '1', $redirect ) );
		exit;
	}

	$mobile = isset( $_POST['mobile'] ) ? sanitize_text_field( wp_unslash( $_POST['mobile'] ) ) : '';
	if ( ! empty( $doc['require_mobile'] ) && '' === $mobile ) {
		wp_safe_redirect( add_query_arg( 'doc_error', 'mobile', $redirect . '#home-doc-title' ) );
		exit;
	}

	$file_url = jokar_get_home_document_file_url( $doc );
	if ( '' === $file_url ) {
		wp_safe_redirect( add_query_arg( 'doc_error', 'file', $redirect . '#home-doc-title' ) );
		exit;
	}

	if ( '' !== $mobile ) {
		/**
		 * Fires when a visitor requests a home document download.
		 *
		 * @param string               $mobile Mobile number.
		 * @param array<string, mixed> $doc    Document row.
		 */
		do_action( 'jokar_home_document_download', $mobile, $doc );
	}

	wp_safe_redirect( $file_url );
	exit;
}
add_action( 'admin_post_nopriv_jokar_download_document', 'jokar_handle_home_document_download' );
add_action( 'admin_post_jokar_download_document', 'jokar_handle_home_document_download' );
