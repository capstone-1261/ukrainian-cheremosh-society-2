<?php
/**
 * Instructor → user account link
 *
 * Instructors exist twice on this site, for good reason:
 *
 *   - the "instructors" post type, which is the public bio page
 *   - a WordPress user account, which is how they log in
 *
 * Nothing connected the two, so the site had no way to answer "which
 * instructor record belongs to the person currently signed in?". This
 * field answers that: on each instructor's bio, staff pick the login that
 * belongs to them.
 *
 * The account dashboard uses it to show an instructor the classes they
 * teach instead of the parent-facing registrations list.
 *
 * ACF Free includes the 'user' field type, so this needs no Pro licence.
 *
 * @package cheremosh-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the field group.
 *
 * Hooked to acf/init, which is when ACF is ready to accept field groups —
 * same pattern as the other field files in this folder.
 */
function cheremosh_register_instructor_user_field() {

	// Bail quietly if ACF isn't active, so the site never white-screens.
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'    => 'group_instructor_user',
			'title'  => 'Instructor Login',
			'fields' => array(
				array(
					'key'           => 'field_instructor_user',
					'label'         => 'Website login',
					'name'          => 'instructor_user',
					'type'          => 'user',
					'instructions'  => 'Pick the website account that belongs to this instructor. They will then see the classes they teach when they sign in. Leave empty if they do not have a login.',
					'required'      => 0,

					/*
					 * Only offer accounts that could plausibly be staff.
					 * Parents are subscribers, and listing every parent
					 * here would make the dropdown useless once the site
					 * has real members.
					 */
					'role'          => array( 'administrator', 'editor' ),

					// Only one login per instructor.
					'multiple'      => 0,
					'allow_null'    => 1,

					/*
					 * 'id' means get_field() hands back a plain user ID
					 * number, which is what we compare against the current
					 * user. The alternatives return arrays or objects and
					 * would need unpacking every time.
					 */
					'return_format' => 'id',
				),
			),

			// Show this box only when editing an instructor.
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'instructors',
					),
				),
			),

			// Sits below the bio fields rather than above them.
			'menu_order' => 10,
			'position'   => 'side',
		)
	);
}
add_action( 'acf/init', 'cheremosh_register_instructor_user_field' );