/**
 * Faculty & Instructors page: the "Read more" buttons.
 *
 * Each bio starts shortened to about nine lines (CSS: .sod-bio.is-clamped).
 * "Read more" opens the full bio in place and becomes "Read less".
 *
 * The shortening only happens once this script runs, so without JavaScript
 * visitors simply see the whole bio. A bio short enough to fit gets no
 * button at all.
 */
( function () {
	var buttons = document.querySelectorAll( '.sod-more' );

	Array.prototype.forEach.call( buttons, function ( button ) {
		var bio = document.getElementById( button.getAttribute( 'aria-controls' ) );

		if ( ! bio ) {
			return;
		}

		bio.classList.add( 'is-clamped' );

		// Only offer "Read more" when the bio is actually cut off.
		if ( bio.scrollHeight <= bio.clientHeight + 2 ) {
			bio.classList.remove( 'is-clamped' );
			return;
		}

		button.hidden = false;

		button.addEventListener( 'click', function () {
			var open = bio.classList.toggle( 'is-clamped' ) === false;

			button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			button.textContent = open ? 'Read less' : 'Read more';
		} );
	} );
} )();