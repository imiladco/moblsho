<?php
/**
 * A price table with real table markup: caption, column headers and row headers.
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class Moblshoo_Table extends Moblshoo_Widget {
	public function get_name() { return 'ms-table'; }
	public function get_title() { return 'جدول تعرفه'; }
	public function get_icon() { return 'eicon-table'; }

	protected function register_controls() {
		$this->section( 'content', 'جدول' );
		$this->field( 'caption', 'عنوان جدول (برای صفحه‌خوان و گوگل)', 'تعرفه خدمات' );
		$this->field( 'head1', 'ستون ۱', 'نوع خدمت' );
		$this->field( 'head2', 'ستون ۲', 'واحد محاسبه' );
		$this->field( 'head3', 'ستون ۳', 'قیمت' );
		$this->field( 'note3', 'توضیح ستون ۳', '(تومان)' );
		$r = new Repeater();
		$this->rep_text( $r, 'name', 'خدمت' );
		$this->rep_text( $r, 'unit', 'واحد' );
		$this->rep_text( $r, 'price', 'قیمت' );
		$this->rep_link( $r );
		$this->repeater_field( 'rows', 'ردیف‌ها', $r, array( array( 'name' => 'شست‌وشوی مبلمان', 'unit' => 'هر نفر', 'price' => '۲۵۰,۰۰۰' ) ), '{{{ name }}}' );
		$this->end_controls_section();
		$this->color_controls( array( 'line' => 'خط‌ها', 'muted' => 'متن ردیف‌ها', 'title' => 'سرستون' ) );
		$this->type_controls( array( 'ms-table' => 'جدول' ) );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<div class="ms ms-table-wrap">
			<table class="ms-table">
				<caption><?php echo esc_html( $s['caption'] ); ?></caption>
				<thead><tr>
					<th scope="col"><?php echo esc_html( $s['head1'] ); ?></th>
					<th scope="col"><?php echo esc_html( $s['head2'] ); ?></th>
					<th scope="col"><?php echo esc_html( $s['head3'] ); ?> <small><?php echo esc_html( $s['note3'] ); ?></small></th>
				</tr></thead>
				<tbody>
					<?php foreach ( $s['rows'] as $row ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $row['name'] ?? '' ); ?></th>
							<td><?php echo esc_html( $row['unit'] ?? '' ); ?></td>
							<td><?php
							if ( ! empty( $row['link']['url'] ) ) {
								echo '<a class="ms-table__link" href="' . esc_url( $row['link']['url'] ) . '">' . esc_html( $row['price'] ?? '' ) . '</a>';
							} else {
								echo esc_html( $row['price'] ?? '' );
							}
							?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
	}
}
