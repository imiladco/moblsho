<?php
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Header extends Moblshoo_Widget {
	public function get_name() { return 'ms-header'; }
	public function get_title() { return 'سربرگ مبل شو'; }
	public function get_icon() { return 'eicon-header'; }

	protected function register_controls() {
		$this->section( 'look', 'ظاهر' );
		$this->add_control( 'variant', array( 'label' => 'مدل', 'type' => 'select', 'default' => '', 'options' => array( '' => 'صفحه اصلی (روی هیرو)', 'light' => 'صفحات داخلی (سفید)' ) ) );
		$this->end_controls_section();

		$this->section( 'top', 'نوار بالا' );
		$this->field( 'area', 'محدوده', 'کلیه نقاط تهران' );
		$this->field( 'phone_label', 'عنوان تلفن', 'تماس فوری' );
		$this->field( 'phone', 'تلفن', '۰۲۱-۸۵۶-۴۷۱۲' );
		$this->link_field( 'phone_link', 'پیوند تلفن', 'tel:0218564712' );
		$this->end_controls_section();

		$this->section( 'main', 'منو' );
		$this->media_field( 'logo', 'لوگو', 'logo' );
		$this->link_field( 'logo_link', 'پیوند لوگو', '/' );
		$r = new Repeater();
		$this->rep_text( $r, 'text', 'متن' );
		$this->rep_link( $r );
		$r->add_control( 'active', array( 'label' => 'برجسته', 'type' => 'switcher' ) );
		$items = array();
		foreach ( array( 'خدمات ما' => '#services', 'تعرفه ها' => '/price-calculation/', 'حوزه کاری' => '#coverage', 'نظرات مشتریان' => '#testimonials', 'وبلاگ' => '/blog/', 'تماس با ما' => '/contact-us/' ) as $text => $url ) {
			$items[] = array( 'text' => $text, 'link' => array( 'url' => $url ), 'active' => 'خدمات ما' === $text ? 'yes' : '' );
		}
		$this->repeater_field( 'menu', 'موارد منو', $r, $items, '{{{ text }}}' );
		$this->field( 'contact_text', 'دکمه تماس', 'تماس با ما' );
		$this->link_field( 'contact_link', 'پیوند تماس', 'tel:0218564712' );
		$this->field( 'order_text', 'دکمه سفارش', 'سفارش آنلاین' );
		$this->link_field( 'order_link', 'پیوند سفارش', '#order' );
		$this->end_controls_section();

		$this->color_controls( array( 'topbar' => 'پس‌زمینه نوار بالا', 'on' => 'متن', 'accent' => 'آیکون مورد برجسته' ) );
		$this->type_controls( array( 'ms-nav' => 'منو', 'ms-top' => 'نوار بالا' ) );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$light = 'light' === ( $s['variant'] ?? '' );
		// The bundled logo is white; on the white header use the coloured one unless another was chosen.
		if ( $light && ( $s['logo']['url'] ?? '' ) === self::img_url( 'logo' ) ) {
			$s['logo'] = self::media_value( 'logo-color' );
		}
		// Section anchors live on the home page, so point them there from other pages.
		if ( $light ) {
			$to_home = function ( $link ) {
				if ( '#' === substr( $link['url'] ?? '', 0, 1 ) ) {
					$link['url'] = home_url( '/' ) . $link['url'];
				}
				return $link;
			};
			foreach ( $s['menu'] as $i => $item ) {
				$s['menu'][ $i ]['link'] = $to_home( $item['link'] ?? array() );
			}
			$s['order_link'] = $to_home( $s['order_link'] );
		}
		?>
		<header class="ms ms-header<?php echo $light ? ' ms-header--light' : ''; ?>">
			<div class="ms-top">
				<div class="ms-wrap">
					<span class="ms-top__area"><span class="ms-ico"><?php echo $this->svg( 'pin' ); ?></span><?php echo esc_html( $s['area'] ); ?></span>
					<?php $tag = $this->open_link( $s['phone_link'], 'ms-top__phone' ); ?>
						<small><?php echo esc_html( $s['phone_label'] ); ?></small>
						<b><?php echo esc_html( $s['phone'] ); ?></b>
						<span class="ms-ico"><?php echo $this->svg( 'phone-wave' ); ?></span>
					<?php echo "</$tag>"; ?>
				</div>
			</div>
			<div class="ms-wrap ms-bar">
				<?php $tag = $this->open_link( $s['logo_link'], 'ms-logo' ); $this->image( $s['logo'], 'مبل شو', '', false ); echo "</$tag>"; ?>
				<button type="button" class="ms-burger" aria-expanded="false" aria-label="منو"><span></span><span></span><span></span></button>
				<nav class="ms-nav">
					<?php
					foreach ( $s['menu'] as $item ) {
						$active = 'yes' === $item['active'];
						$tag    = $this->open_link( $item['link'], 'ms-nav__item' . ( $active ? ' is-active' : '' ) );
						if ( $active ) {
							echo '<span class="ms-ico ms-nav__dots">' . $this->svg( 'dots' ) . '</span>';
						}
						echo esc_html( $item['text'] ) . "</$tag>";
					}
					?>
				</nav>
				<div class="ms-actions">
					<?php $tag = $this->open_link( $s['contact_link'], 'ms-actions__item' ); ?>
						<span class="ms-ico"><?php echo $this->svg( 'phone' ); ?></span><?php echo esc_html( $s['contact_text'] ); ?>
					<?php echo "</$tag>"; ?>
					<i class="ms-actions__sep"></i>
					<?php $tag = $this->open_link( $s['order_link'], 'ms-actions__item' ); ?>
						<span class="ms-ico"><?php echo $this->svg( 'store' ); ?></span><?php echo esc_html( $s['order_text'] ); ?>
					<?php echo "</$tag>"; ?>
				</div>
			</div>
		</header>
		<?php
	}
}
