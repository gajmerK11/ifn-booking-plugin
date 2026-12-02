<?php
/**
 * The whole-catalogue archive — /packages/.
 *
 * The fallback root: everything, regardless of type. It has no term behind it,
 * so there is no archive content model to read — the marketing copy belongs to
 * a type, and this page is all of them.
 *
 * It used to be a flat, paginated wall of every published package in one grid,
 * which is what a WordPress archive does by default rather than something
 * anybody designed. It is now the same shape as /explore/: one band per package
 * type, three cards, a "View all" button into that type's own archive.
 * Client-directed, and it earns the change twice over — this page is where the
 * explore page's own "Browse all packages" escape hatch sends a visitor who
 * found nothing, so landing them on an undesigned list was the worst possible
 * answer to "show me what you do have".
 *
 * 🔴 Both pages draw their bands with iflynepal_explore_the_type_section(), not
 * with a copy of it. That function owns the heading, the three cards, the
 * alternating mist band and the View-all button; a second implementation here
 * would be two things to keep in step, and "make it look exactly like the
 * explore page" is a requirement that only stays true if there is one of them.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main" class="iflynepal-archive iflynepal-archive--all">
	<?php
	/*
	 * The hero and the bands are parts of their own, so the Elementor widgets
	 * print exactly what this page does. See parts/archive/all-hero.php and
	 * parts/archive/all-bands.php for what each one draws and why.
	 */
	iflynepal_booking_get_part( 'parts/archive/all-hero' );
	iflynepal_booking_get_part( 'parts/archive/all-bands' );
	?>
</main>

<?php
get_footer();
