<?php
/**
 * Theme functions
 *
 * Loads the theme's setup, content types and Customizer settings,
 * adds WooCommerce support, and loads front-end styles and scripts.
 */

// Theme features and menu locations (title tag, thumbnails, logo, menus).
require get_template_directory() . '/inc/setup.php';

// Custom post types, taxonomies and ACF fields (programs, instructors, people).
require get_template_directory() . '/inc/content-types.php';

// Customizer settings (Appearance > Customize), e.g. the announcement bar.
require get_template_directory() . '/inc/customizer.php';

// Keeps failed logins on our own Log In page instead of wp-login.php.
require get_template_directory() . '/inc/login.php';

// Handles sign-up form submissions from page-signup.php.
require get_template_directory() . '/inc/signup.php';

// Editable homepage content (text, links and photos the client can change).
require get_template_directory() . '/inc/homepage-fields.php';

// Camps page fields (ACF Free): editable text and images for page-camps.php.
require get_template_directory() . '/inc/camps-fields.php';

// Artistic Director page fields (ACF Free): editable text, photos, productions and awards.
require get_template_directory() . '/inc/artistic-director-fields.php';

// Festival video tutorial links (ACF Free): editable links for the tutorials page.
require get_template_directory() . '/inc/festival-videos-fields.php';

// Faculty & Instructors page fields (banner and "Ready to start dancing?").
require get_template_directory() . '/inc/instructors-page-fields.php';

// Our People page fields (ACF Free): editable text, photos and board links.
require get_template_directory() . '/inc/our-people-fields.php';

// Announcements (custom post type): short notices shown on the account dashboard.
require get_template_directory() . '/inc/announcements.php';

// Links an instructor's bio to their website login, for the account dashboard.
require get_template_directory() . '/inc/instructor-user-field.php';

// Class times (custom post type): the weekly schedule rows on Dance with Us.
require get_template_directory() . '/inc/class-times.php';


// Tuition fees (custom post type): the fee table rows on Dance with Us.
require get_template_directory() . '/inc/tuition-fees.php';

// Festival Donation page fields (donation link and minimum).
require get_template_directory() . '/inc/festival-donation-fields.php';

// FAQ page fields (ACF Free): banner, up to 5 topics of 8 questions, contact box.
require get_template_directory() . '/inc/faq-fields.php';

// Studio Space page fields (ACF Free): banner, hours, Board Room, gallery.
require get_template_directory() . '/inc/studio-space-fields.php';
/**

 * Find the My Account page by its template, not its slug.
 *
 * WooCommerce makes its own page with the slug "my-account", which can clash
 * with ours. Our page uses the "Account" template (page-account.php), so we
 * look for that first, and only fall back to the slug if none is found.
 *
 * @return WP_Post|null The account page, or null if it doesn't exist yet.
 */
function cheremosh_get_account_page() {
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'meta_key'       => '_wp_page_template',   // Where WordPress saves a page's template.
			'meta_value'     => 'page-account.php',    // Our Account template.
			'posts_per_page' => 1,
		)
	);

	return $pages ? $pages[0] : get_page_by_path( 'my-account' );
}

/**
 * Tell WooCommerce this theme supports it (Sam).
 */
function cheremosh_add_woocommerce_support() {
	add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'cheremosh_add_woocommerce_support' );

/**
 * Create the Shop categories from the design (Team Wear, Fundraising, etc.).
 *
 * Runs on every page load, but only adds a category if it doesn't exist yet,
 * so it's safe to leave in. Categories can still be renamed or added to in
 * wp-admin > Products > Categories.
 */
function cheremosh_create_shop_categories() {
	// Only run if WooCommerce is active (it registers the product_cat taxonomy).
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return;
	}

	$categories = array(
		'Team Wear',
		'Fundraising',
		'Ukrainian Artwork',
		'Ukrainian Dance Music',
		'Ukrainian Dance Videos',
	);

	foreach ( $categories as $category_name ) {
		// term_exists() checks by name, so we never create duplicates.
		if ( ! term_exists( $category_name, 'product_cat' ) ) {
			wp_insert_term( $category_name, 'product_cat' );
		}
	}
}
add_action( 'init', 'cheremosh_create_shop_categories', 20 ); // 20 = after WooCommerce registers its taxonomies.

/**
 * Work out a version number for one of our own CSS or JS files.
 *
 * Browsers cache these files hard. WordPress adds ?ver=... to the URL, and the
 * browser only fetches a fresh copy when that number changes.
 *
 * We used to pass the theme version from style.css, which never changes — so
 * every edit we made stayed invisible until someone hard-refreshed. (That's
 * exactly what bit us while building the cards.)
 *
 * filemtime() returns the moment the file was last saved, so the version
 * changes automatically whenever we edit it, and visitors always get the
 * current file without being told to clear anything.
 *
 * @param string $relative_path Path inside the theme, e.g. 'assets/css/main.css'.
 * @return string|int The file's last-modified time, or the theme version as a fallback.
 */
function cheremosh_asset_version( $relative_path ) {
	$file = get_theme_file_path( $relative_path );

	// file_exists() guards against a typo'd path returning false and breaking the URL.
	return file_exists( $file ) ? filemtime( $file ) : wp_get_theme()->get( 'Version' );
}

/**
 * Load front-end styles and scripts.
 *
 * get_theme_file_uri() builds the URL to a file in this theme.
 */
function cheremosh_enqueue_scripts() {
	// main.css: the theme's own styles (header, footer, hero, cards).
	// theme.json styles load first (WordPress does that automatically),
	// so this file can build on top of them.
	wp_enqueue_style(
		'cheremosh-main',                                   // A unique name for this stylesheet.
		get_theme_file_uri( 'assets/css/main.css' ),        // Where the file is.
		array(),                                            // Other stylesheets it needs first (none).
		cheremosh_asset_version( 'assets/css/main.css' )    // Changes whenever we save the file.
	);

	// hero-video.js: adds the Pause/Play button to background videos in Cover blocks.
	wp_enqueue_script(
		'cheremosh-hero-video',                              // A unique name for this script.
		get_theme_file_uri( 'assets/js/hero-video.js' ),     // Where the file is.
		array(),                                             // Other scripts it needs first (none).
		cheremosh_asset_version( 'assets/js/hero-video.js' ),
		array(
			'strategy'  => 'defer', // Download alongside the page, run after it's built.
			'in_footer' => true,    // Load at the bottom of the page.
		)
	);

	// mobile-menu.js: opens and closes the main menu on small screens.
	// Loaded on every page because the header is on every page.
	wp_enqueue_script(
		'cheremosh-mobile-menu',
		get_theme_file_uri( 'assets/js/mobile-menu.js' ),
		array(),
		cheremosh_asset_version( 'assets/js/mobile-menu.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// dance-programs.js: arrows and dots for the program carousel.
	// Only loaded on the Dance with Us page.
	if ( is_page( 'dance-with-us' ) ) {
		wp_enqueue_script(
			'cheremosh-dance-programs',
			get_theme_file_uri( 'assets/js/dance-programs.js' ),
			array(),
			cheremosh_asset_version( 'assets/js/dance-programs.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
    

      	// Studio Space page only: its stylesheet.
		if ( is_page_template( 'page-studio-space.php' ) || is_page( 'studio-space-rental' ) ) {
		wp_enqueue_style( 'cheremosh-studio-space',
		 get_theme_file_uri( 'assets/css/studio-space.css' ),
		  array( 'cheremosh-main' ), 
		  cheremosh_asset_version( 'assets/css/studio-space.css' ) );
	}

		// FAQ page only: its stylesheet and the search script.
		if ( is_page_template( 'page-faq.php' ) || is_page( 'faq' ) ) {
		wp_enqueue_style( 'cheremosh-faq', get_theme_file_uri( 'assets/css/faq.css' ), array( 'cheremosh-main' ), cheremosh_asset_version( 'assets/css/faq.css' ) );
		wp_enqueue_script( 'cheremosh-faq', get_theme_file_uri( 'assets/js/faq.js' ), array(), cheremosh_asset_version( 'assets/js/faq.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}

	// event-countdown.js: counts down to the start of an event.
	// Only loaded on single event pages.
	if ( is_singular( 'events' ) ) {
		wp_enqueue_script(
			'cheremosh-event-countdown',
			get_theme_file_uri( 'assets/js/event-countdown.js' ),
			array(),
			cheremosh_asset_version( 'assets/js/event-countdown.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

		// Our People page only: its own stylesheet, loaded after main.css.
	if ( is_page( 'our-people' ) ) {
		wp_enqueue_style(
			'cheremosh-our-people',
			get_theme_file_uri( 'assets/css/our-people.css' ),
			array( 'cheremosh-main' ),
			cheremosh_asset_version( 'assets/css/our-people.css' )
		);
	}

		// Artistic Director page only: its stylesheet and script.
	if ( is_page_template( 'page-artistic-director.php' ) ) {
		wp_enqueue_style(
			'cheremosh-artistic-director',
			get_theme_file_uri( 'assets/css/artistic-director.css' ),
			array( 'cheremosh-main' ),
			cheremosh_asset_version( 'assets/css/artistic-director.css' )
		);
		wp_enqueue_script(
			'cheremosh-artistic-director',
			get_theme_file_uri( 'assets/js/artistic-director.js' ),
			array(),
			cheremosh_asset_version( 'assets/js/artistic-director.js' ),
			array( 'strategy' => 'defer', 'in_footer' => true )
		);
	}

		// Faculty & Instructors page only: its stylesheet and the Read more script.
	if ( is_page( 'sod-instructors' ) || is_page_template( 'page-sod-instructors.php' ) ) {
		wp_enqueue_style(
			'cheremosh-instructors',
			get_theme_file_uri( 'assets/css/instructors.css' ),
			array( 'cheremosh-main' ),
			cheremosh_asset_version( 'assets/css/instructors.css' )
		);
		wp_enqueue_script(
			'cheremosh-instructors',
			get_theme_file_uri( 'assets/js/instructors.js' ),
			array(),
			cheremosh_asset_version( 'assets/js/instructors.js' ),
			array( 'strategy' => 'defer', 'in_footer' => true )
		);
	}

	// Camps page only: camps.js (carousel) and camps-faq.js (FAQ accordion).
	// The Camps styles are in main.css and camps.css.
	if ( is_page( 'camps' ) ) {
		wp_enqueue_script(
			'cheremosh-camps',
			get_theme_file_uri( 'assets/js/camps.js' ),
			array(),
			cheremosh_asset_version( 'assets/js/camps.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);

		wp_enqueue_script(
			'cheremosh-camps-faq',
			get_theme_file_uri( 'assets/js/camps-faq.js' ),
			array(),
			cheremosh_asset_version( 'assets/js/camps-faq.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	// Camp Registration success page only: its own stylesheet .
		// Camp Registration page only: success pop-up (styles and script).
	if ( is_page( 'camp-registration' ) ) {
		wp_enqueue_script(
			'cheremosh-camp-modal',
			get_theme_file_uri( 'assets/js/camp-registration-modal.js' ),
			array(),
			cheremosh_asset_version( 'assets/js/camp-registration-modal.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}


	// product-gallery.js: swaps the big photo when a small one is clicked.
	// Only loaded on single product pages.
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_script(
			'cheremosh-product-gallery',
			get_theme_file_uri( 'assets/js/product-gallery.js' ),
			array(),
			cheremosh_asset_version( 'assets/js/product-gallery.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

			// Single instructor and single person pages (e.g. /instructors/vanessa-wiebe/,
			// /people/mykola-kanevets/): the shared stylesheet for a person's page.
			if ( is_singular( array( 'instructors', 'people' ) ) ) {
			wp_enqueue_style(
			'cheremosh-instructor-single',
			get_theme_file_uri( 'assets/css/instructor-single.css' ),
			array( 'cheremosh-main' ),
			cheremosh_asset_version( 'assets/css/instructor-single.css' )
		);
	}

	// Homepage only: the two sliders (shop row and supporter logos).
	if ( is_front_page() ) {

		// home-shop-slider.js: arrows and dots for the shop row.
		wp_enqueue_script(
			'cheremosh-home-shop-slider',
			get_theme_file_uri( 'assets/js/home-shop-slider.js' ),
			array(),
			cheremosh_asset_version( 'assets/js/home-shop-slider.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);

		

		// home-supporters-slider.js: arrows and dots for the supporter logos.
		wp_enqueue_script(
			'cheremosh-home-supporters-slider',
			get_theme_file_uri( 'assets/js/home-supporters-slider.js' ),
			array(),
			cheremosh_asset_version( 'assets/js/home-supporters-slider.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'cheremosh_enqueue_scripts' );