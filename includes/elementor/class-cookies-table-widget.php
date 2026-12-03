<?php
/**
 * Elementor widget: cookie table.
 *
 * @package CorrectCookieConsent
 */

namespace CorrectCookieConsent\Elementor;

use CorrectCookieConsent\Declaration;

defined( 'ABSPATH' ) || exit;

/**
 * Renders only the cookie declaration table.
 */
class Cookies_Table_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget name.
	 */
	public function get_name() {
		return 'ccc-cookies-table';
	}

	/**
	 * Widget title.
	 */
	public function get_title() {
		return esc_html__( 'Cookie table', 'correct-cookie-consent' );
	}

	/**
	 * Widget icon.
	 */
	public function get_icon() {
		return 'eicon-table';
	}

	/**
	 * Panel categories.
	 */
	public function get_categories() {
		return array( 'correct-cookie-consent' );
	}

	/**
	 * Search keywords.
	 */
	public function get_keywords() {
		return array( 'cookie', 'cookies', 'table', 'declaration' );
	}

	/**
	 * Controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Table', 'correct-cookie-consent' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);
		$this->add_control(
			'show_settings_link',
			array(
				'label'        => esc_html__( 'Show settings link', 'correct-cookie-consent' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'correct-cookie-consent' ),
				'label_off'    => esc_html__( 'Hide', 'correct-cookie-consent' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Style', 'correct-cookie-consent' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Heading typography', 'correct-cookie-consent' ),
				'selector' => '{{WRAPPER}} .ccc-decl h2, {{WRAPPER}} .ccc-group-title',
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'body_typography',
				'label'    => esc_html__( 'Body typography', 'correct-cookie-consent' ),
				'selector' => '{{WRAPPER}} .ccc-decl p, {{WRAPPER}} .ccc-table td',
			)
		);
		$this->add_control(
			'text_color',
			array(
				'label'     => esc_html__( 'Text colour', 'correct-cookie-consent' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .ccc-decl p, {{WRAPPER}} .ccc-table td' => 'color: {{VALUE}};' ),
			)
		);
		Integration::add_table_style_controls( $this );
		$this->end_controls_section();
	}

	/**
	 * Output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		echo Declaration::render_table( array( 'settings_link' => isset( $settings['show_settings_link'] ) && 'yes' === $settings['show_settings_link'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Declaration returns already-escaped HTML.
	}
}
