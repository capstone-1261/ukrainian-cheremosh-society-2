<?php
/**
 * Template Name: Artistic Director
 *
 * Artistic Director page template (Mykola Kanevets)
 *
 * Choose it on a page under Page > Template. That also makes the
 * "Artistic Director page content" fields appear (inc/artistic-director-fields.php).
 *
 * Sections, top to bottom (matching the Figma design):
 *   1. Hero                  photo, name, short bio, pull quote
 *   2. His Journey           three columns
 *   3. Major Productions     a carousel of up to nine cards (assets/js/artistic-director.js)
 *   4. Choreography          photo, text and two small lists
 *   5. Teacher and Mentor    text, photo with the red card, three stats
 *   6. Awards                intro, red feature card and a timeline
 *   7. A Lasting Legacy      heading and text
 *   8. Watch                 the video (plays in place when pressed)
 *
 * Every piece of text and every photo comes from a field, with the Figma
 * design as the default when the field is empty.
 *
 * @package cheremosh-theme
 */

get_header(); // Loads header.php (skip link, announcement bar, menu).

$ad_pattern = get_theme_file_uri( 'assets/images/camps/vertical-pattern.png' );
?>

<main id="main-content" class="ad-page"> <!-- The skip link in header.php jumps here. -->

	<?php
	/* ============================================================
	   1. HERO
	   The page has one H1: Mykola's name.
	   ============================================================ */
	$hero_name  = cheremosh_ad_text( 'ad_hero_name', 'Mykola Kanevets' );
	$hero_photo = cheremosh_ad_image( 'ad_hero_photo', 'mykola-kanevets.jpg', $hero_name );
	?>
	<section class="ad-hero">
		<div class="ad-hero-inner">
			<?php cheremosh_ad_picture( $hero_photo, 'ad-hero-photo' ); ?>

			<div class="ad-hero-text">
				<p class="ad-label"><?php echo esc_html( cheremosh_ad_text( 'ad_hero_label', 'Artistic Director' ) ); ?></p>
				<h1 class="ad-heading"><?php echo esc_html( $hero_name ); ?></h1>
				<span class="ad-rule" aria-hidden="true"></span>
				<p class="ad-body"><?php echo esc_html( cheremosh_ad_text( 'ad_hero_text', 'The first Artistic Director outside of Ukraine to be inducted into the Order of Pavlo Virsky, and named one of the Top 25 Most Influential Artists in Alberta by the Alberta Foundation for the Arts.' ) ); ?></p>

				<blockquote class="ad-quote">
					<p>“<?php echo esc_html( cheremosh_ad_text( 'ad_hero_quote', 'Patterns as intricate as the best Ukrainian embroidery.' ) ); ?>”</p>
					<cite><?php echo esc_html( cheremosh_ad_text( 'ad_hero_quote_by', 'Ann Alexander, on Kanevets’ choreography' ) ); ?></cite>
				</blockquote>
			</div>
		</div>
	</section>


	<?php
	/* ============================================================
	   2. HIS JOURNEY
	   ============================================================ */
	$journey_defaults = array(
		1 => 'Early Life & Training',
		2 => 'Career in Ukraine',
		3 => 'Coming to Alberta',
	);
	$lorem_journey    = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla.';
	?>
	<section class="ad-journey">
		<div class="ad-inner">
			<div class="ad-title">
				<p class="ad-label"><?php echo esc_html( cheremosh_ad_text( 'ad_journey_label', 'Journey' ) ); ?></p>
				<h2 class="ad-heading"><?php echo esc_html( cheremosh_ad_text( 'ad_journey_heading', 'His Journey' ) ); ?></h2>
				<span class="ad-rule" aria-hidden="true"></span>
			</div>

			<div class="ad-journey-row">
				<?php foreach ( $journey_defaults as $n => $title ) : ?>
					<div class="ad-journey-col">
						<h3 class="ad-journey-title"><?php echo esc_html( cheremosh_ad_text( "ad_journey_{$n}_title", $title ) ); ?></h3>
						<p><?php echo esc_html( cheremosh_ad_text( "ad_journey_{$n}_text", $lorem_journey ) ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>


	<?php
	/* ============================================================
	   3. MAJOR PRODUCTIONS (carousel)
	   Up to nine cards. A card whose "hide" switch is on is left out.
	   Photos: the card's own upload, else production-N.jpg, else
	   production.jpg (one photo used by every card, as in the design).
	   ============================================================ */
	$production_defaults = array(
		1 => 'Kaleidoscope of Dance',
		2 => 'Bud’mo Cheremosh',
		3 => 'The Art of Cheremosh',
		4 => 'Razom: Fusion of Ukrainian Dance',
		5 => 'The Alberta Tour',
		6 => 'Journey to the Great Wall',
		7 => 'Revolutions',
		8 => 'Share the Journey',
		9 => 'New Beginnings',
	);
	$lorem_card          = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique.';
	$lorem_long          = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat.';

	$productions = array();
	foreach ( $production_defaults as $n => $title ) {
		if ( cheremosh_ad_hidden( "ad_production_{$n}_hide" ) ) {
			continue;
		}

		$name    = cheremosh_ad_text( "ad_production_{$n}_title", $title );
		$default = cheremosh_ad_default_image( "production-{$n}.jpg" ) ? "production-{$n}.jpg" : 'production.jpg';

		$productions[] = array(
			'title' => $name,
			'text'  => cheremosh_ad_text( "ad_production_{$n}_text", $lorem_card ),
			'image' => cheremosh_ad_image( "ad_production_{$n}_image", $default, $name ),
		);
	}
	?>
	<section class="ad-productions" aria-labelledby="ad-productions-heading">
		<div class="ad-inner">
			<div class="ad-split">
				<div class="ad-title">
					<p class="ad-label"><?php echo esc_html( cheremosh_ad_text( 'ad_productions_label', 'Productions' ) ); ?></p>
					<h2 class="ad-heading" id="ad-productions-heading"><?php echo esc_html( cheremosh_ad_text( 'ad_productions_heading', 'Major Productions' ) ); ?></h2>
					<span class="ad-rule" aria-hidden="true"></span>
				</div>
				<p class="ad-body ad-split-text"><?php echo esc_html( cheremosh_ad_text( 'ad_productions_intro', $lorem_long ) ); ?></p>
			</div>

			<?php if ( $productions ) : ?>
				<div class="ad-carousel">
					<ul class="ad-track">
						<?php foreach ( $productions as $production ) : ?>
							<li class="ad-card">
								<?php cheremosh_ad_picture( $production['image'], 'ad-card-photo' ); ?>
								<div class="ad-card-body">
									<h3 class="ad-card-title"><?php echo esc_html( $production['title'] ); ?></h3>
									<p><?php echo esc_html( $production['text'] ); ?></p>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<!-- Dots on the left, arrows on the right. artistic-director.js adds the dots
				     and switches the arrows on; without JavaScript the row still scrolls. -->
				<div class="ad-controls">
					<div class="ad-dots"></div>
					<div class="ad-arrows">
						<button type="button" class="ad-arrow" data-direction="-1" aria-label="Previous productions">
							<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/camps/arrow-left.svg' ) ); ?>" alt="" width="24" height="24">
						</button>
						<button type="button" class="ad-arrow" data-direction="1" aria-label="Next productions">
							<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/camps/arrow-right.svg' ) ); ?>" alt="" width="24" height="24">
						</button>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>


	<?php
	/* ============================================================
	   4–6. CHARCOAL BAND
	   Choreography, Teacher and Awards sit on one charcoal background
	   with the embroidery strip running down the left edge.
	   ============================================================ */
	?>
	<div class="ad-charcoal">
		<div class="ad-pattern" aria-hidden="true" style="background-image: url('<?php echo esc_url( $ad_pattern ); ?>');"></div>

		<?php
		/* ---------- 4. CHOREOGRAPHY & ARTISTIC VISION ---------- */
		$vision_heading = cheremosh_ad_text( 'ad_vision_heading', 'Choreography & Artistic Vision' );
		$vision_list    = cheremosh_ad_text( 'ad_vision_list', "lorem ipsum\nloreum ipsum\nloreum ipsum" );
		?>
		<section class="ad-vision">
			<div class="ad-narrow ad-media-row">
				<?php cheremosh_ad_picture( cheremosh_ad_image( 'ad_vision_image', '', $vision_heading ), 'ad-media-photo' ); ?>

				<div class="ad-media-text">
					<div class="ad-title">
						<p class="ad-label"><?php echo esc_html( cheremosh_ad_text( 'ad_vision_label', 'Choreography & Artistic Vision' ) ); ?></p>
						<h2 class="ad-heading ad-heading--h3"><?php echo esc_html( $vision_heading ); ?></h2>
						<span class="ad-rule" aria-hidden="true"></span>
					</div>

					<p class="ad-body"><?php echo esc_html( cheremosh_ad_text( 'ad_vision_text', $lorem_long ) ); ?></p>

					<div class="ad-vision-lists">
						<div class="ad-vision-item">
							<h3 class="ad-vision-title"><?php echo esc_html( cheremosh_ad_text( 'ad_vision_list_title', 'International Highlights' ) ); ?></h3>
							<ul>
								<?php foreach ( preg_split( '/\r\n|\r|\n/', trim( $vision_list ) ) as $item ) : ?>
									<?php if ( '' !== trim( $item ) ) : ?>
										<li><?php echo esc_html( trim( $item ) ); ?></li>
									<?php endif; ?>
								<?php endforeach; ?>
							</ul>
						</div>
						<div class="ad-vision-item">
							<h3 class="ad-vision-title"><?php echo esc_html( cheremosh_ad_text( 'ad_vision_collab_title', 'Collaborations' ) ); ?></h3>
							<p><?php echo esc_html( cheremosh_ad_text( 'ad_vision_collab_text', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros.' ) ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</section>

		<?php
		/* ---------- 5. TEACHER AND MENTOR ---------- */
		$teacher_heading = cheremosh_ad_text( 'ad_teacher_heading', 'Passing the steps forward' );
		$teacher_link    = cheremosh_ad_text( 'ad_teacher_link', home_url( '/sod-instructors/' ) );
		$stat_defaults   = array(
			1 => array( '160+', 'students in the Cheremosh School of Dance today' ),
			2 => array( '8 years', 'leading the Choreographic Department at Kyiv’s College of Culture, 1982–1990' ),
			3 => array( 'Since 1991', 'shaping Cheremosh dancers as Artistic Director & Ballet Master' ),
		);
		?>
		<section class="ad-teacher">
			<div class="ad-narrow">
				<div class="ad-media-row ad-media-row--reverse">
					<div class="ad-media-text">
						<div class="ad-title">
							<p class="ad-label"><?php echo esc_html( cheremosh_ad_text( 'ad_teacher_label', 'Teacher and Mentor' ) ); ?></p>
							<h2 class="ad-heading"><?php echo esc_html( $teacher_heading ); ?></h2>
							<span class="ad-rule" aria-hidden="true"></span>
							<div class="ad-body">
								<?php cheremosh_ad_paragraphs( cheremosh_ad_text( 'ad_teacher_text', "Mykola still teaches. Alongside directing the Company, he oversees the School of Dance instructors and coaches Academy students himself — bringing the academic training of Kyiv, where he led the Choreographic Department at the College of Culture, into the Edmonton studio.\n\nHundreds of dancers have trained under him, and many have gone on to careers in the arts." ) ); ?>
							</div>
						</div>

						<a class="ad-button ad-button--outline" href="<?php echo esc_url( $teacher_link ); ?>"><?php echo esc_html( cheremosh_ad_text( 'ad_teacher_button', 'School of Dance' ) ); ?></a>
					</div>

					<div class="ad-teacher-media">
						<?php cheremosh_ad_picture( cheremosh_ad_image( 'ad_teacher_image', '', $teacher_heading ), 'ad-media-photo' ); ?>

						<div class="ad-lineage">
							<p class="ad-lineage-label"><?php echo esc_html( cheremosh_ad_text( 'ad_teacher_card_label', 'Learned from the masters' ) ); ?></p>
							<p class="ad-lineage-title"><?php echo esc_html( cheremosh_ad_text( 'ad_teacher_card_title', 'Trained at Kyiv’s Virsky Studio under Apuhtin, Andreyev, Virska and Zaitzev.' ) ); ?></p>
							<p class="ad-lineage-text"><?php echo esc_html( cheremosh_ad_text( 'ad_teacher_card_text', 'Graduated Ballet Master & Choreographer, 1979' ) ); ?></p>
						</div>
					</div>
				</div>

				<ul class="ad-stats">
					<?php foreach ( $stat_defaults as $n => $stat ) : ?>
						<li class="ad-stat">
							<span class="ad-stat-number"><?php echo esc_html( cheremosh_ad_text( "ad_stat_{$n}_number", $stat[0] ) ); ?></span>
							<span class="ad-stat-text"><?php echo esc_html( cheremosh_ad_text( "ad_stat_{$n}_text", $stat[1] ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>

		<?php
		/* ---------- 6. AWARDS & RECOGNITION ---------- */
		$award_defaults = array(
			1 => array( '2011', 'Maestro Academic', 'Highest title at the Euro Folk Festival in Bulgaria — the first time it went to anyone from outside Europe.' ),
			2 => array( '2012', 'Top 25 Ukrainian Artists in Alberta', 'Recognized among the province’s leading Ukrainian artists.' ),
			3 => array( '2012', 'Queen Elizabeth II Diamond Jubilee Medal', 'A national honour received the same year.' ),
			4 => array( '2013', 'Pavlo Virsky Medal', 'Awarded after Cheremosh’s Ukraine tour — the first non-resident of Ukraine to receive it.' ),
			5 => array( '2016', 'One of Alberta’s 25 Influential Artists', 'Named by the Alberta Foundation for the Arts for his contribution to the province’s arts scene.' ),
			6 => array( '', '', '' ), // Spare slot: only shows when the admin fills it in.
		);

		$awards = array();
		foreach ( $award_defaults as $n => $award ) {
			$title = cheremosh_ad_text( "ad_award_{$n}_title", $award[1] );

			if ( '' === $title || cheremosh_ad_hidden( "ad_award_{$n}_hide" ) ) {
				continue;
			}

			$awards[] = array(
				'year'  => cheremosh_ad_text( "ad_award_{$n}_year", $award[0] ),
				'title' => $title,
				'text'  => cheremosh_ad_text( "ad_award_{$n}_text", $award[2] ),
			);
		}
		?>
		<section class="ad-awards">
			<div class="ad-narrow ad-awards-row">
				<div class="ad-awards-intro">
					<div class="ad-title">
						<p class="ad-label"><?php echo esc_html( cheremosh_ad_text( 'ad_awards_label', 'Awards & Recognition' ) ); ?></p>
						<h2 class="ad-heading"><?php echo esc_html( cheremosh_ad_text( 'ad_awards_heading', 'Honoured at home and abroad' ) ); ?></h2>
						<span class="ad-rule" aria-hidden="true"></span>
						<p class="ad-body"><?php echo esc_html( cheremosh_ad_text( 'ad_awards_intro', 'From Edmonton to Kyiv, Mykola Kanevets’ choreography has been recognized by arts councils, festival juries and Ukraine’s own dance establishment — raising the bar for folk dance in Alberta and beyond.' ) ); ?></p>
					</div>

					<div class="ad-feature">
						<p class="ad-feature-meta"><?php echo esc_html( cheremosh_ad_text( 'ad_awards_feature_meta', 'Euro Folk Festival  |  Bulgaria  |  2011' ) ); ?></p>
						<h3 class="ad-feature-title"><?php echo esc_html( cheremosh_ad_text( 'ad_awards_feature_title', 'A first for anyone outside Europe' ) ); ?></h3>
						<p><?php echo esc_html( cheremosh_ad_text( 'ad_awards_feature_text', 'As a non-European company, Cheremosh wasn’t eligible for awards — until audiences saw them dance and the jury reversed its decision. Mykola received the festival’s highest title, Maestro Academic, and Cheremosh took the Golden Orpheus as Absolute European Champion.' ) ); ?></p>
					</div>
				</div>

				<div class="ad-timeline">
					<?php if ( $awards ) : ?>
						<ol class="ad-timeline-list">
							<?php foreach ( $awards as $award ) : ?>
								<li class="ad-timeline-row">
									<span class="ad-timeline-year"><?php echo esc_html( $award['year'] ); ?></span>
									<span class="ad-timeline-rail" aria-hidden="true"></span>
									<div class="ad-timeline-body">
										<h3 class="ad-timeline-title"><?php echo esc_html( $award['title'] ); ?></h3>
										<p><?php echo esc_html( $award['text'] ); ?></p>
									</div>
								</li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>

					<div class="ad-also">
						<h3 class="ad-also-title"><?php echo esc_html( cheremosh_ad_text( 'ad_awards_also_title', 'Also honoured with:' ) ); ?></h3>
						<p><?php echo esc_html( cheremosh_ad_text( 'ad_awards_also_text', 'City of Edmonton Arts Achievement Award  ·  RISE Award, recognizing immigrant success and excellence' ) ); ?></p>
					</div>
				</div>
			</div>
		</section>
	</div>


	<?php
	/* ============================================================
	   7. A LASTING LEGACY
	   ============================================================ */
	?>
	<section class="ad-legacy">
		<div class="ad-inner ad-split ad-split--top">
			<div class="ad-title">
				<p class="ad-label"><?php echo esc_html( cheremosh_ad_text( 'ad_legacy_label', 'Legacy' ) ); ?></p>
				<h2 class="ad-heading"><?php echo esc_html( cheremosh_ad_text( 'ad_legacy_heading', 'A Lasting Legacy' ) ); ?></h2>
				<span class="ad-rule" aria-hidden="true"></span>
			</div>
			<div class="ad-body ad-split-text">
				<?php cheremosh_ad_paragraphs( cheremosh_ad_text( 'ad_legacy_text', $lorem_long ) ); ?>
			</div>
		</div>
	</section>


	<?php
	/* ============================================================
	   8. WATCH: A PERFECT PASSION
	   Shows the cover photo with a play button. Pressing it swaps in
	   the YouTube player (artistic-director.js). Without JavaScript,
	   the button is a normal link that opens the video on YouTube.
	   ============================================================ */
	$video_heading = cheremosh_ad_text( 'ad_video_heading', 'A Perfect Passion' );
	$video_url     = cheremosh_ad_text( 'ad_video_url', 'https://youtu.be/Jf53FtJug-w' );
	$video_id      = cheremosh_ad_youtube_id( $video_url );
	$video_cover   = cheremosh_ad_image( 'ad_video_image', 'video-cover.jpg', '' );
	?>
	<section class="ad-video">
		<div class="ad-inner">
			<div class="ad-video-head">
				<div class="ad-title">
					<p class="ad-label"><?php echo esc_html( cheremosh_ad_text( 'ad_video_label', 'Watch' ) ); ?></p>
					<h2 class="ad-heading ad-heading--h3"><?php echo esc_html( $video_heading ); ?></h2>
					<span class="ad-rule" aria-hidden="true"></span>
				</div>
				<p class="ad-video-text"><?php echo esc_html( cheremosh_ad_text( 'ad_video_text', $lorem_long ) ); ?></p>
			</div>

			<div class="ad-video-frame">
				<a class="ad-video-play" href="<?php echo esc_url( $video_url ); ?>"
				   <?php if ( $video_id ) : ?>data-video-id="<?php echo esc_attr( $video_id ); ?>"<?php endif; ?>
				   aria-label="<?php echo esc_attr( 'Play video: ' . $video_heading ); ?>">
					<?php if ( $video_cover['url'] ) : ?>
						<img class="ad-video-cover" src="<?php echo esc_url( $video_cover['url'] ); ?>" alt="" loading="lazy">
					<?php endif; ?>
					<span class="ad-video-button" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="36" height="36"><path d="M8 5v14l11-7z" fill="currentColor"></path></svg>
					</span>
				</a>
			</div>
		</div>
	</section>

</main>

<?php
get_footer(); // Loads footer.php.