<?php
/**
 * Template Name: Account
 *
 * The page a member lands on after signing in.
 *
 * To use it: create a Page called "My Account", then set its Template to
 * "Account" in the Page tab of the editor sidebar.
 *
 * There is no Figma design for this page yet, so the markup here is kept
 * deliberately plain and reuses the .auth-* classes from the login page.
 * When Daina designs it, the structure below shouldn't need to change —
 * only the CSS.
 *
 * @package cheremosh-theme
 */

get_header();

/*
 * Everything on this page is private, so the first thing we do is check
 * whether anyone is actually signed in.
 *
 * Note this is a soft check, not security: it decides what to display.
 * Anything that must be protected (a member-only registration form, a
 * payment) has to be checked again at the point it's used, not just here.
 */
$is_logged_in = is_user_logged_in();

/*
 * Find the Log In page so we can link to it. Same approach as the login
 * template uses for Sign Up — look it up by slug, and fall back to the
 * home page if someone hasn't created it yet, so the link is never dead.
 */
$login_page = get_page_by_path( 'log-in' );
$login_url  = $login_page ? get_permalink( $login_page ) : home_url( '/' );
?>

<main id="main-content" class="auth-page">

	<div class="account-card">

		<?php if ( ! $is_logged_in ) : ?>

			<?php /* Signed out: say so plainly and point at the login page. */ ?>
			<h1 class="auth-title">My Account</h1>

			<p class="auth-intro">
				You need to be signed in to see this page.
			</p>

			<p class="auth-switch">
				<a href="<?php echo esc_url( $login_url ); ?>">Log in</a>
			</p>

		<?php else : ?>

			<?php
			/*
			 * wp_get_current_user() returns a WP_User object for whoever is
			 * signed in. display_name is what WordPress shows publicly;
			 * user_email is the address they signed up with.
			 */
			$current_user = wp_get_current_user();
			?>

			<h1 class="auth-title">
				Welcome, <?php echo esc_html( $current_user->display_name ); ?>
			</h1>

			<?php /* ---- Their details ---- */ ?>
			<section class="account-section">
				<h2 class="account-heading">Your details</h2>

				<?php
				/*
				 * A description list is the right element here: each item is
				 * a label paired with a value, which is exactly what <dl>
				 * describes. Screen readers announce the pairing.
				 */
				?>
				<dl class="account-details">
					<dt>Name</dt>
					<dd><?php echo esc_html( $current_user->display_name ); ?></dd>

					<dt>Email</dt>
					<dd><?php echo esc_html( $current_user->user_email ); ?></dd>
				</dl>

				<?php
				/*
				 * get_edit_profile_url() is core's profile screen in wp-admin.
				 * It works today, but it drops members into the WordPress
				 * back end, which is not where we want volunteers' parents
				 * to end up. Replace this with our own edit form once the
				 * design exists.
				 */
				?>
				<p class="account-action">
					<a href="<?php echo esc_url( get_edit_profile_url() ); ?>">
						Edit your details
					</a>
				</p>
			</section>

			<?php
			/*
			 * ---- Classes you teach / Your registrations ----
			 *
			 * This section shows one of two things depending on who's
			 * signed in:
			 *
			 *   an instructor  → the programs they teach
			 *   everyone else  → their own program registrations
			 *
			 * An instructor exists twice on this site: as an "instructors"
			 * post (the public bio) and as a WordPress user (the login).
			 * The ACF field 'instructor_user', added in
			 * inc/instructor-user-field.php, is what joins them. So the
			 * first job is to look for an instructor record pointing at
			 * whoever is signed in.
			 */
			$current_instructor = null;

			if ( function_exists( 'get_field' ) ) {

				$instructor_lookup = new WP_Query(
					array(
						'post_type'      => 'instructors',
						'posts_per_page' => 1,

						/*
						 * meta_key / meta_value is the simple form of
						 * meta_query: find the instructor post whose
						 * 'instructor_user' field holds this user's ID.
						 */
						'meta_key'       => 'instructor_user',
						'meta_value'     => $current_user->ID,

						// We only need the ID, so skip the extra queries.
						'fields'         => 'ids',
					)
				);

				if ( ! empty( $instructor_lookup->posts ) ) {
					$current_instructor = $instructor_lookup->posts[0];
				}
			}
			?>

			<?php if ( $current_instructor ) : ?>

				<?php
				/*
				 * They are an instructor. Find the programs that list this
				 * instructor in their 'related_instructor' field.
				 *
				 * ACF stores a relationship field as a serialized array of
				 * post IDs, which looks like:  a:1:{i:0;s:3:"169";}
				 *
				 * There's no clean way to query inside that, so we match
				 * on the quoted ID as a substring. The quotes matter:
				 * searching for 16 without them would also match 169.
				 */
				$taught_programs = new WP_Query(
					array(
						'post_type'      => 'programs',
						'posts_per_page' => -1,
						'orderby'        => 'title',
						'order'          => 'ASC',
						'meta_query'     => array(
							array(
								'key'     => 'related_instructor',
								'value'   => '"' . $current_instructor . '"',
								'compare' => 'LIKE',
							),
						),
					)
				);
				?>

				<section class="account-section">
					<h2 class="account-heading">Classes you teach</h2>

					<?php if ( $taught_programs->have_posts() ) : ?>

						<ul class="account-programs">
							<?php
							while ( $taught_programs->have_posts() ) :
								$taught_programs->the_post();
								?>
								<li class="account-program">
									<h3 class="account-program-title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
								</li>
							<?php endwhile; ?>
						</ul>

						<?php wp_reset_postdata(); ?>

					<?php else : ?>

						<p class="account-empty">No programs list you as an instructor yet.</p>

					<?php endif; ?>

					<?php
					/*
					 * A link back to their own public bio, so they can check
					 * how it reads to visitors.
					 */
					?>
					<p class="account-action">
						<a href="<?php echo esc_url( get_permalink( $current_instructor ) ); ?>">
							View your instructor page
						</a>
					</p>
				</section>

			<?php else : ?>

				<?php /* Not an instructor: the parent-facing registrations list. */ ?>
				<section class="account-section">
					<h2 class="account-heading">Your registrations</h2>

					<?php
					/*
					 * Nothing to list yet — program registrations aren't
					 * built. When they are, this is where that query goes:
					 * find the registrations belonging to $current_user->ID
					 * and loop them out, with this paragraph as the empty
					 * state.
					 */
					?>
					<p class="account-empty">
						You aren't registered for any programs yet.
					</p>

					<?php
					// Link to the programs listing so the empty state gives
					// them somewhere to go. Looked up by slug, hidden if missing.
					$programs_page = get_page_by_path( 'dance-with-us' );
					?>
					<?php if ( $programs_page ) : ?>
						<p class="account-action">
							<a href="<?php echo esc_url( get_permalink( $programs_page ) ); ?>">
								Browse programs
							</a>
						</p>
					<?php endif; ?>
				</section>

			<?php endif; ?>

			<?php /* ---- Announcements ---- */ ?>
			<section class="account-section">
				<h2 class="account-heading">Announcements</h2>

				<?php
				/*
				 * Pull the three most recent announcements.
				 *
				 * 'announcements' is the post type registered in
				 * inc/announcements.php. Newest first is WP_Query's default
				 * ordering (by publish date, descending), so there's nothing
				 * to set for that.
				 */
				$announcements = new WP_Query(
					array(
						'post_type'      => 'announcements',
						'posts_per_page' => 3,
					)
				);
				?>

				<?php if ( $announcements->have_posts() ) : ?>

					<ul class="account-announcements">
						<?php
						while ( $announcements->have_posts() ) :
							$announcements->the_post();
							?>
							<li class="account-announcement">
								<h3 class="account-announcement-title"><?php the_title(); ?></h3>

								<?php
								/*
								 * get_the_date() prints the publish date in
								 * whatever format the site is set to. The
								 * <time> element with a machine-readable
								 * datetime lets screen readers and search
								 * engines understand it as a real date.
								 */
								?>
								<p class="account-announcement-date">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
										<?php echo esc_html( get_the_date() ); ?>
									</time>
								</p>

								<div class="account-announcement-body">
									<?php the_content(); ?>
								</div>
							</li>
						<?php endwhile; ?>
					</ul>

					<?php
					/*
					 * wp_reset_postdata() puts the "current post" back to the
					 * account page itself. Without it, anything after this
					 * loop would still think it was on the last announcement.
					 */
					wp_reset_postdata();
					?>

				<?php else : ?>

					<p class="account-empty">There are no announcements right now.</p>

				<?php endif; ?>
			</section>

			<?php /* ---- Upcoming events ---- */ ?>
			<section class="account-section">
				<h2 class="account-heading">Upcoming events</h2>

				<?php
				/*
				 * The next three events that haven't happened yet.
				 *
				 * Event dates live in the ACF field 'event_date', stored as
				 * Y-m-d. Sorting by a custom field needs both 'meta_key' (which
				 * field) and orderby 'meta_value' (sort by its contents).
				 *
				 * The meta_query then drops anything before today, so past
				 * events don't show. Same approach as the Events page uses.
				 */
				$account_today = current_time( 'Y-m-d' );

				$account_events = new WP_Query(
					array(
						'post_type'      => 'events',
						'posts_per_page' => 3,
						'meta_key'       => 'event_date',
						'orderby'        => 'meta_value',
						'order'          => 'ASC',
						'meta_query'     => array(
							array(
								'key'     => 'event_date',
								'value'   => $account_today,
								'compare' => '>=',
								'type'    => 'DATE',
							),
						),
					)
				);
				?>

				<?php if ( $account_events->have_posts() ) : ?>

					<ul class="account-events">
						<?php
						while ( $account_events->have_posts() ) :
							$account_events->the_post();

							/*
							 * The stored date is Y-m-d, which is not how we
							 * want to show it. DateTime turns it into
							 * "Saturday, 23 January 2027". If the date is
							 * missing or malformed, $event_date is false and
							 * we simply print nothing rather than an error.
							 */
							$event_raw  = get_field( 'event_date' );
							$event_date = DateTime::createFromFormat( 'Y-m-d', (string) $event_raw );

							$event_start    = get_field( 'event_start_time' );
							$event_location = get_field( 'event_location' );
							?>
							<li class="account-event">
								<h3 class="account-event-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>

								<?php if ( $event_date ) : ?>
									<p class="account-event-when">
										<time datetime="<?php echo esc_attr( $event_date->format( 'Y-m-d' ) ); ?>">
											<?php echo esc_html( $event_date->format( 'l, j F Y' ) ); ?>
										</time>
										<?php if ( $event_start ) : ?>
											at <?php echo esc_html( $event_start ); ?>
										<?php endif; ?>
									</p>
								<?php endif; ?>

								<?php if ( $event_location ) : ?>
									<p class="account-event-where"><?php echo esc_html( $event_location ); ?></p>
								<?php endif; ?>
							</li>
						<?php endwhile; ?>
					</ul>

					<?php wp_reset_postdata(); ?>

				<?php else : ?>

					<p class="account-empty">There are no upcoming events right now.</p>

				<?php endif; ?>

				<?php
				// Link out to the full events listing, hidden if that page is missing.
				$events_page = get_page_by_path( 'events' );
				?>
				<?php if ( $events_page ) : ?>
					<p class="account-action">
						<a href="<?php echo esc_url( get_permalink( $events_page ) ); ?>">
							See all events
						</a>
					</p>
				<?php endif; ?>
			</section>

			<?php
			/*
			 * ---- Staff tools ----
			 *
			 * Only staff see this section. The scope calls for "different
			 * access levels for staff versus parents", and WordPress roles
			 * already give us that:
			 *
			 *   subscriber  — parents and dancers (what inc/signup.php
			 *                 assigns to everyone who signs up on the site)
			 *   editor       — Cheremosh staff and volunteers
			 *   administrator— the site owner
			 *
			 * current_user_can( 'edit_posts' ) is true for editors and
			 * administrators and false for subscribers. Checking the
			 * capability rather than the role name is the WordPress way:
			 * if the client later makes a custom "Staff" role, this keeps
			 * working as long as that role can edit posts.
			 *
			 * This controls what is DISPLAYED. It is not what protects
			 * wp-admin — WordPress does that itself on every admin screen,
			 * so a parent who typed one of these URLs would simply be
			 * turned away.
			 */
			if ( current_user_can( 'edit_posts' ) ) :
				?>
				<section class="account-section account-staff">
					<h2 class="account-heading">Staff tools</h2>

					<p class="account-empty">You're signed in as staff, so you can manage site content.</p>

					<ul class="account-staff-links">
						<?php
						/*
						 * admin_url() builds the wp-admin address for this
						 * site, so these links keep working on the dev site
						 * and the live site without being changed.
						 *
						 * post_type= picks which content list to open.
						 */
						?>
						<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=announcements' ) ); ?>">Manage announcements</a></li>
						<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=events' ) ); ?>">Manage events</a></li>
						<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=programs' ) ); ?>">Manage programs</a></li>
						<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=instructors' ) ); ?>">Manage instructors</a></li>
						<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>">Manage pages</a></li>

						<?php
						/*
						 * The shop link only appears if WooCommerce is
						 * actually active — class_exists() is the standard
						 * way to check. Without this, the link would 404 on
						 * a site where the plugin had been switched off.
						 */
						?>
						<?php if ( class_exists( 'WooCommerce' ) ) : ?>
							<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=shop_order' ) ); ?>">View shop orders</a></li>
						<?php endif; ?>
					</ul>
				</section>
			<?php endif; ?>
			<?php /* ---- Sign out ---- */ ?>
			<p class="account-logout">
				<?php
				/*
				 * wp_logout_url() builds a log-out link carrying its own
				 * security nonce. The argument is where to send them after.
				 */
				?>
				<a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>">
					Log out
				</a>
			</p>

		<?php endif; ?>

	</div><!-- .account-card -->

</main>

<?php
get_footer();