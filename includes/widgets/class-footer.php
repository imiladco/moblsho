<?php
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Footer extends Moblshoo_Widget {
	public function get_name() { return 'ms-footer'; }
	public function get_title() { return 'فوتر مبل شو'; }
	public function get_icon() { return 'eicon-footer'; }

	protected function register_controls() {
		$this->section( 'look', 'ظاهر' );
		$this->add_control( 'variant', array( 'label' => 'مدل', 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => array( '' => 'صفحه اصلی (نوار آبی)', 'dark' => 'صفحات داخلی (نوار تیره)' ) ) );
		$this->end_controls_section();

		$this->section( 'links', 'ستون‌ها' );
		$this->field( 'col1_title', 'عنوان ستون ۱', 'دسترسی سریع :' );
		$this->field( 'col1', 'پیوندها (هر خط: متن | نشانی)', "خدمات ما | #services\nتعرفه ها | /price-calculation/\nحوزه های کاری | #coverage\nسفارش آنلاین | #order", Controls_Manager::TEXTAREA );
		$this->field( 'col2_title', 'عنوان ستون ۲', 'خدمات مشتریان :' );
		$this->field( 'col2', 'پیوندها', "سوالات متداول | /contact-us-2/\nبازگشت کالا | #\nشرایط استفاده | #\nحریم خصوصی | #", Controls_Manager::TEXTAREA );
		$this->field( 'contact_title', 'عنوان تماس', 'مبل شو در کنار شما :' );
		$this->field( 'phone_label', 'برچسب تلفن', 'شماره تماس :' );
		$this->field( 'phone', 'تلفن', '۰۲۱-۸۵۶-۴۷۱۲' );
		$this->field( 'email_label', 'برچسب ایمیل', 'ایمیل :' );
		$this->field( 'email', 'ایمیل', 'Moblsho.official@gmail.com' );
		$this->field( 'trust_title', 'عنوان نمادها', 'به ما اعتماد کنید :' );
		$this->media_field( 'trust1', 'نماد ۱', 'enamad' );
		$this->link_field( 'trust1_link', 'پیوند نماد ۱' );
		$this->media_field( 'trust2', 'نماد ۲', 'samandehi' );
		$this->link_field( 'trust2_link', 'پیوند نماد ۲' );
		$this->end_controls_section();

		$this->section( 'bottom', 'نوار پایین' );
		$this->media_field( 'mark', 'نشان', 'logo-mark' );
		$this->field( 'brand', 'نام', 'مبل شو' );
		$this->field( 'about', 'توضیح', 'با دستگاه های مدرن کارشر آلمان و پرسنل آموزش دیده مبلمان شما را در کمتر از ۱ ساعت و بدون نیاز به جابجایی شست و شو میکنیم', Controls_Manager::TEXTAREA );
		$r = new Repeater();
		$this->icon_field( $r, 'icon', 'آیکون', 'instagram' );
		$this->rep_text( $r, 'label', 'نام' );
		$this->rep_link( $r );
		$this->repeater_field( 'socials', 'شبکه‌ها', $r, array( array( 'icon' => 'instagram', 'label' => 'اینستاگرام', 'link' => array( 'url' => 'https://www.instagram.com/moblshoo_com/' ) ), array( 'icon' => 'facebook', 'label' => 'فیسبوک' ), array( 'icon' => 'whatsapp', 'label' => 'واتساپ', 'link' => array( 'url' => 'https://wa.me/989365845742' ) ) ), '{{{ label }}}' );
		$this->field( 'copy', 'حق نشر', 'تمامی حقوق مادی و معنوی برای سایت مبل شو محفوظ می باشد. طراحی و اجرا ۲۰۲۷ ihamidco' );
		$this->field( 'bottom_links', 'پیوندهای پایین', "وبلاگ | /blog/\nتماس با ما | /contact-us/\nدرباره ما | /about-us/", Controls_Manager::TEXTAREA );
		$this->end_controls_section();

		$this->color_controls( array( 'brand' => 'آبی', 'on' => 'متن روی آبی', 'title' => 'عنوان ستون', 'muted' => 'پیوندها' ) );
		$this->type_controls( array( 'ms-footer__cols' => 'ستون‌ها', 'ms-footer__bottom' => 'نوار پایین' ) );
	}

	private function links( $text, $base = '' ) {
		foreach ( array_filter( array_map( 'trim', explode( "\n", (string) $text ) ) ) as $line ) {
			$p = array_map( 'trim', explode( '|', $line, 2 ) );
			$url = $p[1] ?? '#';
			if ( $base && strlen( $url ) > 1 && '#' === $url[0] ) {
				$url = $base . $url; // Home page section, linked from another page.
			}
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $p[0] ) . '</a></li>';
		}
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$base = 'dark' === ( $s['variant'] ?? '' ) ? home_url( '/' ) : '';
		?>
		<footer class="ms ms-footer<?php echo 'dark' === ( $s['variant'] ?? '' ) ? ' ms-footer--dark' : ''; ?>">
			<div class="ms-wrap ms-footer__cols">
				<?php foreach ( array( 'col1', 'col2' ) as $col ) : ?>
					<div><h4><?php echo esc_html( $s[ $col . '_title' ] ); ?></h4><ul><?php $this->links( $s[ $col ], $base ); ?></ul></div>
				<?php endforeach; ?>
				<div class="ms-footer__contact">
					<h4><?php echo esc_html( $s['contact_title'] ); ?></h4>
					<?php $tel = preg_replace( '/[^0-9+]/', '', str_replace( array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' ), range( 0, 9 ), (string) $s['phone'] ) ); ?>
					<div class="ms-footer__pair"><small><?php echo esc_html( $s['phone_label'] ); ?></small><p><a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( $s['phone'] ); ?></a></p></div>
					<div class="ms-footer__pair"><small><?php echo esc_html( $s['email_label'] ); ?></small><p><a href="mailto:<?php echo esc_attr( $s['email'] ); ?>"><?php echo esc_html( $s['email'] ); ?></a></p></div>
				</div>
				<div class="ms-footer__trust">
					<h4><?php echo esc_html( $s['trust_title'] ); ?></h4>
					<div>
						<?php
						foreach ( array( 'trust1' => 'اینماد', 'trust2' => 'ساماندهی' ) as $key => $alt ) {
							$tag = $this->open_link( $s[ $key . '_link' ], 'ms-footer__badge' );
							$this->image( $s[ $key ], $alt );
							echo "</$tag>";
						}
						?>
					</div>
				</div>
			</div>
			<div class="ms-footer__bottom">
				<div class="ms-wrap">
					<div class="ms-footer__about">
						<div class="ms-footer__brand"><?php $this->image( $s['mark'], '' ); ?><div><b><?php echo esc_html( $s['brand'] ); ?></b><p><?php echo esc_html( $s['about'] ); ?></p></div></div>
						<div class="ms-footer__social">
							<?php
							foreach ( $s['socials'] as $item ) {
								$tag = $this->open_link( $item['link'] ?? array(), 'ms-footer__soc' );
								$this->icon( $item, 'icon' );
								echo '<span class="ms-sr">' . esc_html( $item['label'] ?? '' ) . "</span></$tag>";
							}
							?>
						</div>
					</div>
					<div class="ms-footer__legal">
						<p><span class="ms-ico"><?php echo $this->svg( 'copyright' ); ?></span><?php echo esc_html( $s['copy'] ); ?></p>
						<ul><?php $this->links( $s['bottom_links'] ); ?></ul>
					</div>
				</div>
			</div>
		</footer>
		<?php
	}
}
