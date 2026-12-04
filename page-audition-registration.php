<?php
/**
 * Audition Registration page template
 *
 * WordPress uses this file for the page whose slug is
 * "audition-registration" (the page-{slug}.php rule). The "Register to
 * Audition" button on the Auditions page links here.
 *
 * The form itself is Fluent Forms form ID 5, built in wp-admin. Fluent
 * handles validation, the confirmation email and the redirect to
 * /audition-form-confirmation/ after a successful submit, so this
 * template only has to put the form on the page and frame it.
 *
 * Styling reuses the auth page classes (.auth-page, .auth-title), the
 * same ones the login and sign-up pages use, so the form sits in a
 * single centred column.
 *
 * @package cheremosh-theme
 */

get_header(); // Loads header.php (skip link, announcement bar, logo, main menu).
?>

<main id="main-content" class="auth-page"> <!-- The skip link jumps here. -->

	<div class="account-card">

		<p class="about-label">Auditions</p>
		<h1 class="auth-title">Register to Audition</h1>

		<p class="auth-intro">
			Fill in the form below to register for an audition. We'll email you a
			confirmation and follow up with what to bring on the day.
		</p>

		<?php
		/*
		 * do_shortcode() runs the Fluent Forms shortcode and returns the
		 * form's HTML. The id is the form's number in wp-admin — if the
		 * form is ever deleted and rebuilt, this number changes and has to
		 * be updated here.
		 *
		 * Printed without escaping because the value is markup Fluent
		 * built, not anything a visitor typed.
		 */
		echo do_shortcode( '[fluentform id="5"]' );
		?>

	</div>

</main>

<?php
get_footer(); // Loads footer.php (footer menu, social links, copyright).