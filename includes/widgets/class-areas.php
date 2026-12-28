<?php
/**
 * Neighbourhoods by district, as tabs. Every district is in the page (readable by search engines and
 * without JavaScript); the script only shows one at a time.
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class Moblshoo_Areas extends Moblshoo_Widget {
	public function get_name() { return 'ms-areas'; }
	public function get_title() { return 'محله‌ها (زبانه‌ای)'; }
	public function get_icon() { return 'eicon-tabs'; }

	protected function register_controls() {
		$this->section( 'content', 'مناطق' );
		$r = new Repeater();
		$this->rep_text( $r, 'name', 'نام منطقه' );
		$this->rep_text( $r, 'hoods', 'محله‌ها (هر خط یک محله؛ «نام | نشانی» برای پیوند)', Controls_Manager::TEXTAREA );
		$this->repeater_field( 'items', 'مناطق', $r, array( array( 'name' => 'مرکز تهران', 'hoods' => "یوسف آباد\nامیرآباد" ) ), '{{{ name }}}' );
		$this->end_controls_section();
		$this->color_controls( array( 'line' => 'خط دور', 'brand' => 'رنگ هاور و انتخاب', 'muted' => 'زبانه‌ها' ) );
		$this->type_controls( array( 'ms-areas__tab' => 'زبانه', 'ms-areas__card' => 'محله' ) );
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = 'ms-areas-' . $this->get_id();
		echo '<div class="ms ms-areas"><div class="ms-areas__tabs" role="tablist">';
		foreach ( $s['items'] as $i => $item ) {
			printf( '<button type="button" class="ms-areas__tab" role="tab" id="%1$s-t%2$d" aria-controls="%1$s-p%2$d" aria-selected="%3$s">%4$s</button>', esc_attr( $id ), (int) $i, 0 === $i ? 'true' : 'false', esc_html( $item['name'] ?? '' ) );
		}
		echo '</div>';
		foreach ( $s['items'] as $i => $item ) {
			printf( '<div class="ms-areas__panel" role="tabpanel" id="%1$s-p%2$d" aria-labelledby="%1$s-t%2$d"><ul>', esc_attr( $id ), (int) $i );
			foreach ( array_filter( array_map( 'trim', explode( "\n", (string) ( $item['hoods'] ?? '' ) ) ) ) as $line ) {
				$part = array_map( 'trim', explode( '|', $line, 2 ) );
				$tag  = isset( $part[1] ) ? 'a' : 'span';
				echo '<li><' . $tag . ' class="ms-areas__card"' . ( isset( $part[1] ) ? ' href="' . esc_url( $part[1] ) . '"' : '' ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
				echo '<span class="ms-ico">' . $this->svg( 'pin-home' ) . '</span>' . esc_html( $part[0] ) . '</' . $tag . '></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul></div>';
		}
		echo '</div>';
	}
}
