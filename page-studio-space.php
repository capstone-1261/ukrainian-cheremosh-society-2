<?php
/**
 * Template Name: Studio Space
 *
 * The Studio Space & Rental page. Matches the Figma "Studio Space" frame.
 *
 * Sections:
 *   1. Banner: photo, "Studio Space and Rental Availability".
 *   2. Rental Availability: photo background with the hours box
 *      (September to May table + June to August note) and the Board Room box.
 *   3. Image Gallery: one tall photo and two wide photos.
 *
 * Everything is edited in Pages > Studio Space (tabs: Banner, Rental
 * Availability, Board Room, Image Gallery). Fields: inc/studio-space-fields.php.
 * Styles: assets/css/studio-space.css. Default photos: assets/images/studio/.
 */

get_header(); // Loads header.php (skip link, announcement bar, logo, main menu).

$studio_hero   = cheremosh_studio_image( 'studio_hero_image', 'hero.jpg' );
$studio_rental = cheremosh_studio_image( 'studio_rental_image', 'rental.jpg' );
$studio_hours  = cheremosh_studio_hours();

// Board Room button link: "/contact/" style links become a full address on this site.
$studio_board_link = cheremosh_studio_text( 'studio_board_link', '/contact/' );
if ( 0 === strpos( $studio_board_link, '/' ) ) {
	$studio_board_link = home_url( $studio_board_link );
}

// Gallery photos (the alt text says what's in the default photos).
$studio_gallery = array(
	cheremosh_studio_image( 'studio_gallery_1', 'gallery-1.jpg', 'Dancers practising in the Cheremosh rehearsal hall.' ),
	cheremosh_studio_image( 'studio_gallery_2', 'gallery-2.jpg', 'The rehearsal hall, with the Cheremosh logo on the far wall.' ),
	cheremosh_studio_image( 'studio_gallery_3', 'gallery-3.jpg', 'Dancers at the barre along the wood-panelled studio wall.' ),
	// Second row (optional): no default photos, so it stays hidden until something is uploaded.
	cheremosh_studio_image( 'studio_gallery_4', '' ),
	cheremosh_studio_image( 'studio_gallery_5', '' ),
	cheremosh_studio_image( 'studio_gallery_6', '' ),
);

// Split into rows of 3. A row with no photos at all is skipped.
$studio_gallery_rows = array_filter(
	array_chunk( $studio_gallery, 3 ),
	function ( $row ) {
		return (bool) array_filter( wp_list_pluck( $row, 'url' ) );
	}
);
?>

<main id="main-content" class="studio-page"> <!-- The skip link in header.php jumps here. -->

	<?php /* ---------- 1. BANNER ---------- */ ?>
	<section class="studio-hero">
		<?php if ( $studio_hero['url'] ) : ?>
			<!-- Decorative: the heading says what the page is about. -->
			<img class="studio-hero-image" src="<?php echo esc_url( $studio_hero['url'] ); ?>" alt="">
		<?php endif; ?>

		<div class="studio-inner studio-hero-text">
			<div class="studio-title">
				<p class="studio-label"><?php echo esc_html( cheremosh_studio_text( 'studio_hero_label', 'Studio Space' ) ); ?></p>
				<h1 class="studio-hero-title"><?php echo esc_html( cheremosh_studio_text( 'studio_hero_title', 'Studio Space and Rental Availability' ) ); ?></h1>
			</div>
			<p class="studio-hero-intro"><?php echo esc_html( cheremosh_studio_text( 'studio_hero_text', 'Ukrainian Cheremosh Society is honored to have such an amazing studio and we want to share it with you!' ) ); ?></p>
		</div>
	</section>


	<?php /* ---------- 2. RENTAL AVAILABILITY ---------- */ ?>
	<section class="studio-rental" aria-labelledby="studio-rental-title">
		<?php if ( $studio_rental['url'] ) : ?>
			<img class="studio-rental-image" src="<?php echo esc_url( $studio_rental['url'] ); ?>" alt="" loading="lazy">
		<?php endif; ?>

		<div class="studio-inner studio-rental-inner">

			<!-- Left: heading at the top, Board Room box at the bottom. -->
			<div class="studio-rental-side">
				<div class="studio-title">
					<p class="studio-label"><?php echo esc_html( cheremosh_studio_text( 'studio_rental_label', 'Studio Space' ) ); ?></p>
					<h2 class="studio-heading" id="studio-rental-title"><?php echo esc_html( cheremosh_studio_text( 'studio_rental_title', 'Rental Availability' ) ); ?></h2>
					<span class="studio-rule" aria-hidden="true"></span>
				</div>

				<?php if ( ! cheremosh_studio_on( 'studio_board_hide' ) ) : ?>
					<div class="studio-board">
						<h3 class="studio-box-title"><?php echo esc_html( cheremosh_studio_text( 'studio_board_title', 'Board Room' ) ); ?></h3>
						<div class="studio-board-row">
							<div class="studio-board-text">
								<p class="studio-board-when"><?php echo esc_html( cheremosh_studio_text( 'studio_board_subtitle', 'Year Round' ) ); ?></p>
								<p><?php echo esc_html( cheremosh_studio_text( 'studio_board_text', 'Contact us for details on availability' ) ); ?></p>
							</div>
							<a class="studio-button" href="<?php echo esc_url( $studio_board_link ); ?>">
								<?php echo esc_html( cheremosh_studio_text( 'studio_board_button', 'Contact' ) ); ?>
								<span class="screen-reader-text"> us about the Board Room</span>
							</a>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<!-- Right: the hours box. -->
			<div class="studio-hours">
				<div class="studio-season">
					<h3 class="studio-box-title" id="studio-season-1"><?php echo esc_html( cheremosh_studio_text( 'studio_season1_title', 'September to May' ) ); ?></h3>

					<?php if ( $studio_hours ) : ?>
						<!-- A real table, so screen readers read "Saturday, 2:00pm - 10:00pm" as a pair. -->
						<div class="studio-table-card">
							<table class="studio-table" aria-labelledby="studio-season-1">
								<thead>
									<tr>
										<th scope="col">Date</th>
										<th scope="col">Time</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $studio_hours as $row ) : ?>
										<tr>
											<th scope="row"><?php echo esc_html( $row['day'] ); ?></th>
											<td><?php echo esc_html( $row['time'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( ! cheremosh_studio_on( 'studio_season2_hide' ) ) : ?>
					<div class="studio-season">
						<h3 class="studio-box-title"><?php echo esc_html( cheremosh_studio_text( 'studio_season2_title', 'June to August' ) ); ?></h3>
						<div class="studio-season-text">
							<p><?php echo esc_html( cheremosh_studio_text( 'studio_season2_text', 'Availability varies due to camps & touring schedules. Please contact us for details on availability' ) ); ?></p>
							<?php $studio_note = cheremosh_studio_text( 'studio_season2_note', 'Sunday & Wednesday evenings not available' ); ?>
							<?php if ( $studio_note ) : ?>
								<p class="studio-season-note"><?php echo esc_html( $studio_note ); ?></p>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>

		</div>
	</section>


	<?php /* ---------- 3. IMAGE GALLERY ---------- */ ?>
	<?php if ( ! cheremosh_studio_on( 'studio_gallery_hide' ) && $studio_gallery_rows ) : ?>
		<section class="studio-gallery" aria-labelledby="studio-gallery-title">
			<div class="studio-inner studio-gallery-inner">
				<div class="studio-gallery-head">
					<h2 class="studio-heading" id="studio-gallery-title"><?php echo esc_html( cheremosh_studio_text( 'studio_gallery_title', 'Image Gallery' ) ); ?></h2>
					<?php $studio_gallery_text = cheremosh_studio_text( 'studio_gallery_text', 'Take a look around our studio.' ); ?>
					<?php if ( $studio_gallery_text ) : ?>
						<p class="studio-gallery-text"><?php echo esc_html( $studio_gallery_text ); ?></p>
					<?php endif; ?>
				</div>

				<!-- Row 1: tall photo left, two wide photos right.
				     Row 2 (if used): flipped — two wide photos left, tall photo right. -->
				<div class="studio-gallery-rows">
					<?php foreach ( $studio_gallery_rows as $row_index => $row ) : ?>
						<div class="studio-gallery-grid<?php echo $row_index ? ' is-flipped' : ''; ?>">
							<?php foreach ( array_values( $row ) as $index => $photo ) : ?>
								<?php
								// In the flipped row, the 3rd photo is the tall one.
								$slot = $row_index ? array( 2, 3, 1 )[ $index ] : $index + 1;
								?>
								<?php if ( $photo['url'] ) : ?>
									<img class="studio-gallery-photo studio-gallery-photo--<?php echo esc_attr( $slot ); ?>" src="<?php echo esc_url( $photo['url'] ); ?>" alt="<?php echo esc_attr( $photo['alt'] ); ?>" loading="lazy">
								<?php else : ?>
									<div class="studio-gallery-photo studio-gallery-photo--<?php echo esc_attr( $slot ); ?> studio-gallery-photo--empty" aria-hidden="true"></div>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

</main>

<?php
get_footer(); // Loads footer.php.