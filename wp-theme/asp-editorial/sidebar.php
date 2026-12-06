<?php
/**
 * Right editorial sidebar: author, popular posts, topics, video + widgets.
 *
 * @package ASP_Editorial
 */
?>
<aside class="lg:col-span-4 flex flex-col gap-gutter-xl" aria-label="<?php esc_attr_e( 'Editorial sidebar', 'asp-editorial' ); ?>">

	<?php
	// Author / about card.
	$about_page = get_page_by_path( 'about' );
	$about_url  = $about_page ? get_permalink( $about_page ) : home_url( '/' );
	?>
	<section id="about" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-xl flex flex-col items-center text-center gap-gutter-md scroll-mt-24">
		<?php
		// Author portrait: the Custom Logo if set, else the demo avatar. One plain
		// image either way so it always crop-fills the circle and stays centered.
		$asp_logo_id  = get_theme_mod( 'custom_logo' );
		$asp_logo_url = $asp_logo_id ? wp_get_attachment_image_url( $asp_logo_id, 'medium' ) : '';
		$asp_avatar   = $asp_logo_url ? $asp_logo_url : asp_demo_img( 'avatar' );
		?>
		<img src="<?php echo esc_url( $asp_avatar ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="lazy" class="w-24 h-24 rounded-full object-cover border-2 border-primary">
		<div class="flex flex-col gap-gutter-xs">
			<h2 class="font-headline text-headline-md text-on-surface"><?php bloginfo( 'name' ); ?></h2>
			<span class="font-label text-label-md text-primary"><?php echo esc_html( get_theme_mod( 'asp_author_role', __( 'Editor-in-Chief · Varthabharathi', 'asp-editorial' ) ) ); ?></span>
		</div>
		<p class="font-body text-body-sm text-on-surface-variant text-pretty">
			<?php
			$desc = get_bloginfo( 'description', 'display' );
			echo esc_html( get_theme_mod( 'asp_author_bio', $desc ? $desc : __( 'Editor-in-Chief of Varthabharathi, a Kannada daily newspaper published from Mangalore, the coastal city of Karnataka. First issue hit the stands on 29 August 2003.', 'asp-editorial' ) ) );
			?>
		</p>
		<div class="flex items-center gap-gutter-sm pt-gutter-xs">
			<a href="<?php echo esc_url( $about_url ); ?>" class="px-gutter-md py-gutter-xs rounded-full bg-surface-container-low text-on-surface hover:text-primary transition-colors duration-state"><span class="font-label text-label-md"><?php esc_html_e( 'Biography', 'asp-editorial' ); ?></span></a>
			<a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" class="px-gutter-md py-gutter-xs rounded-full bg-surface-container-low text-on-surface hover:text-primary transition-colors duration-state"><span class="font-label text-label-md"><?php esc_html_e( 'Contact', 'asp-editorial' ); ?></span></a>
		</div>
	</section>

	<?php
	// Popular posts — by comment count, then date.
	$popular = new WP_Query( array(
		'posts_per_page'      => 3,
		'orderby'             => 'comment_count',
		'order'               => 'DESC',
		'ignore_sticky_posts' => 1,
		'no_found_rows'       => true,
	) );
	if ( $popular->have_posts() ) :
		?>
		<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
			<header class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
				<h3 class="font-headline text-headline-sm text-on-surface"><?php esc_html_e( 'Popular Posts', 'asp-editorial' ); ?></h3>
				<span class="w-2 h-2 rounded-full bg-primary" aria-hidden="true"></span>
			</header>
			<div class="flex flex-col divide-y divide-outline-variant">
				<?php $i = 0; while ( $popular->have_posts() ) : $popular->the_post(); $i++; ?>
					<a href="<?php the_permalink(); ?>" class="py-gutter-md first:pt-0 last:pb-0 flex items-start gap-gutter-md group">
						<span class="font-mono text-mono-sm text-primary tabular-nums pt-gutter-xs"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
						<div class="flex flex-col gap-gutter-xs">
							<h4 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors duration-state"><?php the_title(); ?></h4>
							<span class="font-label text-label-md text-on-surface-variant tabular-nums"><?php echo esc_html( get_the_date() ); ?></span>
						</div>
					</a>
				<?php endwhile; ?>
			</div>
		</section>
		<?php
		wp_reset_postdata();
	endif;
	?>

	<?php
	// Explore topics — top categories by count.
	$cats = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 7, 'hide_empty' => true ) );
	if ( ! empty( $cats ) ) :
		?>
		<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
			<header class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
				<h3 class="font-headline text-headline-sm text-on-surface"><?php esc_html_e( 'Explore Topics', 'asp-editorial' ); ?></h3>
			</header>
			<ul class="flex flex-col divide-y divide-outline-variant">
				<?php foreach ( $cats as $cat ) : ?>
					<li>
						<a href="<?php echo esc_url( get_category_link( $cat ) ); ?>" class="py-gutter-sm flex items-center justify-between group">
							<span class="flex items-center gap-gutter-xs text-on-surface group-hover:text-primary transition-colors duration-state">
								<span class="material-symbols-outlined text-label-lg text-primary" aria-hidden="true">chevron_right</span>
								<span class="font-label text-label-lg"><?php echo esc_html( $cat->name ); ?></span>
							</span>
							<span class="inline-flex items-center justify-center min-w-6 h-6 px-gutter-sm rounded-full bg-surface-container text-on-surface-variant tabular-nums"><span class="font-label text-label-md"><?php echo esc_html( number_format_i18n( $cat->count ) ); ?></span></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
		<?php
	endif;
	?>

	<?php
	// Featured video — latest post in the "video" category, else newest post.
	$video = new WP_Query( array(
		'posts_per_page'      => 1,
		'category_name'       => 'video',
		'ignore_sticky_posts' => 1,
		'no_found_rows'       => true,
	) );
	if ( $video->have_posts() ) :
		while ( $video->have_posts() ) : $video->the_post();
			?>
			<section id="video" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md scroll-mt-24">
				<header class="flex items-center justify-between border-b border-outline-variant pb-gutter-sm">
					<h3 class="font-headline text-headline-sm text-on-surface"><?php esc_html_e( 'Featured Video', 'asp-editorial' ); ?></h3>
					<span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">videocam</span>
				</header>
				<a href="<?php the_permalink(); ?>" class="flex flex-col gap-gutter-sm group">
					<div class="relative aspect-video rounded-lg overflow-hidden border border-outline-variant">
						<?php asp_card_image( 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-enter', 'lecture', 'asp-card' ); ?>
						<div class="absolute inset-0 bg-on-surface/30 flex items-center justify-center"><span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-primary text-on-primary"><span class="material-symbols-outlined text-headline-md" style="font-variation-settings:'FILL' 1;" aria-hidden="true">play_arrow</span></span></div>
					</div>
					<h4 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors duration-state"><?php the_title(); ?></h4>
					<span class="font-label text-label-md text-on-surface-variant tabular-nums"><?php echo esc_html( get_the_author() . ' · ' . get_the_date() ); ?></span>
				</a>
			</section>
			<?php
		endwhile;
		wp_reset_postdata();
	endif;
	?>

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php endif; ?>
</aside>
