<?php
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Brands extends Moblshoo_Widget {
	public function get_name() { return 'ms-brands'; }
	public function get_title() { return 'لوگوی برندها'; }
	public function get_icon() { return 'eicon-logo'; }

	protected function register_controls() {
		$this->section( 'content', 'برندها' );
		$r = new Repeater();
		$this->rep_text( $r, 'name', 'نام' );
		$this->rep_media( $r, 'logo', 'لوگو (خاکستری)' );
		$this->rep_media( $r, 'hover', 'لوگو رنگی (هاور)' );
		$this->rep_link( $r );
		$r->add_control( 'size', array( 'label' => 'اندازه لوگو (px)', 'type' => 'number', 'min' => 40, 'max' => 160 ) );
		$items = array();
		$list  = array( 'بانک شهر' => array( 'shahr-gray', 'shahr' ), 'کارگزاری مفید' => array( 'mofid-gray', 'mofid' ), 'نیلپر' => array( 'nilper-gray', 'nilper' ), 'کاریزما' => array( 'karizma', '' ), 'سام' => array( 'sam-gray', 'sam' ), 'وزارت کشور' => array( 'ministry-gray', 'ministry' ), 'بالینکو' => array( 'ballinco-gray', '' ) );
		foreach ( $list as $name => $files ) {
			$items[] = array( 'name' => $name, 'logo' => self::media_value( 'brand-' . $files[0] ), 'hover' => self::media_value( $files[1] ? 'brand-' . $files[1] : '' ), 'size' => array( 'karizma' => 90, 'sam-gray' => 96, 'ministry-gray' => 96 )[ $files[0] ] ?? '' );
		}
		$this->repeater_field( 'items', 'برندها', $r, $items, '{{{ name }}}' );
		$this->end_controls_section();
		$this->color_controls( array( 'card' => 'پس‌زمینه' ) );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<ul class="ms ms-brands">';
		foreach ( $s['items'] as $item ) {
			$hover = ! empty( $item['hover']['url'] );
			$size = absint( $item['size'] ?? 0 );
			echo $size ? '<li style="--ms-logo:' . $size . 'px">' : '<li>';
			$tag = $this->open_link( $item['link'] ?? array(), 'ms-brand' . ( $hover ? ' has-hover' : '' ) );
			$this->image( $item['logo'] ?? array(), $item['name'] ?? '', 'ms-brand__base' );
			if ( $hover ) {
				$this->image( $item['hover'], '', 'ms-brand__hover' );
			}
			echo "</$tag></li>";
		}
		echo '</ul>';
	}
}
