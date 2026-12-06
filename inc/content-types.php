<?php


/* ACF Field Groups */

function cheremosh_register_acf_field_groups() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

    acf_add_local_field_group( array(
	'key' => 'group_6ad66f1992130',
	'title' => 'Info',
	'fields' => array(
		array(
			'key' => 'field_6ad66f1be255f',
			'label' => 'Photo',
			'name' => 'photo',
			'aria-label' => '',
			'type' => 'image',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'return_format' => 'url',
			'library' => 'all',
			'min_width' => '',
			'min_height' => '',
			'min_size' => '',
			'max_width' => '',
			'max_height' => '',
			'max_size' => '',
			'mime_types' => '',
			'allow_in_bindings' => 0,
			'preview_size' => 'medium',
		),
		array(
			'key' => 'field_6ad66f86e2560',
			'label' => 'Name',
			'name' => 'name',
			'aria-label' => '',
			'type' => 'text',
			'instructions' => '',
			'required' => 1,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => 'Name:',
			'maxlength' => '',
			'allow_in_bindings' => 0,
			'placeholder' => '',
			'prepend' => '',
			'append' => '',
		),
		array(
			'key' => 'field_6ad66fd6e2561',
			'label' => 'Bio',
			'name' => 'bio',
			'aria-label' => '',
			'type' => 'textarea',
			'instructions' => 'Leave empty if there is no bio yet — the card just hides it.',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => '',
			'maxlength' => '',
			'allow_in_bindings' => 0,
			'rows' => '',
			'placeholder' => 'Short bio for this person. Optional.',
			'new_lines' => '',
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'instructors',
			),
		),
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'people',
			),
		),
	),
	'menu_order' => 0,
	'position' => 'normal',
	'style' => 'default',
	'label_placement' => 'top',
	'instruction_placement' => 'label',
	'hide_on_screen' => '',
	'active' => true,
	'description' => '',
	'show_in_rest' => 0,
	'display_title' => '',
	'allow_ai_access' => false,
	'ai_description' => '',
) );

	acf_add_local_field_group( array(
	'key' => 'group_6ad297a534374',
	'title' => 'Related Instructors',
	'fields' => array(
		array(
			'key' => 'field_6ad28cf75b1bf',
			'label' => 'Related Instructor',
			'name' => 'related_instructor',
			'aria-label' => '',
			'type' => 'relationship',
			'instructions' => 'To link posts with each other',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'post_type' => array(
				0 => 'instructors',
			),
			'post_status' => '',
			'taxonomy' => '',
			'filters' => array(
				0 => 'search',
				1 => 'post_type',
				2 => 'taxonomy',
			),
			'return_format' => 'object',
			'min' => '',
			'max' => '',
			'allow_in_bindings' => 0,
			'elements' => '',
			'bidirectional' => 1,
			'bidirectional_target' => array(
				0 => 'field_6ad289947f424',
			),
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'programs',
			),
		),
	),
	'menu_order' => 0,
	'position' => 'normal',
	'style' => 'default',
	'label_placement' => 'top',
	'instruction_placement' => 'label',
	'hide_on_screen' => '',
	'active' => true,
	'description' => '',
	'show_in_rest' => 0,
	'display_title' => '',
	'allow_ai_access' => false,
	'ai_description' => '',
) );

	acf_add_local_field_group( array(
	'key' => 'group_6ad28993f2357',
	'title' => 'Related Programs',
	'fields' => array(
		array(
			'key' => 'field_6ad289947f424',
			'label' => 'Related Program',
			'name' => 'related_program',
			'aria-label' => '',
			'type' => 'relationship',
			'instructions' => 'To link posts with each other',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'post_type' => array(
				0 => 'programs',
			),
			'post_status' => '',
			'taxonomy' => '',
			'filters' => array(
				0 => 'search',
				1 => 'post_type',
				2 => 'taxonomy',
			),
			'return_format' => 'object',
			'min' => '',
			'max' => '',
			'allow_in_bindings' => 0,
			'elements' => '',
			'bidirectional' => 1,
			'bidirectional_target' => array(
				0 => 'field_6ad28cf75b1bf',
			),
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'instructors',
			),
		),
	),
	'menu_order' => 0,
	'position' => 'normal',
	'style' => 'default',
	'label_placement' => 'top',
	'instruction_placement' => 'label',
	'hide_on_screen' => '',
	'active' => true,
	'description' => '',
	'show_in_rest' => 0,
	'display_title' => '',
	'allow_ai_access' => false,
	'ai_description' => '',
) );

	acf_add_local_field_group( array(
	'key' => 'group_6ad284e82d032',
	'title' => 'Schedules',
	'fields' => array(
		array(
			'key' => 'field_6ad284ea87857',
			'label' => 'Date of Season Start',
			'name' => 'date_of_season_start',
			'aria-label' => '',
			'type' => 'date_picker',
			'instructions' => 'Input the date of the start of the season here',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'display_format' => 'F j, Y',
			'return_format' => 'F j, Y',
			'first_day' => 1,
			'default_to_current_date' => 0,
			'allow_in_bindings' => 0,
		),
		array(
			'key' => 'field_6ad426546d046',
			'label' => 'Date of Season End',
			'name' => 'date_of_season_end',
			'aria-label' => '',
			'type' => 'date_picker',
			'instructions' => 'Input the date of the end of the season here',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'display_format' => 'F j, Y',
			'return_format' => 'F j, Y',
			'first_day' => 1,
			'default_to_current_date' => 0,
			'allow_in_bindings' => 0,
		),
		array(
			'key' => 'field_6ad2870b511a8',
			'label' => 'Start Time',
			'name' => 'start_time',
			'aria-label' => '',
			'type' => 'time_picker',
			'instructions' => 'Input the starting time here',
			'required' => 1,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'display_format' => 'g:i a',
			'return_format' => 'g:i a',
			'allow_in_bindings' => 0,
		),
		array(
			'key' => 'field_6ad2874c511aa',
			'label' => 'End Time',
			'name' => 'end_time',
			'aria-label' => '',
			'type' => 'time_picker',
			'instructions' => 'Input the ending time here',
			'required' => 1,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'display_format' => 'g:i a',
			'return_format' => 'g:i a',
			'allow_in_bindings' => 0,
		),
		array(
			'key' => 'field_6ad2862287858',
			'label' => 'Day of the Week',
			'name' => 'day_of_the_week',
			'aria-label' => '',
			'type' => 'checkbox',
			'instructions' => 'Click on the checkboxes for the day of the week here',
			'required' => 1,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'choices' => array(
				'monday' => 'Monday',
				'tuesday' => 'Tuesday',
				'wednesday' => 'Wednesday',
				'thursday' => 'Thursday',
				'friday' => 'Friday',
				'saturday' => 'Saturday',
				'sunday' => 'Sunday',
			),
			'default_value' => array(
			),
			'return_format' => 'label',
			'allow_custom' => 0,
			'allow_in_bindings' => 0,
			'layout' => 'vertical',
			'toggle' => 0,
			'save_custom' => 0,
			'custom_choice_button_text' => 'Add new choice',
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'programs',
			),
		),
	),
	'menu_order' => 0,
	'position' => 'normal',
	'style' => 'default',
	'label_placement' => 'top',
	'instruction_placement' => 'label',
	'hide_on_screen' => '',
	'active' => true,
	'description' => '',
	'show_in_rest' => 0,
	'display_title' => '',
	'allow_ai_access' => false,
	'ai_description' => '',
) );

	// EVENT FIELDS: what an editor fills in on each event.
	acf_add_local_field_group( array(
		'key'      => 'group_events_details',
		'title'    => 'Event Details',
		'fields'   => array(
			array(
				'key'            => 'field_event_date',
				'label'          => 'Event Date',
				'name'           => 'event_date',
				'type'           => 'date_picker',
				'required'       => 1,
				'display_format' => 'F j, Y',
				'return_format'  => 'Y-m-d', // Sorts correctly and is easy to format.
				'first_day'      => 0,
			),
			array(
				'key'            => 'field_event_start_time',
				'label'          => 'Start Time',
				'name'           => 'event_start_time',
				'type'           => 'time_picker',
				'display_format' => 'g:i a',
				'return_format'  => 'g:i A',
			),
			array(
				'key'            => 'field_event_end_time',
				'label'          => 'End Time',
				'name'           => 'event_end_time',
				'type'           => 'time_picker',
				'display_format' => 'g:i a',
				'return_format'  => 'g:i A',
			),
			array(
				'key'   => 'field_event_location',
				'label' => 'Location',
				'name'  => 'event_location',
				'type'  => 'text',
			),
			array(
				'key'          => 'field_event_featuring',
				'label'        => 'Featuring',
				'name'         => 'event_featuring',
				'type'         => 'text',
				'instructions' => 'Names of guest performers, if any.',
			),
			array(
				'key'          => 'field_event_featured',
				'label'        => 'Featured Event',
				'name'         => 'event_featured',
				'type'         => 'true_false',
				'instructions' => 'Tick to show this as the big card at the top of the Events page. Only the soonest ticked event is used.',
				'ui'           => 1,
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'events',
				),
			),
		),
	) );
} 
add_action( 'acf/include_fields', 'cheremosh_register_acf_field_groups' );

/* Taxonomies */

function cheremosh_register_taxonomies() {
	register_taxonomy( 'age_range', array(
	0 => 'programs',
), array(
	'labels' => array(
		'name' => 'Age Ranges',
		'singular_name' => 'Age Range',
		'menu_name' => 'Age Ranges',
		'all_items' => 'All Age Ranges',
		'edit_item' => 'Edit Age Range',
		'view_item' => 'View Age Ranges',
		'update_item' => 'Update Age Range name',
		'add_new_item' => 'Add New Age Range',
		'new_item_name' => 'New Age Ranges',
		'parent_item' => 'Parent Age Range',
		'parent_item_colon' => 'Parent Age Range:',
		'search_items' => 'Search Age Range',
		'not_found' => 'No Age Ranges found',
		'no_terms' => 'No Age Ranges',
		'name_field_description' => 'The name is how it appears on your site.',
		'slug_field_description' => 'The &lt;&lt; slug &gt;&gt; is the URL-friendly version of the name. It is usually all lowercase and contains only letters, numbers and hyphens.',
		'parent_field_description' => 'Assign a parent term to create a hierarchy. The term Jazz, for example, would be the parent of Bebop and Big Band.',
		'desc_field_description' => 'The description is not prominent by default; however, some themes may show it&#039;',
		'filter_by_item' => 'Filter by Age Ranges',
		'items_list_navigation' => 'Age Range list Navigation',
		'items_list' => 'Age Range list',
		'back_to_items' => 'Back to Age Ranges',
	),
	'description' => 'Age range displayed on program post types',
	'public' => true,
	'hierarchical' => true,
	'show_in_menu' => true,
	'show_in_rest' => true,
	'show_tagcloud' => false,
	'show_in_quick_edit' => false,
) );

register_taxonomy( 'role', array(
	0 => 'instructors',
	1 => 'people',
), array(
	'labels' => array(
		'name' => 'Roles',
		'singular_name' => 'Role',
		'menu_name' => 'Roles',
		'all_items' => 'All Roles',
		'edit_item' => 'Edit Role',
		'view_item' => 'View Role',
		'update_item' => 'Update Role',
		'add_new_item' => 'Add New Role',
		'new_item_name' => 'New Role Name',
		'search_items' => 'Search Roles',
		'popular_items' => 'Popular Roles',
		'separate_items_with_commas' => 'Separate roles with commas',
		'add_or_remove_items' => 'Add or remove roles',
		'choose_from_most_used' => 'Choose from the most used roles',
		'not_found' => 'No roles found',
		'no_terms' => 'No roles',
		'items_list_navigation' => 'Roles list navigation',
		'items_list' => 'Roles list',
		'back_to_items' => '← Go to roles',
		'item_link' => 'Role Link',
		'item_link_description' => 'A link to a role',
	),
	'description' => 'The roles assigned to Instructor and People post types',
	'public' => true,
	'show_in_menu' => true,
	'show_in_rest' => true,
) );

	// EVENT CATEGORIES: the small blue tag on each card (e.g. Performance, Festival).
	register_taxonomy( 'event_category', array( 'events' ), array(
		'labels' => array(
			'name'          => 'Event Categories',
			'singular_name' => 'Event Category',
			'menu_name'     => 'Categories',
			'add_new_item'  => 'Add New Event Category',
		),
		'public'       => true,
		'hierarchical' => true,
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'cheremosh_register_taxonomies' );

/* Post Types */

function cheremosh_register_post_types() {
	register_post_type( 'instructors', array(
	'labels' => array(
		'name' => 'Instructors',
		'singular_name' => 'Instructor',
		'menu_name' => 'Instructors',
		'all_items' => 'All Instructors',
		'edit_item' => 'Edit Instructor Post',
		'view_item' => 'View Instructor Post',
		'view_items' => 'View Instructor Posts',
		'add_new_item' => 'Add New Instructor Post',
		'add_new' => 'Add New',
		'new_item' => 'New Instructor Post',
		'parent_item_colon' => 'Parent Instructor Post:',
		'search_items' => 'Search Instructor Posts',
		'not_found' => 'No Instructor Posts found',
		'not_found_in_trash' => 'No Instructor Posts found in Trash',
		'archives' => 'Instructor Post archives',
		'attributes' => 'Instructor post Attributes',
		'featured_image' => 'Featured image for this instructor post',
		'set_featured_image' => 'Set featured image for this instructor post',
		'remove_featured_image' => 'Remove featured image for this instructor post',
		'use_featured_image' => 'Use as featured image for this instructor post',
		'insert_into_item' => 'Insert into instructor',
		'uploaded_to_this_item' => 'Uploaded to this instructor post',
		'filter_items_list' => 'Filter instructor post list',
		'filter_by_date' => 'Filter instructor posts by date',
		'items_list_navigation' => 'Instructor post list navigation',
		'items_list' => 'Instructor post list',
		'item_published' => 'Instructor Post published',
		'item_published_privately' => 'Instructor Post published privately',
		'item_reverted_to_draft' => 'Instructor Post reverted to draft',
		'item_scheduled' => 'Instructor Post scheduled',
		'item_updated' => 'Instructor Post updated',
	),
	'public' => true,
	'show_in_rest' => true,
	'menu_icon' => 'dashicons-admin-users',
	'supports' => array(
		0 => 'title',
		1 => 'editor',
		2 => 'thumbnail',
		3 => 'author',
		4 => 'custom-fields',
		5 => 'excerpt',
		6 => 'page-attributes',
	),
	'taxonomies' => array(
		0 => 'category',
		1 => 'post_tag',
	),
	'can_export' => true,
	'delete_with_user' => false,
) );

    register_post_type( 'people', array(
	'labels' => array(
		'name' => 'People',
		'singular_name' => 'Person',
		'menu_name' => 'People',
		'all_items' => 'All People',
		'edit_item' => 'Edit Person',
		'view_item' => 'View Person',
		'view_items' => 'View People',
		'add_new_item' => 'Add New Person',
		'add_new' => 'Add New Person',
		'new_item' => 'New Person',
		'parent_item_colon' => 'Parent Person:',
		'search_items' => 'Search People',
		'not_found' => 'No people found',
		'not_found_in_trash' => 'No people found in Trash',
		'archives' => 'Person Archives',
		'attributes' => 'Person Attributes',
		'insert_into_item' => 'Insert into person',
		'uploaded_to_this_item' => 'Uploaded to this person',
		'filter_items_list' => 'Filter people list',
		'filter_by_date' => 'Filter people by date',
		'items_list_navigation' => 'People list navigation',
		'items_list' => 'People list',
		'item_published' => 'Person published.',
		'item_published_privately' => 'Person published privately.',
		'item_reverted_to_draft' => 'Person reverted to draft.',
		'item_scheduled' => 'Person scheduled.',
		'item_updated' => 'Person updated.',
		'item_link' => 'Person Link',
		'item_link_description' => 'A link to a person.',
	),
	'public' => true,
	'show_in_rest' => true,
	'menu_icon' => 'dashicons-admin-post',
	'supports' => array(
		0 => 'title',
		1 => 'editor',
		2 => 'thumbnail',
		3 => 'custom-fields',
		4 => 'page-attributes',
	),
	'taxonomies' => array(
		0 => 'category',
		1 => 'post_tag',
	),
	'delete_with_user' => false,
) );

	register_post_type( 'programs', array(
	'labels' => array(
		'name' => 'Programs',
		'singular_name' => 'Program',
		'menu_name' => 'Programs',
		'all_items' => 'All Programs',
		'edit_item' => 'Edit Program',
		'view_item' => 'View Program',
		'view_items' => 'View Programs',
		'add_new_item' => 'Add New Program',
		'add_new' => 'Add New',
		'new_item' => 'New Program',
		'parent_item_colon' => 'Parent Programs',
		'search_items' => 'Search Programs',
		'not_found' => 'No Programs Found',
		'not_found_in_trash' => 'No Programs found in Trash',
		'archives' => 'Program archives',
		'attributes' => 'Programs Attributes',
		'featured_image' => 'Featured Image for this Program',
		'set_featured_image' => 'Set Featured Image for this Program',
		'remove_featured_image' => 'Remove Featured Image for this Program',
		'use_featured_image' => 'Use as Featured Image for this Program',
		'insert_into_item' => 'Insert into Program',
		'uploaded_to_this_item' => 'Uploaded to this Program',
		'filter_items_list' => 'Filter Programs list',
		'filter_by_date' => 'Filter Programs by date',
		'items_list_navigation' => 'Programs list Navigation',
		'items_list' => 'Programs List',
		'item_published' => 'Program Published',
		'item_published_privately' => 'Program published privately',
		'item_reverted_to_draft' => 'Program reverted to draft',
		'item_scheduled' => 'Program Scheduled',
		'item_updated' => 'Program Updated',
	),
	'public' => true,
	'show_in_rest' => true,
	'menu_icon' => 'dashicons-admin-post',
	'supports' => array(
		0 => 'title',
		1 => 'editor',
		2 => 'thumbnail',
		3 => 'author',
		4 => 'custom-fields',
		5 => 'excerpt',
		6 => 'page-attributes',
	),
	'taxonomies' => array(
		0 => 'category',
		1 => 'post_tag',
	),
	'can_export' => true,
	'delete_with_user' => false,
) );

	// EVENTS: one post per event. The /events/ page lists them; the
	// single URL is /event/event-name/ (singular, so it doesn't clash
	// with the /events/ page).
	register_post_type( 'events', array(
		'labels' => array(
			'name'               => 'Events',
			'singular_name'      => 'Event',
			'menu_name'          => 'Events',
			'all_items'          => 'All Events',
			'add_new_item'       => 'Add New Event',
			'edit_item'          => 'Edit Event',
			'view_item'          => 'View Event',
			'search_items'       => 'Search Events',
			'not_found'          => 'No Events Found',
			'featured_image'     => 'Event Image',
			'set_featured_image' => 'Set Event Image',
		),
		'public'       => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-calendar-alt',
		'rewrite'      => array( 'slug' => 'event' ),
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	) );

} 
add_action( 'init', 'cheremosh_register_post_types' );

/* Titles */

function cheremosh_enter_title_here( $default, $post ) {
	switch ( $post->post_type ) {
		case 'instructors':
			return 'Add Post Instructor';
		case 'programs':
			return 'Add Program';
	}
	return $default;
}
add_filter( 'enter_title_here', 'cheremosh_enter_title_here', 10, 2 );