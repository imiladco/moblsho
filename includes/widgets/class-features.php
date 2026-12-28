<?php
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Features extends Moblshoo_Widget {
	public function get_name() { return 'ms-features'; }
	public function get_title() { return 'کارت‌های مزیت'; }
	public function get_icon() { return 'eicon-info-box'; }

	protected function register_controls() {
		$this->section( 'content', 'کارت‌ها' );
		$this->add_control( 'variant', array( 'label' => 'مدل', 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => array( '' => 'کادردار (صفحه اصلی)', 'line' => 'خط زیرین', 'tile' => 'کاشی با تصویر', 'steps' => 'مراحل شماره‌دار', 'plain' => 'ساده بدون کادر', 'card' => 'کارت سفید', 'contact' => 'راه‌های تماس', 'pick' => 'انتخاب خدمت' ) ) );
		$r = new Repeater();
		$this->icon_field( $r, 'icon', 'آیکون', 'shield' );
		$this->rep_text( $r, 'kicker', 'برچسب' );
		$this->rep_text( $r, 'title', 'عنوان', Controls_Manager::TEXTAREA );
		$this->rep_text( $r, 'text', 'توضیح (کاشی و مراحل)', Controls_Manager::TEXTAREA );
		$this->rep_link( $r );
		$r->add_control( 'active', array( 'label' => 'برجسته (خط زیرین)', 'type' => Controls_Manager::SWITCHER ) );
		$this->repeater_field(
			'items',
			'کارت‌ها',
			$r,
			array(
				array( 'icon' => 'shield', 'kicker' => 'کیفیت تضمینی', 'title' => 'شست‌وشوی تخصصی با ضمانت بازگشت وجه' ),
				array( 'icon' => 'medal', 'kicker' => 'پرسنل متخصص', 'title' => 'نیروهای مجرب و آموزش‌دیده' ),
				array( 'icon' => 'bottle', 'kicker' => 'شوینده‌های ایمن', 'title' => 'پاکیزگی بدون آسیب به بافت و الیاف' ),
				array( 'icon' => 'van', 'kicker' => 'اعزام سریع و به‌موقع', 'title' => 'ارائه خدمات در محل و زمان انتخابی شما' ),
			),
			'{{{ title }}}'
		);
		$this->end_controls_section();
		$this->color_controls( array( 'line' => 'خط دور', 'brand' => 'رنگ هاور', 'muted' => 'برچسب', 'title' => 'عنوان' ) );
		$this->type_controls( array( 'ms-feature__title' => 'عنوان', 'ms-feature__kicker' => 'برچسب' ) );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$variant = $s['variant'] ?? '';
		$list    = 'steps' === $variant ? 'ol' : 'ul';
		echo '<' . $list . ' class="ms ms-features' . ( $variant ? ' ms-features--' . esc_attr( $variant ) : '' ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput
		foreach ( $s['items'] as $item ) {
			echo '<li class="ms-feature' . ( 'yes' === ( $item['active'] ?? '' ) ? ' is-active' : '' ) . '">';
			$tag = ! empty( $item['link']['url'] ) ? $this->open_link( $item['link'], 'ms-feature__link' ) : '';
			$this->icon( $item, 'icon', 'ms-ico ms-feature__icon' );
			if ( ! empty( $item['kicker'] ) ) {
				echo '<span class="ms-feature__kicker">' . esc_html( $item['kicker'] ) . '</span>';
			}
			echo '<h3 class="ms-feature__title">' . esc_html( $item['title'] ?? '' ) . '</h3>';
			if ( ! empty( $item['text'] ) ) {
				echo '<p class="ms-feature__text">' . esc_html( $item['text'] ) . '</p>';
			}
			if ( $tag ) {
				echo "</$tag>"; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</li>';
		}
		echo '</' . $list . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
