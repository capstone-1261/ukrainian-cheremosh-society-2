<?php
/**
 * FAQ page fields (ACF Free)
 *
 * Lets the client edit everything on the FAQ page (page-faq.php) from
 * Pages > FAQ, in tabs: Banner, Topic 1–5, and "Still have questions?".
 *
 * ACF Free has no repeater, so each topic has numbered fields:
 * a title, a short intro, and up to 8 questions with answers.
 *
 * Rules the page follows:
 *   - An empty text field shows the default wording.
 *   - A question only shows when it has BOTH a question and an answer.
 *   - Topics 1 and 2 come with real starter questions. As soon as the client
 *     types any question into a topic, that topic's starter questions are
 *     replaced by theirs (so old defaults never mix with new ones).
 *   - A topic with no questions is hidden, and so is its button in the
 *     "Jump to" row. "Hide this topic" hides a topic without deleting it.
 */

// How many topics, and how many questions per topic.
define( 'CHEREMOSH_FAQ_TOPICS', 5 );
define( 'CHEREMOSH_FAQ_QUESTIONS', 8 );

/**
 * Read a text field from the FAQ page, or use the default if it's empty.
 *
 * @param string $name    ACF field name.
 * @param string $default Text to show when the field is empty.
 * @return string
 */
function cheremosh_faq_text( $name, $default = '' ) {
	$value = function_exists( 'get_field' ) ? get_field( $name, get_queried_object_id() ) : '';

	return ( is_string( $value ) && '' !== trim( $value ) ) ? $value : $default;
}

/**
 * Is a true/false switch on the FAQ page turned on?
 *
 * @param string $name ACF field name.
 * @return bool
 */
function cheremosh_faq_on( $name ) {
	return function_exists( 'get_field' ) && (bool) get_field( $name, get_queried_object_id() );
}

/**
 * Starter content, shown until the client types their own.
 *
 * Topic 1 uses the client's own Recreational Program FAQ (the same wording
 * as the homepage). Topic 2 is the Summer Camp FAQ from the current
 * cheremosh.ca, reworded slightly. Topics 3–5 start empty (hidden).
 *
 * @return array Topic number => array( title, intro, questions ).
 */
function cheremosh_faq_defaults() {
	return array(
		1 => array(
			'title'     => 'Recreational Programs',
			'intro'     => 'Classes, what to wear, and where to shop.',
			'questions' => array(
				array(
					'q' => 'Do dancers need to audition for any Recreational Program?',
					'a' => 'No audition is required. Simply register online through our registration portal.',
				),
				array(
					'q' => 'What should dancers wear to rehearsal?',
					'a' => "Option A: black bodysuit, black tights or fitted dance leggings, black ballet skirt (optional), and red ballet slippers, with long hair secured away from the face.\n\nOption B: fitted white t-shirt, black athletic shorts or dance pants, and black ballet slippers.",
				),
				array(
					'q' => 'Where can we buy dance shoes and rehearsal attire in Edmonton?',
					'a' => 'Adajio Dance & Skate Apparel (Castle Downs), All 4 Dance (West Edmonton), On Stage Dancewear (Whyte Avenue), Karries Kostumes & Dance Supplies (St. Albert), or And All That Jazz (Sherwood Park).',
				),
			),
		),
		2 => array(
			'title'     => 'Summer Camp',
			'intro'     => 'Everything families ask before the first day of camp.',
			'questions' => array(
				array(
					'q' => 'What can my dancer expect at camp?',
					'a' => 'Dancers move every day, focusing on Ukrainian, character and ballet technique. Camp also includes activities like swimming, rock climbing, a visit to the Ukrainian Village, crafts and time at the park. On the last day, dancers show their families what they learned.',
				),
				array(
					'q' => "What if I don't have a skirt or part of the dress code?",
					'a' => "That's okay. Girls can skip the skirt if they don't have one. Dancers just need clothes they can move in, and change rooms are available at the studio.",
				),
				array(
					'q' => 'When is drop off and pick up?',
					'a' => 'Please arrive at least 10 minutes before class starts. For full-day camps, the studio opens 1 hour before and stays open 1 hour after class for an extra fee.',
				),
				array(
					'q' => 'What should my dancer bring for lunch?',
					'a' => 'A nut-free lunch and a water bottle. The studio has a microwave and a fridge.',
				),
			),
		),
	);
}

/**
 * Build the list of topics the page will show.
 *
 * @return array Each topic: number, id, title, intro, questions (q, a).
 */
function cheremosh_faq_topics() {
	$defaults = cheremosh_faq_defaults();
	$topics   = array();

	for ( $t = 1; $t <= CHEREMOSH_FAQ_TOPICS; $t++ ) {
		if ( cheremosh_faq_on( "faq_topic_{$t}_hide" ) ) {
			continue;
		}

		$default = isset( $defaults[ $t ] ) ? $defaults[ $t ] : array( 'title' => "Topic {$t}", 'intro' => '', 'questions' => array() );

		// The client's own questions for this topic.
		$questions = array();
		for ( $q = 1; $q <= CHEREMOSH_FAQ_QUESTIONS; $q++ ) {
			$question = trim( (string) cheremosh_faq_text( "faq_topic_{$t}_q{$q}" ) );
			$answer   = trim( (string) cheremosh_faq_text( "faq_topic_{$t}_a{$q}" ) );

			if ( '' !== $question && '' !== $answer ) {
				$questions[] = array( 'q' => $question, 'a' => $answer );
			}
		}

		// None typed yet: use the starter questions (if this topic has any).
		if ( ! $questions ) {
			$questions = $default['questions'];
		}

		if ( ! $questions ) {
			continue; // Nothing to show: skip the whole topic.
		}

		$title = cheremosh_faq_text( "faq_topic_{$t}_title", $default['title'] );

		$topics[] = array(
			'number'    => $t,
			'id'        => 'faq-' . ( sanitize_title( $title ) ? sanitize_title( $title ) : 'topic-' . $t ),
			'title'     => $title,
			'intro'     => cheremosh_faq_text( "faq_topic_{$t}_intro", $default['intro'] ),
			'questions' => $questions,
		);
	}

	return $topics;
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
function cheremosh_faq_field( $name, $label, $type = 'text', $extra = array() ) {
	return array_merge(
		array(
			'key'   => 'field_' . $name,
			'name'  => $name,
			'label' => $label,
			'type'  => $type,
		),
		$extra
	);
}

/**
 * Register the FAQ page field group.
 */
function cheremosh_faq_register_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$defaults = cheremosh_faq_defaults();
	$fields   = array();

	// ---------- Banner ----------
	$fields[] = cheremosh_faq_field( 'faq_tab_banner', 'Banner', 'tab' );
	$fields[] = cheremosh_faq_field(
		'faq_banner_note',
		'Banner photo',
		'message',
		array( 'message' => 'The banner photo is this page\'s <strong>Featured image</strong> (right-hand sidebar). Use a wide photo, at least 1920px across.' )
	);
	$fields[] = cheremosh_faq_field( 'faq_hero_label', 'Small label', 'text', array( 'placeholder' => 'FAQ' ) );
	$fields[] = cheremosh_faq_field( 'faq_hero_title', 'Heading', 'text', array( 'placeholder' => 'Frequently Asked Questions' ) );
	$fields[] = cheremosh_faq_field( 'faq_hero_intro', 'Intro text', 'textarea', array( 'rows' => 3, 'new_lines' => '', 'placeholder' => 'Answers to the questions we hear most from dancers and families.' ) );

	// ---------- Topics ----------
	for ( $t = 1; $t <= CHEREMOSH_FAQ_TOPICS; $t++ ) {
		$default_title = isset( $defaults[ $t ] ) ? $defaults[ $t ]['title'] : '';

		$fields[] = cheremosh_faq_field( "faq_tab_topic_{$t}", "Topic {$t}" . ( $default_title ? " ({$default_title})" : '' ), 'tab' );

		$fields[] = cheremosh_faq_field(
			"faq_topic_{$t}_note",
			'How this topic works',
			'message',
			array(
				'message' => $default_title
					? 'This topic shows starter questions until you type your own. As soon as you fill in <strong>any</strong> question below, only your questions show. A question needs both a question and an answer to appear.'
					: 'This topic is hidden until you add at least one question <strong>and</strong> its answer. Ideas: Company &amp; Auditions, Festival, Studio Rental, Payments.',
			)
		);

		$fields[] = cheremosh_faq_field(
			"faq_topic_{$t}_hide",
			'Hide this topic',
			'true_false',
			array( 'ui' => 1, 'instructions' => 'Hides this topic from the page without deleting anything.' )
		);

		$fields[] = cheremosh_faq_field( "faq_topic_{$t}_title", 'Topic title', 'text', array( 'placeholder' => $default_title ? $default_title : 'e.g. Festival' ) );
		$fields[] = cheremosh_faq_field( "faq_topic_{$t}_intro", 'Short intro (optional)', 'text', array( 'placeholder' => isset( $defaults[ $t ] ) ? $defaults[ $t ]['intro'] : 'One line under the topic title.' ) );

		for ( $q = 1; $q <= CHEREMOSH_FAQ_QUESTIONS; $q++ ) {
			$fields[] = cheremosh_faq_field( "faq_topic_{$t}_q{$q}", "Question {$q}", 'text', array( 'wrapper' => array( 'width' => '40' ) ) );
			$fields[] = cheremosh_faq_field(
				"faq_topic_{$t}_a{$q}",
				"Answer {$q}",
				'textarea',
				array(
					'rows'         => 3,
					'new_lines'    => '',
					'wrapper'      => array( 'width' => '60' ),
					'instructions' => 1 === $q ? 'Leave a blank line between paragraphs.' : '',
				)
			);
		}
	}

	// ---------- Still have questions? ----------
	$fields[] = cheremosh_faq_field( 'faq_tab_contact', 'Still have questions?', 'tab' );
	$fields[] = cheremosh_faq_field( 'faq_contact_label', 'Small label', 'text', array( 'placeholder' => 'Contact' ) );
	$fields[] = cheremosh_faq_field( 'faq_contact_title', 'Heading', 'text', array( 'placeholder' => 'Still have questions?' ) );
	$fields[] = cheremosh_faq_field( 'faq_contact_text', 'Text', 'textarea', array( 'rows' => 3, 'new_lines' => '', 'placeholder' => "Can't find what you're looking for? Send us a message and we'll get back to you." ) );
	$fields[] = cheremosh_faq_field( 'faq_contact_button', 'Button text', 'text', array( 'placeholder' => 'Contact us' ) );
	$fields[] = cheremosh_faq_field( 'faq_contact_link', 'Button link', 'text', array( 'placeholder' => '/contact/', 'instructions' => 'A page address like /contact/ or a full link. Use mailto:contact@cheremosh.ca for email.' ) );

	acf_add_local_field_group(
		array(
			'key'                   => 'group_faq_page',
			'title'                 => 'FAQ Page',
			'fields'                => $fields,
			'location'              => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-faq.php',
					),
				),
			),
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => array( 'the_content' ), // The page is built from these fields, not the editor.
		)
	);
}
add_action( 'acf/init', 'cheremosh_faq_register_fields' );