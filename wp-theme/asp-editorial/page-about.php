<?php
/**
 * About page — used automatically for a Page with the slug "about".
 *
 * If the page has editor content, that content is shown (styled). If it is
 * empty, the built-in biography below is rendered so the About page works out
 * of the box. The right column reuses the shared editorial sidebar.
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
			<p class="font-body text-body-md text-on-surface-variant text-pretty"><?php esc_html_e( "Journalist, author and translator of the Holy Qur'an into Kannada — Editor-in-Chief of Varthabharathi.", 'asp-editorial' ); ?></p>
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
					// Built-in biography fallback.
					?>
					<figure class="flex flex-col gap-gutter-sm">
						<img src="<?php echo esc_url( asp_demo_img( 'lecture' ) ); ?>" alt="<?php esc_attr_e( 'Abdussalam Puthige addressing an audience', 'asp-editorial' ); ?>" class="w-full h-auto aspect-[16/8] object-cover rounded-xl border border-outline-variant">
					</figure>

					<p class="font-body text-body-lg text-on-surface text-pretty">
						<?php echo wp_kses_post( __( 'Born in 1964 in Ganjimutt, a small village of <span class="text-primary font-medium">Dakshina Kannada</span> district where his father Maulana Muhammed Shafi, a theologian, was working as Imam of a Masjid. He went to school in Bailur, Adi-Udupi and Udupi. He completed his graduation under ICE, University of Madras and later pursued studies in Law at SDM Law College, Mangalore. In the meantime he chose journalism as his profession and began his career as a sub-editor in a Kannada weekly magazine in Mangalore. He studied Arabic, Persian, <span class="text-primary font-medium">Urdu</span>, Islamic theology and Muslim History under his father Maulana Shafi Saheb and later under Moulana Sayyed Yunus Saheb.', 'asp-editorial' ) ); ?>
					</p>

					<section class="flex flex-col gap-gutter-md pt-gutter-md">
						<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface"><?php esc_html_e( 'Career', 'asp-editorial' ); ?></h2>

						<p class="font-body text-body-lg text-on-surface text-pretty">
							<?php echo wp_kses_post( __( "During his career as a journalist, apart from reporting and writing his own articles, he translated many Urdu and English books into Kannada language. He was one of the members of the committee that edited the Kannada translation of the Urdu work <em>Thalkhees Thafheemul Quran</em>, titled <em>Qur'an Vyakhyana</em>. He has authored a few books in Kannada and English. His most famous English work, <em>Towards Performing Da'wah</em>, was published in UK by the International Council for Islamic Information (ICII), Leicester.", 'asp-editorial' ) ); ?>
						</p>

						<div class="flex flex-col sm:flex-row gap-gutter-lg items-start pt-gutter-xs">
							<img src="<?php echo esc_url( asp_demo_img( 'avatar' ) ); ?>" alt="<?php esc_attr_e( 'Abdussalam Puthige at a media event', 'asp-editorial' ); ?>" loading="lazy" class="w-full sm:w-64 h-48 object-cover rounded-lg border border-outline-variant shrink-0">
							<p class="font-body text-body-md text-on-surface-variant text-pretty flex-1">
								<?php echo esc_html__( 'In 1996, Mr. Puthige, along with his associate Mr. Yaseen Malpe, launched Madhyama Kendra (Media Center), Bangalore, which is a well known institution in the State today. Its principal objective is to educate the masses on Media, Mass Communication and related topics. He is the director of the Institute of Media Studies, Bangalore, that has conducted several studies on the prevailing trends, bias and prejudices in the mainstream Media, focusing particularly on the misrepresentation, under-representation and negative stereotyping of various communities in the regional Kannada Media.', 'asp-editorial' ); ?>
							</p>
						</div>

						<p class="font-body text-body-md text-on-surface-variant text-pretty">
							<?php echo wp_kses_post( __( "<em>'Kannadadalli Qur'an Anuvada'</em> is his most celebrated work so far. It is his own translation of the entire Holy Qur'an in the Kannada language, with brief notes. Its first edition was released on 1 September 2012 by Rajarshi Dr. Virendra Heggade, Dharmadhikari of Shree Kshetra, Dharmasthala. This work has already seen 4 editions. Its third edition was published in Dubai by the Department of Islamic Affairs, Government of Dubai, UAE. The releasing ceremony in Dubai was inaugurated by Mr. MK Lootah, Ambassador of India in UAE. This lucid translation of the Qur'an is available online. The same is also available as an Android application on the Google Play store for free, with the title <em>'Quran in Kannada'</em>.", 'asp-editorial' ) ); ?>
						</p>

						<p class="font-body text-body-md text-on-surface-variant text-pretty">
							<?php echo esc_html__( 'Puthige has served as Chief Resource Person in dozens of media workshops both in India and abroad. He is known for his proficiency in languages such as Kannada, Urdu, English, Hindi, Beary and Tulu. He can communicate in Malayalam, Tamil and Nawayat languages. Asked about Arabic and Persian, he says he is a serious student of both these languages.', 'asp-editorial' ); ?>
						</p>
					</section>

					<section class="flex flex-col gap-gutter-sm pt-gutter-sm border-t border-outline-variant">
						<h3 class="font-headline text-headline-sm text-on-surface"><?php esc_html_e( 'Languages', 'asp-editorial' ); ?></h3>
						<div class="flex flex-wrap gap-gutter-sm">
							<?php
							$fluent = array( 'Kannada', 'Urdu', 'English', 'Hindi', 'Beary', 'Tulu' );
							$other  = array( 'Malayalam', 'Tamil', 'Nawayat', 'Arabic', 'Persian' );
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
