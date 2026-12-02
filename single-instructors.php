<?php
/**
 * Single Instructor template
 *
 * WordPress uses this file automatically for any post in the "instructors"
 * post type (single-{post_type}.php), e.g. /instructors/vanessa-wiebe/.
 *
 * Styled to match the Faculty & Instructors page (same dark-to-maroon
 * background, labels, blue line and round buttons). Styles are in
 * assets/css/instructor-single.css, loaded only on these pages (functions.php).
 *
 * Sections:
 *   1. Intro: photo beside name, role, bio and the programs they teach.
 *   2. Programs they teach, as cards (only if any are picked).
 *   3. More instructors (up to 3 others).
 *   4. Ready to start dancing?
 *
 * Everything comes from the instructor's post in wp-admin:
 *   Name = post title, Role = Role box, Photo = ACF "photo" (else Featured
 *   image), Bio = ACF "bio", Programs = ACF "Related Program".
 */

get_header(); // Loads header.php (skip link, announcement bar, logo, main menu).

/*
 * Where "All Instructors" goes: the page using the Faculty & Instructors
 * template, found by its template so a changed slug doesn't break the link.
 */
$ins_list_pages = get_posts(
	array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'meta_key'       => '_wp_page_template',
		'meta_value'     => 'page-sod-instructors.php',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	)
);
$ins_list_url = $ins_list_pages ? get_permalink( $ins_list_pages[0] ) : home_url( '/sod-instructors/' );

/**
 * An instructor's photo URL: the ACF "photo" field first, then the Featured image.
 *
 * @param int $post_id Instructor post ID.
 * @return string Image URL, or '' if there's no photo.
 */
function cheremosh_ins_photo( $post_id ) {
	$photo = function_exists( 'get_field' ) ? get_field( 'photo', $post_id ) : '';

	if ( is_array( $photo ) ) { // In case the field is ever switched to "Image Array".
		$photo = isset( $photo['url'] ) ? $photo['url'] : '';
	}

	if ( ! $photo && has_post_thumbnail( $post_id ) ) {
		$photo = get_the_post_thumbnail_url( $post_id, 'large' );
	}

	return $photo ? $photo : '';
}
?>

<main id="main-content" class="ins-page"> <!-- The skip link in header.php jumps here. -->

	<?php
	// The Loop: on a single page this runs once, for the instructor being viewed.
	while ( have_posts() ) :
		the_post();

		$ins_id    = get_the_ID();
		$ins_name  = get_the_title();
		$ins_photo = cheremosh_ins_photo( $ins_id );
		$ins_bio   = function_exists( 'get_field' ) ? (string) get_field( 'bio' ) : '';

		// Programs they teach (two-way with each program's Instructors list).
		$ins_programs = function_exists( 'get_field' ) ? get_field( 'related_program' ) : array();
		$ins_programs = is_array( $ins_programs ) ? $ins_programs : array();

		// The small label above the name: their Role(s), else "Instructor".
		$ins_roles = get_the_terms( $ins_id, 'role' );
		$ins_label = ( $ins_roles && ! is_wp_error( $ins_roles ) )
			? implode( ', ', wp_list_pluck( $ins_roles, 'name' ) )
			: 'Instructor';
		?>

		<?php /* ---------- 1. INTRO ---------- */ ?>
		<section <?php post_class( 'ins-intro' ); ?>>
			<div class="ins-inner">

				<a class="ins-back" href="<?php echo esc_url( $ins_list_url ); ?>">
					<span aria-hidden="true">&larr;</span> All Instructors
				</a>

				<div class="ins-intro-grid">

					<?php if ( $ins_photo ) : ?>
						<!-- Red frame behind the photo is drawn in CSS (::before). -->
						<div class="ins-photo-wrap">
							<img class="ins-photo" src="<?php echo esc_url( $ins_photo ); ?>" alt="<?php echo esc_attr( $ins_name ); ?>">
						</div>
					<?php else : ?>
						<div class="ins-photo-wrap">
							<div class="ins-photo ins-photo--empty" aria-hidden="true"></div>
						</div>
					<?php endif; ?>

					<div class="ins-text">
						<div class="ins-title">
							<p class="ins-label"><?php echo esc_html( $ins_label ); ?></p>
							<h1 class="ins-name"><?php echo esc_html( $ins_name ); ?></h1>
							<span class="ins-rule" aria-hidden="true"></span>
						</div>

						<?php if ( $ins_programs ) : ?>
							<!-- Quick list of what they teach, right under the name. -->
							<p class="ins-teaches">
								<span class="ins-teaches-label">Teaches</span>
								<?php foreach ( $ins_programs as $program ) : ?>
									<a class="ins-chip" href="<?php echo esc_url( get_permalink( $program ) ); ?>"><?php echo esc_html( get_the_title( $program ) ); ?></a>
								<?php endforeach; ?>
							</p>
						<?php endif; ?>

						<?php if ( $ins_bio ) : ?>
							<!-- wpautop() turns blank lines in the bio into paragraphs. -->
							<div class="ins-bio">
								<?php echo wp_kses_post( wpautop( $ins_bio ) ); ?>
							</div>
						<?php endif; ?>

						<?php
						// Any extra content typed into the block editor (optional).
						if ( '' !== trim( get_the_content() ) ) :
							?>
							<div class="ins-bio ins-extra">
								<?php the_content(); ?>
							</div>
						<?php endif; ?>
					</div>

				</div>
			</div>
		</section>


		<?php /* ---------- 2. PROGRAMS THEY TEACH ---------- */ ?>
		<?php if ( $ins_programs ) : ?>
			<section class="ins-programs" aria-labelledby="ins-programs-heading">
				<div class="ins-inner">
					<div class="ins-title">
						<p class="ins-label">Programs</p>
						<h2 class="ins-heading" id="ins-programs-heading">Classes with <?php echo esc_html( strtok( $ins_name, ' ' ) ); ?></h2>
						<span class="ins-rule" aria-hidden="true"></span>
					</div>

					<ul class="ins-program-grid">
						<?php foreach ( $ins_programs as $program ) : ?>
							<?php
							// Age range (e.g. "Ages 6–8"), if the program has one.
							$ages = get_the_terms( $program, 'age_range' );
							$ages = ( $ages && ! is_wp_error( $ages ) ) ? implode( ', ', wp_list_pluck( $ages, 'name' ) ) : '';
							?>
							<li class="ins-program">
								<a href="<?php echo esc_url( get_permalink( $program ) ); ?>">
									<?php if ( $ages ) : ?>
										<span class="ins-program-ages"><?php echo esc_html( $ages ); ?></span>
									<?php endif; ?>
									<span class="ins-program-name"><?php echo esc_html( get_the_title( $program ) ); ?></span>
									<span class="ins-program-more">View program <span aria-hidden="true">&rarr;</span></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>

	<?php endwhile; ?>


	<?php
	/* ---------- 3. MORE INSTRUCTORS ---------- */
	$ins_others = new WP_Query(
		array(
			'post_type'      => 'instructors',
			'posts_per_page' => 3,
			'post__not_in'   => array( get_queried_object_id() ),
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true, // Faster: we don't need page numbers.
		)
	);
	?>
	<?php if ( $ins_others->have_posts() ) : ?>
		<section class="ins-others" aria-labelledby="ins-others-heading">
			<div class="ins-inner">
				<div class="ins-others-head">
					<div class="ins-title">
						<p class="ins-label">Instructors</p>
						<h2 class="ins-heading" id="ins-others-heading">Meet the team</h2>
						<span class="ins-rule" aria-hidden="true"></span>
					</div>
					<a class="ins-button" href="<?php echo esc_url( $ins_list_url ); ?>">All Instructors</a>
				</div>

				<ul class="ins-other-grid">
					<?php
					while ( $ins_others->have_posts() ) :
						$ins_others->the_post();
						$other_photo = cheremosh_ins_photo( get_the_ID() );
						?>
						<li class="ins-other">
							<a href="<?php the_permalink(); ?>">
								<?php if ( $other_photo ) : ?>
									<img class="ins-other-photo" src="<?php echo esc_url( $other_photo ); ?>" alt="" loading="lazy">
								<?php else : ?>
									<span class="ins-other-photo ins-photo--empty" aria-hidden="true"></span>
								<?php endif; ?>
								<span class="ins-other-name"><?php the_title(); ?></span>
							</a>
						</li>
					<?php endwhile; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>
	<?php wp_reset_postdata(); // Hands the page back to WordPress. ?>


	<?php
	/*
	 * ---------- 4. READY TO START DANCING? ----------
	 * Uses the same wording as the bottom of the Faculty & Instructors page
	 * (Pages > Faculty & Instructors > "Ready to start dancing?" tab), so the
	 * admin edits it in one place. Empty fields fall back to the text below.
	 */
	$ins_cta = function ( $name, $default ) use ( $ins_list_pages ) {
		$value = ( $ins_list_pages && function_exists( 'get_field' ) ) ? get_field( $name, $ins_list_pages[0] ) : '';
		return ( is_string( $value ) && '' !== trim( $value ) ) ? $value : $default;
	};
	?>
	<section class="ins-cta">
		<div class="ins-inner ins-cta-inner">
			<div class="ins-title">
				<p class="ins-label"><?php echo esc_html( $ins_cta( 'sod_cta_label', 'Programs' ) ); ?></p>
				<h2 class="ins-heading"><?php echo esc_html( $ins_cta( 'sod_cta_heading', 'Ready to start dancing?' ) ); ?></h2>
				<span class="ins-rule" aria-hidden="true"></span>
			</div>
			<div class="ins-cta-body">
				<p><?php echo esc_html( $ins_cta( 'sod_cta_text', 'Find the program that fits you and join a community that has celebrated Ukrainian culture through dance since 1976.' ) ); ?></p>
				<a class="ins-button" href="<?php echo esc_url( $ins_cta( 'sod_cta_link', home_url( '/dance-with-us/' ) ) ); ?>"><?php echo esc_html( $ins_cta( 'sod_cta_button', 'View Programs' ) ); ?></a>
			</div>
		</div>
	</section>

</main>

<?php
get_footer(); // Loads footer.php.