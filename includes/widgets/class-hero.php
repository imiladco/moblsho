<?php
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Hero extends Moblshoo_Widget {
	public function get_name() { return 'ms-hero'; }
	public function get_title() { return 'هیرو و محاسبه قیمت'; }
	public function get_icon() { return 'eicon-price-table'; }

	protected function register_controls() {
		$this->section( 'content', 'متن‌ها' );
		$this->field( 'badge_strong', 'عدد نشان', '۱۰+' );
		$this->field( 'badge', 'متن نشان', 'سال تجربه در تهران' );
		$this->field( 'title', 'عنوان', "مبل شویی ، موکت شویی ،\nفرش شویی تخصصی در منزل شما", Controls_Manager::TEXTAREA );
		$this->field( 'text', 'توضیح', 'با دستگاه های مدرن کارشر آلمان و پرسنل آموزش دیده، مبلمان شما را در کمتر از ۱ ساعت و بدون نیاز به جابجایی، شسا و شو می کنیم', Controls_Manager::TEXTAREA );
		$this->field( 'btn1', 'دکمه اول', 'سفارش آنلاین' );
		$this->link_field( 'btn1_link', 'پیوند دکمه اول', '#order' );
		$this->field( 'btn2', 'دکمه دوم', 'مشاهده نمونه کار ها' );
		$this->link_field( 'btn2_link', 'پیوند دکمه دوم', '/%D9%86%D9%85%D9%88%D9%86%D9%87-%DA%A9%D8%A7%D8%B1-%D9%87%D8%A7/' );
		$this->end_controls_section();

		$this->section( 'calc', 'کارت قیمت' );
		$this->field( 'card_title', 'عنوان کارت', 'دریافت آنی قیمت خدمات' );
		$r = new Repeater();
		$this->rep_text( $r, 'label', 'نام خدمت' );
		$this->icon_field( $r, 'icon', 'آیکون', 'sofa' );
		$this->rep_text( $r, 'caption', 'شرح قیمت' );
		$this->rep_text( $r, 'from', 'از (تومان)' );
		$this->rep_text( $r, 'to', 'تا (تومان)' );
		$this->repeater_field(
			'services',
			'خدمات',
			$r,
			array(
				array( 'label' => 'مبل و کاناپه', 'icon' => 'sofa', 'caption' => 'محدود قیمت تخمینی برای صندلی اداری', 'from' => '۱.۲۰۰.۰۰۰', 'to' => '۲.۰۰۰.۰۰۰' ),
				array( 'label' => 'صندلی', 'icon' => 'chair' ),
				array( 'label' => 'فرش', 'icon' => 'rug' ),
				array( 'label' => 'موکت', 'icon' => 'grid' ),
			),
			'{{{ label }}}'
		);
		$this->field( 'calc_text', 'متن محاسبه', 'محاسبه قیمت' );
		$this->field( 'no_price', 'وقتی قیمت خالی است', 'قیمت پس از بازدید رایگان اعلام می‌شود' );
		$this->field( 'unit', 'واحد', 'تومان' );
		$this->field( 'go_text', 'دکمه ثبت', 'ادامه و ثبت سفارش' );
		$this->link_field( 'order_link', 'مقصد محاسبه و ثبت', '#order' );
		$this->field( 'note', 'یادداشت', 'قیمت دقیق براساس تعداد ، متراژ و جنس ، در بازدید رایگان اعلام خواهد شد' );
		$this->end_controls_section();

		$this->section( 'media', 'تصویر' );
		$this->media_field( 'picture', 'تصویر', 'hero-sofa' );
		$this->field( 'count', 'عدد دایره', '۲۴۴+' );
		$this->field( 'count_text', 'متن دایره', 'پروژه واقعی' );
		$this->end_controls_section();

		$this->color_controls( array( 'on' => 'متن روی آبی', 'brand' => 'آبی', 'accent' => 'سبز', 'sun' => 'دایره' ) );
		$this->type_controls( array( 'ms-hero__title' => 'عنوان', 'ms-hero__text' => 'توضیح' ) );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<div class="ms ms-hero">
			<div class="ms-wrap ms-hero__grid">
				<div class="ms-hero__copy">
					<span class="ms-badge"><span class="ms-ico"><?php echo $this->svg( 'flag' ); ?></span><b><?php echo esc_html( $s['badge_strong'] ); ?></b> <?php echo esc_html( $s['badge'] ); ?></span>
					<h1 class="ms-hero__title"><?php echo nl2br( esc_html( $s['title'] ) ); ?></h1>
					<p class="ms-hero__text"><?php echo esc_html( $s['text'] ); ?></p>
					<div class="ms-hero__btns">
						<?php
						foreach ( array( 'btn1' => 'ms-btn ms-btn--ghost', 'btn2' => 'ms-btn ms-btn--white' ) as $key => $class ) {
							$tag = $this->open_link( $s[ $key . '_link' ], $class );
							echo '<span class="ms-ico">' . $this->svg( 'store' ) . '</span>' . esc_html( $s[ $key ] ) . "</$tag>";
						}
						?>
					</div>
				</div>
				<div class="ms-calc">
					<h2 class="ms-calc__title"><span class="ms-ico"><?php echo $this->svg( 'calc' ); ?></span><?php echo esc_html( $s['card_title'] ); ?></h2>
					<div class="ms-calc__tabs" role="tablist">
						<?php foreach ( $s['services'] as $i => $item ) : ?>
							<button type="button" role="tab" class="ms-calc__tab<?php echo 0 === $i ? ' is-active' : ''; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
								data-caption="<?php echo esc_attr( $item['caption'] ?? '' ); ?>" data-from="<?php echo esc_attr( $item['from'] ?? '' ); ?>" data-to="<?php echo esc_attr( $item['to'] ?? '' ); ?>">
								<?php $this->icon( $item, 'icon' ); echo esc_html( $item['label'] ); ?>
							</button>
						<?php endforeach; ?>
					</div>
					<?php $tag = $this->open_link( $s['order_link'], 'ms-calc__go' ); ?>
						<?php echo esc_html( $s['calc_text'] ); ?><span class="ms-ico"><?php echo $this->svg( 'chev-left' ); ?></span>
					<?php echo "</$tag>"; ?>
					<?php $first = $s['services'][0] ?? array(); $has = ! empty( $first['from'] ); ?>
					<div class="ms-calc__result">
						<div class="ms-calc__price" aria-live="polite">
							<small class="ms-calc__caption"><?php echo esc_html( $has ? $first['caption'] : '' ); ?></small>
							<p class="ms-calc__range"<?php echo $has ? '' : ' hidden'; ?>>از <b data-from><?php echo esc_html( $first['from'] ?? '' ); ?></b> تا <b data-to><?php echo esc_html( $first['to'] ?? '' ); ?></b> <small><?php echo esc_html( $s['unit'] ); ?></small></p>
							<p class="ms-calc__none"<?php echo $has ? ' hidden' : ''; ?>><?php echo esc_html( $s['no_price'] ); ?></p>
						</div>
						<?php $tag = $this->open_link( $s['order_link'], 'ms-calc__order' ); ?>
							<span class="ms-ico"><?php echo $this->svg( 'store' ); ?></span><?php echo esc_html( $s['go_text'] ); ?>
						<?php echo "</$tag>"; ?>
					</div>
					<p class="ms-calc__note"><span class="ms-ico"><?php echo $this->svg( 'info' ); ?></span><?php echo esc_html( $s['note'] ); ?></p>
				</div>
				<div class="ms-hero__media">
					<?php $this->image( $s['picture'], 'مبل شویی در محل', '', false ); ?>
				</div>
				<?php if ( $s['count'] ) : ?>
					<div class="ms-hero__count"><b><?php echo esc_html( $s['count'] ); ?></b><span><?php echo esc_html( $s['count_text'] ); ?></span></div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
