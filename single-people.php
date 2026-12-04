<?php
/**
 * Single Person template
 *
 * WordPress uses this file automatically for any post in the "people"
 * post type (single-{post_type}.php), for example the Artistic Director,
 * the Festival Director or a Board member.
 *
 * Instructors have their own template (single-instructors.php). This one
 * reuses that page's layout and stylesheet (assets/css/instructor-single.css,
 * loaded for both post types in functions.php) so every person on the site
 * gets the same treatment: photo in a red frame beside the name, role label,
 * blue rule, bio, then a link back to Our People.
 *
 * Everything comes from the person's entry in wp-admin:
 *   Name  = post title
 *   Role  = the Role box (the "role" taxonomy)
 *   Photo = ACF "photo", falling back to the Featured image
 *   Bio   = ACF "bio", plus anything typed in the block editor
 *
 * @package cheremosh-theme
 */

get_header(); // Loads header.php (skip link, announcement bar, logo, main menu).
?>

<main id="main-content" class="ins-page"> <!-- The skip link in header.php jumps here. -->

	<?php
	// The Loop: on a single entry this runs once, for the person being viewed.
	while ( have_posts() ) :
		the_post();

		/*
		 * ACF fields (the "Info" group in inc/content-types.php).
		 * function_exists() stops the page from crashing if ACF is ever
		 * turned off — the page just loses the bio and photo instead.
		 */
		$person_photo = function_exists( 'get_field' ) ? get_field( 'photo' ) : ''; // Image URL.
		$person_bio   = function_exists( 'get_field' ) ? get_field( 'bio' ) : '';   // Plain text bio.

		// If there's no ACF photo, fall back to the entry's Featured image.
		if ( ! $person_photo && has_post_thumbnail() ) {
			$person_photo = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		}

		/*
		 * The role, used as the small label above the name. get_the_term_list()
		 * returns the terms as links, so wp_strip_all_tags() takes the markup
		 * back off and leaves plain text. If the person has no role set, the
		 * label falls back to a neutral word rather than printing nothing.
		 */
		$person_roles = get_the_term_list( get_the_ID(), 'role', '', ', ' );
		$person_label = ( $person_roles && ! is_wp_error( $person_roles ) )
			? wp_strip_all_tags( $person_roles )
			: 'Our People';
		?>

		<?php /* ---------- INTRO: photo beside name, role and bio ---------- */ ?>
		<section <?php post_class( 'ins-intro' ); ?>>
			<div class="ins-inner">

				<!-- Back link up top so visitors aren't stuck on a dead end. -->
				<a class="ins-back" href="<?php echo esc_url( home_url( '/our-people/' ) ); ?>">
					<span aria-hidden="true">&larr;</span> All of our people
				</a>

				<div class="ins-intro-grid">

					<?php if ( $person_photo ) : ?>
						<!-- Red frame behind the photo is drawn in CSS (::before). -->
						<div class="ins-photo-wrap">
							<img class="ins-photo" src="<?php echo esc_url( $person_photo ); ?>" alt="<?php the_title_attribute(); ?>">
						</div>
					<?php else : ?>
						<!-- No photo yet: an empty frame keeps the layout from collapsing. -->
						<div class="ins-photo-wrap">
							<div class="ins-photo ins-photo--empty" aria-hidden="true"></div>
						</div>
					<?php endif; ?>

					<div class="ins-text">
						<div class="ins-title">
							<p class="ins-label"><?php echo esc_html( $person_label ); ?></p>
							<?php // The person's name, and the only H1 on the page. ?>
							<h1 class="ins-name"><?php the_title(); ?></h1>
							<span class="ins-rule" aria-hidden="true"></span>
						</div>

						<?php if ( $person_bio ) : ?>
							<!-- wpautop() turns blank lines in the bio into proper paragraphs. -->
							<div class="ins-bio">
								<?php echo wp_kses_post( wpautop( $person_bio ) ); ?>
							</div>
						<?php endif; ?>

						<?php
						// Anything typed into the block editor for this person
						// (optional — most entries only use the Bio field).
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

	<?php endwhile; ?>

</main>

<?php
get_footer(); // Loads footer.php (footer menu, social links, copyright, wp_footer()).