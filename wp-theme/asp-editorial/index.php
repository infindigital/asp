<?php
/**
 * Main index / blog posts page fallback.
 *
 * @package ASP_Editorial
 */

get_header();
?>

<section class="bg-surface-container-low border-b border-outline-variant">
	<div class="max-w-7xl mx-auto px-page-margin py-gutter-xl flex flex-col gap-gutter-xs">
		<h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} else {
				esc_html_e( 'Latest Posts', 'asp-editorial' );
			}
			?>
		</h1>
		<p class="font-body text-body-md text-on-surface-variant text-pretty"><?php bloginfo( 'description' ); ?></p>
	</div>
</section>

<main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-gutter-xl">
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

		<section class="lg:col-span-8 flex flex-col gap-gutter-lg">
			<?php if ( have_posts() ) : ?>
				<div id="asp-category-feed" class="flex flex-col gap-gutter-lg">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'list' );
					endwhile;
					?>
				</div>

				<nav class="flex items-center justify-between pt-gutter-md border-t border-outline-variant" aria-label="<?php esc_attr_e( 'Posts navigation', 'asp-editorial' ); ?>">
					<?php
					echo wp_kses_post( get_previous_posts_link( __( '← Newer', 'asp-editorial' ) ) );
					echo '<span></span>';
					echo wp_kses_post( get_next_posts_link( __( 'Older →', 'asp-editorial' ) ) );
					?>
				</nav>
			<?php else : ?>
				<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-xl flex flex-col gap-gutter-md">
					<h2 class="font-headline text-headline-md text-on-surface"><?php esc_html_e( 'Nothing published yet', 'asp-editorial' ); ?></h2>
					<p class="font-body text-body-md text-on-surface-variant"><?php esc_html_e( 'Create your first post from the WordPress dashboard to see it appear here.', 'asp-editorial' ); ?></p>
					<?php get_search_form(); ?>
				</div>
			<?php endif; ?>
		</section>

		<?php get_sidebar(); ?>
	</div>
</main>

<?php
get_footer();
