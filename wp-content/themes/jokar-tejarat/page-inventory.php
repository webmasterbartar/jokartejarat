<?php
/**
 * Inventory archive page (/inventory/).
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$jokar_nav_current = 'archive';

get_header();

$current_page    = jokar_archive_current_page();
$query           = jokar_archive_query_products( $current_page );
$active_type     = jokar_archive_get_active_type();
$inventory_types  = jokar_archive_get_inventory_types();
?>
<main class="archive-page">
	<input class="archive-filter-drawer__state" type="checkbox" id="archive-filter-drawer" aria-hidden="true"/>
	<label class="archive-filter-drawer__backdrop" for="archive-filter-drawer" aria-hidden="true"></label>
	<label class="archive-filter-fab" for="archive-filter-drawer">
		<span class="material-symbols-outlined archive-filter-fab__icon" aria-hidden="true">tune</span>
		<span class="archive-filter-fab__label"><?php esc_html_e( 'فیلترها', 'jokar-tejarat' ); ?></span>
	</label>

	<div class="archive-layout">
		<?php get_template_part( 'template-parts/archive/filters' ); ?>

		<div class="archive-main">
			<header class="archive-intro">
				<h1 class="archive-intro__title text-display-hero"><?php esc_html_e( 'موجودی کامیون‌های وارداتی', 'jokar-tejarat' ); ?></h1>
				<p class="archive-intro__lead text-body-main">
					<?php esc_html_e( 'لیست به‌روز کشنده‌های اروپایی در ناوگان جوکار تجارت؛ فیلتر و مقایسه بر اساس برند، وضعیت فنی و مرحله واردات.', 'jokar-tejarat' ); ?>
				</p>
			</header>


			<div class="archive-tabs" role="tablist" aria-label="<?php esc_attr_e( 'نوع موجودی', 'jokar-tejarat' ); ?>">
				<?php foreach ( $inventory_types as $type_slug => $type_config ) : ?>
					<?php
					$is_active = ( $type_slug === $active_type );
					$tab_url   = jokar_archive_build_url(
						array(
							'type'  => $type_slug,
							'paged' => 1,
						)
					);
					?>
					<a
						class="archive-tabs__btn<?php echo $is_active ? ' archive-tabs__btn--active' : ''; ?>"
						role="tab"
						aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
						<?php echo $is_active ? 'aria-current="page"' : ''; ?>
						href="<?php echo esc_url( $tab_url ); ?>"
					><?php echo esc_html( $type_config['label'] ); ?></a>
				<?php endforeach; ?>
			</div>

			<div
				id="archive-live"
				class="archive-live"
				aria-live="polite"
				aria-busy="false"
			>
				<?php
				get_template_part(
					'template-parts/archive/live-region',
					null,
					array(
						'query' => $query,
					)
				);
				?>
			</div>
		</div>
	</div>
</main>
<?php
get_footer();
