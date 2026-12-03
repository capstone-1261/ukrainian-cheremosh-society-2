<?php
/**
 * Memberships page template
 *
 * WordPress uses this file for the page with the slug "memberships"
 * (page-{slug}.php). It explains the annual Ukrainian Cheremosh Society
 * membership: what it includes, which one a family or dancer needs, the
 * four tiers and prices, and the renewal policy.
 *
 * The pricing cards follow Daina's "Memberships" Figma frame. The rest of
 * the page reuses the About page banner (.about-hero) and existing colours.
 * Wording comes from the client's copy document (section 1.5).
 *
 * Buying a membership goes through WooCommerce rather than a form of our
 * own, because taking card details on our own page isn't something we can
 * do safely. Each tier is a WooCommerce product, so the store handles
 * payment, order records and the confirmation email — and the prices on
 * this page are read from those same products.
 */

get_header(); // Loads header.php (skip link, announcement bar, logo, main menu).

/**
 * The price of a membership, read from its WooCommerce product.
 *
 * The prices used to be typed into this template as well as set on the
 * products, which meant they could disagree — the page could advertise
 * $50 while checkout charged something else. Reading them from the
 * product means there is one place to change a price: Products in
 * wp-admin.
 *
 * @param int $product_id The WooCommerce product for that tier.
 * @return string The price with a dollar sign, or an empty string if the
 *                product is missing or WooCommerce is switched off.
 */
function cheremosh_membership_price( $product_id ) {

	// WooCommerce inactive: nothing to read, so print nothing.
	if ( ! function_exists( 'wc_get_product' ) ) {
		return '';
	}

	$product = wc_get_product( $product_id );

	// Product deleted or never created.
	if ( ! $product ) {
		return '';
	}

	/*
	 * get_price() gives the raw number ("50"). Formatting it ourselves
	 * rather than with wc_price() keeps it as plain text, because the
	 * cards style the number themselves and wc_price() wraps it in its
	 * own markup.
	 *
	 * The two rtrim() calls drop a trailing ".00" so $50.00 reads as $50,
	 * while $12.50 keeps its cents.
	 */
	return '$' . rtrim( rtrim( number_format( (float) $product->get_price(), 2 ), '0' ), '.' );
}

/*
 * The four tiers, in the order the Figma shows them.
 *
 * Keeping them in one array means the card markup below is written once and
 * repeated by a foreach, instead of four near-identical copies of the same
 * HTML.
 *
 * Note there is no price here: it comes from the WooCommerce product named
 * by 'product', so a price is only ever changed in one place.
 *
 * 'product'  - the WooCommerce product ID for this tier
 * 'popular'  - true puts the "Most Popular" badge on that card
 * 'features' - the bullet lines inside the card
 */
$membership_plans = array(
	array(
		'name'     => 'Family',
		'product'  => 203,
		'popular'  => true,
		'features' => array(
			'Covers up to 5 family members in one household',
			'Required for youth School of Dance registration',
			'Concert download, photos and member discounts',
		),
	),
	array(
		'name'     => 'Individual',
		'product'  => 204,
		'popular'  => false,
		'features' => array(
			'Single adult dancer, 18 and older',
			'Valid for Chayka, Company and Society voting',
			'Concert download, photos and member discounts',
		),
	),
	array(
		'name'     => 'Alumni Individual',
		'product'  => 206,
		'popular'  => false,
		'features' => array(
			'For former Cheremosh Company members',
			'Covers one adult',
			'Society voting and member discounts',
		),
	),
	array(
		'name'     => 'Alumni Family',
		'product'  => 205,
		'popular'  => false,
		'features' => array(
			'For former Cheremosh Company members',
			'Covers up to 5 family members in one household',
			'Society voting and member discounts',
		),
	),
);
?>

<main id="main-content"> <!-- The skip link in header.php jumps here. -->

	<!--
		1. HERO BANNER
		Same layout as the About page banner. The photo is this page's
		Featured image, set in the page editor.
	-->
	<section class="about-hero">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'full', array( 'class' => 'about-hero-image', 'alt' => '' ) ); ?>
		<?php endif; ?>

		<div class="about-hero-text">
			<p class="about-hero-tagline">Cheremosh | Edmonton since 1969</p>
			<h1 class="about-hero-title about-hero-title--wide">Society Memberships</h1>
			<div class="about-hero-bottom">
				<p class="about-hero-description">Because Cheremosh is a community-run non-profit organization, every registering family and adult dancer begins by activating an annual Ukrainian Cheremosh Society membership.</p>
			</div>
		</div>
	</section>

	<!--
		2. WHAT YOUR MEMBERSHIP INCLUDES
		A list, because it is three items. Each one is a small card.
	-->
	<section class="memberships-includes" aria-labelledby="memberships-includes-heading">
		<div class="memberships-inner">

			<p class="about-label">Membership</p>
			<h2 id="memberships-includes-heading" class="memberships-title">What Your Annual Membership Includes</h2>
			<span class="about-rule" aria-hidden="true"></span>

			<ul class="memberships-includes-list">
				<li class="memberships-include">
					<h3 class="memberships-include-title">Access to School Registration</h3>
					<p>Unlocks registration pages for all Cheremosh School of Dance programs.</p>
				</li>
				<li class="memberships-include">
					<h3 class="memberships-include-title">Complimentary Concert Media</h3>
					<p>Includes a digital download of the School of Dance Year-End Concert and a professional individual and group photo for each enrolled dancer (with options to order additional prints).</p>
				</li>
				<li class="memberships-include">
					<h3 class="memberships-include-title">Member Discounts</h3>
					<p>Exclusive savings on Cheremosh Summer Dance Camps and select Society events and merchandise.</p>
				</li>
			</ul>
		</div>
	</section>

	<!--
		3. WHICH MEMBERSHIP DO YOU NEED?
		Two cards side by side (stacked on phones): youth dancers and adults.
		Prices come from the WooCommerce products, same as the cards below.
	-->
	<section class="memberships-which" aria-labelledby="memberships-which-heading">
		<div class="memberships-inner">

			<h2 id="memberships-which-heading" class="memberships-title">Which Membership Do You Need?</h2>
			<span class="about-rule" aria-hidden="true"></span>

			<div class="memberships-which-grid">
				<article class="memberships-which-card">
					<p class="memberships-which-label">Dancer under age 18</p>
					<h3 class="memberships-which-name">Family Membership</h3>
					<p class="memberships-which-price"><?php echo esc_html( cheremosh_membership_price( 203 ) ); ?><span>/year</span></p>
					<p>You must select a Family Membership, which covers up to five immediate family members living in the same household. Individual Memberships do not unlock youth School of Dance registration pages.</p>
				</article>

				<article class="memberships-which-card">
					<p class="memberships-which-label">Adult dancers (18+) &amp; Company members</p>
					<h3 class="memberships-which-name">Individual Membership</h3>
					<p class="memberships-which-price"><?php echo esc_html( cheremosh_membership_price( 204 ) ); ?><span>/year</span></p>
					<p>Dancers aged 18 and older registering only themselves may select an Individual Membership.</p>
				</article>
			</div>
		</div>
	</section>

	<!--
		4. PRICING PLANS
		The four tiers as cards, one per plan, from the Figma frame. The
		foreach below walks the $membership_plans array set up at the top of
		this file and prints the same card markup for each plan.
	-->
	<section class="memberships-plans" aria-labelledby="memberships-plans-heading">
		<div class="memberships-inner">

			<p class="about-label">Cheremosh Company Membership</p>
			<h2 id="memberships-plans-heading" class="memberships-title">Pricing Plans</h2>
			<span class="about-rule" aria-hidden="true"></span>

			<p class="memberships-plans-note">All plans are annual with auto renew and a 10-day reminder before renewal.</p>

			<div class="memberships-plans-grid">
				<?php foreach ( $membership_plans as $plan ) : ?>

					<?php
					// The "popular" plan gets an extra class so the CSS can
					// highlight it. esc_attr() keeps the class list safe.
					$card_class = 'memberships-plan';
					if ( $plan['popular'] ) {
						$card_class .= ' memberships-plan--popular';
					}
					?>

					<article class="<?php echo esc_attr( $card_class ); ?>">

						<?php if ( $plan['popular'] ) : ?>
							<p class="memberships-plan-badge">Most Popular</p>
						<?php endif; ?>

						<h3 class="memberships-plan-name"><?php echo esc_html( $plan['name'] ); ?></h3>

						<!-- Price: big number from the product, small "billed annually" under it. -->
						<p class="memberships-plan-price"><?php echo esc_html( cheremosh_membership_price( $plan['product'] ) ); ?></p>
						<p class="memberships-plan-billed">*billed annually</p>

						<ul class="memberships-plan-features">
							<?php foreach ( $plan['features'] as $feature ) : ?>
								<li><?php echo esc_html( $feature ); ?></li>
							<?php endforeach; ?>
						</ul>

						<!--
							Get Started. WooCommerce's own ?add-to-cart= parameter
							puts this tier's product in the cart, and the URL sends
							them straight to checkout. home_url() builds the full
							site address, so this keeps working on the dev site and
							the live site too.
						-->
						<a class="memberships-plan-button" href="<?php echo esc_url( home_url( '/checkout/?add-to-cart=' . $plan['product'] ) ); ?>">
							Get Started<span class="screen-reader-text"> with the <?php echo esc_html( $plan['name'] ); ?> membership</span>
						</a>
					</article>

				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!--
		5. RENEWAL & CANCELLATION
	-->
	<section class="memberships-renewal" aria-labelledby="memberships-renewal-heading">
		<div class="memberships-inner">

			<h2 id="memberships-renewal-heading" class="memberships-title">Renewal &amp; Cancellation Policy</h2>
			<span class="about-rule" aria-hidden="true"></span>

			<p class="memberships-renewal-text">Annual memberships renew automatically each year. You will receive an email reminder 10 days before your subscription renews. Membership fees are non-refundable. If you wish to cancel your membership prior to auto-renewal, log in to your account page and cancel your subscription before the renewal date.</p>
		</div>
	</section>

</main>

<?php
get_footer(); // Loads footer.php (footer menu, social links, copyright).