<?php
/**
 * Buttons for the screens a size is chosen for, as in Relevant Slider.
 *
 * @package Relevant_Fjord_Kart
 */

use Relevant\FjordKart\Design;

defined( 'ABSPATH' ) || exit;

$screens = array(
	''        => array( 'dashicons-desktop', '1025 px og bredere' ),
	'_tablet' => array( 'dashicons-tablet', '768–1024 px' ),
	'_mobile' => array( 'dashicons-smartphone', 'under 768 px' ),
);
?>
<span class="fjka-devices" role="group" aria-label="Skjerm">
	<?php foreach ( $screens as $ending => $screen ) : ?>
		<?php $label = Design::SCREENS[ $ending ] . ' (' . $screen[1] . ')'; ?>
		<button type="button" data-show="<?php echo esc_attr( $ending ); ?>" aria-pressed="<?php echo '' === $ending ? 'true' : 'false'; ?>" title="<?php echo esc_attr( $label ); ?>" aria-label="<?php echo esc_attr( $label ); ?>"><span class="dashicons <?php echo esc_attr( $screen[0] ); ?>" aria-hidden="true"></span></button>
	<?php endforeach; ?>
</span>
