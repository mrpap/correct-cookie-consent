<?php
/**
 * Banner, preferences modal and settings button. Hidden until consent.js reveals them.
 *
 * @package CorrectCookieConsent
 *
 * @var array $ccc_data Prepared by Banner::render().
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Included from Banner::render(), so these are locals.

$ccc_texts = $ccc_data['texts'];
?>
<div id="ccc-root" class="ccc-root ccc-layout-<?php echo esc_attr( $ccc_data['layout'] ); ?>" data-no-translation style="<?php echo esc_attr( $ccc_data['style'] ); ?>">
<div id="ccc-banner" class="ccc-banner" role="region" aria-label="<?php echo esc_attr( $ccc_texts['title'] ); ?>" hidden>
	<div class="ccc-card">
		<div class="ccc-banner-body">
			<div class="ccc-banner-text">
				<h2 class="ccc-title"><?php echo esc_html( $ccc_texts['title'] ); ?></h2>
				<p class="ccc-text"><?php echo $ccc_data['policy_html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped parts, then wp_kses. ?></p>
			</div>
			<div class="ccc-actions">
				<?php if ( $ccc_data['some_used'] ) : ?>
				<div class="ccc-actions-row">
					<button type="button" class="ccc-btn ccc-btn-primary" data-ccc-action="accept-all"><?php echo esc_html( $ccc_texts['accept_all'] ); ?></button>
					<button type="button" class="ccc-btn ccc-btn-primary" data-ccc-action="reject-all"><?php echo esc_html( $ccc_texts['reject_all'] ); ?></button>
				</div>
				<button type="button" class="ccc-btn ccc-btn-outline" data-ccc-action="customize"><?php echo esc_html( $ccc_texts['customize'] ); ?></button>
				<?php else : ?>
				<button type="button" class="ccc-btn ccc-btn-primary" data-ccc-action="accept-all"><?php echo esc_html( $ccc_texts['ok'] ); ?></button>
				<button type="button" class="ccc-btn ccc-btn-outline" data-ccc-action="customize"><?php echo esc_html( $ccc_texts['details'] ); ?></button>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
<div id="ccc-modal" class="ccc-modal" role="dialog" aria-modal="true" aria-labelledby="ccc-modal-title" hidden>
	<div class="ccc-dialog">
		<div class="ccc-modal-head">
			<h2 id="ccc-modal-title" class="ccc-title"><?php echo esc_html( $ccc_texts['modal_title'] ); ?></h2>
			<button type="button" class="ccc-close" data-ccc-action="close" aria-label="<?php echo esc_attr( $ccc_texts['close'] ); ?>"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
		</div>
		<p class="ccc-intro"><?php echo esc_html( $ccc_data['modal_intro'] ); ?></p>
		<div class="ccc-cats">
			<?php foreach ( $ccc_data['rows'] as $ccc_row ) : ?>
				<?php
				$ccc_id    = 'ccc-cat-' . $ccc_row['key'];
				$ccc_class = $ccc_row['locked'] ? ' ccc-cat-locked' : ( $ccc_row['used'] ? '' : ' ccc-cat-unused' );
				$ccc_state = $ccc_row['locked'] ? ' checked disabled' : ( $ccc_row['used'] ? '' : ' disabled' );
				$ccc_pill  = '';
				if ( $ccc_row['locked'] ) {
					$ccc_pill = ' <span class="ccc-cat-pill">' . esc_html( $ccc_texts['always_on'] ) . '</span>';
				} elseif ( ! $ccc_row['used'] ) {
					$ccc_pill = ' <span class="ccc-cat-pill ccc-cat-pill-unused">' . esc_html( $ccc_texts['not_used'] ) . '</span>';
				}
				$ccc_note = $ccc_row['used'] ? '' : ' <span class="ccc-cat-note">' . esc_html( $ccc_texts['not_used_note'] ) . '</span>';
				?>
			<div class="ccc-cat<?php echo esc_attr( $ccc_class ); ?>">
				<div class="ccc-cat-text">
					<div class="ccc-cat-head"><label for="<?php echo esc_attr( $ccc_id ); ?>" class="ccc-cat-name"><?php echo esc_html( $ccc_row['label'] ); ?></label><?php echo $ccc_pill; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped text above. ?></div>
					<p id="<?php echo esc_attr( $ccc_id . '-desc' ); ?>" class="ccc-cat-desc"><?php echo esc_html( $ccc_row['description'] ) . $ccc_note; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Note built from escaped text above. ?></p>
					<?php if ( $ccc_row['items'] ) : ?>
					<details class="ccc-cat-items">
						<summary class="ccc-cat-summary"><?php echo esc_html( $ccc_row['summary'] ); ?></summary>
						<ul class="ccc-item-list">
							<?php foreach ( $ccc_row['items'] as $ccc_item ) : ?>
							<li class="ccc-item"><span class="ccc-item-name"><?php echo esc_html( $ccc_item['name'] ); ?></span><span class="ccc-item-provider"><?php echo esc_html( $ccc_item['provider'] ); ?></span><span class="ccc-item-detail"><?php echo esc_html( $ccc_item['detail'] ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</details>
					<?php endif; ?>
				</div>
				<span class="ccc-switch"><input type="checkbox" id="<?php echo esc_attr( $ccc_id ); ?>" class="ccc-switch-input" data-ccc-category="<?php echo esc_attr( $ccc_row['key'] ); ?>" aria-describedby="<?php echo esc_attr( $ccc_id . '-desc' ); ?>"<?php echo $ccc_state; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed attribute strings. ?>><span class="ccc-switch-track" aria-hidden="true"></span></span>
			</div>
			<?php endforeach; ?>
		</div>
		<div class="ccc-modal-actions">
			<?php if ( $ccc_data['some_used'] ) : ?>
			<button type="button" class="ccc-btn ccc-btn-outline" data-ccc-action="save"><?php echo esc_html( $ccc_texts['save'] ); ?></button>
			<button type="button" class="ccc-btn ccc-btn-primary" data-ccc-action="reject-all"><?php echo esc_html( $ccc_texts['reject_all'] ); ?></button>
			<button type="button" class="ccc-btn ccc-btn-primary" data-ccc-action="accept-all"><?php echo esc_html( $ccc_texts['accept_all'] ); ?></button>
			<?php else : ?>
			<button type="button" class="ccc-btn ccc-btn-primary" data-ccc-action="accept-all"><?php echo esc_html( $ccc_texts['ok'] ); ?></button>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php if ( $ccc_data['show_button'] ) : ?>
<button type="button" id="ccc-settings-button" class="ccc-settings-button ccc-pos-<?php echo esc_attr( $ccc_data['position'] ); ?>" aria-label="<?php echo esc_attr( $ccc_texts['settings_button'] ); ?>" hidden><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 12.3A9 9 0 1 1 11.7 3a3 3 0 0 0 3.8 3.8 3 3 0 0 0 3.7 3.7 3 3 0 0 0 1.8 1.8Z"/><circle cx="8.5" cy="10.5" r="1" fill="currentColor"/><circle cx="12" cy="15.5" r="1" fill="currentColor"/><circle cx="16" cy="13" r="1" fill="currentColor"/><circle cx="9" cy="16" r="0.6" fill="currentColor"/></svg></button>
<?php endif; ?>
</div>
