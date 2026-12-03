<?php
/**
 * Company details template.
 *
 * @package CorrectCookieConsent
 *
 * @var array $view Variables from Settings_Pages::render_company().
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Included from Menu::render(), so these are locals.

$ccc_s    = $view['settings'];
$ccc_name = $view['option'];
?>
<div class="wrap ccc-admin">
	<h1><?php esc_html_e( 'Company details', 'correct-cookie-consent' ); ?></h1>
	<?php if ( $view['updated'] ) : ?>
		<div class="ccc-inline-message ccc-inline-success" role="status"><?php esc_html_e( 'Saved.', 'correct-cookie-consent' ); ?></div>
	<?php endif; ?>
	<p><?php esc_html_e( 'These details appear in your cookie declaration.', 'correct-cookie-consent' ); ?></p>
	<form method="post" action="options.php">
		<?php settings_fields( $view['group'] ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="ccc-company"><?php esc_html_e( 'Company name', 'correct-cookie-consent' ); ?></label></th>
				<td><input type="text" id="ccc-company" class="regular-text" name="<?php echo esc_attr( $ccc_name ); ?>[company_name]" value="<?php echo esc_attr( $ccc_s['company_name'] ); ?>"></td>
			</tr>
			<tr>
				<th scope="row"><label for="ccc-org"><?php esc_html_e( 'Organisation number', 'correct-cookie-consent' ); ?></label></th>
				<td><input type="text" id="ccc-org" class="regular-text" name="<?php echo esc_attr( $ccc_name ); ?>[org_number]" value="<?php echo esc_attr( $ccc_s['org_number'] ); ?>"></td>
			</tr>
			<tr>
				<th scope="row"><label for="ccc-email"><?php esc_html_e( 'Contact email', 'correct-cookie-consent' ); ?></label></th>
				<td><input type="email" id="ccc-email" class="regular-text" name="<?php echo esc_attr( $ccc_name ); ?>[contact_email]" value="<?php echo esc_attr( $ccc_s['contact_email'] ); ?>"></td>
			</tr>
		</table>
		<?php submit_button(); ?>
	</form>
</div>
