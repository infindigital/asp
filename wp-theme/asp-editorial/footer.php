<?php
/**
 * Footer.
 *
 * @package ASP_Editorial
 */
?>
	</div><!-- #asp-content -->

	<footer class="bg-surface-container-lowest border-t border-outline-variant mt-gutter-xl">
		<div class="max-w-7xl mx-auto px-page-margin py-gutter-lg flex flex-col sm:flex-row items-center justify-between gap-gutter-md">
			<span class="font-label text-label-md text-on-surface-variant">
				<?php
				/* translators: %1$s: year, %2$s: site name. */
				printf( esc_html__( '© %1$s %2$s · Editorial Archive', 'asp-editorial' ), esc_html( gmdate( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
				?>
			</span>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Footer navigation', 'asp-editorial' ); ?>">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'asp-footer-menu',
						'depth'          => 1,
					) );
					?>
				</nav>
			<?php endif; ?>

			<?php asp_render_social(); ?>

			<a href="#asp-content" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state">
				<span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">arrow_upward</span>
				<span class="font-label text-label-lg"><?php esc_html_e( 'Back to Top', 'asp-editorial' ); ?></span>
			</a>
		</div>
	</footer>
</div><!-- .min-h-screen -->

<?php wp_footer(); ?>
</body>
</html>
