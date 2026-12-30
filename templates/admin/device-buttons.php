<?php
/**
 * Buttons for the screens a size is chosen for, as in Relevant Slider.
 *
 * @package Relevant_Fjord_Kart
 */

use Relevant\FjordKart\Design;

defined( 'ABSPATH' ) || exit;

$screens = array(
	''        => array( 'dashicons-desktop', __( '1025 px og bredere', 'relevant-fjord-kart' ) ),
	'_tablet' => array( 'dashicons-tablet', '768–1024 px' ),
	'_mobile' => array( 'dashicons-smartphone', __( 'under 768 px', 'relevant-fjord-kart' ) ),
);
?>
<span class="fjka-devices" role="group" aria-label="<?php esc_attr_e( 'Skjerm', 'relevant-fjord-kart' ); ?>">
	<?php foreach ( $screens as $ending => $screen ) : ?>
		<?php $label = translate( Design::SCREENS[ $ending ], 'relevant-fjord-kart' ) . ' (' . $screen[1] . ')'; ?>
		<button type="button" data-show="<?php echo esc_attr( $ending ); ?>" aria-pressed="<?php echo '' === $ending ? 'true' : 'false'; ?>" title="<?php echo esc_attr( $label ); ?>" aria-label="<?php echo esc_attr( $label ); ?>"><span class="dashicons <?php echo esc_attr( $screen[0] ); ?>" aria-hidden="true"></span></button>
	<?php endforeach; ?>
</span>
