<?php
/**
 * Announcements
 *
 * A small custom post type for the short notices that appear on a member's
 * account dashboard — "Spring concert tickets are on sale", "Studio closed
 * Monday", that sort of thing.
 *
 * This is a post type rather than a set of ACF fields on one page because
 * announcements come and go: the client needs to add one, and later delete
 * it, without a developer. In wp-admin they get an "Announcements" menu
 * item that behaves like Posts.
 *
 * @package cheremosh-theme
 */

// Stops the file being opened directly in a browser.
defined( 'ABSPATH' ) || exit;

/**
 * Register the announcements post type.
 *
 * Hooked to 'init' at the bottom of this file, which is when WordPress
 * expects post types to be registered.
 */
function cheremosh_register_announcements() {

	register_post_type(
		'announcements',
		array(
			'labels'       => array(
				'name'          => 'Announcements',
				'singular_name' => 'Announcement',
				'add_new_item'  => 'Add New Announcement',
				'edit_item'     => 'Edit Announcement',
				'all_items'     => 'All Announcements',
			),

			// Shows in wp-admin so the client can manage them.
			'show_ui'      => true,
			'show_in_menu' => true,

			/*
			 * public => false because an announcement is not a page of its
			 * own. There is no /announcements/ archive and no single view:
			 * they only ever appear as a list on the account dashboard.
			 */
			'public'       => false,

			// Makes them editable in the block editor, like a normal post.
			'show_in_rest' => true,

			// A megaphone-ish dashicon for the admin menu.
			'menu_icon'    => 'dashicons-megaphone',

			// Sits just under Posts in the admin sidebar.
			'menu_position' => 6,

			/*
			 * title    — the announcement headline
			 * editor   — the body text
			 * The publish date doubles as the announcement date, so there is
			 * no separate date field to keep in sync.
			 */
			'supports'     => array( 'title', 'editor' ),
		)
	);
}
add_action( 'init', 'cheremosh_register_announcements' );