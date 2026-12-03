<?php
/**
 * Declaration heading and tables.
 *
 * @package CorrectCookieConsent
 *
 * @var array $ccc_data Prepared by Declaration::table_html().
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Included from Declaration, so these are locals.

$ccc_texts = $ccc_data['texts'];
?>
<div class="ccc-declaration">
	<h2 class="ccc-decl-title"><?php echo esc_html( $ccc_texts['title'] ); ?></h2>
	<?php if ( '' !== $ccc_data['updated'] ) : ?>
		<p class="ccc-updated"><?php echo esc_html( $ccc_data['updated'] ); ?></p>
	<?php endif; ?>
	<?php foreach ( $ccc_data['groups'] as $ccc_group ) : ?>
		<h3 class="ccc-group-title"><?php echo esc_html( $ccc_group['label'] ); ?> <span class="ccc-group-count"><?php echo esc_html( \CorrectCookieConsent\Texts::category_count( $ccc_group['count'] ) ); ?></span></h3>
		<p class="ccc-group-desc"><?php echo esc_html( $ccc_group['description'] ); ?></p>
		<table class="ccc-table">
			<thead>
				<tr>
					<th scope="col"><?php echo esc_html( $ccc_texts['name'] ); ?></th>
					<th scope="col"><?php echo esc_html( $ccc_texts['provider'] ); ?></th>
					<th scope="col"><?php echo esc_html( $ccc_texts['purpose'] ); ?></th>
					<th scope="col"><?php echo esc_html( $ccc_texts['duration'] ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $ccc_group['rows'] as $ccc_row ) : ?>
				<tr>
					<td data-label="<?php echo esc_attr( $ccc_texts['name'] ); ?>"><code><?php echo esc_html( $ccc_row['name'] ); ?></code><?php $ccc_type = \CorrectCookieConsent\Texts::type_label( isset( $ccc_row['type'] ) ? $ccc_row['type'] : 'cookie' ); ?><?php echo '' !== $ccc_type ? ' <span class="ccc-type">' . esc_html( $ccc_type ) . '</span>' : ''; ?></td>
					<td data-label="<?php echo esc_attr( $ccc_texts['provider'] ); ?>"><?php echo esc_html( $ccc_row['provider'] ); ?></td>
					<td data-label="<?php echo esc_attr( $ccc_texts['purpose'] ); ?>"><?php echo esc_html( $ccc_row['purpose'] ); ?></td>
					<td data-label="<?php echo esc_attr( $ccc_texts['duration'] ); ?>"><?php echo esc_html( $ccc_row['duration'] ); ?></td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endforeach; ?>
	<?php if ( '' !== $ccc_data['settings_link'] ) : ?>
		<p class="ccc-settings-link"><a href="#cookie-settings" class="ccc-open-settings"><?php echo esc_html( $ccc_data['settings_link'] ); ?></a></p>
	<?php endif; ?>
</div>
