<?php
/**
 * Our People page fields (ACF Free)
 *
 * Two field groups:
 *
 *   1. "Our People page content": shown when editing the Our People page.
 *      The client changes the wording, photos and button links here.
 *      Fields are split into tabs (Banner, Artistic Director, Founders...)
 *      so the edit screen isn't one very long list.
 *
 *   2. "Person: job title and links": shown on every People entry.
 *      Adds a job title and LinkedIn / X / website links for Board cards.
 *      (Sam's "Info" group in content-types.php already has photo and bio,
 *      so we don't repeat those here.)
 *
 * When a field is left empty, the page shows the original design text and
 * photos (the defaults), so nothing looks broken before the client fills
 * things in, and clearing a field always brings the design back.
 *
 * Only text, textarea, image, url and tab fields: no ACF Pro needed.
 * Same pattern as inc/camps-fields.php.
 *
 * @package cheremosh-theme
 */

/**
 * Get a text field from the Our People page, or the fallback when empty.
 *
 * $post_id matters: inside a loop of People, get_field() would otherwise
 * read from that person instead of the page.
 *
 * @param string $name    ACF field name.
 * @param string $default Fallback text from the design.
 * @param int    $post_id The Our People page ID.
 * @return string
 */
function cheremosh_people_text( $name, $default, $post_id ) {
	// function_exists() keeps the page working if ACF is ever switched off.
	$value = function_exists( 'get_field' ) ? get_field( $name, $post_id ) : '';

	return ( is_string( $value ) && '' !== trim( $value ) ) ? $value : $default;
}

/**
 * Get an image field from the Our People page, or the fallback image.
 *
 * @param string $name        ACF field name.
 * @param string $default_url Fallback image URL from the theme folder.
 * @param string $default_alt Fallback alt text.
 * @param int    $post_id     The Our People page ID.
 * @return array 'url', 'alt', 'width' and 'height' keys.
 */
function cheremosh_people_image( $name, $default_url, $default_alt, $post_id ) {
	$image = function_exists( 'get_field' ) ? get_field( $name, $post_id ) : '';

	if ( is_array( $image ) && ! empty( $image['url'] ) ) {
		return array(
			'url'    => $image['url'],
			'alt'    => ! empty( $image['alt'] ) ? $image['alt'] : $default_alt,
			'width'  => ! empty( $image['width'] ) ? (int) $image['width'] : 0,
			'height' => ! empty( $image['height'] ) ? (int) $image['height'] : 0,
		);
	}

	return array(
		'url'    => $default_url,
		'alt'    => $default_alt,
		'width'  => 0,
		'height' => 0,
	);
}

/**
 * URL of one of the page's default images, or '' if the file isn't there.
 *
 * The defaults are the photos from the Figma design, saved in
 * assets/images/our-people/. They show until the admin uploads their own.
 * Checking the file first means a missing file never shows a broken image.
 *
 * @param string $file File name inside assets/images/our-people/, e.g. 'banner.jpg'.
 * @return string
 */
function cheremosh_people_default_image( $file ) {
	$path = 'assets/images/our-people/' . $file;

	return file_exists( get_theme_file_path( $path ) ) ? get_theme_file_uri( $path ) : '';
}

/**
 * URL of the red-and-blue ribbon decoration, or '' if the file isn't there.
 *
 * @return string
 */
function cheremosh_people_ribbon_url() {
	return cheremosh_people_default_image( 'ribbon.svg' );
}

/**
 * Build one field definition.
 *
 * @param string $name  Field name, used in get_field(). Empty for tabs.
 * @param string $label Label shown in wp-admin.
 * @param string $type  text, textarea, image, url or tab.
 * @param string $help  Optional instructions shown under the label.
 * @return array
 */
function cheremosh_people_field( $name, $label, $type = 'text', $help = '' ) {
	$field = array(
		// Tabs have no name, so their key is built from the label instead.
		'key'          => 'field_people_' . ( $name ? $name : sanitize_title( $label ) . '_tab' ),
		'label'        => $label,
		'name'         => $name,
		'type'         => $type,
		'instructions' => $help,
	);

	if ( 'image' === $type ) {
		$field['return_format'] = 'array'; // Gives us url, alt, width and height.
		$field['preview_size']  = 'medium';
	}

	if ( 'textarea' === $type ) {
		$field['rows'] = 4;
	}

	if ( 'tab' === $type ) {
		$field['placement'] = 'top';
	}

	return $field;
}

/**
 * Register both field groups.
 */
function cheremosh_people_register_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$empty_note   = 'Leave empty to use the original wording from the design.';
	$photo_note   = 'Leave empty to use the photo from the design.';

	/*
	 * GROUP 1: the Our People page.
	 */
	$page_fields = array(
		// Banner.
		cheremosh_people_field( '', 'Banner', 'tab' ),
		cheremosh_people_field( 'people_banner_tagline', 'Small text above the page title', 'text', 'The page title itself is the normal page title. The banner photo is the Featured image (no Featured image = the photo from the design).' ),

		// Artistic Director. Name and photo come from the People entry with the "Artistic Director" role.
		cheremosh_people_field( '', 'Artistic Director', 'tab' ),
		cheremosh_people_field( 'people_director_label', 'Small label above the name', 'text', 'Name and photo come from People (role: Artistic Director). With no photo there, or no such entry yet, the design\'s name and photo show. ' . $empty_note ),
		cheremosh_people_field( 'people_director_text', 'Short biography', 'textarea', $empty_note ),
		cheremosh_people_field( 'people_director_quote', 'Pull quote', 'textarea', 'No quotation marks needed: they are added for you.' ),
		cheremosh_people_field( 'people_director_quote_by', 'Who said the quote' ),
		cheremosh_people_field( 'people_director_button', 'Button text', 'text', 'The button opens the Artistic Director\'s own page.' ),

		// Founders.
		cheremosh_people_field( '', 'Founders', 'tab' ),
		cheremosh_people_field( 'people_founders_label', 'Small label above the name' ),
		cheremosh_people_field( 'people_founders_name', 'Names' ),
		cheremosh_people_field( 'people_founders_text', 'Text', 'textarea', $empty_note ),
		cheremosh_people_field( 'people_founders_photo', 'Photo', 'image', 'About 960 × 920 pixels. ' . $photo_note ),

		// Festival Director.
		cheremosh_people_field( '', 'Festival Director', 'tab' ),
		cheremosh_people_field( 'people_festival_label', 'Small label above the name' ),
		cheremosh_people_field( 'people_festival_name', 'Name' ),
		cheremosh_people_field( 'people_festival_photo', 'Photo', 'image', 'Tall portrait, about 690 × 1120 pixels. ' . $photo_note ),

		// Instructors.
		cheremosh_people_field( '', 'Instructors', 'tab' ),
		cheremosh_people_field( 'people_instructors_label', 'Small label above the heading', 'text', 'The instructor cards come from the Instructors menu in wp-admin. Until an instructor is added there, the three instructors from the design show.' ),
		cheremosh_people_field( 'people_instructors_heading', 'Heading' ),
		cheremosh_people_field( 'people_instructors_intro', 'Intro text', 'textarea', $empty_note ),
		cheremosh_people_field( 'people_instructors_button', 'Button text' ),
		cheremosh_people_field( 'people_instructors_link', 'Button link', 'url', 'Leave empty to link to the Faculty & Instructors page.' ),

		// Board.
		cheremosh_people_field( '', 'Board', 'tab' ),
		cheremosh_people_field( 'people_board_label', 'Small label above the heading', 'text', 'The board cards come from People (role: Board).' ),
		cheremosh_people_field( 'people_board_heading', 'Heading' ),

		// We're Hiring strip.
		cheremosh_people_field( '', 'We\'re Hiring', 'tab' ),
		cheremosh_people_field( 'people_hiring_heading', 'Heading' ),
		cheremosh_people_field( 'people_hiring_text', 'Text', 'textarea' ),
		cheremosh_people_field( 'people_hiring_button', 'Button text' ),
		cheremosh_people_field( 'people_hiring_link', 'Button link', 'url', 'Leave empty to link to the Contact page.' ),
	);

	acf_add_local_field_group(
		array(
			'key'        => 'group_our_people_page',
			'title'      => 'Our People page content',
			'fields'     => $page_fields,
			'location'   => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-our-people.php', // Needs "Template Name: Our People" chosen on the page.
					),
				),
			),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'active'     => true,
		)
	);

	/*
	 * GROUP 2: extra fields on each People entry (used by the Board cards).
	 */
	$person_fields = array(
		cheremosh_people_field( 'person_job_title', 'Job title', 'text', 'For example: Board Chair, Treasurer.' ),
		cheremosh_people_field( 'person_linkedin', 'LinkedIn link', 'url', 'Optional. The icon only shows when a link is filled in.' ),
		cheremosh_people_field( 'person_x', 'X (Twitter) link', 'url', 'Optional.' ),
		cheremosh_people_field( 'person_website', 'Website link', 'url', 'Optional.' ),
	);

	acf_add_local_field_group(
		array(
			'key'        => 'group_person_extra',
			'title'      => 'Person: job title and links',
			'fields'     => $person_fields,
			'location'   => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'people',
					),
				),
			),
			'menu_order' => 1, // Shows under Sam's "Info" group.
			'position'   => 'normal',
			'style'      => 'default',
			'active'     => true,
		)
	);
}
add_action( 'acf/init', 'cheremosh_people_register_fields' );