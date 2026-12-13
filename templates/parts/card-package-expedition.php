<?php
/**
 * One package card, expedition style.
 *
 * The wide card of the wilderness design: photo on top, then badge, title,
 * summary, a row of three facts (length, region, effort with a four-bar meter)
 * and a footer with the from-price and a button. Picked per archive with the
 * listing widget's "Card style" setting; every other archive keeps
 * card-package.php.
 *
 * Same data as the standard card (Card label, Duration, Place or suitability,
 * Price, Hover summary) plus the package's Physical effort. Same filter
 * attributes and the same .iflynepal-card class, so the listing's filters and
 * "show more" work on it unchanged. Every fact degrades: a missing one is left
 * out, never printed empty.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 *
 * @var array $args Passed by iflynepal_booking_get_part(). Holds 'package' and,
 *                   on an archive with a Budget filter, 'budget_buckets'.
 */

defined( 'ABSPATH' ) || exit;

$iflynepal_package = isset( $args['package'] ) ? $args['package'] : null;

if ( ! $iflynepal_package instanceof WP_Post ) {
	return;
}

$iflynepal_budget_buckets = isset( $args['budget_buckets'] ) && is_array( $args['budget_buckets'] ) ? $args['budget_buckets'] : array();
$iflynepal_duration_key   = implode( ' ', iflynepal_archive_duration_keys( $iflynepal_package->ID ) );
$iflynepal_budget_key     = empty( $iflynepal_budget_buckets ) ? '' : iflynepal_archive_budget_key( $iflynepal_package->ID, $iflynepal_budget_buckets );

$iflynepal_post_id = $iflynepal_package->ID;
$iflynepal_badge   = iflynepal_package_field( $iflynepal_post_id, 'pill' );
$iflynepal_price   = iflynepal_package_field( $iflynepal_post_id, 'price' );
$iflynepal_text    = iflynepal_package_field( $iflynepal_post_id, 'peek' );
$iflynepal_length  = iflynepal_package_field( $iflynepal_post_id, 'duration' );
$iflynepal_region  = iflynepal_package_field( $iflynepal_post_id, 'suitability' );
$iflynepal_levels  = iflynepal_package_effort_levels();
$iflynepal_effort  = iflynepal_package_has_effort( $iflynepal_post_id ) ? iflynepal_package_field( $iflynepal_post_id, 'effort' ) : '';
$iflynepal_effort  = isset( $iflynepal_levels[ $iflynepal_effort ] ) ? (int) $iflynepal_effort : 0;
$iflynepal_slugs   = iflynepal_package_filter_slugs( $iflynepal_post_id );
$iflynepal_url     = get_permalink( $iflynepal_package );
$iflynepal_title   = get_the_title( $iflynepal_package );
?>

<article class="iflynepal-card iflynepal-xcard" data-categories="<?php echo esc_attr( implode( ' ', $iflynepal_slugs ) ); ?>" data-duration="<?php echo esc_attr( $iflynepal_duration_key ); ?>" data-budget="<?php echo esc_attr( $iflynepal_budget_key ); ?>" data-iflynepal-anim>
	<figure class="iflynepal-xcard__media">
		<?php
		if ( has_post_thumbnail( $iflynepal_post_id ) ) {
			echo get_the_post_thumbnail( // core-escaped markup.
				$iflynepal_post_id,
				'large',
				array(
					'loading' => 'lazy',
					'alt'     => esc_attr( $iflynepal_title ),
				)
			);
		}
		?>
	</figure>

	<div class="iflynepal-xcard__body">
		<?php if ( '' !== $iflynepal_badge ) : ?>
			<span class="iflynepal-xcard__badge"><?php echo esc_html( $iflynepal_badge ); ?></span>
		<?php endif; ?>

		<h3 class="iflynepal-xcard__title">
			<a href="<?php echo esc_url( $iflynepal_url ); ?>"><?php echo esc_html( $iflynepal_title ); ?></a>
		</h3>

		<?php if ( '' !== $iflynepal_text ) : ?>
			<p class="iflynepal-xcard__text"><?php echo esc_html( $iflynepal_text ); ?></p>
		<?php endif; ?>

		<?php if ( '' !== $iflynepal_length || '' !== $iflynepal_region || $iflynepal_effort ) : ?>
			<dl class="iflynepal-xcard__stats">
				<?php if ( '' !== $iflynepal_length ) : ?>
					<div><dt><?php echo esc_html( iflynepal_pkg_t( 'Length' ) ); ?></dt><dd><?php echo esc_html( $iflynepal_length ); ?></dd></div>
				<?php endif; ?>

				<?php if ( '' !== $iflynepal_region ) : ?>
					<div><dt><?php echo esc_html( iflynepal_pkg_t( 'Region' ) ); ?></dt><dd><?php echo esc_html( $iflynepal_region ); ?></dd></div>
				<?php endif; ?>

				<?php if ( $iflynepal_effort ) : ?>
					<div>
						<dt><?php echo esc_html( iflynepal_pkg_t( 'Effort' ) ); ?></dt>
						<dd>
							<?php echo esc_html( $iflynepal_levels[ (string) $iflynepal_effort ] ); ?>
							<span class="iflynepal-xcard__meter" aria-hidden="true">
								<?php for ( $iflynepal_bar = 1; $iflynepal_bar <= 4; $iflynepal_bar++ ) : ?>
									<i<?php echo $iflynepal_bar <= $iflynepal_effort ? ' class="is-on"' : ''; ?>></i>
								<?php endfor; ?>
							</span>
						</dd>
					</div>
				<?php endif; ?>
			</dl>
		<?php endif; ?>

		<div class="iflynepal-xcard__foot">
			<?php if ( '' !== $iflynepal_price ) : ?>
				<span class="iflynepal-xcard__price"><small><?php echo esc_html( iflynepal_pkg_t( 'From' ) ); ?></small><?php echo esc_html( $iflynepal_price ); ?></span>
			<?php endif; ?>
			<span class="iflynepal-xcard__cta" aria-hidden="true"><?php echo esc_html( iflynepal_pkg_t( 'View trip' ) ); ?></span>
		</div>
	</div>
</article>
