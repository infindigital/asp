<?php
/**
 * 404 — not found.
 *
 * @package ASP_Editorial
 */

get_header();
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-section flex items-center justify-center">
	<div class="max-w-xl w-full bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-xl flex flex-col items-center text-center gap-gutter-md">
		<span class="material-symbols-outlined text-display-lg text-primary" aria-hidden="true">sentiment_dissatisfied</span>
		<h1 class="font-display text-headline-lg text-on-surface"><?php esc_html_e( '404 — Page not found', 'asp-editorial' ); ?></h1>
		<p class="font-body text-body-md text-on-surface-variant"><?php esc_html_e( 'The page you were looking for could not be found. Try a search, or head back home.', 'asp-editorial' ); ?></p>
		<div class="w-full max-w-md"><?php get_search_form(); ?></div>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded-full bg-primary text-on-primary hover:bg-primary-container transition-colors duration-state"><span class="material-symbols-outlined text-title-md" aria-hidden="true">home</span><span class="font-label text-label-lg"><?php esc_html_e( 'Back to Home', 'asp-editorial' ); ?></span></a>
	</div>
</main>

<?php
get_footer();
