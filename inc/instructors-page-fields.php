<?php
/**
 * Faculty & Instructors page fields (ACF Free)
 *
 * The wording on the Faculty & Instructors page (page-sod-instructors.php)
 * that isn't part of an instructor: the banner and the "Ready to start
 * dancing?" section. The instructors themselves come from the Instructors
 * menu in wp-admin.
 *
 * Every field has a default (the text from the Figma design), so an empty
 * field never leaves a gap, and clearing a field brings the design back.
 *
 * @package cheremosh-theme
 */

/**
 * A text field from this page, or the design's text when it is empty.
 *
 * @param string $name    ACF field name.
 * @param string $default The text from the design.
 * @return string
 */
function cheremosh_sod_text( $name, $default ) {
	// get_queried_object_id(): always this page, even inside the instructors loop.
	$value = function_exists( 'get_field' ) ? get_field( $name, get_queried_object_id() ) : '';

	return ( is_string( $value ) && '' !== trim( $value ) ) ? $value : $default;
}

/**
 * URL of a default (design) image, or '' if the file isn't in the theme.
 *
 * Looks in assets/images/instructors/ first, then assets/images/our-people/,
 * so photos already exported for Our People are reused here.
 *
 * @param string $file File name, e.g. 'banner.jpg'.
 * @return string
 */
function cheremosh_sod_default_image( $file ) {
	foreach ( array( 'instructors', 'our-people' ) as $folder ) {
		$path = 'assets/images/' . $folder . '/' . $file;

		if ( file_exists( get_theme_file_path( $path ) ) ) {
			return get_theme_file_uri( $path );
		}
	}

	return '';
}

/**
 * Build one field definition.
 *
 * @param string $name  Field name. Empty for tabs.
 * @param string $label Label shown in wp-admin.
 * @param string $type  text, textarea, url or tab.
 * @param string $help  Optional instructions under the label.
 * @return array
 */
function cheremosh_sod_field( $name, $label, $type = 'text', $help = '' ) {
	$field = array(
		'key'          => 'field_sod_' . ( $name ? $name : sanitize_title( $label ) . '_tab' ),
		'label'        => $label,
		'name'         => $name,
		'type'         => $type,
		'instructions' => $help,
	);

	if ( 'textarea' === $type ) {
		$field['rows'] = 4;
	}

	if ( 'tab' === $type ) {
		$field['placement'] = 'top';
	}

	return $field;
}

/**
 * Register the field group.
 */
function cheremosh_sod_register_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$note = 'Leave empty to use the wording from the design.';

	acf_add_local_field_group(
		array(
			'key'        => 'group_sod_instructors_page',
			'title'      => 'Faculty & Instructors page content',
			'fields'     => array(
				cheremosh_sod_field( '', 'Banner', 'tab' ),
				cheremosh_sod_field( 'sod_hero_label', 'Small text above the title', 'text', 'The banner photo is this page\'s Featured image (no Featured image = the photo from the design). ' . $note ),
				cheremosh_sod_field( 'sod_hero_title', 'Banner title', 'text', $note ),

				cheremosh_sod_field( '', 'Instructors', 'tab' ),
				cheremosh_sod_field( 'sod_row_label', 'Small label above each name', 'text', 'Used when an instructor has no Role set. The instructors themselves are in the Instructors menu: one row per instructor, A to Z. Until any are added there, the three from the design show.' ),

				cheremosh_sod_field( '', 'Ready to start dancing', 'tab' ),
				cheremosh_sod_field( 'sod_cta_label', 'Small label above the heading', 'text', $note ),
				cheremosh_sod_field( 'sod_cta_heading', 'Heading' ),
				cheremosh_sod_field( 'sod_cta_text', 'Text', 'textarea' ),
				cheremosh_sod_field( 'sod_cta_button', 'Button text' ),
				cheremosh_sod_field( 'sod_cta_link', 'Button link', 'url', 'Leave empty to link to the Dance with Us page.' ),
			),
			'location'   => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-sod-instructors.php', // Choose "Faculty & Instructors" under Page > Template.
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
add_action( 'acf/init', 'cheremosh_sod_register_fields' );