<?php
/**
 * Archive results fragment (toolbar, tags, grid, pagination).
 *
 * @package Jokar_Tejarat
 *
 * @var array<string, mixed> $args Template arguments (WP 6.9+).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$query         = isset( $args['query'] ) && is_array( $args['query'] ) ? $args['query'] : array();
$products      = isset( $query['products'] ) ? $query['products'] : array();
$total         = isset( $query['total'] ) ? (int) $query['total'] : 0;
$total_pages   = isset( $query['pages'] ) ? (int) $query['pages'] : 0;
$current_page  = isset( $query['page'] ) ? max( 1, (int) $query['page'] ) : 1;
$shown         = count( $products );
$state         = jokar_archive_get_filter_state();
$filter_config = jokar_archive_filter_config();
$has_filters   = jokar_archive_has_active_filters( $state );
?>
<div class="archive-live__toolbar archive-toolbar">
	<p class="archive-toolbar__count text-body-main">
		<?php if ( $shown > 0 ) : ?>
			<?php
			printf(
				/* translators: 1: count on page, 2: total results */
				wp_kses_post( __( '<strong class="archive-toolbar__strong">%1$s</strong> قلم در این صفحه — مجموع <strong class="archive-toolbar__strong">%2$s</strong> آگهی فعال', 'jokar-tejarat' ) ),
				esc_html( number_format_i18n( $shown ) ),
				esc_html( number_format_i18n( $total ) )
			);
			?>
		<?php else : ?>
			<?php esc_html_e( 'موردی با این فیلترها یافت نشد.', 'jokar-tejarat' ); ?>
		<?php endif; ?>
	</p>
</div>

<?php if ( $has_filters ) : ?>
	<div class="archive-live__tags archive-tags" aria-label="<?php esc_attr_e( 'فیلترهای فعال', 'jokar-tejarat' ); ?>">
		<?php foreach ( $filter_config as $filter ) : ?>
			<?php
			$param  = $filter['param'];
			$active = isset( $state[ $param ] ) ? $state[ $param ] : array();

			if ( empty( $active ) ) {
				continue;
			}

			foreach ( $active as $term_slug ) :
				$label         = jokar_archive_get_term_label( $filter['attribute'], $term_slug );
				$remove_values = array_values( array_diff( $active, array( $term_slug ) ) );
				?>
			<span class="archive-tag">
				<?php echo esc_html( $label ); ?>
				<a class="archive-tag__remove" href="<?php echo esc_url( jokar_archive_build_url( array( $param => $remove_values, 'paged' => 1 ) ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'حذف فیلتر %s', 'jokar-tejarat' ), $label ) ); ?>">
					<span class="material-symbols-outlined material-symbols-outlined--sm" aria-hidden="true">close</span>
				</a>
			</span>
				<?php
			endforeach;
		endforeach; ?>

		<a class="archive-tag archive-tag--clear" href="<?php echo esc_url( jokar_archive_clear_filters_url() ); ?>"><?php esc_html_e( 'پاک کردن همه', 'jokar-tejarat' ); ?></a>
	</div>
<?php endif; ?>

<div class="archive-live__results">
	<?php if ( ! empty( $products ) ) : ?>
		<div class="archive-grid archive-grid--inv">
			<?php
			jokar_archive_warm_product_caches( $products );
			foreach ( $products as $product ) {
				$card = jokar_truck_get_card_data( $product );
				if ( ! $card ) {
					continue;
				}
				get_template_part(
					'template-parts/woocommerce/inventory-card',
					null,
					array( 'card' => $card )
				);
			}
			?>
		</div>

		<?php
		get_template_part(
			'template-parts/archive/pagination',
			null,
			array(
				'current' => $current_page,
				'total'   => $total_pages,
			)
		);
		?>
	<?php else : ?>
		<div class="archive-empty">
			<p class="archive-empty__text text-body-main"><?php esc_html_e( 'در حال حاضر کشنده‌ای با این مشخصات ثبت نشده است. فیلترها را تغییر دهید یا با کارشناس تماس بگیرید.', 'jokar-tejarat' ); ?></p>
			<a class="btn btn--gold" href="<?php echo esc_url( jokar_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'مشاوره رایگان', 'jokar-tejarat' ); ?></a>
		</div>
	<?php endif; ?>
</div>
