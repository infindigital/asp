<?php
/**
 * Single post.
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
				asp_register_post_view( get_the_ID() );
				?>
				<article <?php post_class( 'flex flex-col gap-gutter-lg' ); ?>>

					<header class="flex flex-col gap-gutter-md">
						<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'asp-editorial' ); ?>" class="flex items-center gap-gutter-xs text-on-surface-variant">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-primary transition-colors duration-state"><span class="font-label text-label-md"><?php esc_html_e( 'Home', 'asp-editorial' ); ?></span></a>
							<?php $cats = get_the_category(); if ( ! empty( $cats ) ) : ?>
								<span class="material-symbols-outlined text-label-md" aria-hidden="true">chevron_right</span>
								<a href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>" class="hover:text-primary transition-colors duration-state"><span class="font-label text-label-md"><?php echo esc_html( $cats[0]->name ); ?></span></a>
							<?php endif; ?>
						</nav>

						<div class="flex items-center gap-gutter-sm">
							<span class="px-gutter-sm py-gutter-xs rounded-full bg-surface-container-low text-primary font-label text-label-md"><?php echo esc_html( asp_language_label() ); ?></span>
							<span class="font-label text-label-md text-on-surface-variant tabular-nums"><?php echo esc_html( get_the_date() ); ?></span>
							<span class="text-outline" aria-hidden="true">·</span>
							<span class="font-label text-label-md text-on-surface-variant"><?php echo esc_html( asp_reading_time() ); ?></span>
						</div>

						<h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance"><?php the_title(); ?></h1>

						<div class="flex items-center gap-gutter-sm">
							<img src="<?php echo esc_url( asp_author_avatar_url( 56 ) ); ?>" alt="<?php echo esc_attr( get_the_author() ); ?>" class="w-9 h-9 rounded-full object-cover border border-outline-variant">
							<span class="font-label text-label-lg text-on-surface"><?php the_author(); ?></span>
						</div>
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

					<footer class="flex flex-col gap-gutter-md pt-gutter-md border-t border-outline-variant">
						<?php if ( has_tag() ) : ?>
							<div class="flex flex-wrap items-center gap-gutter-sm">
								<?php
								$tags = get_the_tags();
								foreach ( (array) $tags as $tag ) :
									?>
									<a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>" class="px-gutter-sm py-gutter-xs rounded-full bg-surface-container text-on-surface-variant hover:text-primary font-label text-label-md transition-colors duration-state">#<?php echo esc_html( $tag->name ); ?></a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<nav class="flex items-center justify-between gap-gutter-md" aria-label="<?php esc_attr_e( 'Post navigation', 'asp-editorial' ); ?>">
							<div class="flex-1"><?php previous_post_link( '%link', '<span class="material-symbols-outlined text-label-lg align-middle" aria-hidden="true">arrow_back</span> %title' ); ?></div>
							<div class="flex-1 text-right"><?php next_post_link( '%link', '%title <span class="material-symbols-outlined text-label-lg align-middle" aria-hidden="true">arrow_forward</span>' ); ?></div>
						</nav>
					</footer>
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
