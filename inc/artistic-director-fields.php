<?php
/**
 * Artistic Director page fields (ACF Free)
 *
 * Registers the fields the client edits on the Artistic Director page
 * (page-artistic-director.php). The fields are split into tabs, one per
 * section of the page, so the edit screen isn't one very long list.
 *
 * Every field has a default: the text and photos from the Figma design.
 * An empty field shows the default, so the page always looks finished, and
 * clearing a field brings the design back.
 *
 * Free ACF has no "repeater" field, so things that repeat (productions,
 * awards, stats) are numbered fields: Production 1, Production 2... Each
 * production and award also has a "Hide" box to take it off the page.
 * Same approach as inc/camps-fields.php.
 *
 * @package cheremosh-theme
 */

/**
 * The page's ID, so fields are always read from the Artistic Director page.
 *
 * @return int
 */
function cheremosh_ad_page_id() {
	return get_queried_object_id();
}

/**
 * A text field from the page, or the design's text when it is empty.
 *
 * @param string $name    ACF field name.
 * @param string $default The text from the design.
 * @return string
 */
function cheremosh_ad_text( $name, $default ) {
	// function_exists() keeps the page working if ACF is ever switched off.
	$value = function_exists( 'get_field' ) ? get_field( $name, cheremosh_ad_page_id() ) : '';

	return ( is_string( $value ) && '' !== trim( $value ) ) ? $value : $default;
}

/**
 * Is a "Hide" box ticked for this field?
 *
 * @param string $name ACF field name of the true/false field.
 * @return bool
 */
function cheremosh_ad_hidden( $name ) {
	return function_exists( 'get_field' ) && (bool) get_field( $name, cheremosh_ad_page_id() );
}

/**
 * URL of a default (design) image, or '' if the file isn't in the theme.
 *
 * Looks in assets/images/artistic-director/ first, then in
 * assets/images/our-people/ (so Mykola's photo can be shared by both pages).
 *
 * @param string $file File name, e.g. 'mykola-kanevets.jpg'.
 * @return string
 */
function cheremosh_ad_default_image( $file ) {
	foreach ( array( 'artistic-director', 'our-people' ) as $folder ) {
		$path = 'assets/images/' . $folder . '/' . $file;

		if ( file_exists( get_theme_file_path( $path ) ) ) {
			return get_theme_file_uri( $path );
		}
	}

	return '';
}

/**
 * An image field from the page, or the design's image when it is empty.
 *
 * @param string $name         ACF image field name.
 * @param string $default_file Default file name ('' = no default photo).
 * @param string $default_alt  Alt text when the upload has none.
 * @return array 'url' ('' when there is no image at all) and 'alt'.
 */
function cheremosh_ad_image( $name, $default_file, $default_alt ) {
	$image = function_exists( 'get_field' ) ? get_field( $name, cheremosh_ad_page_id() ) : '';

	if ( is_array( $image ) && ! empty( $image['url'] ) ) {
		return array(
			'url' => $image['url'],
			'alt' => ! empty( $image['alt'] ) ? $image['alt'] : $default_alt,
		);
	}

	return array(
		'url' => $default_file ? cheremosh_ad_default_image( $default_file ) : '',
		'alt' => $default_alt,
	);
}

/**
 * Print a photo, or the grey placeholder box from the design when there's none.
 *
 * @param array  $image From cheremosh_ad_image().
 * @param string $class CSS class for the photo or the box.
 */
function cheremosh_ad_picture( $image, $class ) {
	if ( $image['url'] ) {
		printf(
			'<img class="%1$s" src="%2$s" alt="%3$s" loading="lazy">',
			esc_attr( $class ),
			esc_url( $image['url'] ),
			esc_attr( $image['alt'] )
		);
		return;
	}

	// Grey box with a small picture icon, as in the design. Decoration only.
	printf(
		'<div class="%s ad-placeholder" aria-hidden="true"><svg viewBox="0 0 24 24" width="64" height="64"><path fill="currentColor" d="M21 19V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2zM8.5 13.5l2.5 3 3.5-4.5 4.5 6H5l3.5-4.5z"/></svg></div>',
		esc_attr( $class )
	);
}

/**
 * Print text as paragraphs: a blank line in the field starts a new paragraph.
 *
 * @param string $text Plain text from a textarea field.
 */
function cheremosh_ad_paragraphs( $text ) {
	$paragraphs = preg_split( '/\n\s*\n/', trim( $text ) );

	foreach ( $paragraphs as $paragraph ) {
		echo '<p>' . esc_html( trim( $paragraph ) ) . '</p>';
	}
}

/**
 * The YouTube video ID from a YouTube link, or '' if it isn't one.
 *
 * Accepts youtu.be/ID, youtube.com/watch?v=ID and youtube.com/embed/ID.
 *
 * @param string $url A YouTube link.
 * @return string
 */
function cheremosh_ad_youtube_id( $url ) {
	if ( preg_match( '~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $url, $match ) ) {
		return $match[1];
	}

	return '';
}

/**
 * Link to the Artistic Director page, found by its template (not its slug),
 * so the "Meet Mykola" button on Our People keeps working if the page is
 * renamed. Returns '' when the page doesn't exist yet.
 *
 * @return string
 */
function cheremosh_ad_page_url() {
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'meta_key'       => '_wp_page_template',     // Where WordPress saves a page's template.
			'meta_value'     => 'page-artistic-director.php',
			'posts_per_page' => 1,
		)
	);

	return $pages ? get_permalink( $pages[0] ) : '';
}

/**
 * Build one field definition.
 *
 * @param string $name  Field name, used in get_field(). Empty for tabs.
 * @param string $label Label shown in wp-admin.
 * @param string $type  text, textarea, image, url, true_false or tab.
 * @param string $help  Optional instructions shown under the label.
 * @return array
 */
function cheremosh_ad_field( $name, $label, $type = 'text', $help = '' ) {
	$field = array(
		// Tabs have no name, so their key is built from the label instead.
		'key'          => 'field_ad_' . ( $name ? $name : sanitize_title( $label ) . '_tab' ),
		'label'        => $label,
		'name'         => $name,
		'type'         => $type,
		'instructions' => $help,
	);

	if ( 'image' === $type ) {
		$field['return_format'] = 'array'; // Gives us url and alt.
		$field['preview_size']  = 'medium';
	}

	if ( 'textarea' === $type ) {
		$field['rows'] = 4;
	}

	if ( 'true_false' === $type ) {
		$field['ui'] = 1; // An on/off switch instead of a plain box.
	}

	if ( 'tab' === $type ) {
		$field['placement'] = 'top';
	}

	return $field;
}

/**
 * Register the Artistic Director page field group.
 */
function cheremosh_ad_register_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$text_note  = 'Leave empty to use the wording from the design.';
	$photo_note = 'Leave empty to use the photo from the design.';
	$para_note  = 'Leave a blank line between paragraphs. ' . $text_note;

	$fields = array(
		// 1. Hero.
		cheremosh_ad_field( '', 'Hero', 'tab' ),
		cheremosh_ad_field( 'ad_hero_photo', 'Photo', 'image', 'Tall portrait, about 960 × 1120 pixels. ' . $photo_note ),
		cheremosh_ad_field( 'ad_hero_label', 'Small label above the name', 'text', $text_note ),
		cheremosh_ad_field( 'ad_hero_name', 'Name' ),
		cheremosh_ad_field( 'ad_hero_text', 'Short biography', 'textarea' ),
		cheremosh_ad_field( 'ad_hero_quote', 'Pull quote', 'textarea', 'No quotation marks needed: they are added for you.' ),
		cheremosh_ad_field( 'ad_hero_quote_by', 'Who said the quote' ),

		// 2. His Journey.
		cheremosh_ad_field( '', 'Journey', 'tab' ),
		cheremosh_ad_field( 'ad_journey_label', 'Small label above the heading', 'text', $text_note ),
		cheremosh_ad_field( 'ad_journey_heading', 'Heading' ),
	);

	for ( $n = 1; $n <= 3; $n++ ) {
		$fields[] = cheremosh_ad_field( "ad_journey_{$n}_title", "Column {$n}: title" );
		$fields[] = cheremosh_ad_field( "ad_journey_{$n}_text", "Column {$n}: text", 'textarea' );
	}

	// 3. Major Productions (the carousel).
	$fields[] = cheremosh_ad_field( '', 'Productions', 'tab' );
	$fields[] = cheremosh_ad_field( 'ad_productions_label', 'Small label above the heading', 'text', $text_note );
	$fields[] = cheremosh_ad_field( 'ad_productions_heading', 'Heading' );
	$fields[] = cheremosh_ad_field( 'ad_productions_intro', 'Intro text', 'textarea' );

	for ( $n = 1; $n <= 9; $n++ ) {
		$fields[] = cheremosh_ad_field( "ad_production_{$n}_hide", "Production {$n}: hide this card", 'true_false', 'Switch on to take this production off the page.' );
		$fields[] = cheremosh_ad_field( "ad_production_{$n}_title", "Production {$n}: name" );
		$fields[] = cheremosh_ad_field( "ad_production_{$n}_text", "Production {$n}: short description", 'textarea' );
		$fields[] = cheremosh_ad_field( "ad_production_{$n}_image", "Production {$n}: photo", 'image', 'Landscape, about 600 × 480 pixels. ' . $photo_note );
	}

	// 4. Choreography & Artistic Vision.
	$fields = array_merge(
		$fields,
		array(
			cheremosh_ad_field( '', 'Choreography', 'tab' ),
			cheremosh_ad_field( 'ad_vision_image', 'Photo', 'image', 'Portrait, about 1000 × 1060 pixels. Leave empty to show the grey box from the design.' ),
			cheremosh_ad_field( 'ad_vision_label', 'Small label above the heading', 'text', $text_note ),
			cheremosh_ad_field( 'ad_vision_heading', 'Heading' ),
			cheremosh_ad_field( 'ad_vision_text', 'Text', 'textarea' ),
			cheremosh_ad_field( 'ad_vision_list_title', 'Left list: title' ),
			cheremosh_ad_field( 'ad_vision_list', 'Left list: items', 'textarea', 'One item per line.' ),
			cheremosh_ad_field( 'ad_vision_collab_title', 'Right column: title' ),
			cheremosh_ad_field( 'ad_vision_collab_text', 'Right column: text', 'textarea' ),

			// 5. Teacher and Mentor.
			cheremosh_ad_field( '', 'Teacher', 'tab' ),
			cheremosh_ad_field( 'ad_teacher_label', 'Small label above the heading', 'text', $text_note ),
			cheremosh_ad_field( 'ad_teacher_heading', 'Heading' ),
			cheremosh_ad_field( 'ad_teacher_text', 'Text', 'textarea', $para_note ),
			cheremosh_ad_field( 'ad_teacher_button', 'Button text' ),
			cheremosh_ad_field( 'ad_teacher_link', 'Button link', 'url', 'Leave empty to link to the Faculty & Instructors page.' ),
			cheremosh_ad_field( 'ad_teacher_image', 'Photo', 'image', 'Portrait, about 1000 × 1060 pixels. Leave empty to show the grey box from the design.' ),
			cheremosh_ad_field( 'ad_teacher_card_label', 'Red card: small label' ),
			cheremosh_ad_field( 'ad_teacher_card_title', 'Red card: main text', 'textarea' ),
			cheremosh_ad_field( 'ad_teacher_card_text', 'Red card: small text under it' ),
		)
	);

	for ( $n = 1; $n <= 3; $n++ ) {
		$fields[] = cheremosh_ad_field( "ad_stat_{$n}_number", "Stat {$n}: big number or words", 'text', 'For example: 160+' );
		$fields[] = cheremosh_ad_field( "ad_stat_{$n}_text", "Stat {$n}: text under it" );
	}

	// 6. Awards & Recognition.
	$fields = array_merge(
		$fields,
		array(
			cheremosh_ad_field( '', 'Awards', 'tab' ),
			cheremosh_ad_field( 'ad_awards_label', 'Small label above the heading', 'text', $text_note ),
			cheremosh_ad_field( 'ad_awards_heading', 'Heading' ),
			cheremosh_ad_field( 'ad_awards_intro', 'Intro text', 'textarea' ),
			cheremosh_ad_field( 'ad_awards_feature_meta', 'Red feature card: small top line', 'text', 'For example: Euro Folk Festival | Bulgaria | 2011' ),
			cheremosh_ad_field( 'ad_awards_feature_title', 'Red feature card: heading' ),
			cheremosh_ad_field( 'ad_awards_feature_text', 'Red feature card: text', 'textarea' ),
		)
	);

	for ( $n = 1; $n <= 6; $n++ ) {
		$fields[] = cheremosh_ad_field( "ad_award_{$n}_hide", "Award {$n}: hide", 'true_false', 6 === $n ? 'Award 6 is a spare: it only shows when you fill in its name.' : 'Switch on to take this award off the timeline.' );
		$fields[] = cheremosh_ad_field( "ad_award_{$n}_year", "Award {$n}: year" );
		$fields[] = cheremosh_ad_field( "ad_award_{$n}_title", "Award {$n}: name" );
		$fields[] = cheremosh_ad_field( "ad_award_{$n}_text", "Award {$n}: short description", 'textarea' );
	}

	$fields = array_merge(
		$fields,
		array(
			cheremosh_ad_field( 'ad_awards_also_title', '"Also honoured" title' ),
			cheremosh_ad_field( 'ad_awards_also_text', '"Also honoured" text', 'textarea' ),

			// 7. A Lasting Legacy.
			cheremosh_ad_field( '', 'Legacy', 'tab' ),
			cheremosh_ad_field( 'ad_legacy_label', 'Small label above the heading', 'text', $text_note ),
			cheremosh_ad_field( 'ad_legacy_heading', 'Heading' ),
			cheremosh_ad_field( 'ad_legacy_text', 'Text', 'textarea', $para_note ),

			// 8. Video.
			cheremosh_ad_field( '', 'Video', 'tab' ),
			cheremosh_ad_field( 'ad_video_label', 'Small label above the heading', 'text', $text_note ),
			cheremosh_ad_field( 'ad_video_heading', 'Heading' ),
			cheremosh_ad_field( 'ad_video_text', 'Text', 'textarea' ),
			cheremosh_ad_field( 'ad_video_url', 'YouTube link', 'url', 'Paste the YouTube address, e.g. https://youtu.be/... Leave empty to use the video from the design.' ),
			cheremosh_ad_field( 'ad_video_image', 'Cover photo', 'image', 'Wide, about 2560 × 1476 pixels. Shown until the visitor presses play. ' . $photo_note ),
		)
	);

	acf_add_local_field_group(
		array(
			'key'        => 'group_artistic_director_page',
			'title'      => 'Artistic Director page content',
			'fields'     => $fields,
			'location'   => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-artistic-director.php',
					),
				),
			),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'active'     => true,
		)
	);
}
add_action( 'acf/init', 'cheremosh_ad_register_fields' );