<?php
/**
 * Tuition fees
 *
 * One entry per row of the client's fee table — "Southside Group 1,
 * $650 early bird, $675 regular". The Dance with Us page builds its fee
 * table from these so the client can set next season's prices themselves.
 *
 * A post type rather than fields on Programs, for the same reason as
 * Class Times: one program covers several fee lines (Recreational alone
 * has four), and ACF Free can't repeat a group of fields.
 *
 * The post title is the class name as it appears in the table.
 *
 * @package cheremosh-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the tuition_fees post type.
 */
function cheremosh_register_tuition_fees() {

	register_post_type(
		'tuition_fees',
		array(
			'labels'        => array(
				'name'          => 'Tuition Fees',
				'singular_name' => 'Tuition Fee',
				'add_new_item'  => 'Add New Tuition Fee',
				'edit_item'     => 'Edit Tuition Fee',
				'all_items'     => 'All Tuition Fees',
			),

			'show_ui'       => true,
			'show_in_menu'  => true,

			/*
			 * public => false: a fee is a row in a table, not a page of
			 * its own. No archive, no single view.
			 */
			'public'        => false,
			'show_in_rest'  => true,

			'menu_icon'     => 'dashicons-money-alt',
			'menu_position' => 8,

			'supports'      => array( 'title' ),
		)
	);
}
add_action( 'init', 'cheremosh_register_tuition_fees' );

/**
 * The fields on each fee: which stream it belongs to, what its two price
 * columns mean, and the prices themselves.
 */
function cheremosh_register_tuition_fee_fields() {

	// Bail quietly if ACF isn't active, so the site never white-screens.
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'    => 'group_tuition_fee',
			'title'  => 'Fee Details',
			'fields' => array(

				array(
					'key'           => 'field_fee_stream',
					'label'         => 'Stream',
					'name'          => 'fee_stream',
					'type'          => 'select',
					'required'      => 1,
					'instructions'  => 'Which section of the fee table this row belongs under.',

					/*
					 * Stored as a number so the table can put Southside
					 * before Beverly before Academy, matching the client's
					 * own table. Sorting on the words would reorder them.
					 */
					'choices'       => array(
						'1' => 'Southside',
						'2' => 'Beverly',
						'3' => 'Academy',
					),
					'return_format' => 'value',
				),

				array(
					'key'           => 'field_fee_model',
					'label'         => 'Pricing model',
					'name'          => 'fee_model',
					'type'          => 'select',
					'required'      => 0,
					'instructions'  => 'What the two price columns mean for this class. Most classes are Early Bird / Regular, which is why that is the default — only change it for the exceptions. Rows with different models are printed as separate tables with their own headings.',

					/*
					 * Stored as a number for the same reason as the stream:
					 * rows are grouped by this value and printed as separate
					 * tables, and sorting on the words would reorder them.
					 */
					'choices'       => array(
						'1' => 'Early Bird / Regular',
						'2' => 'Full Year / 1 Semester',
					),
					'default_value' => '1',
					'return_format' => 'value',
				),

				array(
					'key'          => 'field_fee_primary',
					'label'        => 'First price column',
					'name'         => 'fee_primary',
					'type'         => 'text',
					'required'     => 1,
					'instructions' => 'Early Bird, or Full Year — whichever the pricing model above says. Just the number, no dollar sign. For example 650',
				),

				array(
					'key'          => 'field_fee_secondary',
					'label'        => 'Second price column',
					'name'         => 'fee_secondary',
					'type'         => 'text',
					'required'     => 0,
					'instructions' => 'Regular, or 1 Semester. Just the number, no dollar sign. Leave empty if this class has only one price.',
				),

				array(
					'key'           => 'field_fee_order',
					'label'         => 'Order',
					'name'          => 'fee_order',
					'type'          => 'number',
					'required'      => 0,
					'instructions'  => 'Controls the order within a stream. Lower numbers come first. Leave empty and it falls back to alphabetical.',
					'default_value' => 0,
				),
			),

			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'tuition_fees',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'cheremosh_register_tuition_fee_fields' );