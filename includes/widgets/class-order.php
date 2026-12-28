<?php
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Order extends Moblshoo_Widget {
	public function get_name() { return 'ms-order'; }
	public function get_title() { return 'فرم سفارش آنلاین'; }
	public function get_icon() { return 'eicon-form-horizontal'; }
	public function get_style_depends(): array { return array( 'moblshoo', 'moblshoo-order' ); }
	public function get_script_depends(): array { return array( 'moblshoo', 'moblshoo-order' ); }

	/** The saved page holds live data (days, endpoints), so it is not element-cached. */
	protected function is_dynamic_content(): bool { return true; }

	protected function register_controls() {
		$this->section( 'prices', 'قیمت‌ها (تومان)' );
		$labels = array(
			'sofa_karcher'    => 'مبل، هر نفر - کارچر',
			'sofa_irani'      => 'مبل، هر نفر - ایرانی',
			'cushion_karcher' => 'تشک و کوسن، هر دست - کارچر',
			'cushion_irani'   => 'تشک و کوسن، هر دست - ایرانی',
			'chair_karcher'   => 'صندلی، هر عدد - کارچر',
			'chair_irani'     => 'صندلی، هر عدد - ایرانی',
			'carpet_karcher'  => 'فرش، هر متر - کارچر',
			'carpet_irani'    => 'فرش، هر متر - ایرانی',
			'moquette'        => 'موکت، هر متر',
		);
		foreach ( Moblshoo_Orders::PRICES as $key => $price ) {
			$this->add_control( 'price_' . $key, array( 'label' => $labels[ $key ], 'type' => Controls_Manager::NUMBER, 'min' => 0, 'default' => $price ) );
		}
		$this->end_controls_section();

		$this->section( 'content', 'زمان‌بندی و اطلاع‌رسانی' );
		$this->add_control( 'layout', array( 'label' => 'چیدمان', 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => array( '' => 'معمولی', 'boxed' => 'کادردار (برگه سفارش)' ) ) );
		$this->field( 'slots', 'ساعت‌های مراجعه (هر خط یکی)', "۰۹:۰۰\n۱۰:۰۰\n۱۱:۰۰\n۱۲:۰۰\n۱۴:۰۰\n۱۵:۰۰\n۱۶:۰۰\n۱۷:۰۰", Controls_Manager::TEXTAREA );
		$this->add_control( 'days', array( 'label' => 'تعداد روزهای قابل انتخاب', 'type' => Controls_Manager::NUMBER, 'default' => 7, 'min' => 1, 'max' => 14 ) );
		$this->field( 'notify_email', 'ایمیل دریافت سفارش (خالی = ایمیل مدیر سایت)', '' );
		$this->end_controls_section();

		$this->color_controls( array( 'brand' => 'رنگ اصلی', 'panel' => 'پس‌زمینه' ) );
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$current = \Elementor\Plugin::$instance->documents->get_current();
		$prices  = array();
		foreach ( Moblshoo_Orders::PRICES as $key => $price ) {
			$prices[ $key ] = max( 0, (int) ( $s[ 'price_' . $key ] ?? $price ) );
		}
		$config = array(
			'api'    => esc_url_raw( rest_url( 'moblshoo/v1/' ) ),
			'post'   => $current ? $current->get_main_id() : get_the_ID(),
			'widget' => $this->get_id(),
			'prices' => $prices,
			'slots'  => array_values( array_filter( array_map( 'trim', explode( "\n", (string) $s['slots'] ) ) ) ),
			'days'   => max( 1, min( 14, (int) $s['days'] ) ),
			'sms'    => (bool) Moblshoo_Orders::sms_ready(),
		);
		$boxed = 'boxed' === ( $s['layout'] ?? '' );
		if ( $boxed ) {
			$config['boxed'] = true;
			foreach ( array( 'sofa' => 'sofa', 'chair' => 'chair', 'carpet' => 'rug', 'moquette' => 'carpet' ) as $key => $file ) {
				$config['icons'][ $key ] = $this->svg( 'pick-' . $file );
			}
		}
		?>
		<div class="ms ms-order<?php echo $boxed ? ' ms-order--boxed' : ''; ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			<div class="o-steps"></div>
			<div class="o-panel"><div class="o-inner"><noscript>برای ثبت سفارش، جاوااسکریپت مرورگر را روشن کنید یا تلفنی تماس بگیرید.</noscript></div></div>
		</div>
		<?php
	}
}
