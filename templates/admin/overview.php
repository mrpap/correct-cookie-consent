<?php
/**
 * Overview admin template.
 *
 * @package CorrectCookieConsent
 *
 * @var array $view Variables from Overview_Page::render().
 */

use CorrectCookieConsent\Admin\Menu;
use CorrectCookieConsent\Duration;
use CorrectCookieConsent\Item_Repository;
use CorrectCookieConsent\Texts;

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Included from Menu::render(), so these are locals.

$ccc_action   = admin_url( 'admin-post.php' );
$ccc_form_cat = static function ( string $name, string $selected, string $form = '', bool $with_unclassified = true ): void {
	$attr = '' !== $form ? ' form="' . esc_attr( $form ) . '"' : '';
	echo '<select name="' . esc_attr( $name ) . '"' . $attr . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
	foreach ( Item_Repository::CATEGORIES as $ccc_cat ) {
		if ( ! $with_unclassified && 'unclassified' === $ccc_cat ) {
			continue;
		}
		echo '<option value="' . esc_attr( $ccc_cat ) . '"' . selected( $selected, $ccc_cat, false ) . '>' . esc_html( Texts::category_label( $ccc_cat ) ) . '</option>';
	}
	echo '</select>';
};
?>
<div class="wrap ccc-admin">
	<h1><?php esc_html_e( 'Cookies', 'correct-cookie-consent' ); ?></h1>

	<?php if ( empty( $view['library_ok'] ) ) : ?>
		<div class="ccc-inline-message ccc-inline-error" role="alert"><?php esc_html_e( 'Cookie library could not be loaded; blocking of known services is disabled.', 'correct-cookie-consent' ); ?></div>
	<?php endif; ?>
	<?php if ( $view['updated'] ) : ?>
		<div class="ccc-inline-message ccc-inline-success" role="status"><?php esc_html_e( 'Saved.', 'correct-cookie-consent' ); ?></div>
	<?php endif; ?>

	<?php if ( empty( $view['live'] ) ) : ?>
		<div class="ccc-inline-message ccc-not-live" role="status"><?php esc_html_e( 'Not active yet: the banner and blocking start when a scan has finished. Until then visitors see the website as usual.', 'correct-cookie-consent' ); ?></div>
	<?php endif; ?>

	<?php if ( ! $view['has_scan'] ) : ?>
		<div class="card ccc-first-run">
			<h2><?php esc_html_e( 'Scan your website', 'correct-cookie-consent' ); ?></h2>
			<p><?php esc_html_e( 'The scan visits your pages, finds the cookies and scripts they use and builds your cookie declaration.', 'correct-cookie-consent' ); ?></p>
			<p><button type="button" class="button button-primary button-hero" data-ccc-scan><?php esc_html_e( 'Scan your website', 'correct-cookie-consent' ); ?></button></p>
			<div id="ccc-scan-progress" hidden></div>
		</div>
	<?php else : ?>
		<div class="ccc-header">
			<button type="button" class="button button-primary" data-ccc-scan><?php esc_html_e( 'Rescan website', 'correct-cookie-consent' ); ?></button>
			<span class="ccc-last-scan">
				<?php
				if ( $view['scan_failed'] ) {
					esc_html_e( 'Last scan failed', 'correct-cookie-consent' );
				} else {
					/* translators: 1: date and time, 2: number of pages. */
					echo esc_html( sprintf( _n( 'Last scan: %1$s · %2$d page', 'Last scan: %1$s · %2$d pages', $view['pages'], 'correct-cookie-consent' ), $view['when'], $view['pages'] ) );
					if ( $view['failed'] > 0 ) {
						/* translators: %d: number of pages that failed. */
						echo esc_html( ' · ' . sprintf( __( '%d failed', 'correct-cookie-consent' ), $view['failed'] ) );
					}
				}
				?>
			</span>
		</div>
		<div id="ccc-scan-progress" class="card" hidden></div>

		<?php if ( $view['rescan'] ) : ?>
			<p class="ccc-rescan"><?php esc_html_e( 'Rescan recommended: plugins or the theme have changed since the last scan.', 'correct-cookie-consent' ); ?></p>
		<?php endif; ?>

		<?php if ( ! $view['scan_failed'] ) : ?>
			<p class="ccc-status" data-ccc-leaks="<?php echo esc_attr( (string) $view['leak_count'] ); ?>">
				<?php
				$ccc_parts = array();
				if ( $view['needs_review'] > 0 ) {
					/* translators: %d: number of items that need a decision. */
					$ccc_parts[] = sprintf( _n( '%d item needs your decision', '%d items need your decision', $view['needs_review'], 'correct-cookie-consent' ), $view['needs_review'] );
				} elseif ( 0 === $view['leak_count'] ) {
					$ccc_parts[] = __( 'All clear', 'correct-cookie-consent' );
				}
				if ( $view['leak_count'] > 0 ) {
					/* translators: %d: number of cookies set before consent. */
					$ccc_parts[] = sprintf( _n( '%d set before consent', '%d set before consent', $view['leak_count'], 'correct-cookie-consent' ), $view['leak_count'] );
				}
				/* translators: %d: number of declared cookies, storage items and services. */
				$ccc_parts[] = sprintf( _n( '%d declared', '%d declared', $view['declared'], 'correct-cookie-consent' ), $view['declared'] );
				if ( $view['blocked'] ) {
					/* translators: %s: list of service names. */
					$ccc_parts[] = sprintf( __( 'waiting for consent: %s', 'correct-cookie-consent' ), implode( ', ', $view['blocked'] ) );
				}
				echo '<strong>' . esc_html( array_shift( $ccc_parts ) ) . '</strong>';
				echo esc_html( $ccc_parts ? ' · ' . implode( ' · ', $ccc_parts ) : '' );
				?>
			</p>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( $view['decisions'] ) : ?>
		<h2><?php esc_html_e( 'Needs your decision', 'correct-cookie-consent' ); ?></h2>
		<?php
		foreach ( $view['decisions'] as $ccc_card ) :
			$ccc_row = $ccc_card['row'];
			?>
			<div class="card ccc-card ccc-decision">
				<h3><?php echo esc_html( $ccc_row['name'] ); ?> <span class="ccc-type"><?php echo esc_html( 'domain' === $ccc_row['type'] ? __( 'External service', 'correct-cookie-consent' ) : ( 'storage' === $ccc_row['type'] ? __( 'Storage', 'correct-cookie-consent' ) : __( 'Cookie', 'correct-cookie-consent' ) ) ); ?></span></h3>
				<p><?php echo esc_html( $ccc_card['text'] ); ?></p>
				<form method="post" action="<?php echo esc_url( $ccc_action ); ?>" class="ccc-choices">
					<input type="hidden" name="action" value="correct_cookie_consent_save_item">
					<input type="hidden" name="id" value="<?php echo esc_attr( (string) $ccc_row['id'] ); ?>">
					<?php wp_nonce_field( 'correct_cookie_consent_save_item', '_wpnonce', true ); ?>
					<?php foreach ( array( 'necessary', 'preferences', 'statistics', 'marketing' ) as $ccc_cat ) : ?>
						<button type="submit" class="button" name="category" value="<?php echo esc_attr( $ccc_cat ); ?>"><?php echo esc_html( Texts::category_label( $ccc_cat ) ); ?></button>
					<?php endforeach; ?>
				</form>
			</div>
		<?php endforeach; ?>
	<?php endif; ?>

	<?php if ( $view['leak_rows'] ) : ?>
		<h2><?php esc_html_e( 'Set before consent', 'correct-cookie-consent' ); ?></h2>
		<?php foreach ( $view['leak_rows'] as $ccc_card ) : ?>
			<div class="card ccc-card ccc-leak-card">
				<h3><span class="dashicons dashicons-warning ccc-leak" aria-hidden="true"></span> <?php echo esc_html( $ccc_card['row']['name'] ); ?></h3>
				<p><?php echo esc_html( $ccc_card['text'] ); ?></p>
			</div>
		<?php endforeach; ?>
	<?php endif; ?>

	<?php if ( $view['groups'] ) : ?>
		<h2><?php esc_html_e( 'Cookies and services', 'correct-cookie-consent' ); ?></h2>
		<table class="widefat ccc-items">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Name', 'correct-cookie-consent' ); ?></th>
					<th><?php esc_html_e( 'Provider', 'correct-cookie-consent' ); ?></th>
					<th><?php esc_html_e( 'Duration', 'correct-cookie-consent' ); ?></th>
					<th><span class="screen-reader-text"><?php esc_html_e( 'Edit', 'correct-cookie-consent' ); ?></span></th>
				</tr>
			</thead>
			<?php foreach ( $view['groups'] as $ccc_cat => $ccc_rows ) : ?>
			<tbody>
				<tr class="ccc-group-row"><th colspan="4" scope="rowgroup"><?php echo esc_html( Texts::category_label( $ccc_cat ) . ' · ' . Texts::category_count( count( $ccc_rows ) ) ); ?></th></tr>
				<?php
				foreach ( $ccc_rows as $ccc_row ) :
					$ccc_form    = 'ccc-item-' . (int) $ccc_row['id'];
					$ccc_purpose = is_array( $ccc_row['purpose_override'] ) ? $ccc_row['purpose_override'] : array();
					$ccc_type    = Texts::type_label( (string) $ccc_row['type'] );
					?>
				<tr>
					<td>
						<strong><?php echo esc_html( $ccc_row['name'] ); ?></strong>
						<?php if ( '' !== $ccc_type ) : ?>
							<span class="ccc-type"><?php echo esc_html( $ccc_type ); ?></span>
						<?php endif; ?>
					</td>
					<td><?php echo esc_html( $ccc_row['provider'] ); ?></td>
					<td><?php echo esc_html( 'domain' === $ccc_row['type'] ? '' : Duration::label( Duration::decode( $ccc_row['duration'] ) ) ); ?></td>
					<td>
						<details class="ccc-edit">
							<summary><?php esc_html_e( 'Edit', 'correct-cookie-consent' ); ?></summary>
							<form id="<?php echo esc_attr( $ccc_form ); ?>" method="post" action="<?php echo esc_url( $ccc_action ); ?>">
								<input type="hidden" name="action" value="correct_cookie_consent_save_item">
								<input type="hidden" name="id" value="<?php echo esc_attr( (string) $ccc_row['id'] ); ?>">
								<?php wp_nonce_field( 'correct_cookie_consent_save_item', '_wpnonce', true ); ?>
								<p><label><?php esc_html_e( 'Category', 'correct-cookie-consent' ); ?><br><?php $ccc_form_cat( 'category', (string) $ccc_row['category'] ); ?></label></p>
								<?php if ( 'domain' !== $ccc_row['type'] ) : ?>
									<p><label><?php esc_html_e( 'Purpose (Swedish)', 'correct-cookie-consent' ); ?><br>
										<textarea name="purpose_sv" rows="2" class="large-text"><?php echo esc_textarea( isset( $ccc_purpose['sv'] ) ? $ccc_purpose['sv'] : '' ); ?></textarea></label></p>
									<p><label><?php esc_html_e( 'Purpose (English)', 'correct-cookie-consent' ); ?><br>
										<textarea name="purpose_en" rows="2" class="large-text"><?php echo esc_textarea( isset( $ccc_purpose['en'] ) ? $ccc_purpose['en'] : '' ); ?></textarea></label></p>
									<p class="description"><?php esc_html_e( 'Leave both empty to use the standard description.', 'correct-cookie-consent' ); ?></p>
								<?php endif; ?>
								<p><button type="submit" class="button button-primary"><?php esc_html_e( 'Save', 'correct-cookie-consent' ); ?></button></p>
							</form>
							<?php if ( 'manual' === $ccc_row['source'] ) : ?>
								<form method="post" action="<?php echo esc_url( $ccc_action ); ?>">
									<input type="hidden" name="action" value="correct_cookie_consent_delete_item">
									<input type="hidden" name="id" value="<?php echo esc_attr( (string) $ccc_row['id'] ); ?>">
									<?php wp_nonce_field( 'correct_cookie_consent_delete_item', '_wpnonce', true ); ?>
									<button type="submit" class="button-link button-link-delete"><?php esc_html_e( 'Delete', 'correct-cookie-consent' ); ?></button>
								</form>
							<?php endif; ?>
						</details>
					</td>
				</tr>
				<?php endforeach; ?>
			</tbody>
			<?php endforeach; ?>
		</table>
	<?php endif; ?>
</div>
