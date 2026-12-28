<?php
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Faq extends Moblshoo_Widget {
	public function get_name() { return 'ms-faq'; }
	public function get_title() { return 'سوالات متداول'; }
	public function get_icon() { return 'eicon-accordion'; }

	protected function register_controls() {
		$this->section( 'content', 'سوال‌ها' );
		$r = new Repeater();
		$this->rep_text( $r, 'q', 'سوال' );
		$this->rep_text( $r, 'a', 'پاسخ', Controls_Manager::TEXTAREA );
		$this->repeater_field(
			'items',
			'سوال‌ها',
			$r,
			array(
				array( 'q' => 'شست‌وشوی مبلمان چقدر زمان می‌برد؟', 'a' => 'مدت زمان شست‌وشو به تعداد مبلمان، جنس پارچه و میزان آلودگی بستگی دارد. زمان خشک شدن نیز بسته به نوع دستگاه و شرایط محیط، متفاوت است.' ),
				array( 'q' => 'تفاوت شست‌وشو با دستگاه ایرانی و کارچر آلمان چیست؟' ),
				array( 'q' => 'آیا مواد شوینده به بافت و رنگ مبلمان آسیب می‌رسانند؟' ),
				array( 'q' => 'هزینه شست‌وشوی مبلمان چگونه محاسبه می‌شود؟' ),
				array( 'q' => 'در صورت رضایت نداشتن از کیفیت شست‌وشو چه اقدامی انجام می‌شود؟' ),
			),
			'{{{ q }}}'
		);
		$this->end_controls_section();
		$this->color_controls( array( 'card' => 'کارت', 'title' => 'سوال', 'muted' => 'پاسخ', 'brand' => 'آیکون باز' ) );
		$this->type_controls( array( 'ms-faq__q' => 'سوال', 'ms-faq__a' => 'پاسخ' ) );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<div class="ms ms-faq">';
		foreach ( $s['items'] as $i => $item ) {
			?>
			<details class="ms-faq__item"<?php echo 0 === $i ? ' open' : ''; ?> name="ms-faq-<?php echo esc_attr( $this->get_id() ); ?>">
				<summary class="ms-faq__q">
					<span class="ms-ico ms-faq__dots"><?php echo $this->svg( 'dots' ); ?></span>
					<span><?php echo esc_html( $item['q'] ?? '' ); ?></span>
					<span class="ms-faq__sign" aria-hidden="true"></span>
				</summary>
				<div class="ms-faq__a"><?php echo nl2br( esc_html( $item['a'] ?? '' ) ); ?></div>
			</details>
			<?php
		}
		echo '</div>';
	}
}
