<?php
/**
 * Banner settings template.
 *
 * @package CorrectCookieConsent
 *
 * @var array $view Variables from Settings_Pages::render_banner().
 */

use CorrectCookieConsent\Texts;

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Included from Menu::render(), so these are locals.

$ccc_s    = $view['settings'];
$ccc_name = $view['option'];
?>
<div class="wrap ccc-admin">
	<h1><?php esc_html_e( 'Banner', 'correct-cookie-consent' ); ?></h1>
	<?php if ( $view['updated'] ) : ?>
		<div class="ccc-inline-message ccc-inline-success" role="status"><?php esc_html_e( 'Saved.', 'correct-cookie-consent' ); ?></div>
	<?php endif; ?>
	<form method="post" action="options.php">
		<?php settings_fields( $view['group'] ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="ccc-accent"><?php esc_html_e( 'Accent colour', 'correct-cookie-consent' ); ?></label></th>
				<td><input type="text" id="ccc-accent" class="ccc-color-field" name="<?php echo esc_attr( $ccc_name ); ?>[accent_color]" value="<?php echo esc_attr( $ccc_s['accent_color'] ); ?>" data-default-color="#2F4BC7"></td>
			</tr>
			<tr>
				<th scope="row"><label for="ccc-layout"><?php esc_html_e( 'Banner layout', 'correct-cookie-consent' ); ?></label></th>
				<td>
					<select id="ccc-layout" name="<?php echo esc_attr( $ccc_name ); ?>[banner_layout]">
						<?php
						$ccc_layouts = array(
							'card-top'    => __( 'Card at the top', 'correct-cookie-consent' ),
							'card-middle' => __( 'Card in the middle', 'correct-cookie-consent' ),
							'card-bottom' => __( 'Card at the bottom', 'correct-cookie-consent' ),
							'bar-top'     => __( 'Bar along the top', 'correct-cookie-consent' ),
							'bar-bottom'  => __( 'Bar along the bottom', 'correct-cookie-consent' ),
						);
						foreach ( $ccc_layouts as $ccc_value => $ccc_label ) :
							?>
							<option value="<?php echo esc_attr( $ccc_value ); ?>" <?php selected( \CorrectCookieConsent\Banner::layout(), $ccc_value ); ?>><?php echo esc_html( $ccc_label ); ?></option>
						<?php endforeach; ?>
					</select>
					<p class="description"><?php esc_html_e( 'Every layout dims the page behind it. On phones the banner always spans the full width.', 'correct-cookie-consent' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Settings button', 'correct-cookie-consent' ); ?></th>
				<td>
					<label><input type="checkbox" name="<?php echo esc_attr( $ccc_name ); ?>[show_button]" value="1" <?php checked( ! empty( $ccc_s['show_button'] ) ); ?>> <?php esc_html_e( 'Show the floating cookie button after a visitor has chosen', 'correct-cookie-consent' ); ?></label>
					<p class="description">
						<?php esc_html_e( 'Visitors must always be able to change their choice. If you turn the button off, add a link to the footer that points to #cookie-settings, for example:', 'correct-cookie-consent' ); ?>
						<code>&lt;a href="#cookie-settings"&gt;<?php esc_html_e( 'Cookie settings', 'correct-cookie-consent' ); ?>&lt;/a&gt;</code>
					</p>
					<p>
						<label for="ccc-position"><?php esc_html_e( 'Position', 'correct-cookie-consent' ); ?></label>
						<select id="ccc-position" name="<?php echo esc_attr( $ccc_name ); ?>[button_position]">
							<?php
							$ccc_positions = array(
								'bottom-left'  => __( 'Bottom left', 'correct-cookie-consent' ),
								'bottom-right' => __( 'Bottom right', 'correct-cookie-consent' ),
								'top-left'     => __( 'Top left', 'correct-cookie-consent' ),
								'top-right'    => __( 'Top right', 'correct-cookie-consent' ),
							);
							foreach ( $ccc_positions as $ccc_value => $ccc_label ) :
								?>
								<option value="<?php echo esc_attr( $ccc_value ); ?>" <?php selected( \CorrectCookieConsent\Banner::normalise_position( $ccc_s['button_position'] ), $ccc_value ); ?>><?php echo esc_html( $ccc_label ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="ccc-policy"><?php esc_html_e( 'Cookie policy page', 'correct-cookie-consent' ); ?></label></th>
				<td>
					<?php
					wp_dropdown_pages(
						array(
							'name'              => esc_attr( $ccc_name ) . '[policy_page_id]',
							'id'                => 'ccc-policy',
							'selected'          => (int) $ccc_s['policy_page_id'],
							'show_option_none'  => esc_html__( 'Detect automatically', 'correct-cookie-consent' ),
							'option_none_value' => '0',
						)
					);
					?>
					<?php if ( '' !== $view['detected'] ) : ?>
						<p class="description">
							<?php
							/* translators: %s: page title. */
							echo esc_html( sprintf( __( 'Auto-detected: %s', 'correct-cookie-consent' ), $view['detected'] ) );
							?>
						</p>
					<?php endif; ?>
				</td>
			</tr>
		</table>
		<details class="ccc-advanced">
			<summary><?php esc_html_e( 'Advanced', 'correct-cookie-consent' ); ?></summary>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ccc-gtm"><?php esc_html_e( 'Google Tag Manager category', 'correct-cookie-consent' ); ?></label></th>
					<td>
						<select id="ccc-gtm" name="<?php echo esc_attr( $ccc_name ); ?>[gtm_category]">
							<?php foreach ( $view['gtm_cats'] as $ccc_cat ) : ?>
								<option value="<?php echo esc_attr( $ccc_cat ); ?>" <?php selected( $ccc_s['gtm_category'], $ccc_cat ); ?>><?php echo esc_html( Texts::category_label( $ccc_cat ) ); ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ccc-rules"><?php esc_html_e( 'Manual blocking rules', 'correct-cookie-consent' ); ?></label></th>
					<td>
						<textarea id="ccc-rules" name="<?php echo esc_attr( $ccc_name ); ?>[manual_rules]" rows="6" class="large-text code"><?php echo esc_textarea( $view['rules'] ); ?></textarea>
						<p class="description"><?php esc_html_e( 'One rule per line: pattern | category. Example: hotjar.com | statistics', 'correct-cookie-consent' ); ?></p>
					</td>
				</tr>
			</table>
		</details>
		<?php submit_button(); ?>
	</form>
</div>
