<?php
/**
 * Template Name: Our People
 *
 * Our People page template
 *
 * WordPress uses this file for the page with the slug "our-people"
 * (page-{slug}.php). The "Template Name" line above also lets you pick it
 * in the page editor (Page > Template), which is what makes the
 * "Our People page content" fields appear there.
 *
 * Sections, top to bottom (matching the Figma design):
 *
 *   Banner            — "Meet Our Team" / page title over the Featured image.
 *   Leadership band   — Artistic Director, Founders and Festival Director on a
 *                       gradient, with the embroidery strip down the left edge.
 *   Instructors       — heading + intro, a row of photo cards, Instructors button.
 *   Board             — a grid of cards: photo, name, job title, bio, social links.
 *   Hiring strip      — red bar at the bottom with an Open Positions button.
 *
 * Where the content comes from:
 *   - Wording, photos and button links: "Our People page content" fields
 *     (inc/our-people-fields.php), on this page in wp-admin.
 *   - Artistic Director name/photo and Board members: People entries.
 *   - Instructor cards: Instructors entries.
 * Empty fields fall back to the design's wording and photos (the defaults,
 * saved in assets/images/our-people/), so nothing looks broken: the page
 * looks like the Figma design until the admin changes something, and
 * clearing a field brings the design back.
 *
 * @package cheremosh-theme
 */

get_header(); // Loads header.php (skip link, announcement bar, menu).

// The ID of this page. We pass it to every page field, because inside a
// loop of People, get_field() would otherwise read from that person.
$page_id = get_queried_object_id();

// The ribbon decoration (empty string if the SVG hasn't been added yet).
$ribbon = cheremosh_people_ribbon_url();

/**
 * Fetch people for a section.
 *
 * Wrapped in a function so the sections below each read as one line
 * instead of repeating the same twenty lines of WP_Query arguments.
 *
 * @param string $post_type 'people' or 'instructors'.
 * @param string $role      A slug from the People > Roles taxonomy, or ''.
 * @return WP_Query
 */
function cheremosh_get_people( $post_type, $role = '' ) {
	$args = array(
		'post_type'      => $post_type,
		'posts_per_page' => -1,   // No paging; these lists are small.
		/*
		 * Sort by the Order number set on each person (Person editor >
		 * sidebar > Order), then alphabetically. That lets the client put
		 * the board in rank order — President, Past President, VP and so
		 * on — rather than A to Z. Anyone left at 0 falls to the top and
		 * sorts by name, so the list still reads sensibly if the numbers
		 * are never filled in.
		 */
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
	);

	// Narrow to one role (e.g. just the Board) when a slug is given.
	if ( $role ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'role',
				'field'    => 'slug',
				'terms'    => $role,
			),
		);
	}

	return new WP_Query( $args );
}

/**
 * The photo for a person, as an <img> tag.
 *
 * Prefers the ACF photo field and falls back to the featured image, so a
 * person entered either way still shows a picture.
 *
 * @param string $class CSS class for the image.
 * @param int    $width Width attribute, in pixels.
 * @return string The <img> markup, or '' when there is no photo.
 */
function cheremosh_person_photo( $class, $width ) {
	$photo = function_exists( 'get_field' ) ? get_field( 'photo' ) : '';

	if ( $photo ) {
		return sprintf(
			'<img class="%1$s" src="%2$s" alt="%3$s" width="%4$d" loading="lazy">',
			esc_attr( $class ),
			esc_url( $photo ),
			esc_attr( get_the_title() ),
			absint( $width )
		);
	}

	if ( has_post_thumbnail() ) {
		return get_the_post_thumbnail(
			get_the_ID(),
			'medium',
			array(
				'class'   => $class,
				'loading' => 'lazy',
			)
		);
	}

	return ''; // No photo: the layouts below cope with it being absent.
}

/**
 * Print an <img> tag from cheremosh_people_image().
 *
 * @param array  $image 'url', 'alt', 'width', 'height'.
 * @param string $class CSS class for the image.
 */
function cheremosh_people_print_image( $image, $class ) {
	printf(
		'<img class="%1$s" src="%2$s" alt="%3$s"%4$s loading="lazy">',
		esc_attr( $class ),
		esc_url( $image['url'] ),
		esc_attr( $image['alt'] ),
		// Only add width/height when WordPress knows them (uploaded images).
		$image['width'] ? sprintf( ' width="%d" height="%d"', $image['width'], $image['height'] ) : ''
	);
}
?>

<main id="main-content" class="our-people-page"> <!-- The skip link in header.php jumps here. -->

	<?php
	/*
	 * BANNER
	 * Same look as the Faculty page banner, so it reuses those classes
	 * (.instructors-hero...). The photo is this page's Featured image, set
	 * in the editor; with no Featured image, the photo from the design shows.
	 * The page title is the only H1 on the page.
	 */
	while ( have_posts() ) :
		the_post();
		$banner_default = cheremosh_people_default_image( 'banner.jpg' );
		?>
		<section class="instructors-hero">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'full', array( 'class' => 'instructors-hero-image', 'alt' => '' ) ); ?>
			<?php elseif ( $banner_default ) : ?>
				<img class="instructors-hero-image" src="<?php echo esc_url( $banner_default ); ?>" alt="">
			<?php endif; ?>

			<div class="instructors-hero-text">
				<p class="instructors-hero-tagline"><?php echo esc_html( cheremosh_people_text( 'people_banner_tagline', 'Meet Our Team', $page_id ) ); ?></p>
				<h1 class="instructors-hero-title"><?php the_title(); ?></h1>
			</div>
		</section>
	<?php endwhile; ?>


	<?php /* ============================================================
	       LEADERSHIP BAND

	       Dark-to-maroon gradient with the embroidery strip down the
	       left edge (the same pattern image as the Camps page).
	       Inside: Artistic Director card, Founders card, Festival Director.
	       The cards reuse the About page's classes (.about-director...).
	       ============================================================ */ ?>

	<section class="people-leadership">

		<!-- Decorative embroidery strip. aria-hidden: screen readers skip it. -->
		<div class="people-pattern-vertical" aria-hidden="true"
		     style="background-image: url('<?php echo esc_url( get_theme_file_uri( 'assets/images/camps/vertical-pattern.png' ) ); ?>');"></div>

		<div class="people-leadership-inner">

			<?php
			/*
			 * ARTISTIC DIRECTOR
			 * Name and photo come from the People entry with the
			 * "artistic-director" role. Photo order: the ACF "photo" field,
			 * then the entry's Featured image, then the photo from the design.
			 * If there's no such entry at all yet, the card from the design
			 * shows (Mykola's name and photo), so the page never has a gap.
			 */
			$director_default_photo = cheremosh_people_default_image( 'mykola-kanevets.jpg' );

			// "Meet Mykola" goes to the Artistic Director page when it exists
			// (inc/artistic-director-fields.php finds it by its template).
			$director_page = function_exists( 'cheremosh_ad_page_url' ) ? cheremosh_ad_page_url() : '';
			$director_cards         = array();
			$director               = cheremosh_get_people( 'people', 'artistic-director' );

			while ( $director->have_posts() ) {
				$director->the_post();

				$photo = function_exists( 'get_field' ) ? get_field( 'photo' ) : '';

				if ( ! $photo && has_post_thumbnail() ) {
					$photo = get_the_post_thumbnail_url( get_the_ID(), 'large' );
				}

				$director_cards[] = array(
					'name'  => get_the_title(),
					'photo' => $photo ? $photo : $director_default_photo,
					'link'  => $director_page ? $director_page : get_permalink(),
				);
			}
			wp_reset_postdata(); // Hands the page back to WordPress.

			// No Artistic Director entry yet: use the design's card.
			if ( ! $director_cards ) {
				$about_page       = get_page_by_path( 'about' );
				$director_cards[] = array(
					'name'  => 'Mykola Kanevets',
					'photo' => $director_default_photo,
					'link'  => $director_page ? $director_page : ( $about_page ? get_permalink( $about_page ) : '' ),
				);
			}
			?>

			<?php foreach ( $director_cards as $card ) : ?>
				<article class="about-director">

					<?php if ( $card['photo'] ) : ?>
						<img class="about-director-photo" src="<?php echo esc_url( $card['photo'] ); ?>" alt="<?php echo esc_attr( $card['name'] ); ?>" loading="lazy">
					<?php endif; ?>

					<div class="about-director-text">
						<p class="about-label"><?php echo esc_html( cheremosh_people_text( 'people_director_label', 'Artistic Director', $page_id ) ); ?></p>
						<h2 class="about-leadership-name"><?php echo esc_html( $card['name'] ); ?></h2>
						<span class="about-rule" aria-hidden="true"></span>

						<p><?php echo esc_html( cheremosh_people_text( 'people_director_text', 'The first Artistic Director outside of Ukraine to be inducted into the Order of Pavlo Virsky, and named one of the Top 25 Most Influential Artists in Alberta by the Alberta Foundation for the Arts.', $page_id ) ); ?></p>

						<blockquote class="about-pullquote">
							<p>“<?php echo esc_html( cheremosh_people_text( 'people_director_quote', 'Patterns as intricate as the best Ukrainian embroidery.', $page_id ) ); ?>”</p>
							<cite><?php echo esc_html( cheremosh_people_text( 'people_director_quote_by', 'Ann Alexander, on Kanevets’ choreography', $page_id ) ); ?></cite>
						</blockquote>

						<?php if ( $card['link'] ) : ?>
							<a class="button" href="<?php echo esc_url( $card['link'] ); ?>"><?php echo esc_html( cheremosh_people_text( 'people_director_button', 'Meet Mykola', $page_id ) ); ?></a>
						<?php endif; ?>
					</div>

				</article>
			<?php endforeach; ?>

			<?php
			// FOUNDERS: text on the left, photo on the right.
			$founders_photo = cheremosh_people_image(
				'people_founders_photo',
				get_theme_file_uri( 'assets/images/about-founders.png' ),
				'Chester and Luba Kuc, founders of Cheremosh',
				$page_id
			);
			?>
			<article class="about-founders">
				<div class="about-founders-text">
					<p class="about-label"><?php echo esc_html( cheremosh_people_text( 'people_founders_label', 'Our Founders', $page_id ) ); ?></p>
					<h2 class="about-leadership-name"><?php echo esc_html( cheremosh_people_text( 'people_founders_name', 'Chester & Luba Kuc', $page_id ) ); ?></h2>
					<span class="about-rule" aria-hidden="true"></span>
					<p><?php echo esc_html( cheremosh_people_text( 'people_founders_text', 'As Cheremosh’s first Artistic Director, Chester Kuc set out to modernize Ukrainian folk dance — bringing its stories to the stage in ways that were dramatic and effective, and helping Ukrainian culture flourish in Canada. Together with Luba, he built the company that still carries their vision forward.', $page_id ) ); ?></p>
				</div>

				<?php cheremosh_people_print_image( $founders_photo, 'about-founders-photo' ); ?>
			</article>

			<?php
			// FESTIVAL DIRECTOR: portrait on the left, role and name on the right.
			$festival_name  = cheremosh_people_text( 'people_festival_name', 'Samantha Aloisio', $page_id );
			$festival_photo = cheremosh_people_image(
				'people_festival_photo',
				get_theme_file_uri( 'assets/images/people-festival-director.jpg' ),
				$festival_name . ', Festival Director',
				$page_id
			);
			?>
			<article class="people-festival">
				<?php cheremosh_people_print_image( $festival_photo, 'people-festival-photo' ); ?>

				<div class="people-festival-text">
					<p class="about-label"><?php echo esc_html( cheremosh_people_text( 'people_festival_label', 'Festival Director', $page_id ) ); ?></p>
					<h2 class="about-leadership-name"><?php echo esc_html( $festival_name ); ?></h2>
					<span class="about-rule" aria-hidden="true"></span>
				</div>
			</article>

		</div>
	</section>


	<?php /* ============================================================
	       INSTRUCTORS

	       Same gradient as the Leadership band: heading on the left,
	       intro and the Instructors button on the right, then a row of
	       photo cards (one per Instructor entry). The whole card is the
	       link. Until any instructor is added in wp-admin, the three
	       instructors from the design show instead.
	       ============================================================ */ ?>

	<?php
	$instructors_link = cheremosh_people_text( 'people_instructors_link', home_url( '/sod-instructors/' ), $page_id );
	$instructor_cards = array();
	$instructors      = cheremosh_get_people( 'instructors' );

	while ( $instructors->have_posts() ) {
		$instructors->the_post();

		// Photo: the ACF "photo" field first, then the Featured image.
		$photo = function_exists( 'get_field' ) ? get_field( 'photo' ) : '';

		if ( ! $photo && has_post_thumbnail() ) {
			$photo = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		}

		$instructor_cards[] = array(
			'name'  => get_the_title(),
			'photo' => $photo,
			'link'  => get_permalink(),
		);
	}
	wp_reset_postdata();

	// No instructors entered yet: the three from the design.
	if ( ! $instructor_cards ) {
		$design_instructors = array(
			'Anna Frolova'      => 'instructor-anna-frolova.jpg',
			'Kostiantyn Frolov' => 'instructor-kostiantyn-frolov.jpg',
			'Vanessa Wiebe'     => 'instructor-vanessa-wiebe.jpg',
		);

		foreach ( $design_instructors as $name => $file ) {
			$instructor_cards[] = array(
				'name'  => $name,
				'photo' => cheremosh_people_default_image( $file ),
				'link'  => $instructors_link,
			);
		}
	}
	?>

	<section class="people-band people-band--instructors">

		<?php if ( $ribbon ) : ?>
			<!-- Ribbon peeking in at the top left. Decoration only. -->
			<div class="people-ribbon people-ribbon--left" aria-hidden="true">
				<img src="<?php echo esc_url( $ribbon ); ?>" alt="" width="1360" height="885">
			</div>
		<?php endif; ?>

		<div class="people-band-inner">

			<div class="people-band-header">
				<div>
					<p class="about-label"><?php echo esc_html( cheremosh_people_text( 'people_instructors_label', 'Instructors', $page_id ) ); ?></p>
					<h2 class="people-band-title"><?php echo esc_html( cheremosh_people_text( 'people_instructors_heading', 'Meet Our Instructors', $page_id ) ); ?></h2>
					<span class="about-rule" aria-hidden="true"></span>
				</div>

				<!-- Intro with the Instructors button under it, on the right (as in the design). -->
				<div class="people-band-header-text">
					<p class="people-band-intro"><?php echo esc_html( cheremosh_people_text( 'people_instructors_intro', 'The Cheremosh School of Dance has provided youth and children with the HIGHEST caliber of Ukrainian dance instruction since 1976. The programs are separated into TWO different streams across the Edmonton North Beverly Studio, and South Edmonton Studio.', $page_id ) ); ?></p>

					<div class="people-band-actions">
						<a class="button" href="<?php echo esc_url( $instructors_link ); ?>"><?php echo esc_html( cheremosh_people_text( 'people_instructors_button', 'Instructors', $page_id ) ); ?></a>
					</div>
				</div>
			</div>

			<ul class="instructor-grid">
				<?php foreach ( $instructor_cards as $card ) : ?>
					<li class="instructor-tile">
						<?php
						/*
						 * The whole tile is one link wrapping photo and name,
						 * so there's a single large target rather than a small
						 * text link: easier to hit, and one stop for keyboard
						 * users instead of two.
						 */
						?>
						<a href="<?php echo esc_url( $card['link'] ); ?>">
							<?php if ( $card['photo'] ) : ?>
								<img class="instructor-photo" src="<?php echo esc_url( $card['photo'] ); ?>" alt="<?php echo esc_attr( $card['name'] ); ?>" width="400" loading="lazy">
							<?php else : ?>
								<span class="instructor-photo instructor-photo--placeholder" aria-hidden="true"></span>
							<?php endif; ?>
							<span class="instructor-name"><?php echo esc_html( $card['name'] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>

		</div>
	</section>


	<?php /* ============================================================
	       BOARD

	       Deep-red band with a grid of cards: photo, name, job title,
	       short bio and social links. The ribbon starts here and sweeps
	       up behind the Instructors button, like the design.

	       PLACEHOLDERS: the design shows 8 cards. Until the real board
	       members are entered (People > Role: Board), grey placeholder
	       cards fill the grid up to 8, as in the design.
	       >>> BEFORE HANDOVER: set $board_show_placeholders to false. <<<
	       ============================================================ */ ?>

	<?php
	$board_show_placeholders = false; // Real board members only — no grey filler cards.

	$board              = cheremosh_get_people( 'people', 'board' );
	$board_placeholders = $board_show_placeholders ? max( 0, 8 - $board->post_count ) : 0;
	$board_icons        = get_theme_file_uri( 'assets/icons/' );

	// The social links a Board member can have: field name => icon file and label.
	$board_socials = array(
		'person_linkedin' => array( 'icon' => 'linkedin.svg', 'label' => 'LinkedIn' ),
		'person_x'        => array( 'icon' => 'x.svg', 'label' => 'X' ),
		'person_website'  => array( 'icon' => 'website.svg', 'label' => 'website' ),
	);
	?>

	<?php if ( $board->have_posts() || $board_placeholders > 0 ) : ?>
		<section class="people-band people-band--board">

			<?php if ( $ribbon ) : ?>
				<div class="people-ribbon people-ribbon--right" aria-hidden="true">
					<img src="<?php echo esc_url( $ribbon ); ?>" alt="" width="1360" height="885">
				</div>
			<?php endif; ?>

			<div class="people-band-inner">

				<div>
					<p class="about-label"><?php echo esc_html( cheremosh_people_text( 'people_board_label', 'Board', $page_id ) ); ?></p>
					<h2 class="people-band-title"><?php echo esc_html( cheremosh_people_text( 'people_board_heading', 'Our Board', $page_id ) ); ?></h2>
					<span class="about-rule" aria-hidden="true"></span>
				</div>

				<ul class="board-grid">

					<?php // Real board members from the People entries. ?>
					<?php while ( $board->have_posts() ) : $board->the_post(); ?>
						<?php
						// Inside this loop get_field() reads from the board member.
						$bio       = function_exists( 'get_field' ) ? get_field( 'bio' ) : '';
						$job_title = function_exists( 'get_field' ) ? get_field( 'person_job_title' ) : '';
						?>
						<li class="board-card">
							<?php
							// No photo yet: a grey box the same size, so every card lines up.
							$board_photo = cheremosh_person_photo( 'board-photo', 300 );
							echo $board_photo ? $board_photo : '<div class="board-photo board-photo--placeholder" aria-hidden="true"></div>';
							?>

							<div class="board-card-text">
								<!-- The name links to the person's own page. -->
								<h3 class="board-name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

								<?php if ( $job_title ) : ?>
									<p class="board-job"><?php echo esc_html( $job_title ); ?></p>
								<?php endif; ?>

								<?php if ( $bio ) : ?>
									<p class="board-bio"><?php echo esc_html( wp_trim_words( $bio, 25 ) ); ?></p>
								<?php endif; ?>
							</div>

							<?php
							// Only the links that are filled in get an icon.
							$links = array();
							foreach ( $board_socials as $field => $social ) {
								$url = function_exists( 'get_field' ) ? get_field( $field ) : '';
								if ( $url ) {
									$links[] = array_merge( $social, array( 'url' => $url ) );
								}
							}
							?>
							<?php if ( $links ) : ?>
								<ul class="board-social">
									<?php foreach ( $links as $link ) : ?>
										<li>
											<a href="<?php echo esc_url( $link['url'] ); ?>" target="_blank" rel="noopener"
											   aria-label="<?php echo esc_attr( get_the_title() . ' on ' . $link['label'] . ' (opens in a new tab)' ); ?>">
												<img src="<?php echo esc_url( $board_icons . $link['icon'] ); ?>" alt="" width="24" height="24">
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</li>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>

					<?php // Grey placeholder cards, copied from the design. ?>
					<?php for ( $i = 0; $i < $board_placeholders; $i++ ) : ?>
						<li class="board-card board-card--placeholder">
							<div class="board-photo board-photo--placeholder" aria-hidden="true"></div>
							<div class="board-card-text">
								<h3 class="board-name">Full name</h3>
								<p class="board-job">Job title</p>
								<p class="board-bio">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique.</p>
							</div>
							<span class="board-social" aria-hidden="true">
								<img src="<?php echo esc_url( $board_icons . 'linkedin.svg' ); ?>" alt="" width="24" height="24">
								<img src="<?php echo esc_url( $board_icons . 'x.svg' ); ?>" alt="" width="24" height="24">
								<img src="<?php echo esc_url( $board_icons . 'website.svg' ); ?>" alt="" width="24" height="24">
							</span>
						</li>
					<?php endfor; ?>

				</ul>

			</div>
		</section>
	<?php endif; ?>


	<?php /* ============================================================
	       WE'RE HIRING STRIP

	       Same look as the "Company Dancer?" bar on the About page
	       (it reuses those CSS classes). Heading, text and button are
	       editable; the button goes to the Contact page if no link is set.
	       ============================================================ */ ?>

	<?php
	$contact_page = get_page_by_path( 'contact' );
	$hiring_link  = cheremosh_people_text(
		'people_hiring_link',
		$contact_page ? get_permalink( $contact_page ) : home_url( '/' ),
		$page_id
	);
	?>
	<section class="about-dancer-strip">
		<div class="about-dancer-strip-inner">
			<div>
				<h2 class="about-dancer-title"><?php echo esc_html( cheremosh_people_text( 'people_hiring_heading', 'We’re Hiring!', $page_id ) ); ?></h2>
				<p><?php echo esc_html( cheremosh_people_text( 'people_hiring_text', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', $page_id ) ); ?></p>
			</div>
			<a class="button about-dancer-button" href="<?php echo esc_url( $hiring_link ); ?>"><?php echo esc_html( cheremosh_people_text( 'people_hiring_button', 'Open Positions', $page_id ) ); ?></a>
		</div>
	</section>

</main>

<?php
get_footer(); // Loads footer.php.