<?php
/**
 * Front page — the editorial home.
 *
 * Renders real posts in the magazine layout and falls back to curated demo
 * content for any section that has no posts yet, so a fresh install still
 * looks complete. Assign a static Home page under Settings → Reading, or keep
 * the latest-posts home; either way WordPress uses this template for the front.
 *
 * @package ASP_Editorial
 */

get_header();
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-gutter-xl flex flex-col gap-section">

	<!-- Hero + digest -->
	<section aria-label="<?php esc_attr_e( 'Featured story and digest', 'asp-editorial' ); ?>" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-stretch">

		<?php
		$sticky    = get_option( 'sticky_posts' );
		$hero_args = array( 'posts_per_page' => 1, 'ignore_sticky_posts' => 0, 'no_found_rows' => true );
		if ( ! empty( $sticky ) ) {
			$hero_args['post__in'] = $sticky;
		}
		$hero_q = new WP_Query( $hero_args );
		if ( $hero_q->have_posts() ) :
			while ( $hero_q->have_posts() ) : $hero_q->the_post();
				?>
				<article class="lg:col-span-8 relative rounded-xl overflow-hidden border border-outline-variant min-h-96 flex flex-col justify-end group">
					<?php asp_card_image( 'absolute inset-0 w-full h-full object-cover transition-transform duration-enter group-hover:scale-105', 'hero', 'post-thumbnail' ); ?>
					<div class="absolute inset-0 bg-gradient-to-t from-on-surface via-on-surface/85 to-on-surface/40"></div>
					<div class="relative z-10 p-gutter-xl flex flex-col gap-gutter-md max-w-2xl">
						<div class="flex items-center gap-gutter-sm">
							<span role="status" class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-primary text-on-primary"><span class="font-label text-label-md"><?php echo ! empty( $sticky ) ? esc_html__( 'Featured', 'asp-editorial' ) : esc_html__( 'Latest', 'asp-editorial' ); ?></span></span>
							<span class="font-label text-label-md text-inverse-on-surface tabular-nums"><?php echo esc_html( asp_reading_time() ); ?></span>
						</div>
						<h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-primary text-balance"><a href="<?php the_permalink(); ?>" class="hover:underline"><?php the_title(); ?></a></h1>
						<p class="font-body text-body-md text-inverse-on-surface text-pretty"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
						<div class="flex flex-wrap items-center justify-between gap-gutter-md pt-gutter-sm">
							<div class="flex items-center gap-gutter-sm">
								<img src="<?php echo esc_url( asp_author_avatar_url( 48 ) ); ?>" alt="<?php echo esc_attr( get_the_author() ); ?>" class="w-8 h-8 rounded-full object-cover border border-outline-variant">
								<span class="font-label text-label-md text-inverse-on-surface"><?php the_author(); ?></span>
								<span class="text-outline" aria-hidden="true">·</span>
								<span class="font-label text-label-md text-inverse-on-surface tabular-nums"><?php echo esc_html( get_the_date() ); ?></span>
							</div>
							<a href="<?php the_permalink(); ?>" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm rounded-full bg-primary text-on-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state"><span class="font-label text-label-lg"><?php esc_html_e( 'Read Article', 'asp-editorial' ); ?></span></a>
						</div>
					</div>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
		else :
			// Demo hero.
			?>
			<article class="lg:col-span-8 relative rounded-xl overflow-hidden border border-outline-variant min-h-96 flex flex-col justify-end">
				<img src="<?php echo esc_url( asp_demo_img( 'hero' ) ); ?>" alt="" class="absolute inset-0 w-full h-full object-cover">
				<div class="absolute inset-0 bg-gradient-to-t from-on-surface via-on-surface/85 to-on-surface/40"></div>
				<div class="relative z-10 p-gutter-xl flex flex-col gap-gutter-md max-w-2xl">
					<span role="status" class="self-start inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-primary text-on-primary"><span class="font-label text-label-md"><?php esc_html_e( 'Featured Interview', 'asp-editorial' ); ?></span></span>
					<h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-primary text-balance"><?php esc_html_e( 'The Muslim Kannadiga — An Interview of Abdussalam Puthige', 'asp-editorial' ); ?></h1>
					<p class="font-body text-body-md text-inverse-on-surface text-pretty"><?php esc_html_e( 'Publish your first post to replace this featured story. Reflections on building independent Kannada journalism, civic dialogue in coastal Karnataka, and bridging communities through the written word.', 'asp-editorial' ); ?></p>
				</div>
			</article>
			<?php
		endif;
		?>

		<!-- Digest sidebar: Popular / Recent -->
		<aside class="lg:col-span-4 bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg flex flex-col justify-between">
			<div class="flex flex-col gap-gutter-md h-full">
				<div role="tablist" aria-label="<?php esc_attr_e( 'Editorial digest', 'asp-editorial' ); ?>" class="grid grid-cols-2 p-gutter-xs rounded-full bg-surface-container-low border border-outline-variant">
					<button role="tab" id="tab-popular" aria-selected="true" aria-controls="panel-popular" tabindex="0" class="py-gutter-sm px-gutter-md rounded-full bg-primary text-on-primary transition-colors duration-state cursor-pointer"><span class="font-label text-label-lg"><?php esc_html_e( 'Popular', 'asp-editorial' ); ?></span></button>
					<button role="tab" id="tab-recent" aria-selected="false" aria-controls="panel-recent" tabindex="-1" class="py-gutter-sm px-gutter-md rounded-full text-on-surface-variant hover:text-on-surface transition-colors duration-state cursor-pointer"><span class="font-label text-label-lg"><?php esc_html_e( 'Recent', 'asp-editorial' ); ?></span></button>
				</div>

				<?php
				/**
				 * Render a digest list from a query.
				 */
				$render_digest = function ( $query, $demo_key ) {
					if ( $query->have_posts() ) :
						while ( $query->have_posts() ) : $query->the_post();
							?>
							<a href="<?php the_permalink(); ?>" class="py-gutter-md first:pt-0 last:pb-0 flex items-start gap-gutter-md group">
								<?php asp_card_image( 'w-16 h-16 rounded-md object-cover shrink-0 border border-outline-variant', $demo_key, 'asp-thumb' ); ?>
								<div class="flex flex-col gap-gutter-xs">
									<h3 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors duration-state"><?php the_title(); ?></h3>
									<span class="font-label text-label-md text-on-surface-variant tabular-nums"><?php echo esc_html( get_the_date() ); ?></span>
								</div>
							</a>
							<?php
						endwhile;
						wp_reset_postdata();
					else :
						echo '<p class="font-body text-body-sm text-on-surface-variant py-gutter-md">' . esc_html__( 'No posts yet.', 'asp-editorial' ) . '</p>';
					endif;
				};
				$popular_q = new WP_Query( array( 'posts_per_page' => 4, 'orderby' => 'comment_count', 'order' => 'DESC', 'ignore_sticky_posts' => 1, 'no_found_rows' => true ) );
				$recent_q  = new WP_Query( array( 'posts_per_page' => 4, 'ignore_sticky_posts' => 1, 'no_found_rows' => true ) );
				?>
				<div role="tabpanel" id="panel-popular" aria-labelledby="tab-popular" tabindex="0" class="flex flex-col divide-y divide-outline-variant">
					<?php $render_digest( $popular_q, 'press' ); ?>
				</div>
				<div role="tabpanel" id="panel-recent" aria-labelledby="tab-recent" tabindex="0" hidden class="flex flex-col divide-y divide-outline-variant">
					<?php $render_digest( $recent_q, 'civic' ); ?>
				</div>
			</div>
		</aside>
	</section>

	<!-- Body + sidebar -->
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
		<div class="lg:col-span-8 flex flex-col gap-section">

			<!-- Articles: bilingual columns -->
			<section id="articles" class="flex flex-col gap-gutter-lg scroll-mt-24">
				<div class="flex items-baseline justify-between border-b border-outline-variant pb-gutter-sm">
					<div class="flex items-center gap-gutter-sm">
						<span class="w-2.5 h-2.5 rounded-full bg-primary" aria-hidden="true"></span>
						<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface"><?php esc_html_e( 'Articles', 'asp-editorial' ); ?></h2>
					</div>
					<?php $articles_cat = get_category_by_slug( 'articles' ); ?>
					<a href="<?php echo esc_url( $articles_cat ? get_category_link( $articles_cat ) : home_url( '/' ) ); ?>" class="inline-flex items-center gap-gutter-xs text-primary hover:text-primary-container transition-colors duration-state"><span class="font-label text-label-lg"><?php esc_html_e( 'View All', 'asp-editorial' ); ?></span><span class="material-symbols-outlined text-label-lg" aria-hidden="true">arrow_forward</span></a>
				</div>

				<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-xl">
					<?php
					/**
					 * Render one language column: a feature card + up to 2 compact rows.
					 */
					$render_column = function ( $heading, $slug, $badge_class, $demo_key ) {
						$q = new WP_Query( array( 'posts_per_page' => 3, 'category_name' => $slug, 'ignore_sticky_posts' => 1, 'no_found_rows' => true ) );
						echo '<div class="flex flex-col gap-gutter-md">';
						echo '<div class="flex items-center justify-between"><h3 class="font-headline text-headline-sm text-on-surface">' . esc_html( $heading ) . '</h3>';
						echo '<span class="font-label text-label-md text-on-surface-variant tabular-nums">' . esc_html( sprintf( _n( '%d Essay', '%d Essays', $q->post_count, 'asp-editorial' ), $q->post_count ) ) . '</span></div>';
						if ( $q->have_posts() ) {
							$q->the_post();
							?>
							<a href="<?php the_permalink(); ?>" class="group bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden flex flex-col hover:border-primary transition-colors duration-enter">
								<div class="relative aspect-video overflow-hidden">
									<?php asp_card_image( 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-enter', $demo_key, 'asp-card' ); ?>
									<span class="absolute top-gutter-sm left-gutter-sm px-gutter-sm py-gutter-xs rounded-full <?php echo esc_attr( $badge_class ); ?> font-label text-label-md"><?php echo esc_html( $heading ); ?></span>
								</div>
								<div class="p-gutter-lg flex flex-col gap-gutter-sm">
									<span class="font-label text-label-md text-on-surface-variant tabular-nums"><?php echo esc_html( get_the_author() . ' · ' . get_the_date() ); ?></span>
									<h4 class="font-headline text-headline-sm text-on-surface group-hover:text-primary transition-colors duration-state"><?php the_title(); ?></h4>
									<p class="font-body text-body-sm text-on-surface-variant text-pretty"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
								</div>
							</a>
							<?php
							if ( $q->post_count > 1 ) {
								echo '<div class="flex flex-col divide-y divide-outline-variant bg-surface-container-lowest border border-outline-variant rounded-lg px-gutter-lg">';
								while ( $q->have_posts() ) {
									$q->the_post();
									?>
									<a href="<?php the_permalink(); ?>" class="py-gutter-md flex items-center gap-gutter-md group">
										<?php asp_card_image( 'w-14 h-14 rounded-md object-cover shrink-0 border border-outline-variant', $demo_key, 'asp-thumb' ); ?>
										<div class="flex flex-col gap-gutter-xs"><h4 class="font-body text-body-md text-on-surface group-hover:text-primary transition-colors duration-state"><?php the_title(); ?></h4><span class="font-label text-label-md text-on-surface-variant tabular-nums"><?php echo esc_html( get_the_date() ); ?></span></div>
									</a>
									<?php
								}
								echo '</div>';
							}
							wp_reset_postdata();
						} else {
							echo '<div class="bg-surface-container-lowest border border-dashed border-outline-variant rounded-lg p-gutter-lg"><p class="font-body text-body-sm text-on-surface-variant">';
							/* translators: %s: category slug. */
							echo esc_html( sprintf( __( 'No posts in the “%s” category yet.', 'asp-editorial' ), $slug ) );
							echo '</p></div>';
						}
						echo '</div>';
					};
					$render_column( __( 'Kannada · ಕನ್ನಡ', 'asp-editorial' ), 'kannada', 'bg-primary text-on-primary', 'press' );
					$render_column( __( 'English', 'asp-editorial' ), 'english', 'bg-tertiary text-on-tertiary', 'media' );
					?>
				</div>
			</section>

			<!-- Q & A -->
			<?php
			$qa = new WP_Query( array( 'posts_per_page' => 3, 'category_name' => 'qa', 'ignore_sticky_posts' => 1, 'no_found_rows' => true ) );
			?>
			<section id="qa" class="bg-surface-container-low border border-outline-variant rounded-xl p-gutter-xl flex flex-col gap-gutter-lg scroll-mt-24">
				<div class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
					<div class="flex items-center gap-gutter-sm">
						<span class="material-symbols-outlined text-title-lg text-primary" aria-hidden="true">forum</span>
						<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface"><?php esc_html_e( 'Question and Answer', 'asp-editorial' ); ?></h2>
					</div>
					<span class="font-label text-label-md text-on-surface-variant"><?php esc_html_e( 'Reader Dialogue', 'asp-editorial' ); ?></span>
				</div>
				<?php if ( $qa->have_posts() ) : $qa->the_post(); ?>
					<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-stretch">
						<article class="md:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-md">
							<div class="flex flex-col gap-gutter-sm">
								<div class="flex items-center justify-between gap-gutter-sm"><span class="font-label text-label-md text-primary"><?php esc_html_e( 'Featured Series', 'asp-editorial' ); ?></span><span class="font-label text-label-md text-on-surface-variant tabular-nums"><?php echo esc_html( get_the_date() ); ?></span></div>
								<h3 class="font-headline text-headline-md text-on-surface text-balance"><a href="<?php the_permalink(); ?>" class="hover:text-primary transition-colors duration-state"><?php the_title(); ?></a></h3>
								<p class="font-body text-body-md text-on-surface-variant text-pretty"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 34 ) ); ?></p>
							</div>
							<footer class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
								<span class="font-label text-label-md text-on-surface-variant"><?php echo esc_html( asp_reading_time() ); ?></span>
								<a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-gutter-xs text-primary hover:text-primary-container transition-colors duration-state shrink-0"><span class="font-label text-label-lg whitespace-nowrap"><?php esc_html_e( 'Read Answers', 'asp-editorial' ); ?></span><span class="material-symbols-outlined text-label-lg" aria-hidden="true">arrow_forward</span></a>
							</footer>
						</article>
						<div class="md:col-span-5 flex flex-col justify-between divide-y divide-outline-variant bg-surface-container-lowest border border-outline-variant rounded-lg px-gutter-lg">
							<?php $n = 0; while ( $qa->have_posts() ) : $qa->the_post(); $n++; ?>
								<a href="<?php the_permalink(); ?>" class="py-gutter-md flex flex-col gap-gutter-xs group">
									<span class="font-mono text-mono-sm text-primary tabular-nums"><?php echo esc_html( sprintf( 'Q.%02d', $n ) ); ?></span>
									<h4 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors duration-state"><?php the_title(); ?></h4>
									<span class="font-label text-label-md text-on-surface-variant tabular-nums"><?php echo esc_html( get_the_date() ); ?></span>
								</a>
							<?php endwhile; ?>
						</div>
					</div>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<p class="font-body text-body-md text-on-surface-variant"><?php esc_html_e( 'Add posts to the “qa” category to populate this reader-dialogue section.', 'asp-editorial' ); ?></p>
				<?php endif; ?>
			</section>

			<!-- Quran in Kannada -->
			<?php
			$quran = new WP_Query( array( 'posts_per_page' => 2, 'category_name' => 'quran-in-kannada', 'ignore_sticky_posts' => 1, 'no_found_rows' => true ) );
			if ( $quran->have_posts() ) :
				?>
				<section id="quran-kannada" class="flex flex-col gap-gutter-lg scroll-mt-24">
					<div class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
						<div class="flex items-center gap-gutter-sm">
							<span class="w-2.5 h-2.5 rounded-full bg-tertiary" aria-hidden="true"></span>
							<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface"><?php esc_html_e( 'Quran in Kannada', 'asp-editorial' ); ?></h2>
						</div>
					</div>
					<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
						<?php $k = 0; while ( $quran->have_posts() ) : $quran->the_post(); $k++; ?>
							<a href="<?php the_permalink(); ?>" class="relative rounded-xl overflow-hidden border border-outline-variant min-h-64 flex flex-col justify-end group">
								<?php asp_card_image( 'absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-enter', ( 1 === $k ? 'quran1' : 'quran2' ), 'asp-card' ); ?>
								<div class="absolute inset-0 bg-gradient-to-t from-on-surface via-on-surface/60 to-transparent opacity-90"></div>
								<div class="relative z-10 p-gutter-lg flex flex-col gap-gutter-sm">
									<span class="self-start px-gutter-sm py-gutter-xs rounded-full <?php echo 1 === $k ? 'bg-tertiary text-on-tertiary' : 'bg-primary text-on-primary'; ?> font-label text-label-md"><?php echo 1 === $k ? esc_html__( 'Kannada Translation', 'asp-editorial' ) : esc_html__( 'Commentary', 'asp-editorial' ); ?></span>
									<h3 class="font-headline text-headline-sm text-on-primary text-balance"><?php the_title(); ?></h3>
									<span class="font-label text-label-md text-inverse-on-surface tabular-nums"><?php echo esc_html( get_the_author() . ' · ' . get_the_date() ); ?></span>
								</div>
							</a>
						<?php endwhile; ?>
					</div>
				</section>
				<?php
				wp_reset_postdata();
			endif;
			?>

			<!-- Latest Posts -->
			<?php
			$latest = new WP_Query( array( 'posts_per_page' => 5, 'ignore_sticky_posts' => 1 ) );
			if ( $latest->have_posts() ) :
				$total   = $latest->post_count;
				$initial = min( 4, $total );
				?>
				<section id="latest" class="flex flex-col gap-gutter-lg scroll-mt-24">
					<div class="flex items-baseline justify-between border-b border-outline-variant pb-gutter-sm">
						<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface"><?php esc_html_e( 'Latest Posts', 'asp-editorial' ); ?></h2>
						<span class="font-label text-label-md text-on-surface-variant tabular-nums"><?php
							/* translators: 1: shown count, 2: total. */
							printf( esc_html__( 'Showing %1$s of %2$s', 'asp-editorial' ), '<span id="asp-visible-count" data-total="' . esc_attr( $total ) . '">' . esc_html( $initial ) . '</span>', esc_html( $total ) );
						?></span>
					</div>
					<div id="asp-latest-list" class="flex flex-col gap-gutter-md">
						<?php
						$idx = 0;
						while ( $latest->have_posts() ) : $latest->the_post();
							$idx++;
							$extra = $idx > $initial;
							$cats  = get_the_category();
							$cat_name = ! empty( $cats ) ? $cats[0]->name : asp_language_label();
							?>
							<article <?php echo $extra ? 'data-extra-post' : ''; ?> class="<?php echo $extra ? 'hidden' : 'flex'; ?> bg-surface-container-lowest border border-outline-variant rounded-lg p-gutter-md flex-col sm:flex-row gap-gutter-lg hover:border-primary transition-colors duration-state group">
								<?php asp_card_image( 'w-full sm:w-48 h-36 rounded-md object-cover shrink-0 border border-outline-variant', 'civic', 'asp-card' ); ?>
								<div class="flex flex-col justify-between gap-gutter-sm flex-1">
									<div class="flex flex-col gap-gutter-xs">
										<div class="flex items-center gap-gutter-sm"><span class="font-label text-label-md text-primary"><?php echo esc_html( $cat_name ); ?></span><span class="text-outline" aria-hidden="true">·</span><span class="font-label text-label-md text-on-surface-variant tabular-nums"><?php echo esc_html( get_the_date() ); ?></span></div>
										<h3 class="font-headline text-headline-sm text-on-surface group-hover:text-primary transition-colors duration-state"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
										<p class="font-body text-body-sm text-on-surface-variant text-pretty"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
									</div>
									<div class="flex items-center justify-between pt-gutter-xs"><span class="font-label text-label-md text-on-surface-variant"><?php echo esc_html( asp_language_label() . ' · ' . asp_reading_time() ); ?></span><span class="material-symbols-outlined text-title-md text-on-surface-variant group-hover:text-primary transition-colors duration-state" aria-hidden="true">share</span></div>
								</div>
							</article>
							<?php
						endwhile;
						?>
					</div>
					<?php if ( $total > $initial ) : ?>
						<div class="flex justify-center pt-gutter-sm">
							<button id="asp-load-more" type="button" data-done-label="<?php esc_attr_e( 'All Articles Loaded', 'asp-editorial' ); ?>" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm rounded-full border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state cursor-pointer"><span class="font-label text-label-lg"><?php esc_html_e( 'Load More Articles', 'asp-editorial' ); ?></span></button>
						</div>
					<?php endif; ?>
				</section>
				<?php
				wp_reset_postdata();
			endif;
			?>
		</div>

		<?php get_sidebar(); ?>
	</div>
</main>

<?php
get_footer();
