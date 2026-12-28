<?php
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Testimonials extends Moblshoo_Widget {
	public function get_name() { return 'ms-testimonials'; }
	public function get_title() { return 'نظر مشتریان'; }
	public function get_icon() { return 'eicon-testimonial-carousel'; }

	protected function register_controls() {
		$this->section( 'content', 'نظرها' );
		$r = new Repeater();
		$this->rep_text( $r, 'name', 'نام' );
		$this->rep_text( $r, 'place', 'محله' );
		$this->rep_media( $r, 'logo', 'لوگو' );
		$this->rep_text( $r, 'quote', 'متن نظر', Controls_Manager::TEXTAREA );
		$this->rep_text( $r, 'score', 'امتیاز' );
		$r->add_control( 'size', array( 'label' => 'اندازه لوگوی شناور (px)', 'type' => Controls_Manager::NUMBER, 'min' => 40, 'max' => 140 ) );
		$items = array(
			array( 'name' => 'کارگزاری کاریزما', 'place' => 'سعادت آباد', 'logo' => self::media_value( 'brand-karizma' ), 'quote' => '«از کیفیت شست‌وشوی مبلمان اداری و عملکرد حرفه‌ای تیم مبل‌شو بسیار راضی بودیم. وقت‌شناسی، دقت در انجام کار و رعایت نظم محیط اداری از نقاط قوت این مجموعه بود. نتیجه نهایی کاملاً رضایت‌بخش بود.»', 'score' => '۴.۹' ),
		);
		// Placeholders so the pagination is visible; replace them with real customer comments.
		foreach ( array( '۲', '۳' ) as $n ) {
			$items[] = array( 'name' => 'نظر نمونه ' . $n, 'place' => 'متن آزمایشی', 'logo' => array(), 'quote' => 'متن نظر مشتری در این قسمت قرار می‌گیرد. این متن نمونه است و باید با نظر واقعی جایگزین شود.', 'score' => '' );
		}
		foreach ( array( 'سام' => 'sam', 'وزارت کشور' => 'ministry', 'نیلپر' => 'nilper', 'بالینکو' => 'ballinco', 'بانک شهر' => 'shahr', 'کارگزاری مفید' => 'mofid' ) as $name => $file ) {
			$items[] = array( 'name' => $name, 'place' => '', 'logo' => self::media_value( 'brand-' . $file ), 'quote' => '', 'score' => '', 'size' => array( 'sam' => 74, 'ministry' => 66 )[ $file ] ?? '' );
		}
		$this->repeater_field( 'items', 'نظرها', $r, $items, '{{{ name }}}' );
		$this->add_control( 'autoplay', array( 'label' => 'حرکت خودکار', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'delay', array( 'label' => 'مکث (ثانیه)', 'type' => Controls_Manager::NUMBER, 'default' => 6, 'min' => 2 ) );
		$this->end_controls_section();
		$this->color_controls( array( 'accent' => 'کادر و صفحه فعال', 'title' => 'متن', 'muted' => 'متن کمرنگ', 'card' => 'پس‌زمینه' ) );
		$this->type_controls( array( 'ms-t__quote' => 'متن نظر', 'ms-t__name' => 'نام' ) );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		// Only entries with a written quote become slides; the rest show as floating logos.
		$slides = array_values( array_filter( $s['items'], function ( $i ) { return '' !== trim( $i['quote'] ?? '' ); } ) );
		$idle   = array_values( array_filter( $s['items'], function ( $i ) { return '' === trim( $i['quote'] ?? '' ); } ) );
		if ( ! $slides ) {
			return;
		}
		?>
		<div class="ms ms-t" data-autoplay="<?php echo 'yes' === $s['autoplay'] ? (int) max( 2, $s['delay'] ) : 0; ?>">
			<div class="ms-t__stage">
				<div class="ms-t__logos">
					<?php
					$slot = 0;
					foreach ( $idle as $item ) {
						if ( $slot < 6 ) {
							$size = absint( $item['size'] ?? 0 );
							echo '<span class="ms-t__logo ms-t__logo--' . (int) $slot++ . '"' . ( $size ? ' style="--ms-logo:' . $size . 'px"' : '' ) . '>';
							$this->image( $item['logo'] ?? array(), $item['name'] ?? '' );
							echo '</span>';
						}
					}
					?>
				</div>
				<div class="ms-t__slides">
					<?php foreach ( $slides as $i => $item ) : ?>
						<figure class="ms-t__slide<?php echo 0 === $i ? ' is-active' : ''; ?>">
							<figcaption class="ms-t__who">
								<?php $this->image( $item['logo'] ?? array() ); ?>
								<span><b class="ms-t__name"><?php echo esc_html( $item['name'] ); ?></b><small><?php echo esc_html( $item['place'] ?? '' ); ?></small></span>
							</figcaption>
							<blockquote class="ms-t__quote"><?php echo esc_html( $item['quote'] ); ?></blockquote>
							<?php if ( ! empty( $item['score'] ) ) : ?>
								<span class="ms-t__score"><span class="ms-ico"><?php echo $this->svg( 'star' ); ?></span><?php echo esc_html( $item['score'] ); ?></span>
							<?php endif; ?>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>
			<?php if ( count( $slides ) > 1 ) : ?>
				<nav class="ms-t__pages" aria-label="صفحه‌بندی">
					<button type="button" data-step="-1" aria-label="قبلی"><span class="ms-ico ms-flipx"><?php echo $this->svg( 'chev-l-sm' ); ?></span></button>
					<span class="ms-t__nums"></span>
					<button type="button" data-step="1" aria-label="بعدی"><span class="ms-ico"><?php echo $this->svg( 'chev-l-sm' ); ?></span></button>
				</nav>
			<?php endif; ?>
		</div>
		<?php
	}
}
