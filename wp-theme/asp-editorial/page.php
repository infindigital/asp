<?php
/**
 * Single page.
 *
 * @package ASP_Editorial
 */

get_header();
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-gutter-xl">
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

		<div class="lg:col-span-8 flex flex-col gap-gutter-lg">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'flex flex-col gap-gutter-lg' ); ?>>
					<header class="flex flex-col gap-gutter-sm border-b border-outline-variant pb-gutter-md">
						<h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance"><?php the_title(); ?></h1>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="rounded-xl overflow-hidden border border-outline-variant">
							<?php the_post_thumbnail( 'post-thumbnail', array( 'class' => 'w-full h-auto object-cover' ) ); ?>
						</figure>
					<?php endif; ?>

					<div class="asp-entry-content max-w-none">
						<?php
						the_content();
						wp_link_pages( array(
							'before' => '<div class="font-label text-label-md text-on-surface-variant pt-gutter-md">' . esc_html__( 'Pages:', 'asp-editorial' ),
							'after'  => '</div>',
						) );
						?>
					</div>
				</article>

				<?php
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;
				?>
			<?php endwhile; ?>
		</div>

		<?php get_sidebar(); ?>
	</div>
</main>

<?php
get_footer();
