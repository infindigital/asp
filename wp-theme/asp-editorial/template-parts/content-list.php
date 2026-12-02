<?php
/**
 * A horizontal article row, used in archives, search and the blog index.
 *
 * @package ASP_Editorial
 */

$asp_is_kannada = asp_is_kannada();
$asp_badge      = $asp_is_kannada ? 'bg-surface-container-low text-primary' : 'bg-tertiary text-on-tertiary';
?>
<article data-lang="<?php echo $asp_is_kannada ? 'kannada' : 'english'; ?>" <?php post_class( 'bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg flex flex-col sm:flex-row gap-gutter-lg hover:border-primary transition-colors duration-state group' ); ?>>
	<a href="<?php the_permalink(); ?>" class="block w-full sm:w-56 h-40 rounded-lg overflow-hidden shrink-0 border border-outline-variant">
		<?php asp_card_image( 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-enter', 'press', 'asp-card' ); ?>
	</a>
	<div class="flex flex-col justify-between gap-gutter-sm flex-1">
		<div class="flex flex-col gap-gutter-xs">
			<div class="flex flex-wrap items-center gap-gutter-sm">
				<span class="px-gutter-sm py-gutter-xs rounded-full <?php echo esc_attr( $asp_badge ); ?> font-label text-label-md"><?php echo esc_html( asp_language_label() ); ?></span>
				<span class="font-label text-label-md text-on-surface-variant tabular-nums"><?php echo esc_html( get_the_date() ); ?></span>
			</div>
			<h2 class="font-headline text-headline-sm text-on-surface group-hover:text-primary transition-colors duration-state text-balance"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<p class="font-body text-body-sm text-on-surface-variant text-pretty"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
		</div>
		<div class="flex items-center justify-between pt-gutter-sm border-t border-outline-variant">
			<div class="flex items-center gap-gutter-xs">
				<img src="<?php echo esc_url( asp_author_avatar_url( 40 ) ); ?>" alt="<?php echo esc_attr( get_the_author() ); ?>" loading="lazy" class="w-6 h-6 rounded-full object-cover">
				<span class="font-label text-label-md text-on-surface-variant"><?php the_author(); ?></span>
			</div>
			<a href="<?php the_permalink(); ?>" class="flex items-center gap-gutter-sm group/readmore">
				<span class="font-label text-label-md text-primary"><?php esc_html_e( 'Read Article', 'asp-editorial' ); ?></span>
				<span class="material-symbols-outlined text-title-md text-on-surface-variant group-hover:text-primary transition-colors duration-state" aria-hidden="true">arrow_forward</span>
			</a>
		</div>
	</div>
</article>
