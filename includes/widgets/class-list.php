<?php
/**
 * A titled list of links with search engine and screen reader friendly markup:
 * <nav aria-labelledby> + heading + <ul><li><a>.
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;

class Moblshoo_List extends \Elementor\Widget_Base {
	public function get_name() { return 'ms-list'; }
	public function get_title() { return 'فهرست پیوند مبل شو'; }
	public function get_icon() { return 'eicon-editor-list-ul'; }
	public function get_categories() { return array( 'moblshoo' ); }
	public function get_keywords() { return array( 'list', 'menu', 'فهرست', 'لیست', 'پیوند' ); }
	public function get_style_depends() { return array( 'moblshoo' ); }
	public function get_script_depends() { return array( 'moblshoo' ); }
	protected function is_dynamic_content(): bool { return true; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => 'محتوا' ) );
		$this->add_control( 'title', array( 'label' => 'عنوان', 'type' => Controls_Manager::TEXT, 'default' => 'دسترسی سریع :', 'dynamic' => array( 'active' => true ) ) );
		$this->add_control(
			'title_tag',
			array(
				'label'   => 'تگ عنوان',
				'type'    => Controls_Manager::SELECT,
				'default' => 'h4',
				'options' => array( 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'p' => 'P', 'div' => 'DIV' ),
			)
		);
		$this->add_control( 'label', array( 'label' => 'نام برای صفحه‌خوان (وقتی عنوان خالی است)', 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$items = new Repeater();
		$items->add_control( 'text', array( 'label' => 'متن', 'type' => Controls_Manager::TEXT, 'default' => 'پیوند', 'label_block' => true, 'dynamic' => array( 'active' => true ) ) );
		// A page or category keeps working after a domain or slug change.
		$items->add_control( 'to', array( 'label' => 'مقصد', 'type' => Controls_Manager::SELECT, 'default' => 'url', 'options' => array( 'url' => 'نشانی دلخواه', 'page' => 'برگه', 'category' => 'دسته‌ی وبلاگ' ) ) );
		$items->add_control( 'link', array( 'label' => 'پیوند', 'type' => Controls_Manager::URL, 'dynamic' => array( 'active' => true ), 'condition' => array( 'to' => 'url' ) ) );
		$items->add_control( 'page', array( 'label' => 'برگه', 'type' => Controls_Manager::SELECT2, 'options' => self::page_options(), 'label_block' => true, 'condition' => array( 'to' => 'page' ) ) );
		$items->add_control( 'category', array( 'label' => 'دسته', 'type' => Controls_Manager::SELECT2, 'options' => self::category_options(), 'label_block' => true, 'condition' => array( 'to' => 'category' ) ) );
		$this->add_control(
			'items',
			array(
				'label'       => 'موارد',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $items->get_controls(),
				'title_field' => '{{{ text }}}',
				'default'     => array( array( 'text' => 'خدمات ما', 'link' => array( 'url' => '#' ) ), array( 'text' => 'تعرفه ها', 'link' => array( 'url' => '#' ) ) ),
			)
		);
		$this->add_responsive_control(
			'direction',
			array(
				'label'     => 'چیدمان',
				'type'      => Controls_Manager::SELECT,
				'default'   => 'column',
				'options'   => array( 'column' => 'زیر هم', 'row' => 'کنار هم' ),
				'selectors' => array( '{{WRAPPER}} .ms-list__items' => 'flex-direction:{{VALUE}};' ),
			)
		);
		$this->add_control( 'underline', array( 'label' => 'خط زیرین (هاور و صفحه‌ی فعلی)', 'type' => Controls_Manager::SWITCHER, 'prefix_class' => 'ms-list--line-' ) );
		$this->end_controls_section();

		$gap = function ( $id, $label, $selector, $property ) {
			$this->add_responsive_control( $id, array( 'label' => $label, 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 80 ) ), 'selectors' => array( '{{WRAPPER}} ' . $selector => $property . ':{{SIZE}}{{UNIT}};' ) ) );
		};
		$color = function ( $id, $label, $selector ) {
			$this->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} ' . $selector => 'color:{{VALUE}};' ) ) );
		};

		$this->start_controls_section( 'look_title', array( 'label' => 'عنوان', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'title_type', 'selector' => '{{WRAPPER}} .ms-list__title' ) );
		$color( 'title_color', 'رنگ', '.ms-list__title' );
		$gap( 'title_gap', 'فاصله تا فهرست', '.ms-list__title', 'margin-bottom' );
		$this->end_controls_section();

		$this->start_controls_section( 'look_items', array( 'label' => 'موارد', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'items_type', 'selector' => '{{WRAPPER}} .ms-list__items' ) );
		$color( 'item_color', 'رنگ', '.ms-list__link' );
		$color( 'item_color_hover', 'رنگ هاور', 'a.ms-list__link:hover' );
		$gap( 'items_gap', 'فاصله موارد', '.ms-list__items', 'gap' );
		$this->end_controls_section();
	}

	/** Only the editor needs the options, so the front end does not query them. */
	private static function page_options() {
		$options = array();
		if ( is_admin() ) {
			foreach ( get_pages( array( 'number' => 300 ) ) as $page ) {
				$options[ $page->ID ] = $page->post_title ? $page->post_title : '#' . $page->ID;
			}
		}
		return $options;
	}

	private static function category_options() {
		$terms = is_admin() ? get_categories( array( 'hide_empty' => false ) ) : array();
		return wp_list_pluck( $terms, 'name', 'term_id' );
	}

	private static function destination( array $item ) {
		$to = $item['to'] ?? 'url';
		if ( 'page' === $to ) {
			return array( 'url' => empty( $item['page'] ) ? '' : (string) get_permalink( (int) $item['page'] ) );
		}
		if ( 'category' === $to ) {
			$url = empty( $item['category'] ) ? '' : get_category_link( (int) $item['category'] );
			return array( 'url' => is_string( $url ) ? $url : '' );
		}
		return $item['link'] ?? array();
	}

	/** The link leads to the page being viewed (anchors on a page are not "current"). */
	private static function is_current( $url ) {
		if ( '' === $url || false !== strpos( $url, '#' ) || empty( $_SERVER['REQUEST_URI'] ) ) {
			return false;
		}
		$path = function ( $u ) {
			return untrailingslashit( rawurldecode( (string) wp_parse_url( $u, PHP_URL_PATH ) ) );
		};
		$host = wp_parse_url( $url, PHP_URL_HOST );
		return ( ! $host || wp_parse_url( home_url(), PHP_URL_HOST ) === $host )
			&& $path( $url ) === $path( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$id    = 'ms-list-' . $this->get_id();
		$tag   = \Elementor\Utils::validate_html_tag( $s['title_tag'] );
		$title = trim( (string) $s['title'] );
		$name  = $title ? 'aria-labelledby="' . esc_attr( $id ) . '"' : ( $s['label'] ? 'aria-label="' . esc_attr( $s['label'] ) . '"' : '' );

		echo '<nav class="ms-list" ' . $name . '>'; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
		if ( $title ) {
			echo '<' . $tag . ' class="ms-list__title" id="' . esc_attr( $id ) . '">' . esc_html( $title ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '<ul class="ms-list__items">';
		foreach ( $s['items'] as $i => $item ) {
			echo '<li>';
			$link = self::destination( $item );
			if ( ! empty( $link['url'] ) ) {
				$this->add_link_attributes( 'link' . $i, $link );
				$this->add_render_attribute( 'link' . $i, 'class', 'ms-list__link' );
				if ( self::is_current( $link['url'] ) ) {
					$this->add_render_attribute( 'link' . $i, 'aria-current', 'page' );
				}
				echo '<a ' . $this->get_render_attribute_string( 'link' . $i ) . '>' . esc_html( $item['text'] ) . '</a>';
			} else {
				echo '<span class="ms-list__link">' . esc_html( $item['text'] ) . '</span>';
			}
			echo '</li>';
		}
		echo '</ul></nav>';
	}
}
