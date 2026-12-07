<?php
/**
 * Template Name: FAQ
 *
 * The Frequently Asked Questions page (e.g. /faq/).
 * Same look as the other pages: photo banner, dark-to-maroon sections,
 * uppercase labels, short blue line, round buttons.
 *
 * Sections:
 *   1. Banner (Featured image) with a search box.
 *   2. "Jump to" buttons, one per topic.
 *   3. One section per topic: title on the left, questions on the right.
 *   4. Still have questions? (contact button).
 *
 * Everything is edited in Pages > FAQ (tabs: Banner, Topic 1–5,
 * Still have questions?). Fields: inc/faq-fields.php.
 * Styles: assets/css/faq.css. Search: assets/js/faq.js.
 *
 * Each question is a <details> tag, so it opens and closes with no JavaScript.
 * The search box only appears when JavaScript is running.
 */

get_header(); // Loads header.php (skip link, announcement bar, logo, main menu).

$faq_topics = cheremosh_faq_topics();

/*
 * Banner photo: the page's Featured image, else assets/images/faq/banner.jpg,
 * else no photo (plain charcoal banner).
 */
$faq_banner = get_the_post_thumbnail_url( get_queried_object_id(), 'full' );
if ( ! $faq_banner && file_exists( get_theme_file_path( 'assets/images/faq/banner.jpg' ) ) ) {
	$faq_banner = get_theme_file_uri( 'assets/images/faq/banner.jpg' );
}

/*
 * Contact button link. "/contact/" style links are turned into a full
 * address on this site; full links and mailto: are used as typed.
 */
$faq_contact_link = cheremosh_faq_text( 'faq_contact_link', '/contact/' );
if ( 0 === strpos( $faq_contact_link, '/' ) ) {
	$faq_contact_link = home_url( $faq_contact_link );
}
?>

<main id="main-content" class="faq-page"> <!-- The skip link in header.php jumps here. -->

	<?php /* ---------- 1. BANNER ---------- */ ?>
	<section class="faq-hero">
		<?php if ( $faq_banner ) : ?>
			<!-- Decorative: the heading says what the page is. -->
			<img class="faq-hero-image" src="<?php echo esc_url( $faq_banner ); ?>" alt="">
		<?php endif; ?>

		<div class="faq-inner faq-hero-text">
			<p class="faq-label"><?php echo esc_html( cheremosh_faq_text( 'faq_hero_label', 'FAQ' ) ); ?></p>
			<h1 class="faq-hero-title"><?php echo esc_html( cheremosh_faq_text( 'faq_hero_title', 'Frequently Asked Questions' ) ); ?></h1>
			<span class="faq-rule" aria-hidden="true"></span>
			<p class="faq-hero-intro"><?php echo esc_html( cheremosh_faq_text( 'faq_hero_intro', 'Answers to the questions we hear most from dancers and families.' ) ); ?></p>

			<?php if ( $faq_topics ) : ?>
				<!-- Search box. "hidden" until faq.js runs, so it never shows when it can't work. -->
				<div class="faq-search" hidden>
					<label class="faq-search-label" for="faq-search-input">Search the questions</label>
					<div class="faq-search-field">
						<svg class="faq-search-icon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
							<circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/>
							<path d="M20 20l-4.2-4.2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
						</svg>
						<input type="search" id="faq-search-input" class="faq-search-input" placeholder="Try &quot;lunch&quot; or &quot;shoes&quot;" autocomplete="off">
					</div>
					<!-- Screen readers hear how many questions match. -->
					<p class="faq-search-status" role="status" aria-live="polite"></p>
				</div>
			<?php endif; ?>
		</div>
	</section>


	<?php if ( $faq_topics ) : ?>

		<?php /* ---------- 2. JUMP TO ---------- */ ?>
		<?php if ( count( $faq_topics ) > 1 ) : ?>
			<nav class="faq-jump" aria-label="FAQ topics">
				<div class="faq-inner faq-jump-inner">
					<span class="faq-jump-label">Jump to</span>
					<ul class="faq-jump-list">
						<?php foreach ( $faq_topics as $topic ) : ?>
							<li><a class="faq-chip" href="#<?php echo esc_attr( $topic['id'] ); ?>"><?php echo esc_html( $topic['title'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</nav>
		<?php endif; ?>


		<?php /* ---------- 3. TOPICS ---------- */ ?>
		<?php foreach ( $faq_topics as $index => $topic ) : ?>
			<section class="faq-topic<?php echo ( $index % 2 ) ? ' is-flipped' : ''; ?>" id="<?php echo esc_attr( $topic['id'] ); ?>" aria-labelledby="<?php echo esc_attr( $topic['id'] ); ?>-title" data-faq-topic>
				<div class="faq-inner faq-topic-inner">

					<div class="faq-topic-side">
						<p class="faq-label faq-count">
							<?php
							/* translators: %d: number of questions in this topic. */
							echo esc_html( sprintf( _n( '%d question', '%d questions', count( $topic['questions'] ), 'cheremosh' ), count( $topic['questions'] ) ) );
							?>
						</p>
						<h2 class="faq-heading" id="<?php echo esc_attr( $topic['id'] ); ?>-title"><?php echo esc_html( $topic['title'] ); ?></h2>
						<span class="faq-rule" aria-hidden="true"></span>
						<?php if ( $topic['intro'] ) : ?>
							<p class="faq-topic-intro"><?php echo esc_html( $topic['intro'] ); ?></p>
						<?php endif; ?>
					</div>

					<div class="faq-list">
						<?php foreach ( $topic['questions'] as $item ) : ?>
							<details class="faq-item" data-faq-item>
								<summary class="faq-question">
									<span class="faq-question-text"><?php echo esc_html( $item['q'] ); ?></span>
									<span class="faq-icon" aria-hidden="true"></span>
								</summary>
								<!-- wpautop() turns blank lines into paragraphs; wp_kses_post() allows safe links. -->
								<div class="faq-answer">
									<?php echo wp_kses_post( wpautop( $item['a'] ) ); ?>
								</div>
							</details>
						<?php endforeach; ?>
					</div>

				</div>
			</section>
		<?php endforeach; ?>

		<!-- Shown by faq.js when a search matches nothing. -->
		<section class="faq-empty" hidden>
			<div class="faq-inner">
				<p class="faq-empty-title">No questions match your search.</p>
				<p>Try a different word, or ask us directly below.</p>
			</div>
		</section>

	<?php endif; ?>


	<?php /* ---------- 4. STILL HAVE QUESTIONS? ---------- */ ?>
	<section class="faq-cta">
		<div class="faq-inner faq-cta-inner">
			<div class="faq-topic-side">
				<p class="faq-label"><?php echo esc_html( cheremosh_faq_text( 'faq_contact_label', 'Contact' ) ); ?></p>
				<h2 class="faq-heading"><?php echo esc_html( cheremosh_faq_text( 'faq_contact_title', 'Still have questions?' ) ); ?></h2>
				<span class="faq-rule" aria-hidden="true"></span>
			</div>
			<div class="faq-cta-body">
				<p><?php echo esc_html( cheremosh_faq_text( 'faq_contact_text', "Can't find what you're looking for? Send us a message and we'll get back to you." ) ); ?></p>
				<a class="faq-button" href="<?php echo esc_url( $faq_contact_link ); ?>"><?php echo esc_html( cheremosh_faq_text( 'faq_contact_button', 'Contact us' ) ); ?></a>
			</div>
		</div>
	</section>

</main>

<?php
get_footer(); // Loads footer.php.