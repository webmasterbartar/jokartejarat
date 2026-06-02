<?php
/**
 * Archive sidebar filters (WooCommerce product attributes).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$state       = jokar_archive_get_filter_state();
$archive_url = jokar_page_url( 'archive' );
$visible     = jokar_archive_get_filter_sidebar_groups();
?>
<aside class="archive-filters" aria-label="<?php esc_attr_e( 'فیلترهای موجودی', 'jokar-tejarat' ); ?>">
	<form class="archive-filters__sheet" method="get" action="<?php echo esc_url( $archive_url ); ?>" data-archive-live-form>
		<input type="hidden" name="type" value="<?php echo esc_attr( jokar_archive_get_active_type() ); ?>"/>
		<div class="archive-filters__mobile-head">
			<h3 class="archive-filters__mobile-title text-headline-section"><?php esc_html_e( 'فیلترها', 'jokar-tejarat' ); ?></h3>
			<label class="archive-filters__close" for="archive-filter-drawer">
				<span class="visually-hidden"><?php esc_html_e( 'بستن فیلترها', 'jokar-tejarat' ); ?></span>
				<span class="material-symbols-outlined" aria-hidden="true">close</span>
			</label>
		</div>

		<div class="archive-filters__card">
			<div class="archive-filters__head archive-filters__head--desktop">
				<h3 id="archive-filters-heading" class="archive-filters__title text-headline-section"><?php esc_html_e( 'فیلترها', 'jokar-tejarat' ); ?></h3>
				<span class="material-symbols-outlined archive-filters__icon" aria-hidden="true">tune</span>
			</div>

			<div class="archive-filters__accordions">
				<?php
				foreach ( $visible as $index => $group ) :
					$filter    = $group['config'];
					$terms     = $group['terms'];
					$param     = $filter['param'];
					$active  = isset( $state[ $param ] ) ? $state[ $param ] : array();
					$is_open = 0 === $index || ! empty( $active );
					$panel_id  = 'archive-filter-panel-' . sanitize_html_class( $param );
					?>
					<details class="archive-filters__accordion"<?php echo $is_open ? ' open' : ''; ?>>
						<summary class="archive-filters__summary text-body-bold" aria-controls="<?php echo esc_attr( $panel_id ); ?>">
							<span class="archive-filters__summary-label"><?php echo esc_html( $filter['label'] ); ?></span>
							<?php if ( ! empty( $active ) ) : ?>
								<span class="archive-filters__summary-count"><?php echo esc_html( number_format_i18n( count( $active ) ) ); ?></span>
							<?php endif; ?>
							<span class="material-symbols-outlined archive-filters__chevron" aria-hidden="true">expand_more</span>
						</summary>
						<div class="archive-filters__panel" id="<?php echo esc_attr( $panel_id ); ?>">
							<div class="archive-filters__list">
								<?php foreach ( $terms as $term ) : ?>
									<label class="archive-filter-row">
										<input
											class="archive-filter-row__check"
											type="checkbox"
											name="<?php echo esc_attr( $param ); ?>[]"
											value="<?php echo esc_attr( $term->slug ); ?>"
											<?php checked( in_array( $term->slug, $active, true ) ); ?>
										/>
										<span class="archive-filter-row__text"><?php echo esc_html( $term->name ); ?></span>
									</label>
								<?php endforeach; ?>
							</div>
						</div>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</form>
</aside>
