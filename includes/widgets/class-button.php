<?php
/**
 * A link button with an icon: one element in the editor, which the atomic button (text only) cannot do.
 * All looks are Elementor style controls, so nothing about it is fixed in code.
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;

class Moblshoo_Button extends \Elementor\Widget_Base {
	public function get_name() { return 'ms-button'; }
	public function get_title() { return 'دکمه مبل شو'; }
	public function get_icon() { return 'eicon-button'; }
	public function get_categories() { return array( 'moblshoo' ); }
	public function get_keywords() { return array( 'button', 'دکمه', 'آیکون' ); }
	public function get_style_depends() { return array( 'moblshoo' ); }
	public function get_script_depends() { return array( 'moblshoo' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => 'دکمه' ) );
		$this->add_control( 'text', array( 'label' => 'متن', 'type' => Controls_Manager::TEXT, 'default' => 'سفارش آنلاین', 'dynamic' => array( 'active' => true ) ) );
		$this->add_control( 'link', array( 'label' => 'پیوند', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '#' ), 'dynamic' => array( 'active' => true ) ) );
		$this->add_control( 'icon', array( 'label' => 'آیکون', 'type' => Controls_Manager::ICONS ) );
		$this->add_control(
			'icon_side',
			array(
				'label'   => 'جای آیکون',
				'type'    => Controls_Manager::SELECT,
				'default' => 'start',
				'options' => array( 'start' => 'قبل از متن', 'end' => 'بعد از متن' ),
			)
		);
		$this->add_control( 'aria_label', array( 'label' => 'نام برای صفحه‌خوان', 'type' => Controls_Manager::TEXT, 'description' => 'برای دکمه‌ی فقط آیکون (متن خالی) لازم است.' ) );
		$this->add_control( 'css_id', array( 'label' => 'شناسه (ID) برای ردیابی کلیک', 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'hover_animation', array( 'label' => 'انیمیشن هاور', 'type' => Controls_Manager::HOVER_ANIMATION ) );
		$this->end_controls_section();

		$button = '{{WRAPPER}} .ms-button';
		$this->start_controls_section( 'look', array( 'label' => 'ظاهر', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'typography', 'selector' => $button ) );
		$this->add_responsive_control( 'icon_size', array( 'label' => 'اندازه آیکون', 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 8, 'max' => 64 ) ), 'selectors' => array( $button . ' svg' => 'width:{{SIZE}}{{UNIT}};', $button . ' i' => 'font-size:{{SIZE}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'icon_gap', array( 'label' => 'فاصله آیکون', 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 40 ) ), 'selectors' => array( $button => 'gap:{{SIZE}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'height', array( 'label' => 'ارتفاع', 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 24, 'max' => 100 ) ), 'selectors' => array( $button => 'min-height:{{SIZE}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'padding', array( 'label' => 'فاصله داخلی', 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', 'em' ), 'selectors' => array( $button => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'radius', array( 'label' => 'گردی گوشه', 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', '%' ), 'selectors' => array( $button => 'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );

		foreach ( array( '' => 'عادی', '_hover' => 'هاور' ) as $state => $label ) {
			$target = $button . ( $state ? ':hover' : '' );
			$this->add_control( 'heading' . $state, array( 'label' => $label, 'type' => Controls_Manager::HEADING, 'separator' => 'before' ) );
			$this->add_responsive_control( 'color' . $state, array( 'label' => 'رنگ متن', 'type' => Controls_Manager::COLOR, 'selectors' => array( $target => 'color:{{VALUE}};' ) ) );
			$this->add_control( 'icon_color' . $state, array( 'label' => 'رنگ آیکون', 'type' => Controls_Manager::COLOR, 'selectors' => array( $target . ' .ms-button__icon' => 'color:{{VALUE}};' ) ) );
			$this->add_responsive_control( 'background' . $state, array( 'label' => 'پس‌زمینه', 'type' => Controls_Manager::COLOR, 'selectors' => array( $target => 'background-color:{{VALUE}};' ) ) );
			$this->add_group_control( Group_Control_Box_Shadow::get_type(), array( 'name' => 'shadow' . $state, 'selector' => $target ) );
		}
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$this->add_render_attribute( 'button', 'class', array( 'ms-button', 'end' === $s['icon_side'] ? 'ms-button--end' : 'ms-button--start' ) );
		if ( ! empty( $s['link']['url'] ) ) {
			$this->add_link_attributes( 'button', $s['link'] );
		}
		if ( ! empty( $s['hover_animation'] ) ) {
			$this->add_render_attribute( 'button', 'class', 'elementor-animation-' . $s['hover_animation'] );
		}
		if ( ! empty( $s['css_id'] ) ) {
			$this->add_render_attribute( 'button', 'id', sanitize_html_class( $s['css_id'] ) );
		}
		if ( ! empty( $s['aria_label'] ) ) {
			$this->add_render_attribute( 'button', 'aria-label', $s['aria_label'] );
		}
		echo '<a ' . $this->get_render_attribute_string( 'button' ) . '>';
		if ( ! empty( $s['icon']['value'] ) ) {
			echo '<span class="ms-button__icon">';
			Icons_Manager::render_icon( $s['icon'], array( 'aria-hidden' => 'true' ) );
			echo '</span>';
		}
		echo ( '' !== (string) $s['text'] ? '<span>' . esc_html( $s['text'] ) . '</span>' : '' ) . '</a>';
	}
}
