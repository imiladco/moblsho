<?php
defined( 'ABSPATH' ) || exit;

class Moblshoo_Cta extends Moblshoo_Widget {
	public function get_name() { return 'ms-cta'; }
	public function get_title() { return 'بنر تماس'; }
	public function get_icon() { return 'eicon-call-to-action'; }

	protected function register_controls() {
		$this->section( 'content', 'محتوا' );
		$this->field( 'kicker', 'برچسب', 'ما همیشه کنار شماییم' );
		$this->field( 'before', 'عنوان (قبل)', 'در هر قدم، ' );
		$this->field( 'mark', 'کلمه رنگی', 'پاسخگوی' );
		$this->field( 'after', 'عنوان (بعد)', ' شما هستیم' );
		$this->field( 'button', 'دکمه', 'تماس با پشتیبانی' );
		$this->link_field( 'button_link', 'پیوند دکمه', 'tel:0218564712' );
		$this->field( 'phone_label', 'عنوان تلفن', 'تماس فوری' );
		$this->field( 'phone', 'تلفن', '۰۲۱-۸۵۶-۴۷۱۲' );
		$this->link_field( 'phone_link', 'پیوند تلفن', 'tel:0218564712' );
		$this->end_controls_section();
		$this->color_controls( array( 'mint' => 'پس‌زمینه', 'accent' => 'سبز', 'title' => 'متن', 'ink' => 'مربع تیره' ) );
		$this->type_controls( array( 'ms-cta__title' => 'عنوان', 'ms-cta__phone' => 'تلفن' ) );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<div class="ms ms-cta">
			<div class="ms-cta__copy">
				<p class="ms-cta__kicker"><?php echo esc_html( $s['kicker'] ); ?></p>
				<h2 class="ms-cta__title"><?php echo esc_html( $s['before'] ); ?><em><?php echo esc_html( $s['mark'] ); ?></em><?php echo esc_html( $s['after'] ); ?></h2>
				<?php $tag = $this->open_link( $s['button_link'], 'ms-cta__btn' ); ?>
					<?php echo esc_html( $s['button'] ); ?><span class="ms-ico"><?php echo $this->svg( 'headset' ); ?></span>
				<?php echo "</$tag>"; ?>
			</div>
			<div class="ms-cta__art">
				<span class="ms-cta__tile ms-cta__tile--ink"><span class="ms-ico"><?php echo $this->svg( 'chat' ); ?></span></span>
				<span class="ms-cta__tile ms-cta__tile--white"><span class="ms-ico"><?php echo $this->svg( 'help' ); ?></span></span>
				<?php $tag = $this->open_link( $s['phone_link'], 'ms-cta__card' ); ?>
					<span class="ms-ico ms-cta__ring"><?php echo $this->svg( 'phone-big' ); ?></span>
					<span class="ms-cta__phone"><small><?php echo esc_html( $s['phone_label'] ); ?></small><?php echo esc_html( $s['phone'] ); ?></span>
				<?php echo "</$tag>"; ?>
			</div>
		</div>
		<?php
	}
}
