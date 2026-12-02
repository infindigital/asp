<?php
/**
 * Header: document head, Tailwind runtime + theme config, and the masthead.
 *
 * @package ASP_Editorial
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<!-- Tailwind (Play CDN) + theme design tokens. The config must be set right
	     after the runtime loads, so both are inlined here rather than enqueued. -->
	<script src="https://cdn.tailwindcss.com/3.4.16?plugins=forms,container-queries"></script>
	<script>
		window.tailwind = window.tailwind || {};
		window.tailwind.config = {
			theme: { extend: {
				colors: {
					'primary': '#A6331B', 'on-primary': '#FFFFFF', 'primary-container': '#C84B31',
					'secondary': '#8C4D3F', 'tertiary': '#00647D', 'on-tertiary': '#FFFFFF',
					'background': '#FFF8F6', 'surface': '#FFF8F6',
					'surface-container-lowest': '#FFFFFF', 'surface-container-low': '#FFF0EE', 'surface-container': '#FFE9E5',
					'on-surface': '#251916', 'on-surface-variant': '#58413C',
					'outline': '#8C716B', 'outline-variant': '#E0BFB9', 'inverse-on-surface': '#FFEDE9'
				},
				borderRadius: { 'sm': '4px', 'DEFAULT': '8px', 'md': '12px', 'lg': '16px', 'xl': '24px', 'full': '9999px' },
				spacing: {
					'gutter-xs': '4px', 'gutter-sm': '8px', 'gutter-md': '16px', 'gutter-lg': '24px',
					'gutter-xl': '32px', 'section': '48px', 'page-margin': '24px'
				},
				fontFamily: {
					'display': ['"Faustina"', '"Noto Sans Kannada"', 'serif'],
					'headline': ['"Faustina"', '"Noto Sans Kannada"', 'serif'],
					'title': ['"Poppins"', '"Noto Sans Kannada"', 'sans-serif'],
					'body': ['"Poppins"', '"Noto Sans Kannada"', 'sans-serif'],
					'label': ['"Poppins"', '"Noto Sans Kannada"', 'sans-serif'],
					'mono': ['"Source Code Pro"', 'monospace']
				},
				fontSize: {
					'display-lg': ['44px', { lineHeight: '50px', letterSpacing: '-0.5px', fontWeight: '700' }],
					'display-lg-mobile': ['30px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
					'headline-lg': ['34px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
					'headline-lg-mobile': ['26px', { lineHeight: '32px', letterSpacing: '-0.2px', fontWeight: '700' }],
					'headline-md': ['24px', { lineHeight: '30px', letterSpacing: '-0.15px', fontWeight: '600' }],
					'headline-sm': ['20px', { lineHeight: '26px', fontWeight: '600' }],
					'title-lg': ['18px', { lineHeight: '24px', fontWeight: '600' }],
					'title-md': ['16px', { lineHeight: '22px', fontWeight: '600' }],
					'body-lg': ['16px', { lineHeight: '26px', fontWeight: '400' }],
					'body-md': ['14px', { lineHeight: '22px', fontWeight: '400' }],
					'body-sm': ['13px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '400' }],
					'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '500' }],
					'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
					'mono-sm': ['12px', { lineHeight: '16px', fontWeight: '500' }]
				},
				transitionDuration: { 'state': '120ms', 'enter': '220ms' }
			} }
		};
	</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'bg-surface text-on-surface font-body antialiased' ); ?>>
<?php if ( function_exists( 'wp_body_open' ) ) { wp_body_open(); } ?>

<a class="asp-skip-link" href="#asp-content"><?php esc_html_e( 'Skip to content', 'asp-editorial' ); ?></a>

<div class="min-h-screen flex flex-col">

	<header class="sticky top-0 z-30 bg-surface-container-lowest border-b border-outline-variant">
		<div class="max-w-7xl mx-auto px-page-margin py-gutter-md flex items-center justify-between gap-gutter-lg">

			<div class="flex items-center gap-gutter-sm shrink-0">
				<?php if ( has_custom_logo() ) : ?>
					<span class="asp-logo"><?php the_custom_logo(); ?></span>
				<?php endif; ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col group">
					<span class="font-headline text-headline-md text-on-surface group-hover:text-primary transition-colors duration-state"><?php bloginfo( 'name' ); ?></span>
					<?php $desc = get_bloginfo( 'description', 'display' ); ?>
					<span class="font-label text-label-md text-on-surface-variant"><?php echo $desc ? esc_html( $desc ) : esc_html__( 'Journalism · Essays · Translations', 'asp-editorial' ); ?></span>
				</a>
			</div>

			<nav aria-label="<?php esc_attr_e( 'Primary navigation', 'asp-editorial' ); ?>" class="hidden lg:flex items-center">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'asp-primary-menu',
						'depth'          => 1,
						'fallback_cb'    => 'asp_primary_menu_fallback',
					) );
				} else {
					asp_primary_menu_fallback();
				}
				?>
			</nav>

			<div class="flex items-center gap-gutter-sm shrink-0">
				<div class="hidden sm:flex items-center p-gutter-xs rounded-full bg-surface-container-low border border-outline-variant" role="group" aria-label="<?php esc_attr_e( 'Language edition', 'asp-editorial' ); ?>">
					<span class="px-gutter-sm py-gutter-xs rounded-full bg-surface-container-lowest text-on-surface"><span class="font-label text-label-md">EN / ಕನ್ನಡ</span></span>
				</div>
				<button type="button" id="asp-nav-toggle" aria-label="<?php esc_attr_e( 'Open navigation menu', 'asp-editorial' ); ?>" aria-expanded="false" aria-controls="asp-mobile-nav" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state cursor-pointer">
					<span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
				</button>
				<button type="button" id="asp-search-toggle" aria-label="<?php esc_attr_e( 'Toggle search', 'asp-editorial' ); ?>" aria-expanded="false" aria-controls="asp-search" class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state cursor-pointer">
					<span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
				</button>
			</div>
		</div>

		<!-- Search drawer -->
		<div id="asp-search" hidden class="border-t border-outline-variant bg-surface-container-lowest">
			<div class="max-w-7xl mx-auto px-page-margin py-gutter-md">
				<?php get_search_form(); ?>
			</div>
		</div>

		<!-- Mobile nav drawer -->
		<nav id="asp-mobile-nav" aria-label="<?php esc_attr_e( 'Mobile navigation', 'asp-editorial' ); ?>" hidden class="lg:hidden border-t border-outline-variant bg-surface-container-lowest">
			<div class="max-w-7xl mx-auto px-page-margin py-gutter-sm">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'asp-mobile-menu',
						'depth'          => 1,
						'fallback_cb'    => 'asp_primary_menu_fallback',
					) );
				} else {
					asp_primary_menu_fallback();
				}
				?>
			</div>
		</nav>
	</header>

	<div id="asp-content">
