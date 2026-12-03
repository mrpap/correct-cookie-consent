<?php
/**
 * Cookie table only.
 *
 * @package CorrectCookieConsent
 *
 * @var array $ccc_data Prepared by Declaration::render_table().
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Included from Declaration, so these are locals.
?>
<div class="ccc-decl" data-no-translation style="<?php echo esc_attr( $ccc_data['style'] ); ?>">
<?php echo $ccc_data['table_html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by templates/cookies-table-inner.php, which escapes every value. ?>
</div>
