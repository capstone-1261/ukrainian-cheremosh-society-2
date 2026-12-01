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

			<?php /* ---- Their program registrations ---- */ ?>
			<section class="account-section">
				<h2 class="account-heading">Your registrations</h2>

				<?php
				/*
				 * Nothing to list yet — program registrations aren't built.
				 * When they are, this is where that query goes: find the
				 * registrations belonging to $current_user->ID and loop them
				 * out, with this paragraph as the empty state.
				 */
				?>
				<p class="account-empty">
					You aren't registered for any programs yet.
				</p>

				<?php
				/*
				 * Link to the programs listing so the empty state gives them
				 * somewhere to go. Looked up by slug, hidden if missing.
				 */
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