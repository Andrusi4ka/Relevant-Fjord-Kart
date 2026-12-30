<?php
/**
 * Where a stop is in the map, in its editor: rute, lat, lon, others.
 *
 * @package Relevant_Fjord_Kart
 * @var array $view
 */

use Relevant\FjordKart\Map_Area;

defined( 'ABSPATH' ) || exit;
?>
<div class="fjka-place">
	<div class="fjka-side">
		<h3><?php esc_html_e( 'Plassering i kartet', 'relevant-fjord-kart' ); ?></h3>
		<p class="fjka-js"><?php esc_html_e( 'Klikk i kartet for å flytte punktet. Zoom inn for å treffe nøyaktig.', 'relevant-fjord-kart' ); ?></p>
		<p><label for="fjk_rute"><?php esc_html_e( 'Rutelinje i kartet', 'relevant-fjord-kart' ); ?></label>
			<select id="fjk_rute" name="fjk_rute">
				<option value=""><?php esc_html_e( 'Ingen, vis bare punktet', 'relevant-fjord-kart' ); ?></option>
				<?php foreach ( Map_Area::routes() as $key => $name ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $view['rute'], $key ); ?>><?php echo esc_html( $name ); ?></option>
				<?php endforeach; ?>
			</select></p>
		<div class="fjka-pair">
			<p><label for="fjk_lat"><?php esc_html_e( 'Breddegrad', 'relevant-fjord-kart' ); ?></label>
				<input type="text" id="fjk_lat" name="fjk_lat" inputmode="decimal" value="<?php echo esc_attr( $view['lat'] ); ?>" placeholder="59.9081"></p>
			<p><label for="fjk_lon"><?php esc_html_e( 'Lengdegrad', 'relevant-fjord-kart' ); ?></label>
				<input type="text" id="fjk_lon" name="fjk_lon" inputmode="decimal" value="<?php echo esc_attr( $view['lon'] ); ?>" placeholder="5.0673"></p>
		</div>
		<p class="fjka-status" role="status"></p>
		<p class="description"><?php esc_html_e( 'Du kan også høyreklikke på stedet i Google Maps, kopiere tallene og lime dem inn i feltet Breddegrad.', 'relevant-fjord-kart' ); ?></p>
	</div>
	<div class="fjka-map fjka-js" data-others="<?php echo esc_attr( wp_json_encode( $view['others'] ) ); ?>">
		<svg aria-hidden="true" focusable="false" preserveAspectRatio="xMidYMid slice"></svg>
		<div class="fjka-zoom"><button type="button" data-zoom="1" aria-label="<?php esc_attr_e( 'Zoom inn', 'relevant-fjord-kart' ); ?>">+</button><button type="button" data-zoom="-1" aria-label="<?php esc_attr_e( 'Zoom ut', 'relevant-fjord-kart' ); ?>">−</button></div>
		<small><?php esc_html_e( 'Kystlinje ©', 'relevant-fjord-kart' ); ?> <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener"><?php esc_html_e( 'OpenStreetMap', 'relevant-fjord-kart' ); ?></a></small>
	</div>
</div>
