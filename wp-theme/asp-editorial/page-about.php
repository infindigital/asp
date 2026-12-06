<?php
/**
 * About page — used automatically for a Page with the slug "about".
 *
 * If the page has editor content, that content is shown (styled). If it is
 * empty, the built-in biography below is rendered so the About page works out
 * of the box. Its images and text are editable under Appearance → Customize →
 * About Page. The right column reuses the shared editorial sidebar.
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
			<span class="font-label text-label-md text-primary"><?php the_title(); ?></span>
		</nav>
		<div class="flex flex-col gap-gutter-xs max-w-2xl">
			<h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface"><?php the_title(); ?></h1>
			<p class="font-body text-body-md text-on-surface-variant text-pretty"><?php echo esc_html( asp_about_text( 'asp_about_subtitle' ) ); ?></p>
		</div>
	</div>
</section>

<main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-gutter-xl">
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

		<article class="lg:col-span-8 flex flex-col gap-gutter-lg">
			<?php
			while ( have_posts() ) :
				the_post();

				if ( has_post_thumbnail() ) :
					?>
					<figure class="rounded-xl overflow-hidden border border-outline-variant">
						<?php the_post_thumbnail( 'post-thumbnail', array( 'class' => 'w-full h-auto object-cover' ) ); ?>
					</figure>
					<?php
				endif;

				$has_content = trim( wp_strip_all_tags( get_the_content() ) ) !== '';

				if ( $has_content ) :
					?>
					<div class="asp-entry-content max-w-none"><?php the_content(); ?></div>
					<?php
				else :
					// Built-in biography — editable under Appearance → Customize → About Page.
					if ( ! has_post_thumbnail() ) :
						?>
						<figure class="flex flex-col gap-gutter-sm">
							<img src="<?php echo esc_url( asp_about_image( 'asp_about_lead_image', 'lecture' ) ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" class="w-full h-auto aspect-[16/8] object-cover rounded-xl border border-outline-variant">
						</figure>
						<?php
					endif;
					?>

					<p class="font-body text-body-lg text-on-surface text-pretty">
						<?php echo wp_kses_post( asp_about_text( 'asp_about_intro' ) ); ?>
					</p>

					<section class="flex flex-col gap-gutter-md pt-gutter-md">
						<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface"><?php esc_html_e( 'Career', 'asp-editorial' ); ?></h2>

						<p class="font-body text-body-lg text-on-surface text-pretty">
							<?php echo wp_kses_post( asp_about_text( 'asp_about_career_p1' ) ); ?>
						</p>

						<div class="flex flex-col sm:flex-row gap-gutter-lg items-start pt-gutter-xs">
							<img src="<?php echo esc_url( asp_about_image( 'asp_about_career_image', 'avatar' ) ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" class="w-full sm:w-64 h-48 object-cover rounded-lg border border-outline-variant shrink-0">
							<p class="font-body text-body-md text-on-surface-variant text-pretty flex-1">
								<?php echo wp_kses_post( asp_about_text( 'asp_about_career_p2' ) ); ?>
							</p>
						</div>

						<p class="font-body text-body-md text-on-surface-variant text-pretty">
							<?php echo wp_kses_post( asp_about_text( 'asp_about_quran' ) ); ?>
						</p>

						<p class="font-body text-body-md text-on-surface-variant text-pretty">
							<?php echo wp_kses_post( asp_about_text( 'asp_about_langs_intro' ) ); ?>
						</p>
					</section>

					<section class="flex flex-col gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
						<h3 class="font-headline text-headline-sm text-on-surface"><?php esc_html_e( 'Languages', 'asp-editorial' ); ?></h3>
						<div class="flex flex-wrap gap-gutter-sm">
							<?php
							$fluent = asp_about_list( 'asp_about_fluent' );
							$other  = asp_about_list( 'asp_about_other' );
							foreach ( $fluent as $lang ) {
								echo '<span class="px-gutter-md py-gutter-xs rounded-full bg-surface-container-low text-primary font-label text-label-md">' . esc_html( $lang ) . '</span>';
							}
							foreach ( $other as $lang ) {
								echo '<span class="px-gutter-md py-gutter-xs rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface-variant font-label text-label-md">' . esc_html( $lang ) . '</span>';
							}
							?>
						</div>
					</section>
					<?php
				endif;

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</article>

		<?php get_sidebar(); ?>
	</div>
</main>

<?php
get_footer();
