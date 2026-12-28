<?php
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Compare extends Moblshoo_Widget {
	public function get_name() { return 'ms-compare'; }
	public function get_title() { return 'مقایسه دستگاه‌ها (پشت و رو)'; }
	public function get_icon() { return 'eicon-flip-box'; }

	protected function register_controls() {
		$this->section( 'content', 'دستگاه‌ها' );
		$r = new Repeater();
		$this->rep_text( $r, 'title', 'نام' );
		$this->rep_text( $r, 'subtitle', 'زیرعنوان روی کارت' );
		$this->rep_media( $r, 'picture', 'تصویر' );
		$this->rep_text( $r, 'model', 'مدل (پشت کارت)' );
		$this->rep_text( $r, 'specs', 'ویژگی‌ها (هر خط: عنوان | مقدار)', Controls_Manager::TEXTAREA );
		$r->add_control( 'open', array( 'label' => 'از ابتدا پشت کارت', 'type' => 'switcher' ) );
		$specs = "توان توربین مکش | ۱۲۵۰ وات\nقدرت مکش | ۲۵.۴ کیلوپاسکال\nفشار پاشش | ۱ بار\nظرفیت مخزن آب تمیز | ۱۰ لیتر\nظرفیت مخزن آب آلوده | ۹ لیتر\nظرفیت شست‌وشو | ۲۰ تا ۲۵ مترمربع در ساعت";
		$this->repeater_field(
			'items',
			'دستگاه‌ها',
			$r,
			array(
				array( 'title' => 'مبل‌شویی کارچر آلمان', 'subtitle' => 'سیستم شست‌وشوی پاشش و مکش', 'picture' => self::media_value( 'machine-karcher' ), 'model' => 'Kärcher Puzzi 10/1', 'specs' => $specs, 'open' => 'yes' ),
				array( 'title' => 'مبل‌شویی صنعتی ایرانی', 'subtitle' => 'سیستم شست‌وشوی پاشش و مکش', 'picture' => self::media_value( 'machine-industrial' ), 'model' => '', 'specs' => '' ),
			),
			'{{{ title }}}'
		);
		$this->field( 'more', 'دکمه روی کارت', 'ویژگی های دستگاه' );
		$this->end_controls_section();
		$this->color_controls( array( 'card' => 'کارت', 'title' => 'متن', 'muted' => 'متن کمرنگ', 'line' => 'خط‌ها' ) );
		$this->type_controls( array( 'ms-flip__title' => 'نام', 'ms-flip__specs' => 'ویژگی‌ها' ) );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<div class="ms ms-compare">';
		foreach ( $s['items'] as $item ) {
			$open  = 'yes' === ( $item['open'] ?? '' );
			$title = $item['title'] ?? '';
			?>
			<article class="ms-flip<?php echo $open ? ' is-flipped' : ''; ?>">
				<div class="ms-flip__inner">
					<div class="ms-flip__face ms-flip__front"<?php echo $open ? ' inert' : ''; ?>>
						<h3 class="ms-flip__title"><?php echo esc_html( $title ); ?></h3>
						<p class="ms-flip__sub"><?php echo esc_html( $item['subtitle'] ?? '' ); ?></p>
						<?php $this->image( $item['picture'] ?? array(), $title ); ?>
						<button type="button" class="ms-flip__more"><?php echo esc_html( $s['more'] ); ?><span class="ms-ico"><?php echo $this->svg( 'chev-up' ); ?></span></button>
					</div>
					<div class="ms-flip__face ms-flip__back"<?php echo $open ? '' : ' inert'; ?>>
						<header>
							<div><h3 class="ms-flip__title"><?php echo esc_html( $title ); ?></h3><small dir="ltr"><?php echo esc_html( $item['model'] ?? '' ); ?></small></div>
							<button type="button" class="ms-flip__close" aria-label="بستن"><span class="ms-ico"><?php echo $this->svg( 'close' ); ?></span></button>
						</header>
						<dl class="ms-flip__specs">
							<?php
							foreach ( array_filter( array_map( 'trim', explode( "\n", $item['specs'] ?? '' ) ) ) as $line ) {
								$parts = array_map( 'trim', explode( '|', $line, 2 ) );
								echo '<div><dt>' . esc_html( $parts[0] ) . '</dt><dd>' . esc_html( $parts[1] ?? '' ) . '</dd></div>';
							}
							if ( empty( $item['specs'] ) ) {
								echo '<div><dt>مشخصات این دستگاه به‌زودی اضافه می‌شود.</dt></div>';
							}
							?>
						</dl>
					</div>
				</div>
			</article>
			<?php
		}
		echo '</div>';
	}
}
