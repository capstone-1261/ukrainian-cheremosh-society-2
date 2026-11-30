/**
 * Artistic Director page: the productions carousel and the video.
 *
 * Carousel (built like dance-programs.js on Dance with Us):
 *   - the row scrolls sideways; CSS does the scrolling and snapping
 *   - arrow buttons move one card; they switch off (not hide) at the ends
 *   - one dot per stop; the current one is a wider pill (shape, not colour)
 *   - swipe on a phone, or focus the row and use the left/right arrow keys
 *   - cards scrolled out of view are made "inert", so Tab only stops on
 *     cards you can see
 *   - no automatic sliding
 *
 * Video: pressing play swaps the cover photo for the YouTube player.
 * Without JavaScript the play button is a normal link to YouTube.
 */
( function () {
	/* ---------- Carousel ---------- */
	let track = document.querySelector( '.ad-track' );

	if ( track ) {
		let cards = Array.prototype.slice.call( track.children );
		let dotsBox = document.querySelector( '.ad-dots' );
		let arrows = document.querySelectorAll( '.ad-arrow' );
		let dots = [];

		// Lets keyboard users focus the row and use the arrow keys.
		track.setAttribute( 'tabindex', '0' );
		track.setAttribute( 'aria-label', 'Major productions' );

		// One step = one card plus the gap between cards.
		function stepSize() {
			let gap = parseFloat( getComputedStyle( track ).columnGap ) || 0;
			return cards[ 0 ].getBoundingClientRect().width + gap;
		}

		// How many places the row can stop at (fewer than the cards, because
		// several cards are on screen at once).
		function stopCount() {
			let hidden = track.scrollWidth - track.clientWidth;
			return hidden > 2 ? Math.ceil( hidden / stepSize() ) + 1 : 1;
		}

		function currentStop() {
			return Math.min( stopCount() - 1, Math.round( track.scrollLeft / stepSize() ) );
		}

		// Rebuild the dots (the number of stops changes with the screen width).
		function buildDots() {
			let count = stopCount();

			dotsBox.innerHTML = '';
			dots = [];

			// One stop means everything fits: no dots or arrows needed.
			dotsBox.parentNode.hidden = count < 2;

			for ( let i = 0; i < count; i++ ) {
				let dot = document.createElement( 'button' );
				dot.type = 'button';
				dot.className = 'ad-dot';
				dot.setAttribute( 'aria-label', 'Show productions page ' + ( i + 1 ) + ' of ' + count );
				dot.addEventListener( 'click', scrollToStop.bind( null, i ) );
				dotsBox.appendChild( dot );
				dots.push( dot );
			}
		}

		function scrollToStop( i ) {
			track.scrollTo( { left: i * stepSize(), behavior: 'smooth' } );
		}

		// Mark the current dot, switch off arrows at the ends, and make
		// cards that are out of view unreachable with Tab.
		function update() {
			let stop = currentStop();
			let atStart = track.scrollLeft <= 2;
			let atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
			let view = track.getBoundingClientRect();

			dots.forEach( function ( dot, i ) {
				if ( i === stop ) {
					dot.setAttribute( 'aria-current', 'true' );
				} else {
					dot.removeAttribute( 'aria-current' );
				}
			} );

			arrows[ 0 ].disabled = atStart;
			arrows[ 1 ].disabled = atEnd;

			cards.forEach( function ( card ) {
				let box = card.getBoundingClientRect();
				let visible = box.left >= view.left - 2 && box.right <= view.right + 2;
				card.inert = ! visible;
			} );
		}

		Array.prototype.forEach.call( arrows, function ( arrow ) {
			arrow.addEventListener( 'click', function () {
				let direction = parseInt( arrow.getAttribute( 'data-direction' ), 10 );
				scrollToStop( Math.max( 0, currentStop() + direction ) );
			} );
		} );

		track.addEventListener( 'keydown', function ( event ) {
			if ( 'ArrowRight' === event.key || 'ArrowLeft' === event.key ) {
				event.preventDefault();
				scrollToStop( Math.max( 0, currentStop() + ( 'ArrowRight' === event.key ? 1 : -1 ) ) );
			}
		} );

		// Waits until scrolling settles before updating, so it doesn't run
		// on every pixel.
		let timer;
		track.addEventListener( 'scroll', function () {
			clearTimeout( timer );
			timer = setTimeout( update, 80 );
		} );

		window.addEventListener( 'resize', function () {
			buildDots();
			update();
		} );

		buildDots();
		update();
	}

	/* ---------- Video ---------- */
	let play = document.querySelector( '.ad-video-play[data-video-id]' );

	if ( play ) {
		play.addEventListener( 'click', function ( event ) {
			event.preventDefault(); // Play here instead of opening YouTube.

			let iframe = document.createElement( 'iframe' );
			iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent( play.getAttribute( 'data-video-id' ) ) + '?autoplay=1&rel=0';
			iframe.title = play.getAttribute( 'aria-label' ).replace( 'Play video: ', '' );
			iframe.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
			iframe.allowFullscreen = true;
			iframe.className = 'ad-video-iframe';

			play.replaceWith( iframe );
			iframe.focus();
		} );
	}
} )();