<?php
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Heading extends Moblshoo_Widget {
	public function get_name() { return 'ms-heading'; }
	public function get_title() { return 'سرتیتر سکشن'; }
	public function get_icon() { return 'eicon-heading'; }

	protected function register_controls() {
		$this->section( 'content', 'محتوا' );
		$this->add_control( 'layout', array( 'label' => 'چیدمان', 'type' => Controls_Manager::SELECT, 'default' => 'inline', 'options' => array( 'inline' => 'یک خط', 'split' => 'دو ستونه (نمونه کار)' ) ) );
		$this->icon_field( $this, 'icon', 'آیکون', 'why-scale' );
		$this->field( 'title', 'عنوان', 'عنوان سکشن', Controls_Manager::TEXTAREA );
		$this->field( 'light', 'ادامه عنوان (نازک)', '' );
		$this->field( 'text', 'توضیح', '', Controls_Manager::TEXTAREA );
		$this->field( 'more', 'متن پیوند', '' );
		$this->link_field( 'more_link', 'پیوند' );
		$this->end_controls_section();

		$this->color_controls( array( 'title' => 'عنوان', 'muted' => 'توضیح', 'icon' => 'آیکون', 'box' => 'کادر آیکون (دو ستونه)' ) );
		$this->type_controls( array( 'ms-head__title' => 'عنوان', 'ms-head__text' => 'توضیح' ) );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<div class="ms ms-head ms-head--<?php echo esc_attr( $s['layout'] ); ?>">
			<div class="ms-head__main">
				<?php $this->icon( $s, 'icon', 'ms-ico ms-head__icon' ); ?>
				<h2 class="ms-head__title"><?php echo nl2br( esc_html( $s['title'] ) ); ?><?php echo $s['light'] ? ' <span>' . esc_html( $s['light'] ) . '</span>' : ''; ?></h2>
			</div>
			<?php if ( $s['text'] || $s['more'] ) : ?>
				<div class="ms-head__side">
					<?php if ( $s['text'] ) : ?><p class="ms-head__text"><?php echo esc_html( $s['text'] ); ?></p><?php endif; ?>
					<?php
					if ( $s['more'] ) {
						$tag = $this->open_link( $s['more_link'], 'ms-more' );
						echo esc_html( $s['more'] ) . '<span class="ms-ico">' . $this->svg( 'chev-l-sm' ) . '</span>' . "</$tag>";
					}
					?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
