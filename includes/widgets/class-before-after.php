<?php
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Before_After extends Moblshoo_Widget {
	public function get_name() { return 'ms-before-after'; }
	public function get_title() { return 'تصاویر قبل و بعد'; }
	public function get_icon() { return 'eicon-image-before-after'; }

	protected function register_controls() {
		$this->section( 'content', 'نمونه‌ها' );
		$r = new Repeater();
		$this->rep_text( $r, 'name', 'نام نمونه' );
		$this->rep_media( $r, 'before', 'تصویر قبل' );
		$this->rep_media( $r, 'after', 'تصویر بعد' );
		$r->add_control( 'half', array( 'label' => 'از ابتدا نیمه‌باز', 'type' => \Elementor\Controls_Manager::SWITCHER ) );
		// The picture itself already shows both states side by side: nothing to drag.
		$r->add_control( 'composite', array( 'label' => 'تصویر آماده‌ی قبل و بعد (یک عکس)', 'type' => \Elementor\Controls_Manager::SWITCHER ) );
		$items = array();
		foreach ( array( 'صندلی' => array( 'chair-before', '' ), 'موکت' => array( 'carpet-before', 'carpet-after' ), 'مبل' => array( 'sofa-before', '' ) ) as $name => $pair ) {
			$items[] = array( 'name' => $name, 'before' => self::media_value( $pair[0] ), 'after' => self::media_value( $pair[1] ) );
		}
		$this->repeater_field( 'items', 'نمونه‌ها', $r, $items, '{{{ name }}}' );
		$this->field( 'label_before', 'برچسب قبل', 'قبل' );
		$this->field( 'label_after', 'برچسب بعد', 'بعد' );
		$this->add_control( 'arrows', array( 'label' => 'فلش‌ها حتی بدون تصویر بعد', 'type' => \Elementor\Controls_Manager::SWITCHER ) );
		$this->add_control( 'plain', array( 'label' => 'گالری ساده (بدون نوار قبل و بعد)', 'type' => \Elementor\Controls_Manager::SWITCHER ) );
		$this->add_control( 'rotate', array( 'label' => 'دکمه چرخش نمونه‌ها', 'type' => \Elementor\Controls_Manager::SWITCHER ) );
		$this->end_controls_section();
		$this->color_controls( array( 'card' => 'پس‌زمینه کنترل', 'title' => 'متن کنترل' ) );
		$this->type_controls( array( 'ms-ba__label' => 'برچسب' ) );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$rotate = 'yes' === ( $s['rotate'] ?? '' );
		echo '<div class="ms ms-ba' . ( $rotate ? ' ms-ba--rotate' : '' ) . '">';
		foreach ( $s['items'] as $item ) {
			$composite = 'yes' === ( $item['composite'] ?? '' );
			$has_after = ! $composite && ! empty( $item['after']['url'] );
			$soon      = ! $has_after && ( $composite || 'yes' === ( $s['arrows'] ?? '' ) );
			$name      = $item['name'] ?? '';
			echo '<figure class="ms-ba__card" data-before="' . esc_attr( $s['label_before'] ) . '" data-after="' . esc_attr( $s['label_after'] ) . '"' . ( $has_after && 'yes' === ( $item['half'] ?? '' ) ? ' data-initial="50"' : '' ) . '>';
			$this->image( $item['before'] ?? array(), $name . ' - ' . ( $composite ? $s['label_before'] . ' و ' . $s['label_after'] : $s['label_before'] ) );
			if ( $has_after ) {
				$this->image( $item['after'], $name . ' - ' . $s['label_after'], 'ms-ba__after' );
				echo '<span class="ms-ba__handle" role="slider" tabindex="0" aria-label="' . esc_attr( 'مقایسه قبل و بعد ' . $name ) . '" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"></span>';
			}
				?>
				<figcaption<?php echo 'yes' === ( $s['plain'] ?? '' ) ? ' hidden' : ''; ?> class="ms-ba__bar<?php echo $soon ? ' ms-ba__bar--soon' : ''; ?>">
					<span class="ms-ba__label" aria-live="polite"><?php echo esc_html( $composite ? $s['label_after'] : $s['label_before'] ); ?></span>
					<?php if ( $has_after || $soon ) : ?>
					<span class="ms-ba__arrows">
						<button type="button" class="ms-ba__btn" data-show="before" aria-label="<?php echo esc_attr( $s['label_before'] ); ?>"<?php echo $composite ? '' : ' disabled'; ?>><span class="ms-ico ms-flipx"><?php echo $this->svg( 'chev-l-sm' ); ?></span></button>
						<button type="button" class="ms-ba__btn" data-show="after" aria-label="<?php echo esc_attr( $s['label_after'] ); ?>"<?php echo $composite ? ' disabled' : ''; ?>><span class="ms-ico"><?php echo $this->svg( 'chev-l-sm' ); ?></span></button>
					</span>
					<?php endif; ?>
				</figcaption>
				<?php
			echo '</figure>';
		}
		if ( $rotate ) {
			echo '<button type="button" class="ms-ba__next" aria-label="' . esc_attr( 'نمونه‌ی بعدی' ) . '"><span class="ms-ico">' . $this->svg( 'chev-l-sm' ) . '</span></button>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div>';
	}
}
