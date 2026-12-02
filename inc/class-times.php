<?php
/**
 * Class times
 *
 * One entry per class slot in the weekly schedule — "Tuesday, 5:00 pm,
 * Southside Group 1, South Studio". The Dance with Us page builds its
 * schedule table from these, so the client can change next season's times
 * themselves without a developer.
 *
 * This is a post type rather than fields on the Programs post type,
 * because one program (say Recreational) runs at several different times
 * in different studios, and ACF Free can't repeat a group of fields.
 * One entry per time slot sidesteps that entirely.
 *
 * The post title is the class name as it should appear in the table.
 *
 * @package cheremosh-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the class_times post type.
 */
function cheremosh_register_class_times() {

	register_post_type(
		'class_times',
		array(
			'labels'        => array(
				'name'          => 'Class Times',
				'singular_name' => 'Class Time',
				'add_new_item'  => 'Add New Class Time',
				'edit_item'     => 'Edit Class Time',
				'all_items'     => 'All Class Times',
			),

			// Editable in wp-admin...
			'show_ui'       => true,
			'show_in_menu'  => true,

			/*
			 * ...but not a page of its own. A class time only ever appears
			 * as a row in the schedule table, so there's no /class_times/
			 * archive and no single view.
			 */
			'public'        => false,
			'show_in_rest'  => true,

			'menu_icon'     => 'dashicons-clock',
			'menu_position' => 7,

			// Only the title: everything else is an ACF field below.
			'supports'      => array( 'title' ),
		)
	);
}
add_action( 'init', 'cheremosh_register_class_times' );

/**
 * The fields on each class time: day, start time and studio.
 */
function cheremosh_register_class_time_fields() {

	// Bail quietly if ACF isn't active, so the site never white-screens.
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'    => 'group_class_time',
			'title'  => 'Class Details',
			'fields' => array(

				array(
					'key'           => 'field_class_day',
					'label'         => 'Day',
					'name'          => 'class_day',
					'type'          => 'select',
					'required'      => 1,

					/*
					 * The stored value is a number, not the day's name, so
					 * the table can sort Monday before Tuesday. Sorting on
					 * the words would put Friday first.
					 */
					'choices'       => array(
						'1' => 'Monday',
						'2' => 'Tuesday',
						'3' => 'Wednesday',
						'4' => 'Thursday',
						'5' => 'Friday',
						'6' => 'Saturday',
						'7' => 'Sunday',
					),
					'return_format' => 'value',
				),

				array(
					'key'            => 'field_class_start',
					'label'          => 'Start Time',
					'name'           => 'class_start',
					'type'           => 'time_picker',
					'required'       => 1,
					'display_format' => 'g:i a',

					/*
					 * Returned as 24-hour so times sort correctly
					 * (09:00 before 12:00). The template formats it back
					 * to "9:00 am" for display.
					 */
					'return_format'  => 'H:i',
				),

				array(
					'key'           => 'field_class_studio',
					'label'         => 'Studio',
					'name'          => 'class_studio',
					'type'          => 'select',
					'required'      => 1,
					'choices'       => array(
						'North Beverly' => 'North Beverly',
						'South'         => 'South',
					),
					'return_format' => 'value',
				),
			),

			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'class_times',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'cheremosh_register_class_time_fields' );