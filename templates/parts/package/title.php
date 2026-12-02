<?php
/**
 * The package title, its eyebrow and the at-a-glance table.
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

$iflynepal_heading = iflynepal_package_field( $iflynepal_id, 'heading' );
?>
		<section class="iflynepal-pkg-trip-title iflynepal-pkg-container">
			<?php
			$iflynepal_type = iflynepal_package_primary_type( $iflynepal_id );

			if ( $iflynepal_type instanceof WP_Term ) :
				?>
				<span class="iflynepal-pkg-eyebrow" data-iflynepal-anim><?php echo esc_html( $iflynepal_type->name ); ?></span>
			<?php endif; ?>

			<h1 id="ifnpkg-trip-title">
				<?php
				if ( '' !== $iflynepal_heading ) {
					echo wp_kses(
						$iflynepal_heading,
						array(
							'em'   => array(),
							'span' => array( 'class' => array() ),
						)
					);
				} else {
					the_title();
				}
				?>
			</h1>

			<?php
			$iflynepal_glance = iflynepal_package_glance( $iflynepal_id );

			if ( ! empty( $iflynepal_glance ) ) :
				/*
				 * The design's grid lines are a border on every cell with two of
				 * them taken off again, by `:nth-child(4n)` and
				 * `:nth-last-child(-n+4)`. Those rules mean "the last column" and
				 * "the last row" only while every row is full, which is true of
				 * the design's own eight facts and not of a package where an
				 * editor has left one blank — and the single rounded rectangle
				 * the container draws around the whole table has the same
				 * problem one level up: it has no way to stop partway through a
				 * row, so a short last row left its right/bottom edges and its
				 * bottom corners running on past the last real fact with nothing
				 * above them.
				 *
				 * Rather than teach one box to draw two different shapes, any
				 * complete rows go in `.iflynepal-pkg-glance` exactly as the
				 * design has it — a package whose fact count is already a
				 * multiple of four renders only this, unchanged — and whatever
				 * is left over (one to three facts) goes in a second, smaller
				 * box, `.iflynepal-pkg-glance-tail`, sized and rounded for
				 * exactly the facts it holds. See package.css.
				 */
				$iflynepal_count = count( $iflynepal_glance );
				$iflynepal_full  = array_slice( $iflynepal_glance, 0, $iflynepal_count - ( $iflynepal_count % 4 ) );
				$iflynepal_tail  = array_slice( $iflynepal_glance, count( $iflynepal_full ) );

				/**
				 * One at-a-glance cell's markup.
				 *
				 * @param array $iflynepal_row Has 'label', 'value' and 'icon'.
				 * @return void
				 */
				$iflynepal_glance_item = function ( $iflynepal_row ) {
					?>
					<div class="iflynepal-pkg-glance-item">
						<span class="iflynepal-pkg-glance-ico">
							<svg class="iflynepal-pkg-ico" aria-hidden="true"><use href="#ifnpkg-i-<?php echo esc_attr( $iflynepal_row['icon'] ); ?>"/></svg>
						</span>
						<div>
							<small><?php echo esc_html( $iflynepal_row['label'] ); ?></small>
							<strong><?php echo esc_html( $iflynepal_row['value'] ); ?></strong>
						</div>
					</div>
					<?php
				};
				?>
				<div class="iflynepal-pkg-trip-glance" data-iflynepal-anim>
					<span class="iflynepal-pkg-eyebrow"><?php echo esc_html( iflynepal_pkg_t( 'At a glance' ) ); ?></span>
					<?php if ( ! empty( $iflynepal_full ) ) : ?>
						<div class="iflynepal-pkg-glance<?php echo ! empty( $iflynepal_tail ) ? ' iflynepal-pkg-glance--capped' : ''; ?>">
							<?php foreach ( $iflynepal_full as $iflynepal_row ) : ?>
								<?php $iflynepal_glance_item( $iflynepal_row ); ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $iflynepal_tail ) ) : ?>
						<div
							class="iflynepal-pkg-glance-tail<?php echo ! empty( $iflynepal_full ) ? ' iflynepal-pkg-glance-tail--attached' : ''; ?>"
							style="--iflynepal-glance-tail-n:<?php echo (int) count( $iflynepal_tail ); ?>"
						>
							<?php foreach ( $iflynepal_tail as $iflynepal_row ) : ?>
								<?php $iflynepal_glance_item( $iflynepal_row ); ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</section>
