<?php
/**
 * Full cookie policy page.
 *
 * @package CorrectCookieConsent
 *
 * @var array $ccc_data Prepared by Declaration::render_full_page().
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Included from Declaration, so these are locals.

$ccc_show    = $ccc_data['show'];
$ccc_consent = $ccc_data['consent'];
?>
<div class="ccc-decl ccc-decl-full" data-no-translation style="<?php echo esc_attr( $ccc_data['style'] ); ?>">
<?php foreach ( array( 'what', 'how' ) as $ccc_key ) : ?>
	<?php if ( $ccc_show[ $ccc_key ] ) : ?>
	<section class="ccc-section ccc-section-<?php echo esc_attr( $ccc_key ); ?>">
		<h2 class="ccc-section-title"><?php echo esc_html( $ccc_data['sections'][ $ccc_key ]['title'] ); ?></h2>
		<p><?php echo $ccc_data['bodies'][ $ccc_key ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped, then wp_kses. ?></p>
	</section>
	<?php endif; ?>
<?php endforeach; ?>
	<section class="ccc-section ccc-section-declaration">
<?php echo $ccc_data['table_html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by templates/cookies-table-inner.php, which escapes every value. ?>
	</section>
<?php foreach ( array( 'manage', 'legal', 'rights' ) as $ccc_key ) : ?>
	<?php if ( $ccc_show[ $ccc_key ] ) : ?>
	<section class="ccc-section ccc-section-<?php echo esc_attr( $ccc_key ); ?>">
		<h2 class="ccc-section-title"><?php echo esc_html( $ccc_data['sections'][ $ccc_key ]['title'] ); ?></h2>
		<p><?php echo $ccc_data['bodies'][ $ccc_key ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped, then wp_kses. ?></p>
	</section>
	<?php endif; ?>
<?php endforeach; ?>
<?php if ( $ccc_show['consent'] ) : ?>
	<div class="ccc-consent-box" data-ccc-consent-status>
		<h2 class="ccc-section-title"><?php echo esc_html( $ccc_consent['title'] ); ?></h2>
		<p class="ccc-consent-text" data-ccc-consent-text></p>
		<div class="ccc-consent-actions">
			<button type="button" class="ccc-btn ccc-btn-outline wp-element-button" data-ccc-action="withdraw"><?php echo esc_html( $ccc_consent['withdraw'] ); ?></button>
			<button type="button" class="ccc-btn ccc-btn-primary wp-element-button" data-ccc-action="change"><?php echo esc_html( $ccc_consent['change'] ); ?></button>
		</div>
	</div>
<?php endif; ?>
</div>
