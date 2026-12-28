<?php
/**
 * Social links: pick the network, type only the handle or number (a full link also works).
 * Each link is named for screen readers; a network without an address is shown but is not a link.
 * Line icons other than Instagram, Facebook and WhatsApp follow Tabler Icons (MIT).
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Elementor\Repeater;

class Moblshoo_Social extends \Elementor\Widget_Base {
	/** key => name, profile address ({v} is the handle), icon paths ('' = a file in assets/svg) */
	const NETWORKS = array(
		'instagram' => array( 'اینستاگرام', 'https://instagram.com/{v}', '' ),
		'facebook' => array( 'فیسبوک', 'https://facebook.com/{v}', '' ),
		'whatsapp' => array( 'واتساپ', 'https://wa.me/{v}', '' ),
		'telegram' => array( 'تلگرام', 'https://t.me/{v}', '<path d="M15 10l-4 4l6 6l4-16l-18 7l4 2l2 6l3-4"/>' ),
		'x' => array( 'ایکس (توییتر)', 'https://x.com/{v}', '<path d="M4 4l11.733 16H20L8.267 4z"/><path d="M4 20l6.768-6.768m2.46-2.46L20 4"/>' ),
		'linkedin' => array( 'لینکدین', 'https://linkedin.com/in/{v}', '<path d="M8 11v5"/><path d="M8 8v.01"/><path d="M12 16v-5"/><path d="M16 16v-3a2 2 0 1 0-4 0"/><path d="M3 7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4z"/>' ),
		'youtube' => array( 'یوتیوب', 'https://youtube.com/@{v}', '<path d="M2 8a4 4 0 0 1 4-4h12a4 4 0 0 1 4 4v8a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><path d="M10 9l5 3l-5 3z"/>' ),
		'eitaa' => array( 'ایتا', 'https://eitaa.com/{v}', '<path d="M8 9h8"/><path d="M8 13h6"/><path d="M18 4a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3h-5l-5 3v-3H6a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h12z"/>' ),
		'bale' => array( 'بله', 'https://ble.ir/{v}', '<path d="M3 20l1.3-3.9C1.976 12.663 2.874 8.228 6.4 5.726c3.526-2.501 8.59-2.296 11.845.48c3.255 2.777 3.695 7.266 1.029 10.501C16.608 19.942 11.659 20.922 7.7 19L3 20"/><path d="M9 12l2 2l4-4"/>' ),
		'rubika' => array( 'روبیکا', 'https://rubika.ir/{v}', '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3"/><path d="M12 8l4 2.25v4.5L12 17l-4-2.25v-4.5z"/>' ),
		'aparat' => array( 'آپارات', 'https://aparat.com/{v}', '<path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0-18 0"/><path d="M10 9l5 3l-5 3z"/>' ),
		'phone' => array( 'تلفن', 'tel:{v}', '<path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>' ),
		'email' => array( 'ایمیل', 'mailto:{v}', '<path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/><path d="M3 7l9 6l9-6"/>' ),
	);

	public function get_name() { return 'ms-social'; }
	public function get_title() { return 'شبکه‌های اجتماعی مبل شو'; }
	public function get_icon() { return 'eicon-social-icons'; }
	public function get_categories() { return array( 'moblshoo' ); }
	public function get_keywords() { return array( 'social', 'شبکه', 'اینستاگرام', 'واتساپ' ); }
	public function get_style_depends() { return array( 'moblshoo' ); }
	public function get_script_depends() { return array( 'moblshoo' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => 'شبکه‌ها' ) );
		$item = new Repeater();
		$item->add_control( 'network', array( 'label' => 'شبکه', 'type' => Controls_Manager::SELECT, 'default' => 'instagram', 'options' => array_map( function ( $n ) { return $n[0]; }, self::NETWORKS ) ) );
		$item->add_control( 'value', array( 'label' => 'شناسه، شماره یا لینک کامل', 'type' => Controls_Manager::TEXT, 'label_block' => true, 'dynamic' => array( 'active' => true ) ) );
		$item->add_control( 'label', array( 'label' => 'نام دلخواه (صفحه‌خوان)', 'type' => Controls_Manager::TEXT ) );
		$item->add_control( 'icon', array( 'label' => 'آیکون دلخواه', 'type' => Controls_Manager::ICONS ) );
		$item->add_control( 'background', array( 'label' => 'پس‌زمینه‌ی همین مورد', 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} {{CURRENT_ITEM}} .ms-social__link' => 'background-color:{{VALUE}};' ) ) );
		$item->add_control( 'color', array( 'label' => 'رنگ آیکون همین مورد', 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} {{CURRENT_ITEM}} .ms-social__link' => 'color:{{VALUE}};' ) ) );
		$this->add_control(
			'items',
			array(
				'label'       => 'موارد',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $item->get_controls(),
				'title_field' => '{{{ network }}}',
				'default'     => array( array( 'network' => 'instagram' ), array( 'network' => 'facebook' ), array( 'network' => 'whatsapp' ) ),
			)
		);
		$this->add_control( 'new_tab', array( 'label' => 'باز شدن در برگه‌ی تازه', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'look', array( 'label' => 'ظاهر', 'tab' => Controls_Manager::TAB_STYLE ) );
		$slider = function ( $id, $label, $selector, $rules, $max ) {
			$this->add_responsive_control( $id, array( 'label' => $label, 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => $max ) ), 'selectors' => array( '{{WRAPPER}} ' . $selector => $rules ) ) );
		};
		$slider( 'box', 'اندازه‌ی کادر', '.ms-social__link', 'width:{{SIZE}}{{UNIT}};height:{{SIZE}}{{UNIT}};', 140 );
		$slider( 'icon_size', 'اندازه‌ی آیکون', '.ms-social__link svg', 'width:{{SIZE}}{{UNIT}};height:{{SIZE}}{{UNIT}};', 64 );
		$slider( 'gap', 'فاصله', '.ms-social', 'gap:{{SIZE}}{{UNIT}};', 60 );
		$slider( 'radius', 'گردی', '.ms-social__link', 'border-radius:{{SIZE}}{{UNIT}};', 70 );
		foreach ( array( '' => 'عادی', '_hover' => 'هاور' ) as $state => $title ) {
			$target = '{{WRAPPER}} .ms-social ' . ( $state ? '.ms-social__link:hover' : '.ms-social__link' );
			if ( ! $state ) {
				$target = '{{WRAPPER}} .ms-social__link';
			}
			$this->add_control( 'heading' . $state, array( 'label' => $title, 'type' => Controls_Manager::HEADING, 'separator' => 'before' ) );
			$this->add_control( 'icon_color' . $state, array( 'label' => 'رنگ آیکون', 'type' => Controls_Manager::COLOR, 'selectors' => array( $target => 'color:{{VALUE}};' ) ) );
			$this->add_control( 'box_color' . $state, array( 'label' => 'پس‌زمینه', 'type' => Controls_Manager::COLOR, 'selectors' => array( $target => 'background-color:{{VALUE}};' ) ) );
		}
		$this->end_controls_section();
	}

	/** Full address for a handle, number or link; '' when nothing was entered. */
	private static function address( $network, $value ) {
		$value = trim( (string) $value );
		if ( '' === $value || preg_match( '~^(https?:|tel:|mailto:|/)~i', $value ) ) {
			return $value;
		}
		if ( in_array( $network, array( 'whatsapp', 'phone' ), true ) ) {
			$value = str_replace( array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' ), range( 0, 9 ), $value );
			$value = preg_replace( '/[^0-9+]/', '', $value );
			if ( 'whatsapp' === $network ) {
				$value = preg_replace( array( '/^(\+|00)/', '/^0/' ), array( '', '98' ), $value );
			}
		} else {
			$value = ltrim( $value, '@' );
		}
		return str_replace( '{v}', 'email' === $network ? $value : rawurlencode( $value ), self::NETWORKS[ $network ][1] );
	}

	private static function icon( $network ) {
		$paths = self::NETWORKS[ $network ][2];
		if ( '' === $paths ) {
			$svg = (string) file_get_contents( MOBLSHOO_DIR . 'assets/svg/' . $network . '.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			return str_replace( '<svg ', '<svg aria-hidden="true" focusable="false" ', $svg );
		}
		return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<ul class="ms-social">';
		foreach ( $s['items'] as $i => $item ) {
			$network = isset( self::NETWORKS[ $item['network'] ] ) ? $item['network'] : 'instagram';
			$name    = ! empty( $item['label'] ) ? $item['label'] : self::NETWORKS[ $network ][0];
			$url     = self::address( $network, $item['value'] ?? '' );
			$key     = 'link' . $i;
			$this->add_render_attribute( $key, 'class', 'ms-social__link' );
			$this->add_render_attribute( $key, 'aria-label', $name );
			$tag = 'span';
			if ( '' !== $url ) {
				$tag = 'a';
				$this->add_render_attribute( $key, 'href', esc_url( $url, array( 'http', 'https', 'tel', 'mailto' ) ) );
				if ( 'yes' === $s['new_tab'] && 0 === strpos( $url, 'http' ) ) {
					$this->add_render_attribute( $key, 'target', '_blank' );
					$this->add_render_attribute( $key, 'rel', 'noopener me' );
				}
			} else {
				$this->add_render_attribute( $key, 'role', 'img' );
			}
			echo '<li class="elementor-repeater-item-' . esc_attr( $item['_id'] ?? $i ) . '"><' . $tag . ' ' . $this->get_render_attribute_string( $key ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( ! empty( $item['icon']['value'] ) ) {
				Icons_Manager::render_icon( $item['icon'], array( 'aria-hidden' => 'true' ) );
			} else {
				echo self::icon( $network ); // phpcs:ignore WordPress.Security.EscapeOutput -- the plugin's own markup.
			}
			echo '</' . $tag . '></li>';
		}
		echo '</ul>';
	}
}
