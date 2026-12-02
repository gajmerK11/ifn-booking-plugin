<?php
/**
 * The package bands of the whole-catalogue archive — /packages/.
 *
 * One band per package type, three cards each, and a "View all" button into
 * that type's own archive.
 *
 * The loop WordPress has already run for this archive is deliberately unused.
 * It is paginated, capped at the site's posts-per-page and ordered by date,
 * none of which this page wants: the bands are per type, three each, and the
 * "rest" is reached through the button rather than through page 2. Querying per
 * type is the only way to know a type has nothing and leave its band out.
 *
 * A part of its own so the Elementor widget and the plain template print the
 * same thing.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

$iflynepal_sections = array();

foreach ( iflynepal_explore_top_level_types() as $iflynepal_type ) {
	$iflynepal_found = iflynepal_explore_packages_for_term( $iflynepal_type->term_id, IFLYNEPAL_EXPLORE_CARDS_PER_TYPE );

	if ( $iflynepal_found ) {
		$iflynepal_sections[] = array(
			'term'     => $iflynepal_type,
			'packages' => $iflynepal_found,
		);
	}
}
?>

<?php if ( $iflynepal_sections ) : ?>
	<?php
	foreach ( $iflynepal_sections as $iflynepal_index => $iflynepal_section ) {
		iflynepal_explore_the_type_section( $iflynepal_section['term'], $iflynepal_section['packages'], $iflynepal_index );
	}
	?>
<?php else : ?>
	<?php
	/*
	 * Nothing published anywhere. Not the explore page's "nothing matches"
	 * notice, which offers a link to this page — the one the visitor is
	 * already on.
	 */
	?>
	<section class="iflynepal-section" data-iflynepal-fade>
		<div class="iflynepal-container">
			<div class="iflynepal-section-head iflynepal-section-head--center">
				<p class="iflynepal-lead"><?php echo esc_html( iflynepal_pkg_t( 'No packages have been published yet.' ) ); ?></p>
			</div>
		</div>
	</section>
<?php endif; ?>
