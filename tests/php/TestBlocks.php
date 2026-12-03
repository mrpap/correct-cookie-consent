<?php
/**
 * Gutenberg block tests.
 *
 * @package CorrectCookieConsent
 */

use CorrectCookieConsent\Settings;

/**
 * Verifies block registration and server-side rendering.
 */
class TestBlocks extends WP_UnitTestCase {

	/**
	 * Fixed settings.
	 */
	public function set_up() {
		parent::set_up();
		update_option( Settings::OPTION, array() );
		Settings::set( 'company_name', 'Acme AB' );
	}

	/**
	 * Both blocks are registered with their editor script.
	 */
	public function test_blocks_registered() {
		$registry = WP_Block_Type_Registry::get_instance();
		$this->assertTrue( $registry->is_registered( 'correct-cookie-consent/full-page' ) );
		$this->assertTrue( $registry->is_registered( 'correct-cookie-consent/cookies-table' ) );
		$this->assertTrue( wp_script_is( 'correct-cookie-consent-blocks', 'registered' ) );
		$block = $registry->get_registered( 'correct-cookie-consent/full-page' );
		$this->assertSame( array( 'correct-cookie-consent-blocks' ), $block->editor_script_handles );
	}

	/**
	 * Toggles hide sections.
	 */
	public function test_full_page_block_render_respects_toggles() {
		$all = render_block(
			array(
				'blockName'    => 'correct-cookie-consent/full-page',
				'attrs'        => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			)
		);
		$this->assertStringContainsString( 'ccc-section-legal', $all );
		$this->assertStringContainsString( 'ccc-section-what', $all );

		$some = render_block(
			array(
				'blockName'    => 'correct-cookie-consent/full-page',
				'attrs'        => array( 'showLegal' => false ),
				'innerHTML'    => '',
				'innerContent' => array(),
			)
		);
		$this->assertStringNotContainsString( 'ccc-section-legal', $some );
		$this->assertStringContainsString( 'ccc-section-what', $some );
		$this->assertStringContainsString( 'wp-block-correct-cookie-consent-full-page', $some );
	}

	/**
	 * A string "false" attribute counts as false.
	 */
	public function test_string_false_attribute_hides_section() {
		$html = render_block(
			array(
				'blockName'    => 'correct-cookie-consent/full-page',
				'attrs'        => array( 'showLegal' => 'false' ),
				'innerHTML'    => '',
				'innerContent' => array(),
			)
		);
		$this->assertStringNotContainsString( 'ccc-section-legal', $html );
	}

	/**
	 * Table block renders the table and optional settings link.
	 */
	public function test_table_block_render() {
		$block = array(
			'blockName'    => 'correct-cookie-consent/cookies-table',
			'attrs'        => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		);
		$html  = render_block( $block );
		$this->assertStringContainsString( 'wp-block-correct-cookie-consent-cookies-table', $html );
		$this->assertStringContainsString( 'ccc-decl', $html );
		$this->assertStringNotContainsString( 'ccc-open-settings', $html );

		$block['attrs'] = array( 'showSettingsLink' => true );
		$this->assertStringContainsString( 'ccc-open-settings', render_block( $block ) );
	}
}
