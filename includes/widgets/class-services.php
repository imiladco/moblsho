<?php
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Services extends Moblshoo_Widget {
	public function get_name() { return 'ms-services'; }
	public function get_title() { return 'کارت‌های خدمات'; }
	public function get_icon() { return 'eicon-posts-grid'; }

	protected function register_controls() {
		$this->section( 'content', 'خدمات' );
		$r = new Repeater();
		$this->icon_field( $r, 'icon', 'تصویر', 'svc-sofa' );
		$this->rep_text( $r, 'title', 'عنوان' );
		$this->rep_text( $r, 'text', 'توضیح', Controls_Manager::TEXTAREA );
		$this->rep_link( $r );
		$this->repeater_field(
			'items',
			'خدمات',
			$r,
			array(
				array( 'icon' => 'svc-sofa', 'title' => 'شست‌وشوی مبل و صندلی', 'text' => 'شست‌وشوی تخصصی و لکه‌زدایی در محل، بدون نیاز به جابه‌جایی', 'link' => array( 'url' => '/' . rawurlencode( 'مبل-شویی-با-دستگاه-در-محل-تهران' ) . '/' ) ),
				array( 'icon' => 'svc-rug', 'title' => 'فرش و موکت‌شویی', 'text' => 'پاک‌سازی عمیق فرش‌های ماشینی، دستباف و موکت', 'link' => array( 'url' => '/' . rawurlencode( 'شستشوی-فرش-در-محل' ) . '/' ) ),
				array( 'icon' => 'svc-office', 'title' => 'خدمات اداری و سازمانی', 'text' => 'شست‌وشوی تخصصی محیط‌های کاری با تعرفه ویژه سازمان‌ها', 'link' => array( 'url' => '/' . rawurlencode( 'شستشوی-صندلی-اداری-و-رستوران' ) . '/' ) ),
				array( 'icon' => 'svc-visit', 'title' => 'بازدید و مشاوره رایگان', 'text' => 'بررسی نیازهای شما و انتخاب مناسب‌ترین روش شست‌وشو', 'link' => array( 'url' => '/' . rawurlencode( 'در-خواست-بازدید' ) . '/' ) ),
			),
			'{{{ title }}}'
		);
		$this->end_controls_section();
		$this->color_controls( array( 'hover' => 'رنگ هاور', 'title' => 'عنوان', 'muted' => 'توضیح' ) );
		$this->type_controls( array( 'ms-service__title' => 'عنوان', 'ms-service__text' => 'توضیح' ) );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<ul class="ms ms-services">';
		foreach ( $s['items'] as $item ) {
			echo '<li>';
			$tag = $this->open_link( $item['link'] ?? array(), 'ms-service' );
			echo '<span class="ms-ico ms-service__arrow">' . $this->svg( 'arrow-corner' ) . '</span>';
			$this->icon( $item, 'icon', 'ms-ico ms-service__art' );
			echo '<span class="ms-service__title">' . esc_html( $item['title'] ?? '' ) . '</span>';
			echo '<span class="ms-service__text">' . esc_html( $item['text'] ?? '' ) . '</span>';
			echo "</$tag></li>";
		}
		echo '</ul>';
	}
}
