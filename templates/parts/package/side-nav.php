<?php
/**
 * The sticky "Explore this package" section nav.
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

$iflynepal_sections = iflynepal_package_page_sections( $iflynepal_id );
?>
			<?php if ( count( $iflynepal_sections ) > 1 ) : ?>
				<nav class="iflynepal-pkg-side-nav" id="ifnpkg-side-nav" aria-label="<?php echo esc_attr( iflynepal_pkg_t( 'Package sections' ) ); ?>">
					<span class="iflynepal-pkg-side-label"><?php echo esc_html( iflynepal_pkg_t( 'Explore this package' ) ); ?></span>
					<ol class="iflynepal-pkg-side-links">
						<?php foreach ( $iflynepal_sections as $iflynepal_slug => $iflynepal_section ) : ?>
							<li>
								<a <?php echo iflynepal_booking_anchor_attr( '#ifnpkg-' . $iflynepal_slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?><?php echo $iflynepal_section['first'] ? ' class="iflynepal-pkg-is-active" aria-current="true"' : ''; ?>>
									<svg class="iflynepal-pkg-ico" aria-hidden="true"><use href="#ifnpkg-i-<?php echo esc_attr( $iflynepal_section['icon'] ); ?>"/></svg>
									<?php echo esc_html( $iflynepal_section['label'] ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ol>
				</nav>
			<?php endif; ?>
