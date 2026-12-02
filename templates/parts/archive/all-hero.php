<?php
/**
 * The hero of the whole-catalogue archive — /packages/.
 *
 * The hero is the theme's — its markup, its copy and the Customizer section
 * behind it (Appearance > Customize > Packages Archive) all live there, and this
 * part only says where on the page it goes. Same component as every other hero
 * on the site, so the theme's hero.js docks the header over it exactly as it
 * does elsewhere.
 *
 * Guarded on the function, not on the theme's name: under any other theme the
 * page simply opens on its first band, which is the pale title band this
 * replaced and a correct page either way.
 *
 * A part of its own so the Elementor widget and the plain template print the
 * same thing.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'iflynepal_the_packages_hero' ) ) {
	iflynepal_the_packages_hero();
	return;
}
?>
<section class="iflynepal-section iflynepal-section--mist" data-iflynepal-fade>
	<div class="iflynepal-container">
		<div class="iflynepal-section-head iflynepal-section-head--center">
			<span class="iflynepal-eyebrow"><?php echo esc_html( iflynepal_pkg_t( 'Everything we run' ) ); ?></span>
			<h1><?php post_type_archive_title(); ?></h1>
			<p class="iflynepal-lead"><?php echo esc_html( iflynepal_pkg_t( 'Every kind of trip we run, a few from each. Open any one to see the whole list.' ) ); ?></p>
		</div>
	</div>
</section>
