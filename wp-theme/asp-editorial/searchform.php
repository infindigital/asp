<?php
/**
 * Search form.
 *
 * @package ASP_Editorial
 */
?>
<form role="search" method="get" class="flex items-center gap-gutter-sm" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="flex-1">
		<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'asp-editorial' ); ?></span>
		<input type="search" class="w-full px-gutter-md py-gutter-sm rounded-full border border-outline-variant bg-surface-container-lowest text-on-surface font-body text-body-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" placeholder="<?php esc_attr_e( 'Search articles…', 'asp-editorial' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
	</label>
	<button type="submit" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-primary text-on-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state cursor-pointer">
		<span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
		<span class="screen-reader-text"><?php esc_html_e( 'Search', 'asp-editorial' ); ?></span>
	</button>
</form>
