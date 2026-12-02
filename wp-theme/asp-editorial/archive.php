<?php
/**
 * Archive — category, tag, author, date (styled as the Articles category page).
 *
 * @package ASP_Editorial
 */

get_header();
?>

<section class="bg-surface-container-low border-b border-outline-variant">
	<div class="max-w-7xl mx-auto px-page-margin py-gutter-xl flex flex-col gap-gutter-md">
		<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'asp-editorial' ); ?>" class="flex items-center gap-gutter-xs text-on-surface-variant">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-primary transition-colors duration-state"><span class="font-label text-label-md"><?php esc_html_e( 'Home', 'asp-editorial' ); ?></span></a>
			<span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
			<span class="font-label text-label-md text-primary"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></span>
		</nav>

		<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
			<div class="flex flex-col gap-gutter-xs max-w-2xl">
				<h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface"><?php the_archive_title(); ?></h1>
				<?php $desc = get_the_archive_description(); ?>
				<p class="font-body text-body-md text-on-surface-variant text-pretty"><?php echo $desc ? wp_kses_post( $desc ) : esc_html__( 'Essays, interviews, and bilingual commentary on journalism, civic life, and Quranic thought.', 'asp-editorial' ); ?></p>
			</div>

			<div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="<?php esc_attr_e( 'Filter articles by language', 'asp-editorial' ); ?>">
				<button type="button" data-filter="all" aria-pressed="true" class="px-gutter-md py-gutter-xs rounded-full bg-primary text-on-primary transition-colors duration-state cursor-pointer"><span class="font-label text-label-md"><?php esc_html_e( 'All', 'asp-editorial' ); ?></span></button>
				<button type="button" data-filter="kannada" aria-pressed="false" class="px-gutter-md py-gutter-xs rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary transition-colors duration-state cursor-pointer"><span class="font-label text-label-md"><?php esc_html_e( 'Kannada', 'asp-editorial' ); ?></span></button>
				<button type="button" data-filter="english" aria-pressed="false" class="px-gutter-md py-gutter-xs rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary transition-colors duration-state cursor-pointer"><span class="font-label text-label-md"><?php esc_html_e( 'English', 'asp-editorial' ); ?></span></button>
			</div>
		</div>
	</div>
</section>

<main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-gutter-xl">
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

		<section aria-label="<?php esc_attr_e( 'Articles archive', 'asp-editorial' ); ?>" class="lg:col-span-8 flex flex-col gap-gutter-lg">
			<div class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
				<span class="font-label text-label-md text-on-surface-variant tabular-nums">
					<?php
					/* translators: %s: number of articles. */
					printf( esc_html__( 'Showing %s articles', 'asp-editorial' ), '<span id="asp-article-count">' . esc_html( $GLOBALS['wp_query']->post_count ) . '</span>' );
					?>
				</span>
				<span class="font-label text-label-md text-on-surface-variant"><?php esc_html_e( 'Sorted by Newest', 'asp-editorial' ); ?></span>
			</div>

			<?php if ( have_posts() ) : ?>
				<div id="asp-category-feed" class="flex flex-col gap-gutter-lg">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'list' );
					endwhile;
					?>
					<p id="asp-no-results" hidden class="font-body text-body-md text-on-surface-variant py-gutter-xl text-center"><?php esc_html_e( 'No articles in this language yet.', 'asp-editorial' ); ?></p>
				</div>

				<nav class="flex items-center justify-between pt-gutter-md border-t border-outline-variant" aria-label="<?php esc_attr_e( 'Posts navigation', 'asp-editorial' ); ?>">
					<?php
					echo wp_kses_post( get_previous_posts_link( __( '← Newer', 'asp-editorial' ) ) );
					echo '<span></span>';
					echo wp_kses_post( get_next_posts_link( __( 'Older →', 'asp-editorial' ) ) );
					?>
				</nav>
			<?php else : ?>
				<p class="font-body text-body-md text-on-surface-variant py-gutter-xl"><?php esc_html_e( 'Nothing here yet.', 'asp-editorial' ); ?></p>
			<?php endif; ?>
		</section>

		<?php get_sidebar(); ?>
	</div>
</main>

<?php
get_footer();
