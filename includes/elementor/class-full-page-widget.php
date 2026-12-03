<?php
/**
 * Elementor widget: full cookie policy page.
 *
 * @package CorrectCookieConsent
 */

namespace CorrectCookieConsent\Elementor;

use CorrectCookieConsent\Declaration;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the complete cookie declaration.
 */
class Full_Page_Widget extends \Elementor\Widget_Base {

	/**
	 * Section toggle control => declaration section key.
	 */
	const SECTIONS = array(
		'show_what'    => 'what',
		'show_how'     => 'how',
		'show_manage'  => 'manage',
		'show_legal'   => 'legal',
		'show_rights'  => 'rights',
		'show_consent' => 'consent',
	);

	/**
	 * Widget name.
	 */
	public function get_name() {
		return 'ccc-full-page';
	}

	/**
	 * Widget title.
	 */
	public function get_title() {
		return esc_html__( 'Cookie policy (full page)', 'correct-cookie-consent' );
	}

	/**
	 * Widget icon.
	 */
	public function get_icon() {
		return 'eicon-lock-user';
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
		return array( 'cookie', 'cookies', 'consent', 'gdpr', 'policy' );
	}

	/**
	 * Controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Sections', 'correct-cookie-consent' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);
		$labels = array(
			'show_what'    => esc_html__( 'What are cookies', 'correct-cookie-consent' ),
			'show_how'     => esc_html__( 'How we use cookies', 'correct-cookie-consent' ),
			'show_manage'  => esc_html__( 'Managing cookies', 'correct-cookie-consent' ),
			'show_legal'   => esc_html__( 'Legal basis', 'correct-cookie-consent' ),
			'show_rights'  => esc_html__( 'Your rights', 'correct-cookie-consent' ),
			'show_consent' => esc_html__( 'Your consent', 'correct-cookie-consent' ),
		);
		foreach ( $labels as $id => $label ) {
			$this->add_control(
				$id,
				array(
					'label'        => $label,
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Show', 'correct-cookie-consent' ),
					'label_off'    => esc_html__( 'Hide', 'correct-cookie-consent' ),
					'return_value' => 'yes',
					'default'      => 'yes',
				)
			);
		}
		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Style', 'correct-cookie-consent' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);
		$headings = '{{WRAPPER}} .ccc-decl h2, {{WRAPPER}} .ccc-group-title';
		$body     = '{{WRAPPER}} .ccc-decl p, {{WRAPPER}} .ccc-table td';

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Heading typography', 'correct-cookie-consent' ),
				'selector' => $headings,
			)
		);
		$this->add_control(
			'heading_color',
			array(
				'label'     => esc_html__( 'Heading colour', 'correct-cookie-consent' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( $headings => 'color: {{VALUE}};' ),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'body_typography',
				'label'    => esc_html__( 'Body typography', 'correct-cookie-consent' ),
				'selector' => $body,
			)
		);
		$this->add_control(
			'text_color',
			array(
				'label'     => esc_html__( 'Text colour', 'correct-cookie-consent' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( $body => 'color: {{VALUE}};' ),
			)
		);
		Integration::add_table_style_controls( $this );
		$this->add_responsive_control(
			'section_gap',
			array(
				'label'      => esc_html__( 'Section gap', 'correct-cookie-consent' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 120,
					),
					'em' => array(
						'min' => 0,
						'max' => 8,
					),
				),
				'selectors'  => array( '{{WRAPPER}} .ccc-decl' => '--ccc-gap: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();
	}

	/**
	 * Output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$sections = array();
		foreach ( self::SECTIONS as $control => $key ) {
			$sections[ $key ] = isset( $settings[ $control ] ) && 'yes' === $settings[ $control ];
		}
		echo Declaration::render_full_page( array( 'sections' => $sections ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Declaration returns already-escaped HTML.
	}
}
