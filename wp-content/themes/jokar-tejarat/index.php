<?php
/**
 * Default template fallback.
 *
 * @package Jokar_Tejarat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="shell-main">
	<div class="shell-hero shell-hero--accent">
		<div class="shell-hero__inner">
			<h1 class="shell-hero__title"><?php the_title(); ?></h1>
		</div>
	</div>
	<div class="shell-main" style="max-width:var(--max-content);margin:0 auto;padding:2rem 1rem">
		<?php
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				the_content();
			}
		}
		?>
	</div>
</main>
<?php
get_footer();
