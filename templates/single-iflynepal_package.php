<?php
/**
 * A single package.
 *
 * Built from the approved design,
 * Downloads/iFlyNepal/retreats-nepal/retreats-nepal-package-single-design.html,
 * section for section: the photo gallery, the breadcrumb and share row, the
 * title and at-a-glance table, the sticky section nav, the overview, the
 * itinerary, the dates block with its calendar, the booking aside, the packing
 * list and map, the FAQs and the similar-retreats rail.
 *
 * Every string on the page comes from a field on the Package Details box or from
 * the post itself. Nothing is hardcoded out of the design file, and every section
 * is opt-in: a package that has not been written gets the sections it has and
 * none of the ones it has not.
 *
 * There is no hero. The design opens on a white gallery directly under a solid
 * header, which is why this template answers `iflynepal_has_hero` with false and
 * the header docks from the first frame.
 *
 * NOTHING HERE IS A RESERVATION. The calendar picks any date, the total is
 * arithmetic, and no availability or capacity exists behind either.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$iflynepal_id  = get_the_ID();
	$iflynepal_set = iflynepal_package_photo_set( $iflynepal_id );
	$iflynepal_arg = array( 'id' => $iflynepal_id );
	?>

	<main id="main" class="iflynepal-package">
		<?php iflynepal_booking_get_part( 'parts/package/icons' ); ?>

		<?php if ( function_exists( 'iflynepal_booking_package_renders_elementor' ) && iflynepal_booking_package_renders_elementor() ) : ?>
			<?php
			// Built in Elementor: every section below is a widget in this package's own layout.
			the_content();
			?>
		<?php else : ?>
			<?php
			iflynepal_booking_get_part( 'parts/package/gallery', $iflynepal_arg );
			iflynepal_booking_get_part( 'parts/package/title', $iflynepal_arg );
			?>

			<div class="iflynepal-pkg-container iflynepal-pkg-page-body">
				<?php iflynepal_booking_get_part( 'parts/package/side-nav', $iflynepal_arg ); ?>

				<div class="iflynepal-pkg-page-main">
					<div class="iflynepal-pkg-trip-layout">
						<div class="iflynepal-pkg-trip-main">
							<?php
							iflynepal_booking_get_part( 'parts/package/overview', $iflynepal_arg );
							iflynepal_booking_get_part( 'parts/package/itinerary', $iflynepal_arg );
							iflynepal_booking_get_part( 'parts/package/dates', $iflynepal_arg );
							?>
						</div>

						<?php iflynepal_booking_get_part( 'parts/package/aside', $iflynepal_arg ); ?>
					</div>

					<?php
					/*
					 * The later bands sit inside the content column, not outside it,
					 * and that is the design's own arrangement rather than a nicety.
					 * Two things depend on it: the sticky section nav is the other
					 * column of this grid, so a band that leaves the grid scrolls
					 * out from under the nav it is listed in; and a band is only as
					 * wide as the column, which is what keeps its text measure the
					 * same as the itinerary's above it.
					 *
					 * The mist bands still reach both screen edges — their tint is
					 * painted by a ::before bled out to -100vw, which is also why
					 * the page root carries `overflow-x: clip`.
					 */
					iflynepal_booking_get_part(
						'parts/package/packing-map',
						array(
							'id'       => $iflynepal_id,
							'lb_index' => $iflynepal_set['map_index'],
						)
					);
					iflynepal_booking_get_part( 'parts/package/faqs', $iflynepal_arg );
					?>
				</div>
			</div>

			<?php
			/*
			 * The similar-packages grid sits outside the two-column body, not
			 * inside it: it borrows the archive's own card grid and heading
			 * classes, which run the page's full measure, not the narrower
			 * column the itinerary and dates text sit in. Its anchor still works
			 * from the side nav: the scroll tracker in package.js finds each
			 * section by its id, not by where it lives in the markup.
			 */
			iflynepal_booking_get_part( 'parts/package/similar', $iflynepal_arg );
			?>
		<?php endif; ?>

		<?php
		// The lightbox is the page's own plumbing, not a section: the gallery's tiles and the map open it.
		iflynepal_booking_get_part(
			'parts/package/lightbox',
			array(
				'id'     => $iflynepal_id,
				'photos' => $iflynepal_set['lightbox'],
			)
		);
		?>
	</main>

	<?php
endwhile;

get_footer();
