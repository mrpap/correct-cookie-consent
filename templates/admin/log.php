<?php
/**
 * Consent log template.
 *
 * @package CorrectCookieConsent
 *
 * @var array $view Variables from Log_Page::render().
 */

use CorrectCookieConsent\Admin\Log_Page;
use CorrectCookieConsent\Admin\Menu;

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Included from Menu::render(), so these are locals.
?>
<div class="wrap ccc-admin">
	<h1><?php esc_html_e( 'Consent log', 'correct-cookie-consent' ); ?></h1>

	<form method="get" class="ccc-search">
		<input type="hidden" name="page" value="<?php echo esc_attr( Menu::LOG ); ?>">
		<label for="ccc-log-search"><?php esc_html_e( 'Consent ID', 'correct-cookie-consent' ); ?></label>
		<input type="search" id="ccc-log-search" name="s" value="<?php echo esc_attr( $view['search'] ); ?>" placeholder="<?php esc_attr_e( 'Start of the consent ID', 'correct-cookie-consent' ); ?>" pattern="[0-9a-fA-F\-]*">
		<button type="submit" class="button"><?php esc_html_e( 'Search', 'correct-cookie-consent' ); ?></button>
	</form>

	<table class="widefat striped ccc-log">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Consent ID', 'correct-cookie-consent' ); ?></th>
				<th><?php esc_html_e( 'Date (UTC)', 'correct-cookie-consent' ); ?></th>
				<th><?php esc_html_e( 'Categories', 'correct-cookie-consent' ); ?></th>
				<th><?php esc_html_e( 'Policy version', 'correct-cookie-consent' ); ?></th>
				<th><?php esc_html_e( 'Action', 'correct-cookie-consent' ); ?></th>
				<th><?php esc_html_e( 'Language', 'correct-cookie-consent' ); ?></th>
				<th><span class="screen-reader-text"><?php esc_html_e( 'Export', 'correct-cookie-consent' ); ?></span></th>
			</tr>
		</thead>
		<tbody>
		<?php if ( ! $view['rows'] ) : ?>
			<tr><td colspan="7"><?php esc_html_e( 'No entries.', 'correct-cookie-consent' ); ?></td></tr>
		<?php endif; ?>
		<?php foreach ( $view['rows'] as $ccc_row ) : ?>
			<tr>
				<td><code><?php echo esc_html( $ccc_row['consent_id'] ); ?></code></td>
				<td><?php echo esc_html( $ccc_row['created_at'] ); ?></td>
				<td><?php echo esc_html( $ccc_row['categories'] ); ?></td>
				<td><?php echo esc_html( (string) $ccc_row['policy_version'] ); ?></td>
				<td><?php echo esc_html( $ccc_row['action'] ); ?></td>
				<td><?php echo esc_html( $ccc_row['language'] ); ?></td>
				<td><a href="<?php echo esc_url( Log_Page::record_url( (int) $ccc_row['id'] ) ); ?>" aria-label="<?php esc_attr_e( 'Export this entry as CSV', 'correct-cookie-consent' ); ?>"><?php esc_html_e( 'CSV', 'correct-cookie-consent' ); ?></a></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>

	<div class="card">
		<h2><?php esc_html_e( 'Export as CSV', 'correct-cookie-consent' ); ?></h2>
		<?php if ( ! empty( $view['truncated'] ) ) : ?>
			<div class="ccc-inline-message ccc-inline-error" role="alert">
				<p>
				<?php
				echo esc_html(
					sprintf(
						/* translators: %1$s: maximum number of rows in one export. */
						__( 'This range has more than %1$s entries. Choose a shorter range, or download the first %1$s.', 'correct-cookie-consent' ),
						number_format_i18n( (int) $view['limit'] )
					)
				);
				?>
				</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="correct_cookie_consent_export_log">
					<input type="hidden" name="truncate" value="1">
					<input type="hidden" name="from" value="<?php echo esc_attr( $view['from'] ); ?>">
					<input type="hidden" name="to" value="<?php echo esc_attr( $view['to'] ); ?>">
					<?php wp_nonce_field( 'correct_cookie_consent_export_log', '_wpnonce', true, true ); ?>
					<button type="submit" class="button">
					<?php
					/* translators: %s: maximum number of rows in one export. */
					echo esc_html( sprintf( __( 'Download the first %s', 'correct-cookie-consent' ), number_format_i18n( (int) $view['limit'] ) ) );
					?>
					</button>
				</form>
			</div>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="correct_cookie_consent_export_log">
			<?php wp_nonce_field( 'correct_cookie_consent_export_log', '_wpnonce', true ); ?>
			<label for="ccc-from"><?php esc_html_e( 'From', 'correct-cookie-consent' ); ?></label>
			<input type="date" id="ccc-from" name="from" value="<?php echo esc_attr( $view['from'] ); ?>">
			<label for="ccc-to"><?php esc_html_e( 'To', 'correct-cookie-consent' ); ?></label>
			<input type="date" id="ccc-to" name="to" value="<?php echo esc_attr( $view['to'] ); ?>">
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Download CSV', 'correct-cookie-consent' ); ?></button>
		</form>
	</div>
</div>
