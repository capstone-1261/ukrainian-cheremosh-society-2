<?php
/**
 * Default page template
 *
 * WordPress uses this file for any regular page that doesn't have its
 * own template file — FAQ, Contact, Register, Auditions, Studio Space
 * Rental, Privacy Policy, Terms of Use, Cookie Policy, and any new page
 * the client creates later.
 *
 * Layout:
 *   1. Hero banner — the page's featured image with the page title over it,
 *      matching the About / School of Dance / Events pages.
 *   2. Content    — whatever is built in the block editor, inside a
 *      max-width wrapper so the text doesn't run the full screen width.
 *
 * Everything here is client-editable from the editor: the banner photo is
 * the Featured image, the banner text under it is the page Excerpt, and the
 * body is the blocks. No code changes needed to add a page.
 *
 * Styling lives in assets/css/main.css (.about-hero and .default-page).
 *
 * @package cheremosh-theme
 */

get_header(); // Loads header.php (skip link, announcement bar, logo, main menu).
?>

<main id="main-content"> <!-- The skip link in header.php jumps here. -->

	<?php
	// The Loop: on a single page this runs once, for the page being viewed.
	while ( have_posts() ) :
		the_post();
		?>

		<?php /* ============================================================
		       1. HERO BANNER

		       Reuses the About page's .about-hero styles so every page on
		       the site has the same banner treatment. The photo comes from
		       the page's Featured image — if the client hasn't set one, the
		       banner still renders as the dark charcoal block with the title
		       on it, so the page never looks broken.
		       ============================================================ */ ?>
		<section class="about-hero">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php // alt="" because the photo is decoration, not information. ?>
				<?php the_post_thumbnail( 'full', array( 'class' => 'about-hero-image', 'alt' => '' ) ); ?>
			<?php endif; ?>

			<div class="about-hero-text">
				<p class="about-hero-tagline">Cheremosh | Edmonton since 1969</p>

				<?php // The page title, and the only H1 on the page. ?>
				<h1 class="about-hero-title about-hero-title--wide"><?php the_title(); ?></h1>

				<?php
				// Optional line under the title. It comes from the page's
				// Excerpt field (editor sidebar > Page > Excerpt), so the
				// client can add or remove it without touching code.
				// has_excerpt() is false when the field is left empty, which
				// means the whole block is skipped and the banner just shows
				// the title.
				if ( has_excerpt() ) :
					?>
					<div class="about-hero-bottom">
						<p class="about-hero-description"><?php echo esc_html( get_the_excerpt() ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<?php /* ============================================================
		       2. PAGE CONTENT

		       post_class() adds classes WordPress generates for this page
		       (page, page-id-12 and so on) on top of our own .default-page,
		       which is the max-width wrapper that keeps the text readable.
		       ============================================================ */ ?>
		<article <?php post_class( 'default-page' ); ?>>
			<?php
			// Everything built in the block editor for this page.
			the_content();
			?>
		</article>

	<?php endwhile; ?>

</main>

<?php
get_footer(); // Loads footer.php (footer menu, social links, copyright, wp_footer()).