/**
 * FAQ page search (page-faq.php).
 *
 * Shows the search box (it's hidden in the HTML so it never appears when
 * JavaScript isn't running), then filters the questions as you type:
 *   - questions that don't match are hidden, and matching ones open;
 *   - a topic with no matches is hidden;
 *   - "No questions match" shows when nothing matches;
 *   - screen readers hear how many questions match.
 * Clearing the box puts everything back the way it was.
 */
document.addEventListener( 'DOMContentLoaded', function () {
	const search = document.querySelector( '.faq-search' );
	const input  = document.getElementById( 'faq-search-input' );

	if ( ! search || ! input ) {
		return;
	}

	const topics = Array.from( document.querySelectorAll( '[data-faq-topic]' ) );
	const items  = Array.from( document.querySelectorAll( '[data-faq-item]' ) );
	const empty  = document.querySelector( '.faq-empty' );
	const jump   = document.querySelector( '.faq-jump' );
	const status = search.querySelector( '.faq-search-status' );

	search.hidden = false;

	// Save each question's text once, in lower case, for fast matching.
	items.forEach( function ( item ) {
		item.dataset.faqText = item.textContent.toLowerCase().replace( /\s+/g, ' ' );
	} );

	let timer;

	input.addEventListener( 'input', function () {
		// Wait until typing pauses for a moment, so the page doesn't jump on every key.
		clearTimeout( timer );
		timer = setTimeout( filter, 150 );
	} );

	function filter() {
		const term = input.value.trim().toLowerCase();
		let matches = 0;

		items.forEach( function ( item ) {
			const isMatch = ! term || item.dataset.faqText.includes( term );
			item.hidden = ! isMatch;

			if ( term && isMatch ) {
				matches++;
				// Open matches so the answer is visible. Remember we opened it.
				if ( ! item.open ) {
					item.open = true;
					item.dataset.faqOpenedBySearch = 'true';
				}
			} else if ( item.dataset.faqOpenedBySearch ) {
				// Close the ones the search opened (not ones the visitor opened).
				item.open = false;
				delete item.dataset.faqOpenedBySearch;
			}
		} );

		// Hide topics with no visible questions.
		topics.forEach( function ( topic ) {
			topic.hidden = ! topic.querySelector( '[data-faq-item]:not([hidden])' );
		} );

		// While searching, hide each topic's "3 questions" count (it would be wrong).
		document.querySelector( '.faq-page' ).classList.toggle( 'is-searching', !! term );

		if ( jump ) {
			jump.hidden = !! term; // The topic buttons don't make sense mid-search.
		}

		if ( empty ) {
			empty.hidden = ! term || matches > 0;
		}

		if ( ! term ) {
			status.textContent = '';
		} else if ( matches === 1 ) {
			status.textContent = '1 question matches.';
		} else {
			status.textContent = matches + ' questions match.';
		}
	}
} );