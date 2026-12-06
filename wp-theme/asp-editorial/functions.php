<?php
/**
 * ASP Editorial — theme functions.
 *
 * @package ASP_Editorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'ASP_EDITORIAL_VERSION' ) ) {
	define( 'ASP_EDITORIAL_VERSION', '1.0.0' );
}

/**
 * Theme setup.
 */
function asp_editorial_setup() {
	load_theme_textdomain( 'asp-editorial', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 48,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets',
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'asp-editorial' ),
		'footer'  => __( 'Footer Menu', 'asp-editorial' ),
	) );

	set_post_thumbnail_size( 1200, 675, true );
	add_image_size( 'asp-card', 640, 360, true );
	add_image_size( 'asp-thumb', 160, 160, true );
}
add_action( 'after_setup_theme', 'asp_editorial_setup' );

/**
 * Content width.
 */
function asp_editorial_content_width() {
	$GLOBALS['content_width'] = 800;
}
add_action( 'after_setup_theme', 'asp_editorial_content_width', 0 );

/**
 * Enqueue styles, fonts and scripts.
 *
 * Tailwind itself is loaded from the Play CDN in header.php (it needs its
 * inline config to run before the runtime), so here we only register the
 * theme stylesheet, Google Fonts and the small interactions script.
 */
function asp_editorial_assets() {
	wp_enqueue_style(
		'asp-google-fonts',
		'https://fonts.googleapis.com/css2?family=Faustina:ital,wght@0,600;0,700;1,600&family=Noto+Sans+Kannada:wght@400;500;600;700&family=Poppins:wght@400;500;600&family=Source+Code+Pro:wght@500&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'asp-material-symbols',
		'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block',
		array(),
		null
	);
	wp_enqueue_style( 'asp-editorial-style', get_stylesheet_uri(), array(), ASP_EDITORIAL_VERSION );

	wp_enqueue_script(
		'asp-editorial-interactions',
		get_template_directory_uri() . '/assets/js/interactions.js',
		array(),
		ASP_EDITORIAL_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'asp_editorial_assets' );

/**
 * Preconnect to Google Fonts for faster font loading.
 */
function asp_editorial_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'asp_editorial_resource_hints', 10, 2 );

/**
 * Register sidebar / widget area.
 */
function asp_editorial_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Editorial Sidebar', 'asp-editorial' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'Extra widgets appear below the author, popular, topics and video cards.', 'asp-editorial' ),
		'before_widget' => '<section id="%1$s" class="asp-widget bg-surface-container-lowest border border-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="font-headline text-headline-sm text-on-surface border-b border-outline-variant pb-gutter-sm">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'asp_editorial_widgets_init' );

/* --------------------------------------------------------------------------
 * Template helpers
 * ----------------------------------------------------------------------- */

/**
 * Estimated reading time for a post.
 *
 * @param int|null $post_id Post ID.
 * @return string e.g. "6 min read".
 */
function asp_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = max( 1, str_word_count( wp_strip_all_tags( (string) $content ) ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );
	/* translators: %d: minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'asp-editorial' ), $minutes );
}

/**
 * Whether a post is (likely) Kannada, used for the language badge.
 * Treats a "kannada" category/tag, or Kannada script in the title, as Kannada.
 *
 * @param int|null $post_id Post ID.
 * @return bool
 */
function asp_is_kannada( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( has_category( 'kannada', $post_id ) || has_tag( 'kannada', $post_id ) ) {
		return true;
	}
	if ( has_category( 'english', $post_id ) || has_tag( 'english', $post_id ) ) {
		return false;
	}
	return (bool) preg_match( '/[\x{0C80}-\x{0CFF}]/u', get_the_title( $post_id ) );
}

/**
 * Language label for a post.
 */
function asp_language_label( $post_id = null ) {
	return asp_is_kannada( $post_id ) ? __( 'Kannada', 'asp-editorial' ) : __( 'English', 'asp-editorial' );
}

/**
 * Demo/placeholder images used when a fresh install has no posts or featured
 * images yet. They are generated placeholders; replace with real media.
 *
 * @param string $key One of the demo keys.
 * @return string URL.
 */
function asp_demo_img( $key ) {
	$base = 'https://lh3.googleusercontent.com/aida/';
	$map  = array(
		'hero'    => 'ALJJyrDGgx9RAr_Jj5jcMDbUHIbFKOMWDlpjemaiTvAX-NqfGZ3cz0Y5ahHvZ4L9fjQACwDEUJ5B08RVji5_VCGWb8ZRhn81QcoK6BwDpsok01KmG-YqVH1RoXTS-ruQc51_h5kWxPWQRzEiTMC7Z3vw3ASESx4PLtWxgiHZQAwy9CB9Z0Hs9uFEmvRw4Zd_vU0lW3LEzzrJxBTWrmnoswsGcJzgj3FhnGsyoDvsAf9gG1pOzunDIKbG7TZ8QA',
		'avatar'  => 'ALJJyrA8tTW_EgeSMKPLQv9tBEmvLnOFnuEOxreyCrywEn_SsFMptS6VsTIlorehC9dwR2I1QZMJnPJSNtR6qgEAZW_VgHMcTwr1g8RRyepQ90ao8CMFBUragQ4hEgvUUwhpUpQpXLmS7I-JksSLV4ZqLDFG6Bm4B6kxo_Q3HI99m9WAzmgT7X8S5DcO1fmLFDdm4_PurhDMkZBlzDm7kWk6TM8I6eaQOxcNGOdbhoBhYzsVRrOcQ3ICv8sC',
		'press'   => 'ALJJyrAoAMY8KCwT2HZB3tLneRAUODnmo1uG0ixRGzf-E8RSQMdzs8OI7cS48uncvjuJFtQ2chRzNNyKaCLEZwlEJDl-ZKEbRnxpWZugsl2xcRRnc705xwWtpGwdsQSDpDoukWcTyGfvrjqcBMc08aCXvzz2OnTHYRlreYboamVGoT5UoiMD3_ITAeMpeQejIBzfCYfsNODaParBCkvGgJP3fnbofPId0mVk2n1DqPQBdpQis78tIEv1FIdj',
		'quran1'  => 'ALJJyrA1U_0va-TKlu6HBn-S1MSOmKxwMi93SBYMPG_pcj7bBneSl4PpDpf64bQ0n8wovrTc_aYFovzMQ24327XTdMLJB0bDODrQisEHzCPyWw0pYKZPJalt2wGrA3gGN6fkodxApyxfpCMjv9qVpzsMJzsd0VxzsHDQB3_Kyz_ikhaoZ2iWjB42E0TJSIG-OtN0dyAtKv6NdpV3fGJU-1-JLFZcZc2dWWF48jxsBxT-3UI2bW6oGttla0R2uQ',
		'quran2'  => 'ALJJyrCWIgromxereULeT_kSdKbfTj8PdE2ZucIIZVAz83nLv--4k_aWSev29j9OXaU-Ji1j6X2cVOZ4aCP7A8-hjL9nXpRPlgSspDmsK4iiADI_Zj6qfIIDDBZGP_4PCy_rpQ7zap-xzXtEkZB5QRMFhpCl6KQVaQlghpjkQjAoRC5eGIBbwp6_F0_Ifb9LP5J3Hmx7LREhgcNsWgMCG__v_7JAoVJhoRlfONru91Uf6zYG_Gb5F3lkonujNg',
		'media'   => 'ALJJyrA2Z2ygW2ZJp6wVOujLFRulbqE_aY9nIY8xqbp6HNkrRWOc5u_Kz7h81HLYrDiVcj5Qev2VBClEc-dFrz2mjhIayEih7g62am9mh2KZdw9h6hB0j1Eq1sew1coD81J73r0wolbzEZ_d3xI0Q5LVnEVzf2E7d43epIYYnSzPvQhj62_iJo4dxkEF1WAWx9f1AfAMuH58WsWWzufsyaedJFD8FGZ2U1nfCBEvbrjcbJaVG7K-_aqFkHc',
		'civic'   => 'ALJJyrArHU8CfrKperU9xlIapkrSUWDCjXsByxsfIAQTU0pWVVaf46UBAOWVUQUAcPkHdVbmEddjaL27uW7twLToIKzl50d4sHQr-R_nGO7GqZ3LsqfioEU-KyzoP5VtEbZ6XQkw6er1xZfjIoEXi4zEfcbFMooF_SqjWaof5_fo3MYnUM0W6jMStofb6B9Aeh6ZIYQlXCfiylbR-MdYnJYqzDPQiwvkjBnwehRWyh4SMhs-oRH81XOIKmSk',
		'lecture' => 'ALJJyrBS0brJPvo7fjO1dH0BjqZVUTghIz2ofB32nS0rynFSja4qqV-sMBf6oh785rFBgI4vx8-z_HS_dcdSAIVfmdGf0HnipMgH-OdHuO_5AfozZyTK6x2lWiE0KqPcNl5ZsMnzBtLLu2i4A4i6sMLK35GVvClXg7d9wNnEl-NsTK0e-jmZWM1cknfulhTBIVwGSxIvvjZ3e-qy-MPxJonslGBqfoHIT756d7rA2DiyDtVLsujPuYgPYQmvsA',
	);
	$key = isset( $map[ $key ] ) ? $key : 'press';
	return $base . $map[ $key ];
}

/**
 * Echo a post's card image: featured image if set, else a demo placeholder.
 *
 * @param string $classes  CSS classes for the <img>.
 * @param string $demo_key Demo image key for the fallback.
 * @param string $size     Registered image size.
 */
function asp_card_image( $classes = '', $demo_key = 'press', $size = 'asp-card' ) {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( $size, array(
			'class'   => $classes,
			'loading' => 'lazy',
			'alt'     => esc_attr( get_the_title() ),
		) );
		return;
	}
	printf(
		'<img src="%1$s" alt="%2$s" loading="lazy" class="%3$s">',
		esc_url( asp_demo_img( $demo_key ) ),
		esc_attr( get_the_title() ),
		esc_attr( $classes )
	);
}

/**
 * Author avatar URL for the byline (custom logo-free): uses the post author's
 * Gravatar, falling back to the demo avatar.
 */
function asp_author_avatar_url( $size = 48 ) {
	$author_id = get_the_author_meta( 'ID' );
	if ( $author_id ) {
		$url = get_avatar_url( $author_id, array( 'size' => $size ) );
		if ( $url ) {
			return $url;
		}
	}
	return asp_demo_img( 'avatar' );
}

/**
 * Fallback for the primary menu when no menu is assigned: link Home plus a few
 * common category archives (created automatically when those categories exist).
 */
function asp_primary_menu_fallback() {
	$items = array(
		'<li class="current-menu-item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'asp-editorial' ) . '</a></li>',
	);
	$cats = array(
		'articles'       => __( 'Articles', 'asp-editorial' ),
		'qa'             => __( 'Q & A', 'asp-editorial' ),
		'quran-in-kannada' => __( 'Quran in Kannada', 'asp-editorial' ),
		'video'          => __( 'Video', 'asp-editorial' ),
	);
	foreach ( $cats as $slug => $label ) {
		$term = get_category_by_slug( $slug );
		$url  = $term ? get_category_link( $term ) : home_url( '/?s=' . rawurlencode( $label ) );
		$items[] = '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	// About → the "About" page if it exists.
	$about = get_page_by_path( 'about' );
	$about_url = $about ? get_permalink( $about ) : home_url( '/?page_id=about' );
	$items[] = '<li><a href="' . esc_url( $about_url ) . '">' . esc_html__( 'About', 'asp-editorial' ) . '</a></li>';

	echo '<ul class="asp-primary-menu">' . implode( '', $items ) . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Make sure the About page exists so /about/ works immediately (page-about.php
 * renders the built-in biography when the page has no editor content).
 *
 * Runs once per site: on theme activation, and — as a safety net for the case
 * where the theme files were overwritten in place (which does not re-fire
 * activation) — on the next admin page load. A one-time flag means it never
 * recreates the page if it is later deleted on purpose.
 */
function asp_editorial_maybe_create_about() {
	if ( get_option( 'asp_editorial_about_done' ) ) {
		return;
	}
	if ( ! get_page_by_path( 'about' ) ) {
		$page_id = wp_insert_post( array(
			'post_title'   => __( 'About', 'asp-editorial' ),
			'post_name'    => 'about',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '', // Empty → page-about.php shows the built-in biography.
			'post_author'  => get_current_user_id(),
		) );
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_option( 'asp_editorial_about_page', (int) $page_id );
		}
	}
	update_option( 'asp_editorial_about_done', 1 );
}
add_action( 'after_switch_theme', 'asp_editorial_maybe_create_about' );
add_action( 'admin_init', 'asp_editorial_maybe_create_about' );

/**
 * Trim the excerpt and keep it tidy.
 */
function asp_editorial_excerpt_length( $length ) {
	return 28;
}
add_filter( 'excerpt_length', 'asp_editorial_excerpt_length' );

function asp_editorial_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'asp_editorial_excerpt_more' );

/**
 * Default copy for the built-in About biography. Shared by the Customizer (as
 * control defaults) and page-about.php (as render fallbacks) so the two never
 * drift. Every value here is editable under Appearance → Customize → About Page.
 *
 * @return array Setting key => default string.
 */
function asp_about_defaults() {
	return array(
		'asp_about_subtitle'    => __( "Journalist, author and translator of the Holy Qur'an into Kannada — Editor-in-Chief of Varthabharathi.", 'asp-editorial' ),
		'asp_about_intro'       => __( 'Born in 1964 in Ganjimutt, a small village of <span class="text-primary font-medium">Dakshina Kannada</span> district where his father Maulana Muhammed Shafi, a theologian, was working as Imam of a Masjid. He went to school in Bailur, Adi-Udupi and Udupi. He completed his graduation under ICE, University of Madras and later pursued studies in Law at SDM Law College, Mangalore. In the meantime he chose journalism as his profession and began his career as a sub-editor in a Kannada weekly magazine in Mangalore. He studied Arabic, Persian, <span class="text-primary font-medium">Urdu</span>, Islamic theology and Muslim History under his father Maulana Shafi Saheb and later under Moulana Sayyed Yunus Saheb.', 'asp-editorial' ),
		'asp_about_career_p1'   => __( "During his career as a journalist, apart from reporting and writing his own articles, he translated many Urdu and English books into Kannada language. He was one of the members of the committee that edited the Kannada translation of the Urdu work <em>Thalkhees Thafheemul Quran</em>, titled <em>Qur'an Vyakhyana</em>. He has authored a few books in Kannada and English. His most famous English work, <em>Towards Performing Da'wah</em>, was published in UK by the International Council for Islamic Information (ICII), Leicester.", 'asp-editorial' ),
		'asp_about_career_p2'   => __( 'In 1996, Mr. Puthige, along with his associate Mr. Yaseen Malpe, launched Madhyama Kendra (Media Center), Bangalore, which is a well known institution in the State today. Its principal objective is to educate the masses on Media, Mass Communication and related topics. He is the director of the Institute of Media Studies, Bangalore, that has conducted several studies on the prevailing trends, bias and prejudices in the mainstream Media, focusing particularly on the misrepresentation, under-representation and negative stereotyping of various communities in the regional Kannada Media.', 'asp-editorial' ),
		'asp_about_quran'       => __( "<em>'Kannadadalli Qur'an Anuvada'</em> is his most celebrated work so far. It is his own translation of the entire Holy Qur'an in the Kannada language, with brief notes. Its first edition was released on 1 September 2012 by Rajarshi Dr. Virendra Heggade, Dharmadhikari of Shree Kshetra, Dharmasthala. This work has already seen 4 editions. Its third edition was published in Dubai by the Department of Islamic Affairs, Government of Dubai, UAE. The releasing ceremony in Dubai was inaugurated by Mr. MK Lootah, Ambassador of India in UAE. This lucid translation of the Qur'an is available online. The same is also available as an Android application on the Google Play store for free, with the title <em>'Quran in Kannada'</em>.", 'asp-editorial' ),
		'asp_about_langs_intro' => __( 'Puthige has served as Chief Resource Person in dozens of media workshops both in India and abroad. He is known for his proficiency in languages such as Kannada, Urdu, English, Hindi, Beary and Tulu. He can communicate in Malayalam, Tamil and Nawayat languages. Asked about Arabic and Persian, he says he is a serious student of both these languages.', 'asp-editorial' ),
		'asp_about_fluent'      => __( 'Kannada, Urdu, English, Hindi, Beary, Tulu', 'asp-editorial' ),
		'asp_about_other'       => __( 'Malayalam, Tamil, Nawayat, Arabic, Persian', 'asp-editorial' ),
	);
}

/**
 * Get an About-page text setting, falling back to the built-in default.
 */
function asp_about_text( $key ) {
	$defaults = asp_about_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Get an About-page image URL: the Customizer upload if set, else a demo image.
 */
function asp_about_image( $key, $demo_key ) {
	$url = get_theme_mod( $key, '' );
	return $url ? $url : asp_demo_img( $demo_key );
}

/**
 * Split a comma-separated setting into a trimmed list (Languages chips).
 */
function asp_about_list( $key ) {
	return array_values( array_filter( array_map( 'trim', explode( ',', (string) asp_about_text( $key ) ) ) ) );
}

/**
 * Register Customizer sections so the author card and the About biography can
 * be edited (images and text) from Appearance → Customize — no code or re-zip.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function asp_editorial_customize_register( $wp_customize ) {
	// Author card (sidebar).
	$wp_customize->add_section( 'asp_author_section', array(
		'title'    => __( 'Author Card', 'asp-editorial' ),
		'priority' => 30,
	) );
	$wp_customize->add_setting( 'asp_author_role', array(
		'default'           => __( 'Editor-in-Chief · Varthabharathi', 'asp-editorial' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'asp_author_role', array(
		'label'   => __( 'Author role / title', 'asp-editorial' ),
		'section' => 'asp_author_section',
		'type'    => 'text',
	) );
	$wp_customize->add_setting( 'asp_author_bio', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_textarea_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'asp_author_bio', array(
		'label'       => __( 'Author short bio', 'asp-editorial' ),
		'description' => __( 'Shown in the sidebar author card. Leave blank to use the site tagline / default.', 'asp-editorial' ),
		'section'     => 'asp_author_section',
		'type'        => 'textarea',
	) );

	// About page.
	$wp_customize->add_section( 'asp_about_section', array(
		'title'       => __( 'About Page', 'asp-editorial' ),
		'description' => __( 'Images and text for the built-in biography. Used while the About page has no editor content of its own; add content to the About page in the editor to override everything here.', 'asp-editorial' ),
		'priority'    => 31,
	) );

	$defaults = asp_about_defaults();

	// Two image slots.
	$wp_customize->add_setting( 'asp_about_lead_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'asp_about_lead_image', array(
		'label'       => __( 'Lead image (top)', 'asp-editorial' ),
		'description' => __( 'Large photo at the top of the biography. (A Featured image set on the About page takes precedence.)', 'asp-editorial' ),
		'section'     => 'asp_about_section',
	) ) );

	$wp_customize->add_setting( 'asp_about_career_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'asp_about_career_image', array(
		'label'       => __( 'Career image', 'asp-editorial' ),
		'description' => __( 'Photo shown beside the Career text.', 'asp-editorial' ),
		'section'     => 'asp_about_section',
	) ) );

	// Text slots.
	$text_controls = array(
		'asp_about_subtitle'    => array( __( 'Subtitle (under the title)', 'asp-editorial' ), 'text' ),
		'asp_about_intro'       => array( __( 'Intro paragraph', 'asp-editorial' ), 'textarea' ),
		'asp_about_career_p1'   => array( __( 'Career — paragraph 1', 'asp-editorial' ), 'textarea' ),
		'asp_about_career_p2'   => array( __( 'Career — paragraph 2 (beside photo)', 'asp-editorial' ), 'textarea' ),
		'asp_about_quran'       => array( __( "Qur'an translation paragraph", 'asp-editorial' ), 'textarea' ),
		'asp_about_langs_intro' => array( __( 'Languages — intro paragraph', 'asp-editorial' ), 'textarea' ),
		'asp_about_fluent'      => array( __( 'Fluent languages (comma-separated)', 'asp-editorial' ), 'text' ),
		'asp_about_other'       => array( __( 'Other languages (comma-separated)', 'asp-editorial' ), 'text' ),
	);
	foreach ( $text_controls as $key => $meta ) {
		$wp_customize->add_setting( $key, array(
			'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $meta[0],
			'section' => 'asp_about_section',
			'type'    => $meta[1],
		) );
	}
}
add_action( 'customize_register', 'asp_editorial_customize_register' );
