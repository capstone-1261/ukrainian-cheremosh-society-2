<?php
/**
 * Festival Donation page fields
 *
 * Two things on that page change without warning: where the Donate button
 * sends people, and the minimum donation. Both were hardcoded in the
 * template, which meant the client couldn't set up donations at all
 * without a developer — the button could only offer an email address.
 *
 * These fields put both in the page editor.
 *
 * @package cheremosh-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the field group.
 *
 * Attached to the template rather than a specific page, so it still works
 * if the page is ever deleted and remade.
 */
function cheremosh_register_festival_donation_fields() {

	// Bail quietly if ACF isn't active, so the site never white-screens.
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'    => 'group_festival_donation',
			'title'  => 'Donation Settings',
			'fields' => array(

				array(
					'key'          => 'field_donate_url',
					'label'        => 'Donation link',
					'name'         => 'donate_url',
					'type'         => 'url',
					'required'     => 0,
					'instructions' => 'The Stripe or PayPal donation page. Leave empty and the button offers an email to the festival team instead.',
				),

				array(
					'key'           => 'field_donation_minimum',
					'label'         => 'Minimum donation',
					'name'          => 'donation_minimum',
					'type'          => 'number',
					'required'      => 0,
					'instructions'  => 'Just the number, no dollar sign. Shown as "Online donations start at $10".',
					'default_value' => 10,
					'min'           => 1,
				),
			),

			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-festival-donation.php',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'cheremosh_register_festival_donation_fields' );