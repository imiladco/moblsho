<?php
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

class Moblshoo_Coverage extends Moblshoo_Widget {
	public function get_name() { return 'ms-coverage'; }
	public function get_title() { return 'نقشه پوشش تهران'; }
	public function get_icon() { return 'eicon-google-maps'; }

	/** Region id => label position in the 760x525 map. */
	const SPOTS = array(
		'nw' => array( 164, 124 ), 'n' => array( 378, 124 ), 'ne' => array( 586, 103 ),
		'e'  => array( 182, 262 ), 'c' => array( 372, 262 ), 'w' => array( 572, 262 ),
		'sw' => array( 208, 383 ), 's' => array( 372, 411 ), 'se' => array( 530, 383 ),
	);

	protected function register_controls() {
		$this->section( 'content', 'مناطق' );
		$r = new Repeater();
		$r->add_control( 'region', array( 'label' => 'تکه نقشه', 'type' => Controls_Manager::SELECT, 'default' => 'c', 'options' => array( 'nw' => 'بالا چپ', 'n' => 'بالا وسط', 'ne' => 'بالا راست', 'e' => 'میانه چپ', 'c' => 'مرکز', 'w' => 'میانه راست', 'sw' => 'پایین چپ', 's' => 'پایین وسط', 'se' => 'پایین راست' ) ) );
		$this->rep_text( $r, 'label', 'نام روی نقشه' );
		$this->rep_text( $r, 'full', 'نام کامل' );
		$r->add_control( 'covered', array( 'label' => 'دارای خدمات', 'type' => 'switcher', 'default' => 'yes' ) );
		$this->rep_text( $r, 'hoods', 'محله‌ها (هر خط یک محله)', Controls_Manager::TEXTAREA );
		$rows  = array(
			array( 'nw', 'شمال غربی', 'شمال غرب تهران', 'yes', "پونک\nشهر زیبا\nشهرک غرب\nمرزداران\nجنت آباد" ),
			array( 'n', 'شمال', 'شمال تهران', 'yes', "تجریش\nنیاوران\nولنجک\nزعفرانیه\nالهیه" ),
			array( 'ne', 'شمال شرقی', 'شمال شرق تهران', 'yes', "پاسداران\nلویزان\nحکیمیه\nاقدسیه" ),
			array( 'e', 'شرق', 'شرق تهران', 'yes', "تهرانپارس\nنارمک\nپیروزی" ),
			array( 'c', 'مرکز تهران', 'مرکز تهران', 'yes', "انقلاب\nولیعصر\nیوسف آباد\nامیرآباد" ),
			array( 'w', 'غرب', 'غرب تهران', '', '' ),
			array( 'sw', 'جنوب غربی', 'جنوب غرب تهران', '', '' ),
			array( 's', 'جنوب', 'جنوب تهران', 'yes', "نازی آباد\nجوادیه" ),
			array( 'se', 'جنوب شرقی', 'جنوب شرق تهران', 'yes', "افسریه\nمسعودیه" ),
		);
		$items = array();
		foreach ( $rows as $row ) {
			$items[] = array_combine( array( 'region', 'label', 'full', 'covered', 'hoods' ), $row );
		}
		$this->repeater_field( 'items', 'مناطق', $r, $items, '{{{ label }}}' );
		$this->add_control( 'initial', array( 'label' => 'انتخاب اولیه', 'type' => Controls_Manager::SELECT, 'default' => 'nw', 'options' => array_combine( array_keys( self::SPOTS ), array_keys( self::SPOTS ) ) ) );
		$this->end_controls_section();

		$this->section( 'texts', 'متن‌ها' );
		$this->field( 'legend_yes', 'راهنما: دارای خدمات', 'مناطق دارای خدمات' );
		$this->field( 'legend_no', 'راهنما: فاقد خدمات', 'مناطق فاقد خدمات' );
		$this->field( 'selected', 'عنوان انتخاب', 'بخش انتخابی :' );
		$this->field( 'yes', 'وضعیت پوشش', 'این منطقه تحت پوشش مبل شو است' );
		$this->field( 'no', 'وضعیت بدون پوشش', 'فعلاً در این منطقه خدمات نداریم' );
		$this->field( 'hoods_title', 'عنوان محله‌ها', 'محله های تحت پوشش' );
		$this->field( 'points', 'نکته‌ها (سه خط)', "امکان اعزام در اولین زمان خالی\nبازدید و اعلام هزینه رایگان\nارائه خدمات در محل شما", Controls_Manager::TEXTAREA );
		$this->field( 'order', 'دکمه سفارش', 'ثبت سفارش' );
		$this->link_field( 'order_link', 'پیوند سفارش', '#order' );
		$this->field( 'consult', 'دکمه مشاوره', 'مشاوره رایگان' );
		$this->link_field( 'consult_link', 'پیوند مشاوره', 'tel:0218564712' );
		$this->end_controls_section();

		$this->color_controls( array( 'brand' => 'آبی', 'area' => 'رنگ مناطق', 'off' => 'مناطق بدون خدمات', 'danger' => 'متن بدون خدمات', 'accent' => 'تأیید' ) );
		$this->type_controls( array( 'ms-map__label' => 'نام روی نقشه', 'ms-panel' => 'ستون اطلاعات' ) );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$paths = json_decode( file_get_contents( MOBLSHOO_DIR . 'assets/svg/map.json' ), true );
		$data  = array();
		foreach ( $s['items'] as $item ) {
			if ( isset( $paths[ $item['region'] ] ) ) {
				$data[ $item['region'] ] = $item;
			}
		}
		if ( ! $data ) {
			return;
		}
		$current = isset( $data[ $s['initial'] ] ) ? $s['initial'] : array_key_first( $data );
		$item    = $data[ $current ];
		$on      = 'yes' === $item['covered'];
		$pattern = 'ms-hatch-' . $this->get_id();
		$hoods   = function ( $text ) {
			return array_values( array_filter( array_map( 'trim', explode( "\n", (string) $text ) ) ) );
		};
		?>
		<div class="ms ms-coverage" data-yes="<?php echo esc_attr( $s['yes'] ); ?>" data-no="<?php echo esc_attr( $s['no'] ); ?>">
			<div class="ms-map">
				<ul class="ms-map__legend">
					<li class="is-yes"><?php echo esc_html( $s['legend_yes'] ); ?></li>
					<li class="is-no"><?php echo esc_html( $s['legend_no'] ); ?></li>
				</ul>
				<svg viewBox="0 0 760 525" role="group" aria-label="نقشه مناطق تهران">
					<defs><?php foreach ( array( '' => '', '-off' => ' is-off' ) as $suffix => $class ) : ?><pattern id="<?php echo esc_attr( $pattern . $suffix ); ?>" width="9" height="9" patternUnits="userSpaceOnUse" patternTransform="rotate(41)"><rect width="1.3" height="9" class="ms-map__hatch<?php echo esc_attr( $class ); ?>"/></pattern><?php endforeach; ?></defs>
					<?php foreach ( $data as $key => $row ) : list( $x, $y ) = self::SPOTS[ $key ]; ?>
						<g class="ms-map__region<?php echo 'yes' === $row['covered'] ? '' : ' is-off'; ?><?php echo $key === $current ? ' is-active' : ''; ?>" tabindex="0" role="button" aria-pressed="<?php echo $key === $current ? 'true' : 'false'; ?>"
							data-key="<?php echo esc_attr( $key ); ?>" data-x="<?php echo (int) $x; ?>" data-y="<?php echo (int) $y; ?>" data-name="<?php echo esc_attr( $row['full'] ); ?>" data-covered="<?php echo 'yes' === $row['covered'] ? '1' : '0'; ?>" data-hoods="<?php echo esc_attr( wp_json_encode( $hoods( $row['hoods'] ) ) ); ?>">
							<path class="ms-map__shape" d="<?php echo esc_attr( $paths[ $key ] ); ?>"/>
							<text class="ms-map__label" x="<?php echo (int) $x; ?>" y="<?php echo (int) $y + 14; ?>" text-anchor="middle"><?php echo esc_html( $row['label'] ); ?></text>
						</g>
					<?php endforeach; ?>
					<g class="ms-map__lift">
						<?php foreach ( $data as $key => $row ) : ?>
							<path class="ms-map__stripes<?php echo $key === $current ? ' is-active' : ''; ?>" data-for="<?php echo esc_attr( $key ); ?>" d="<?php echo esc_attr( $paths[ $key ] ); ?>" fill="url(#<?php echo esc_attr( $pattern . ( 'yes' === $row['covered'] ? '' : '-off' ) ); ?>)"/>
						<?php endforeach; ?>
					</g>
					<?php list( $x, $y ) = self::SPOTS[ $current ]; ?>
					<g class="ms-map__tag" style="transform: translate(<?php echo (int) $x; ?>px, <?php echo (int) $y + 9; ?>px)">
						<rect x="-51" y="-21" width="102" height="42"/>
						<ellipse cx="0" cy="-12" rx="12" ry="3"/>
						<image href="<?php echo esc_url( self::img_url( 'map-pin' ) ); ?>" width="43" height="43" x="-21.5" y="-55"/>
						<text class="ms-map__label<?php echo $on ? '' : ' is-off'; ?>" y="5" text-anchor="middle"><?php echo esc_html( $item['label'] ); ?></text>
					</g>
				</svg>
			</div>
			<aside class="ms-panel" aria-live="polite">
				<p class="ms-panel__head"><span><?php echo esc_html( $s['selected'] ); ?></span><b data-name><?php echo esc_html( $item['full'] ); ?></b></p>
				<p class="ms-panel__status<?php echo $on ? '' : ' is-off'; ?>"><span class="ms-ico"><?php echo $this->svg( 'check' ); ?></span><span data-status><?php echo esc_html( $on ? $s['yes'] : $s['no'] ); ?></span></p>
				<div class="ms-panel__hoods"<?php echo ( $on && $hoods( $item['hoods'] ) ) ? '' : ' hidden'; ?>>
					<p><?php echo esc_html( $s['hoods_title'] ); ?></p>
					<ul>
						<?php foreach ( $hoods( $item['hoods'] ) as $hood ) : ?><li><?php echo esc_html( $hood ); ?></li><?php endforeach; ?>
					</ul>
				</div>
				<ul class="ms-panel__points">
					<?php foreach ( $hoods( $s['points'] ) as $i => $point ) : ?>
						<li><span class="ms-ico"><?php echo $this->svg( array( 'clock', 'percent', 'pin-home' )[ $i % 3 ] ); ?></span><?php echo esc_html( $point ); ?></li>
					<?php endforeach; ?>
				</ul>
				<?php
				foreach ( array( 'order' => 'ms-btn ms-btn--brand', 'consult' => 'ms-btn ms-btn--line' ) as $key => $class ) {
					$tag = $this->open_link( $s[ $key . '_link' ], $class );
					echo esc_html( $s[ $key ] ) . "</$tag>";
				}
				?>
			</aside>
		</div>
		<?php
	}
}
