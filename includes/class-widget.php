<?php
/**
 * Shared base for all Moblshoo widgets.
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Utils;

defined( 'ABSPATH' ) || exit;

abstract class Moblshoo_Widget extends \Elementor\Widget_Base {

	public function get_categories() {
		return array( 'moblshoo' );
	}

	public function get_style_depends(): array {
		return array( 'moblshoo' );
	}

	public function get_script_depends(): array {
		return array( 'moblshoo' );
	}

	/* ---------- controls ---------- */

	protected function section( $id, $label ) {
		$this->start_controls_section( $id, array( 'label' => $label ) );
	}

	protected function field( $id, $label, $default = '', $type = Controls_Manager::TEXT ) {
		$this->add_control(
			$id,
			array(
				'label'       => $label,
				'type'        => $type,
				'default'     => $default,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);
	}

	protected function link_field( $id, $label, $url = '' ) {
		$this->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::URL, 'default' => array( 'url' => $url ), 'dynamic' => array( 'active' => true ) ) );
	}

	protected function media_field( $id, $label, $file = '' ) {
		$this->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => $file ? self::img_url( $file ) : '' ) ) );
	}

	/** Bundled icon picker: a preset name, or any uploaded image/SVG instead. */
	protected function icon_field( $target, $id, $label, $default ) {
		$names = array();
		foreach ( glob( MOBLSHOO_DIR . 'assets/svg/*.svg' ) as $path ) {
			$name           = basename( $path, '.svg' );
			$names[ $name ] = $name;
		}
		$target->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::SELECT, 'options' => array( '' => '—' ) + $names, 'default' => $default ) );
		$target->add_control( $id . '_custom', array( 'label' => $label . ' (دلخواه)', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => '' ) ) );
	}

	protected function repeater_field( $id, $label, Repeater $repeater, array $defaults, $title ) {
		$this->add_control(
			$id,
			array(
				'label'       => $label,
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $defaults,
				'title_field' => $title,
			)
		);
	}

	protected function rep_text( Repeater $r, $id, $label, $type = Controls_Manager::TEXT ) {
		$r->add_control( $id, array( 'label' => $label, 'type' => $type, 'label_block' => true ) );
	}

	protected function rep_link( Repeater $r, $id = 'link' ) {
		$r->add_control( $id, array( 'label' => 'پیوند', 'type' => Controls_Manager::URL ) );
	}

	protected function rep_media( Repeater $r, $id, $label ) {
		$r->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::MEDIA ) );
	}

	protected static function media_value( $file ) {
		return array( 'url' => $file ? self::img_url( $file ) : '' );
	}

	/** Style tab: colors as CSS variables of the widget root. */
	protected function color_controls( array $colors ) {
		$this->start_controls_section( 'style_colors', array( 'label' => 'رنگ‌ها', 'tab' => Controls_Manager::TAB_STYLE ) );
		foreach ( $colors as $var => $label ) {
			$this->add_control( 'color_' . str_replace( '-', '_', $var ), array( 'label' => $label, 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .ms' => '--ms-' . $var . ': {{VALUE}};' ) ) );
		}
		$this->end_controls_section();
	}

	protected function type_controls( array $parts ) {
		$this->start_controls_section( 'style_type', array( 'label' => 'تایپوگرافی', 'tab' => Controls_Manager::TAB_STYLE ) );
		foreach ( $parts as $class => $label ) {
			$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'type_' . str_replace( '-', '_', $class ), 'label' => $label, 'selector' => '{{WRAPPER}} .' . $class ) );
		}
		$this->end_controls_section();
	}

	/* ---------- output ---------- */

	protected static function img_url( $file ) {
		return MOBLSHOO_URL . 'assets/img/' . $file . '.webp';
	}

	/** Inline bundled SVG (trusted files shipped with the plugin). */
	protected function svg( $name ) {
		$path = MOBLSHOO_DIR . 'assets/svg/' . sanitize_file_name( $name ) . '.svg';
		return ( $name && is_readable( $path ) ) ? file_get_contents( $path ) : '';
	}

	protected function icon( array $data, $key, $class = 'ms-ico' ) {
		if ( ! empty( $data[ $key . '_custom' ]['url'] ) ) {
			echo '<span class="' . esc_attr( $class ) . '" aria-hidden="true"><img src="' . esc_url( $data[ $key . '_custom' ]['url'] ) . '" alt=""></span>';
		} elseif ( ! empty( $data[ $key ] ) ) {
			echo '<span class="' . esc_attr( $class ) . '" aria-hidden="true">' . $this->svg( $data[ $key ] ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}

	protected function image( $media, $alt = '', $class = '', $lazy = true ) {
		if ( empty( $media['url'] ) ) {
			return;
		}
		if ( '' === $alt && ! empty( $media['id'] ) ) {
			$alt = (string) get_post_meta( $media['id'], '_wp_attachment_image_alt', true );
		}
		printf( '<img class="%s" src="%s" alt="%s"%s>', esc_attr( $class ), esc_url( $media['url'] ), esc_attr( $alt ), $lazy ? ' loading="lazy"' : '' );
	}

	/** Opens <a> (or <span> when there is no link) and returns the tag name to close. */
	protected function open_link( $link, $class ) {
		if ( empty( $link['url'] ) ) {
			echo '<span class="' . esc_attr( $class ) . '">';
			return 'span';
		}
		$attr = 'class="' . esc_attr( $class ) . '" href="' . esc_url( $link['url'] ) . '"';
		if ( ! empty( $link['is_external'] ) ) {
			$attr .= ' target="_blank" rel="noopener"';
		}
		echo '<a ' . $attr . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
		return 'a';
	}
}
