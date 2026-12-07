<?php
/**
 * Studio Space & Rental page fields (ACF Free)
 *
 * Lets the client edit everything on the Studio Space page
 * (page-studio-space.php) from Pages > Studio Space, in tabs:
 * Banner, Rental Availability, Board Room, Image Gallery.
 *
 * Rules the page follows:
 *   - An empty text field shows the wording from the Figma design.
 *   - An empty photo field shows the default photo in
 *     assets/images/studio/ (if that file is there).
 *   - The hours table has 6 rows. A row shows only when it has a day.
 *     The first three rows start with the design's hours.
 *   - "Hide" switches remove a box without deleting what's typed in it.
 */

/**
 * Read a text field from the Studio Space page, or use the default if it's empty.
 *
 * @param string $name    ACF field name.
 * @param string $default Text to show when the field is empty.
 * @return string
 */
function cheremosh_studio_text( $name, $default = '' ) {
	$value = function_exists( 'get_field' ) ? get_field( $name, get_queried_object_id() ) : '';

	return ( is_string( $value ) && '' !== trim( $value ) ) ? $value : $default;
}

/**
 * Is a true/false switch on the Studio Space page turned on?
 *
 * @param string $name ACF field name.
 * @return bool
 */
function cheremosh_studio_on( $name ) {
	return function_exists( 'get_field' ) && (bool) get_field( $name, get_queried_object_id() );
}

/**
 * A photo: the uploaded one, else the default file, else nothing.
 *
 * @param string $name        ACF image field name (returns an array).
 * @param string $default     File name in assets/images/studio/.
 * @param string $default_alt Alt text for the default photo.
 * @return array { url, alt } — url is '' when there's no photo at all.
 */
function cheremosh_studio_image( $name, $default, $default_alt = '' ) {
	$image = function_exists( 'get_field' ) ? get_field( $name, get_queried_object_id() ) : '';

	if ( is_array( $image ) && ! empty( $image['url'] ) ) {
		$size = ! empty( $image['sizes']['large'] ) ? $image['sizes']['large'] : $image['url'];

		return array(
			'url' => $size,
			'alt' => isset( $image['alt'] ) ? $image['alt'] : '',
		);
	}

	$file = 'assets/images/studio/' . $default;

	if ( $default && file_exists( get_theme_file_path( $file ) ) ) {
		return array(
			'url' => get_theme_file_uri( $file ),
			'alt' => $default_alt,
		);
	}

	return array( 'url' => '', 'alt' => '' );
}

/**
 * The September-to-May hours, one row per day (only rows with a day show).
 *
 * @return array Each row: day, time.
 */
function cheremosh_studio_hours() {
	// The design's hours. Rows 4–6 start empty.
	$defaults = array(
		1 => array( 'Monday - Friday', '8:00am - 5:00pm' ),
		2 => array( 'Saturday', '2:00pm - 10:00pm' ),
		3 => array( 'Sunday', '8:00am - 3:30pm' ),
	);

	$typed = false; // Has the client typed any row of their own?
	$rows  = array();

	for ( $i = 1; $i <= 6; $i++ ) {
		$day  = trim( (string) cheremosh_studio_text( "studio_hours_{$i}_day" ) );
		$time = trim( (string) cheremosh_studio_text( "studio_hours_{$i}_time" ) );

		if ( '' !== $day ) {
			$typed  = true;
			$rows[] = array( 'day' => $day, 'time' => $time );
		}
	}

	// Nothing typed yet: show the design's hours.
	if ( ! $typed ) {
		foreach ( $defaults as $row ) {
			$rows[] = array( 'day' => $row[0], 'time' => $row[1] );
		}
	}

	return $rows;
}

/**
 * One ACF field definition (keeps the list below short).
 *
 * @param string $name  Field name (also used to make the key).
 * @param string $label Label the client sees.
 * @param string $type  ACF field type.
 * @param array  $extra Any other settings.
 * @return array
 */
function cheremosh_studio_field( $name, $label, $type = 'text', $extra = array() ) {
	$field = array_merge(
		array(
			'key'   => 'field_' . $name,
			'name'  => $name,
			'label' => $label,
			'type'  => $type,
		),
		$extra
	);

	// Photos come back as an array (url, alt, sizes) and use the Media Library.
	if ( 'image' === $type ) {
		$field = array_merge(
			array(
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),
			$field
		);
	}

	return $field;
}

/**
 * Register the Studio Space page field group.
 */
function cheremosh_studio_register_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$f = array(); // Short name: the list of fields.

	// ---------- Banner ----------
	$f[] = cheremosh_studio_field( 'studio_tab_banner', 'Banner', 'tab' );
	$f[] = cheremosh_studio_field( 'studio_hero_image', 'Banner photo', 'image', array( 'instructions' => 'A wide photo, at least 1920px across. Empty = the default stage photo.' ) );
	$f[] = cheremosh_studio_field( 'studio_hero_label', 'Small label', 'text', array( 'placeholder' => 'Studio Space' ) );
	$f[] = cheremosh_studio_field( 'studio_hero_title', 'Heading', 'text', array( 'placeholder' => 'Studio Space and Rental Availability' ) );
	$f[] = cheremosh_studio_field( 'studio_hero_text', 'Intro text', 'textarea', array( 'rows' => 3, 'new_lines' => '', 'placeholder' => 'Ukrainian Cheremosh Society is honored to have such an amazing studio and we want to share it with you!' ) );

	// ---------- Rental Availability ----------
	$f[] = cheremosh_studio_field( 'studio_tab_rental', 'Rental Availability', 'tab' );
	$f[] = cheremosh_studio_field( 'studio_rental_image', 'Background photo', 'image', array( 'instructions' => 'Shows behind the availability boxes. A wide studio photo works best.' ) );
	$f[] = cheremosh_studio_field( 'studio_rental_label', 'Small label', 'text', array( 'placeholder' => 'Studio Space' ) );
	$f[] = cheremosh_studio_field( 'studio_rental_title', 'Heading', 'text', array( 'placeholder' => 'Rental Availability' ) );

	$f[] = cheremosh_studio_field( 'studio_season1_title', 'Season 1: title', 'text', array( 'placeholder' => 'September to May' ) );
	$f[] = cheremosh_studio_field(
		'studio_hours_note',
		'Season 1: hours table',
		'message',
		array( 'message' => 'Up to 6 rows. A row shows when it has a <strong>Day</strong>. Until you type any row, the design\'s hours show (Monday - Friday, Saturday, Sunday).' )
	);
	for ( $i = 1; $i <= 6; $i++ ) {
		$f[] = cheremosh_studio_field( "studio_hours_{$i}_day", "Row {$i}: day", 'text', array( 'wrapper' => array( 'width' => '50' ), 'placeholder' => 1 === $i ? 'Monday - Friday' : '' ) );
		$f[] = cheremosh_studio_field( "studio_hours_{$i}_time", "Row {$i}: time", 'text', array( 'wrapper' => array( 'width' => '50' ), 'placeholder' => 1 === $i ? '8:00am - 5:00pm' : '' ) );
	}

	$f[] = cheremosh_studio_field( 'studio_season2_hide', 'Hide Season 2', 'true_false', array( 'ui' => 1 ) );
	$f[] = cheremosh_studio_field( 'studio_season2_title', 'Season 2: title', 'text', array( 'placeholder' => 'June to August' ) );
	$f[] = cheremosh_studio_field( 'studio_season2_text', 'Season 2: text', 'textarea', array( 'rows' => 3, 'new_lines' => '', 'placeholder' => 'Availability varies due to camps & touring schedules. Please contact us for details on availability' ) );
	$f[] = cheremosh_studio_field( 'studio_season2_note', 'Season 2: note (italic)', 'text', array( 'placeholder' => 'Sunday & Wednesday evenings not available' ) );

	// ---------- Board Room ----------
	$f[] = cheremosh_studio_field( 'studio_tab_board', 'Board Room', 'tab' );
	$f[] = cheremosh_studio_field( 'studio_board_hide', 'Hide the Board Room box', 'true_false', array( 'ui' => 1 ) );
	$f[] = cheremosh_studio_field( 'studio_board_title', 'Title', 'text', array( 'placeholder' => 'Board Room' ) );
	$f[] = cheremosh_studio_field( 'studio_board_subtitle', 'When', 'text', array( 'placeholder' => 'Year Round' ) );
	$f[] = cheremosh_studio_field( 'studio_board_text', 'Text', 'text', array( 'placeholder' => 'Contact us for details on availability' ) );
	$f[] = cheremosh_studio_field( 'studio_board_button', 'Button text', 'text', array( 'placeholder' => 'Contact' ) );
	$f[] = cheremosh_studio_field( 'studio_board_link', 'Button link', 'text', array( 'placeholder' => '/contact/', 'instructions' => 'A page address like /contact/, a full link, or mailto:contact@cheremosh.ca' ) );

	// ---------- Image Gallery ----------
	$f[] = cheremosh_studio_field( 'studio_tab_gallery', 'Image Gallery', 'tab' );
	$f[] = cheremosh_studio_field( 'studio_gallery_hide', 'Hide the gallery', 'true_false', array( 'ui' => 1 ) );
	$f[] = cheremosh_studio_field( 'studio_gallery_title', 'Heading', 'text', array( 'placeholder' => 'Image Gallery' ) );
	$f[] = cheremosh_studio_field( 'studio_gallery_text', 'Intro text', 'textarea', array( 'rows' => 2, 'new_lines' => '', 'placeholder' => 'Take a look around our studio.' ) );
	$f[] = cheremosh_studio_field( 'studio_gallery_1', 'Photo 1 (tall, left)', 'image', array( 'instructions' => 'Tall photo. Shown about 5:6 (a little taller than wide).' ) );
	$f[] = cheremosh_studio_field( 'studio_gallery_2', 'Photo 2 (top right)', 'image', array( 'instructions' => 'Wide photo.' ) );
	$f[] = cheremosh_studio_field( 'studio_gallery_3', 'Photo 3 (bottom right)', 'image', array( 'instructions' => 'Wide photo.' ) );
	$f[] = cheremosh_studio_field(
		'studio_gallery_row2_note',
		'Second row (optional)',
		'message',
		array( 'message' => 'A second row of 3 photos, flipped: two wide photos on the left, one tall photo on the right. It only shows once you upload at least one of these.' )
	);
	$f[] = cheremosh_studio_field( 'studio_gallery_4', 'Photo 4 (top left)', 'image', array( 'instructions' => 'Wide photo.' ) );
	$f[] = cheremosh_studio_field( 'studio_gallery_5', 'Photo 5 (bottom left)', 'image', array( 'instructions' => 'Wide photo.' ) );
	$f[] = cheremosh_studio_field( 'studio_gallery_6', 'Photo 6 (tall, right)', 'image', array( 'instructions' => 'Tall photo.' ) );

	acf_add_local_field_group(
		array(
			'key'                   => 'group_studio_space_page',
			'title'                 => 'Studio Space Page',
			'fields'                => $f,
			'location'              => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-studio-space.php',
					),
				),
			),
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
		)
	);
}
add_action( 'acf/init', 'cheremosh_studio_register_fields' );