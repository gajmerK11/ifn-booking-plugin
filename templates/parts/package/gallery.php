<?php
/**
 * The package photo gallery and its breadcrumb and share row.
 *
 * A part of its own so the Elementor widget and the plain template print the
 * same thing. Moved out of single-iflynepal_package.php unchanged.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 *
 * @var array $args Passed by iflynepal_booking_get_part(). Holds 'id'.
 */

defined( 'ABSPATH' ) || exit;

$iflynepal_id = isset( $args['id'] ) ? (int) $args['id'] : 0;

if ( ! $iflynepal_id ) {
	return;
}

$iflynepal_set    = iflynepal_package_photo_set( $iflynepal_id );
$iflynepal_photos = $iflynepal_set['photos'];
$iflynepal_lead   = $iflynepal_set['lead'];

/*
 * A featured video takes the lead tile, and the featured image becomes its
 * poster frame and its fallback: the video is what the page opens on when
 * there is one, and the photograph is what it opens on when there is not.
 *
 * The photographs are unchanged by this — the featured image stays in the
 * gallery and in the lightbox, it simply moves from the lead tile into the
 * thumbnails, which is what the offset below is for. The lightbox is photos
 * only: it is a photo viewer, and the video is already playing on the page.
 */
$iflynepal_video    = iflynepal_package_video( $iflynepal_id );
$iflynepal_is_video = ! empty( $iflynepal_video );
$iflynepal_offset   = $iflynepal_is_video ? 0 : 1;
$iflynepal_poster   = $iflynepal_lead ? wp_get_attachment_image_url( $iflynepal_lead, 'large' ) : '';
?>
		<?php if ( ! empty( $iflynepal_photos ) || $iflynepal_is_video ) : ?>
			<section class="iflynepal-pkg-gallery iflynepal-pkg-container" aria-label="<?php echo esc_attr( iflynepal_pkg_t( 'Photo gallery' ) ); ?>">
				<div class="iflynepal-pkg-gallery-frame">
					<div class="iflynepal-pkg-gallery-grid" id="ifnpkg-gallery">
						<div class="iflynepal-pkg-g-lead-wrap">
							<?php if ( $iflynepal_is_video ) : ?>
								<?php
								/*
								 * Muted, looping and inline, because it is the page's
								 * opening image rather than something to sit and
								 * watch — and because a browser refuses to autoplay
								 * anything with sound. The poster is the featured
								 * image, so the tile is never empty while the file
								 * loads and the LCP still has something to paint.
								 *
								 * The browser's own controls are deliberately off: on
								 * a silent looping backdrop they put a scrubber, a
								 * volume slider and a running duration across the
								 * bottom of the lead photograph, none of which this
								 * is for. What replaces them is one button in the
								 * middle — moving content has to be stoppable (WCAG
								 * 2.2.2), and that is the whole of what is needed.
								 *
								 * The button is written into the markup rather than
								 * added by the script, so it is there and it works
								 * from the first frame; it carries aria-pressed
								 * because it is a toggle, and the script keeps that
								 * in step with the video's real state.
								 */
								?>
								<div class="iflynepal-pkg-g-tile iflynepal-pkg-g-tile--lead iflynepal-pkg-g-tile--video" data-iflynepal-video>
									<video
										class="iflynepal-pkg-g-video"
										autoplay
										muted
										loop
										playsinline
										preload="metadata"
										data-iflynepal-video-media
										<?php echo $iflynepal_poster ? ' poster="' . esc_url( $iflynepal_poster ) . '"' : ''; ?>>
										<source src="<?php echo esc_url( $iflynepal_video['url'] ); ?>" type="<?php echo esc_attr( $iflynepal_video['mime'] ); ?>" />
									</video>

									<button class="iflynepal-pkg-g-video-btn" type="button"
										data-iflynepal-video-toggle
										aria-pressed="true"
										data-label-play="<?php echo esc_attr( iflynepal_pkg_t( 'Play video' ) ); ?>"
										data-label-pause="<?php echo esc_attr( iflynepal_pkg_t( 'Pause video' ) ); ?>"
										aria-label="<?php echo esc_attr( iflynepal_pkg_t( 'Pause video' ) ); ?>">
										<svg class="iflynepal-pkg-g-video-ico iflynepal-pkg-g-video-ico--play" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
											<path d="M8 5.5v13l11-6.5z" fill="currentColor"/>
										</svg>
										<svg class="iflynepal-pkg-g-video-ico iflynepal-pkg-g-video-ico--pause" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
											<path d="M8 5h3v14H8zM13 5h3v14h-3z" fill="currentColor"/>
										</svg>
									</button>
								</div>
							<?php else : ?>
								<?php
								/*
								 * Each tile is a button, not a link: it opens the
								 * lightbox rather than going anywhere, and a link
								 * that goes nowhere is a link a keyboard user has to
								 * find out about the hard way.
								 */
								?>
								<button class="iflynepal-pkg-g-tile iflynepal-pkg-g-tile--lead" type="button" data-index="0"
									aria-label="<?php echo esc_attr( sprintf( iflynepal_pkg_t( 'Open photo 1 of %d' ), count( $iflynepal_photos ) ) ); ?>">
									<?php
									// Core-escaped markup. The lead photo is the LCP image on this page.
									echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										$iflynepal_photos[0],
										'large',
										false,
										array(
											'fetchpriority' => 'high',
											'decoding' => 'sync',
											'loading'  => 'eager',
										)
									);
									?>
								</button>
							<?php endif; ?>

							<?php if ( count( $iflynepal_photos ) > $iflynepal_offset ) : ?>
								<button class="iflynepal-pkg-g-all" type="button" data-index="0">
									<svg class="iflynepal-pkg-ico" aria-hidden="true"><use href="#ifnpkg-i-grid"/></svg>
									<?php
									printf(
										esc_html( iflynepal_pkg_tn( 'View %d photo', 'View all %d photos', count( $iflynepal_photos ) ) ),
										count( $iflynepal_photos )
									);
									?>
								</button>
							<?php endif; ?>
						</div>

						<?php
						/*
						 * Four thumbnails beside the lead, as the design lays it
						 * out. The rest of the set exists only in the lightbox —
						 * which is what the "view all" button is for.
						 */
						$iflynepal_thumbs = array_slice( $iflynepal_photos, $iflynepal_offset, 4 );

						if ( ! empty( $iflynepal_thumbs ) ) :
							?>
							<div class="iflynepal-pkg-g-thumbs">
								<?php foreach ( $iflynepal_thumbs as $iflynepal_index => $iflynepal_photo ) : ?>
									<button class="iflynepal-pkg-g-tile" type="button" data-index="<?php echo esc_attr( (string) ( $iflynepal_index + $iflynepal_offset ) ); ?>"
										aria-label="<?php echo esc_attr( sprintf( iflynepal_pkg_t( 'Open photo %1$d of %2$d' ), $iflynepal_index + $iflynepal_offset + 1, count( $iflynepal_photos ) ) ); ?>">
										<?php
										// Core-escaped markup.
										echo wp_get_attachment_image( $iflynepal_photo, 'medium_large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										?>
									</button>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<div class="iflynepal-pkg-gallery-meta">
					<?php iflynepal_package_the_breadcrumb( $iflynepal_id ); ?>
					<?php iflynepal_package_the_share( $iflynepal_id ); ?>
				</div>
			</section>
		<?php endif; ?>
