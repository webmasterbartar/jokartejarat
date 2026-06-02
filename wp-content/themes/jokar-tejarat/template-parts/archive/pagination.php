<?php
/**
 * Archive pagination.
 *
 * @package Jokar_Tejarat
 *
 * @var array<string, mixed> $args Template arguments (WP 6.9+).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current = isset( $args['current'] ) ? max( 1, (int) $args['current'] ) : 1;
$total   = isset( $args['total'] ) ? max( 0, (int) $args['total'] ) : 0;

if ( $total < 2 ) {
	return;
}

$window = 2;
$start  = max( 1, $current - $window );
$end    = min( $total, $current + $window );
?>
<nav class="archive-pagination" aria-label="<?php esc_attr_e( 'صفحه‌بندی نتایج', 'jokar-tejarat' ); ?>">
	<?php if ( $current > 1 ) : ?>
		<a class="archive-pagination__btn" href="<?php echo esc_url( jokar_archive_build_url( array( 'paged' => $current - 1 ) ) ); ?>" aria-label="<?php esc_attr_e( 'صفحه قبلی', 'jokar-tejarat' ); ?>">
			<span class="material-symbols-outlined material-symbols-outlined--sm" aria-hidden="true">chevron_left</span>
		</a>
	<?php endif; ?>

	<?php if ( $start > 1 ) : ?>
		<a class="archive-pagination__btn" href="<?php echo esc_url( jokar_archive_build_url( array( 'paged' => 1 ) ) ); ?>"><?php echo esc_html( number_format_i18n( 1 ) ); ?></a>
		<?php if ( $start > 2 ) : ?>
			<span class="archive-pagination__ellipsis" aria-hidden="true">...</span>
		<?php endif; ?>
	<?php endif; ?>

	<?php for ( $i = $start; $i <= $end; $i++ ) : ?>
		<?php if ( $i === $current ) : ?>
			<span class="archive-pagination__btn archive-pagination__btn--current" aria-current="page"><?php echo esc_html( number_format_i18n( $i ) ); ?></span>
		<?php else : ?>
			<a class="archive-pagination__btn" href="<?php echo esc_url( jokar_archive_build_url( array( 'paged' => $i ) ) ); ?>"><?php echo esc_html( number_format_i18n( $i ) ); ?></a>
		<?php endif; ?>
	<?php endfor; ?>

	<?php if ( $end < $total ) : ?>
		<?php if ( $end < $total - 1 ) : ?>
			<span class="archive-pagination__ellipsis" aria-hidden="true">...</span>
		<?php endif; ?>
		<a class="archive-pagination__btn" href="<?php echo esc_url( jokar_archive_build_url( array( 'paged' => $total ) ) ); ?>"><?php echo esc_html( number_format_i18n( $total ) ); ?></a>
	<?php endif; ?>

	<?php if ( $current < $total ) : ?>
		<a class="archive-pagination__btn" href="<?php echo esc_url( jokar_archive_build_url( array( 'paged' => $current + 1 ) ) ); ?>" aria-label="<?php esc_attr_e( 'صفحه بعد', 'jokar-tejarat' ); ?>">
			<span class="material-symbols-outlined material-symbols-outlined--sm" aria-hidden="true">chevron_right</span>
		</a>
	<?php endif; ?>
</nav>
