<?php
/**
 * Audition Confirmation page template
 *
 * WordPress uses this file for the page whose slug is
 * "audition-form-confirmation". Fluent Forms sends people here after a
 * successful audition registration.
 *
 * Deliberately plain: one short message and a way onwards. It reuses the
 * same centred card as the registration page before it, so the two read
 * as one flow rather than two unrelated pages.
 *
 * The text itself stays in the page editor rather than this file, so the
 * client can reword it.
 *
 * @package cheremosh-theme
 */

get_header(); // Loads header.php (skip link, announcement bar, logo, main menu).
?>

<main id="main-content" class="auth-page"> <!-- The skip link jumps here. -->

	<div class="account-card">

		<?php
		/*
		 * A tick in a circle, drawn in SVG so it stays sharp at any size
		 * and needs no image file. aria-hidden because the heading below
		 * already says what happened — a screen reader announcing "image"
		 * here would add nothing.
		 */
		?>
		<span class="confirm-tick" aria-hidden="true">
			<svg viewBox="0 0 24 24" width="32" height="32">
				<path d="M20 6L9 17l-5-5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</span>

		<p class="about-label">Auditions</p>
		<h1 class="auth-title"><?php the_title(); ?></h1>
		<span class="about-rule" aria-hidden="true"></span>

		<?php
		/*
		 * The thank-you wording comes from the editor, so Cheremosh can
		 * change it without a developer.
		 */
		while ( have_posts() ) :
			the_post();
			?>
			<div class="confirm-text">
				<?php the_content(); ?>
			</div>
		<?php endwhile; ?>

		<?php
		// Somewhere to go next. Looked up by slug, hidden if the page is missing.
		$auditions_page = get_page_by_path( 'auditions' );
		?>
		<?php if ( $auditions_page ) : ?>
			<p class="account-action">
				<a href="<?php echo esc_url( get_permalink( $auditions_page ) ); ?>">
					Back to auditions
				</a>
			</p>
		<?php endif; ?>

	</div>

</main>

<?php
get_footer(); // Loads footer.php (footer menu, social links, copyright).