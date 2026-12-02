<?php
/**
 * Comments template.
 *
 * @package ASP_Editorial
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="asp-comments flex flex-col gap-gutter-lg pt-gutter-lg border-t border-outline-variant">

	<?php if ( have_comments() ) : ?>
		<h2 class="font-headline text-headline-sm text-on-surface">
			<?php
			$count = get_comments_number();
			/* translators: %s: comment count. */
			printf( esc_html( _n( '%s Comment', '%s Comments', $count, 'asp-editorial' ) ), esc_html( number_format_i18n( $count ) ) );
			?>
		</h2>

		<ol class="flex flex-col gap-gutter-md asp-comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 40,
			) );
			?>
		</ol>

		<?php
		the_comments_navigation( array(
			'prev_text' => '← ' . __( 'Older comments', 'asp-editorial' ),
			'next_text' => __( 'Newer comments', 'asp-editorial' ) . ' →',
		) );
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="font-body text-body-sm text-on-surface-variant"><?php esc_html_e( 'Comments are closed.', 'asp-editorial' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form( array(
		'class_container' => 'asp-comment-respond flex flex-col gap-gutter-sm',
		'title_reply_before' => '<h3 class="font-headline text-headline-sm text-on-surface">',
		'title_reply_after'  => '</h3>',
		'class_submit'       => 'inline-flex items-center justify-center px-gutter-lg py-gutter-sm rounded-full bg-primary text-on-primary hover:bg-primary-container transition-colors duration-state cursor-pointer font-label text-label-lg',
	) );
	?>
</div>
