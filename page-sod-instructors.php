<?php
/**
 * Template Name: Faculty & Instructors
 *
 * Faculty & Instructors page template
 *
 * WordPress uses this file for the page with the slug "sod-instructors"
 * (page-{slug}.php). Choosing it under Page > Template as well makes the
 * "Faculty & Instructors page content" fields appear (inc/instructors-page-fields.php).
 *
 * Layout (from the Figma "Instructors" frame):
 *   1. Banner          "INSTRUCTORS / MEET OUR INSTRUCTORS" over a photo.
 *   2. One row per instructor: text and a square photo, swapping sides
 *      on every second row. The bio shows about nine lines; "Read more"
 *      opens the rest in place (assets/js/instructors.js).
 *   3. "Ready to start dancing?" with a View Programs button.
 *
 * Instructors are the "instructors" post type (inc/content-types.php), with
 * their photo and bio in the ACF "Info" fields. Until any are added, the
 * three instructors from the design show, so the page never looks empty.
 *
 * Styles: assets/css/instructors.css (loaded only on this page).
 *
 * @package cheremosh-theme
 */

get_header(); // Loads header.php (skip link, announcement bar, menu).

/**
 * Print a bio as paragraphs: a blank line in the bio starts a new paragraph.
 *
 * @param string $bio Plain text.
 */
function cheremosh_sod_bio( $bio ) {
	foreach ( preg_split( '/\R\s*\R/', trim( $bio ) ) as $paragraph ) {
		if ( '' !== trim( $paragraph ) ) {
			echo '<p>' . esc_html( trim( $paragraph ) ) . '</p>';
		}
	}
}

/*
 * Collect the instructors as simple arrays first (name, label, photo, bio,
 * link), so the real entries and the design's defaults share one layout below.
 */
$sod_default_label = cheremosh_sod_text( 'sod_row_label', 'Instructor' );
$sod_rows          = array();

$sod_query = new WP_Query(
	array(
		'post_type'      => 'instructors',
		'posts_per_page' => -1,      // All of them; the list is small.
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);

while ( $sod_query->have_posts() ) {
	$sod_query->the_post();

	// Photo: the ACF "photo" field (a URL) first, then the Featured image.
	$photo = function_exists( 'get_field' ) ? get_field( 'photo' ) : '';
	if ( ! $photo && has_post_thumbnail() ) {
		$photo = get_the_post_thumbnail_url( get_the_ID(), 'large' );
	}

	// The small label above the name: the instructor's Role, else "Instructor".
	$terms = get_the_terms( get_the_ID(), 'role' );

	$sod_rows[] = array(
		'name'  => get_the_title(),
		'label' => ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : $sod_default_label,
		'photo' => $photo,
		'bio'   => function_exists( 'get_field' ) ? (string) get_field( 'bio' ) : '',
	);
}
wp_reset_postdata(); // Hands the page back to WordPress.

// No instructors entered yet: the three from the design.
if ( ! $sod_rows ) {
	$sod_rows = array(
		array(
			'name'  => 'Anna Frolova',
			'label' => $sod_default_label,
			'photo' => cheremosh_sod_default_image( 'instructor-anna-frolova.jpg' ),
			'bio'   => "Anna started dancing at the age of 5 in the Barvinochok ensemble in Kyiv. At age 6, Anna attended the choreographic school at the Pavlo Virsky National Dance Ensemble of Ukraine for 8 years. In 2002, she entered the choreographic studio at the Virsky Ensemble where she studied for 2 years. In 2003, at the age of 16, Anna was accepted into the Pavlo Virsky National Academic Dance Ensemble of Ukraine where she was taught by teachers who worked with Pavlo Virsky himself. Anna’s professional career in Virsky spanned 22 years during which time she performed in concerts and was featured in leading solos.\n\nIn addition to dancing, Anna also studied at the State Academy of Management of Culture and Arts of Ukraine starting in 2004. She received a bachelor's degree in the specialty of \"choreographer-teacher of a folk-dance ensemble\". In 2018, Anna received the honorary title “Honored Artist of Ukraine” for her significant contribution to the development of Ukrainian choreographic art. Over the past 10 years, Anna has been invited to conduct numerous Ukrainian Dance master classes, rehearsals and technique classes for both adult and children’s dance ensembles. She has worked with children aged 5 to 14 teaching not only dance, but also cheerleading and rhythmic gymnastics.\n\nIn 2025, Anna retired from the Virsky Ensemble and emigrated to Canada. After moving to Edmonton, Anna teaches virtuoso technique and folk choreography at the Shumka School. Currently, Anna is also the Artistic Director of the Vohon Ensemble.\n\nAnna will be teaching at the Beverly Studio (Saturday), Chobitok (Saturday) and Ballet.",
		),
		array(
			'name'  => 'Kostiantyn Frolov',
			'label' => $sod_default_label,
			'photo' => cheremosh_sod_default_image( 'instructor-kostiantyn-frolov.jpg' ),
			'bio'   => "Kostya started dancing at the age of 6 in the Luhansk Folk Ensemble Zironka, where he studied and performed both folk and modern choreography. At the age of 15, he entered the Pavlo Virsky Studio in Lyiv where he studied professional academic folk choreography, classical ballet, characteristic dance, tricks and acting.\n\nIn 2010, Kostya was promoted to the Pavlo Virsky Ukrainian National Folk Dance Ensemble and danced with them for 15 years. He was one of the advisors in the trade union at the ensemble. In 2015, he received a bachelor's degree with honors, with the qualifications of ballet master of folk choreography, teacher of professional disciplines, and artist of folk choreography. In 2019, he received the high title “Honored Artist of Ukraine”.\n\nSince 2018, Kostya has been conducting seminars and master classes for amateur groups in Ukraine of all ages, from age 4 to adult. In 2020, he started as an acrobatics teacher in a cheerleading association. Kostya immigrated to Canada in 2025 and has been dancing with the Ukrainian Shumka Dancers as well teaching a class for the Shumka School.\n\nKostya will be teaching at the Southside Studio (Tuesday), the Beverly Studio (Saturday), Chobitok (Saturday) and Ballet.",
		),
		array(
			'name'  => 'Vanessa Wiebe',
			'label' => $sod_default_label,
			'photo' => cheremosh_sod_default_image( 'instructor-vanessa-wiebe.jpg' ),
			'bio'   => "Vanessa Wiebe has been a dedicated member of the Cheremosh Ukrainian Dance Company for 16 years and counting, fostering a lifelong passion for Ukrainian dance, performance, and cultural tradition. In 2025, she earned her Junior Ballet Teacher Certification, further expanding her technical knowledge and teaching expertise.\n\nFor the past 8 years, Vanessa has taught Ukrainian dance to students of all ages and skill levels, from young beginners taking their first steps to experienced dancers refining their technique. She is passionate about creating classes that are both challenging and enjoyable, helping dancers develop strength, artistry, and strong technical foundations while building confidence and a love for dance.\n\nVanessa strives to cultivate a warm, welcoming, and inclusive environment where every dancer feels supported, valued, and encouraged to reach their full potential. Her teaching approach focuses on fostering personal growth, teamwork, and skill development through positive encouragement, ensuring that dancers leave each class feeling empowered, accomplished, and excited to continue their dance journey.\n\nWhether working with recreational dancers or those pursuing advanced training, Vanessa is committed to helping every student grow both as a dancer and as an individual while celebrating the joy and spirit of Ukrainian dance.",
		),
	);
}
?>

<main id="main-content" class="sod-page"> <!-- The skip link in header.php jumps here. -->

	<?php
	/*
	 * 1. BANNER
	 * The photo is this page's Featured image; with none, the photo from the
	 * design (the same banner as Our People). The title is the only H1.
	 */
	$sod_banner = cheremosh_sod_default_image( 'banner.jpg' );
	?>
	<section class="sod-hero">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'full', array( 'class' => 'sod-hero-image', 'alt' => '' ) ); ?>
		<?php elseif ( $sod_banner ) : ?>
			<img class="sod-hero-image" src="<?php echo esc_url( $sod_banner ); ?>" alt="">
		<?php endif; ?>

		<div class="sod-hero-text">
			<p class="sod-label"><?php echo esc_html( cheremosh_sod_text( 'sod_hero_label', 'Instructors' ) ); ?></p>
			<h1 class="sod-hero-title"><?php echo esc_html( cheremosh_sod_text( 'sod_hero_title', 'Meet our Instructors' ) ); ?></h1>
		</div>
	</section>


	<?php
	/*
	 * 2. ONE ROW PER INSTRUCTOR
	 * Every second row gets .is-reversed: photo on the left, text on the right.
	 */
	foreach ( $sod_rows as $index => $sod_row ) :
		$bio_id = 'sod-bio-' . ( $index + 1 ); // Links the Read more button to its bio.
		?>
		<section class="sod-row<?php echo ( 1 === $index % 2 ) ? ' is-reversed' : ''; ?>">
			<div class="sod-row-inner">

				<div class="sod-row-text">
					<div class="sod-title">
						<p class="sod-label"><?php echo esc_html( $sod_row['label'] ); ?></p>
						<h2 class="sod-heading"><?php echo esc_html( $sod_row['name'] ); ?></h2>
						<span class="sod-rule" aria-hidden="true"></span>
					</div>

					<?php if ( $sod_row['bio'] ) : ?>
						<div class="sod-bio" id="<?php echo esc_attr( $bio_id ); ?>">
							<?php cheremosh_sod_bio( $sod_row['bio'] ); ?>
						</div>

						<!-- Hidden until instructors.js runs: without JavaScript the whole bio
						     is shown, so nothing is ever cut off for good. -->
						<button type="button" class="sod-more" aria-controls="<?php echo esc_attr( $bio_id ); ?>" aria-expanded="false" hidden>Read more</button>
					<?php endif; ?>
				</div>

				<?php if ( $sod_row['photo'] ) : ?>
					<img class="sod-row-photo" src="<?php echo esc_url( $sod_row['photo'] ); ?>" alt="<?php echo esc_attr( $sod_row['name'] ); ?>" loading="lazy">
				<?php else : ?>
					<div class="sod-row-photo sod-row-photo--empty" aria-hidden="true"></div>
				<?php endif; ?>

			</div>
		</section>
	<?php endforeach; ?>


	<?php
	/*
	 * 3. READY TO START DANCING?
	 */
	$sod_cta_link = cheremosh_sod_text( 'sod_cta_link', home_url( '/dance-with-us/' ) );
	?>
	<section class="sod-cta">
		<div class="sod-cta-inner">
			<div class="sod-title">
				<p class="sod-label"><?php echo esc_html( cheremosh_sod_text( 'sod_cta_label', 'Programs' ) ); ?></p>
				<h2 class="sod-heading"><?php echo esc_html( cheremosh_sod_text( 'sod_cta_heading', 'Ready to start dancing?' ) ); ?></h2>
				<span class="sod-rule" aria-hidden="true"></span>
			</div>

			<div class="sod-cta-body">
				<p><?php echo esc_html( cheremosh_sod_text( 'sod_cta_text', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla.' ) ); ?></p>
				<a class="sod-button" href="<?php echo esc_url( $sod_cta_link ); ?>"><?php echo esc_html( cheremosh_sod_text( 'sod_cta_button', 'View Programs' ) ); ?></a>
			</div>
		</div>
	</section>

</main>

<?php
get_footer(); // Loads footer.php.