<?php
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/** The dark Tehran panel of the "about us" page: service centres on the map and the years badge. */
class Moblshoo_About_Map extends Moblshoo_Widget {
	public function get_name() { return 'ms-about-map'; }
	public function get_title() { return 'نقشه و آمار درباره ما'; }
	public function get_icon() { return 'eicon-google-maps'; }

	protected function register_controls() {
		$this->section( 'content', 'آمار' );
		$this->field( 'number', 'عدد مراکز', '۲۴۷' );
		$this->field( 'label', 'توضیح عدد', 'مراکز خدماتی ما در تهران' );
		$this->field( 'years', 'سال تجربه', '+۱۰' );
		$this->field( 'years_label', 'توضیح سال', 'سال تجربه کار در تهران' );
		$this->end_controls_section();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$paths = json_decode( file_get_contents( MOBLSHOO_DIR . 'assets/svg/map.json' ), true );
		?>
		<div class="ms ms-about">
			<div class="ms-about__panel">
				<div class="ms-about__map">
					<svg viewBox="0 0 760 525" aria-hidden="true"><?php foreach ( $paths as $d ) : ?><path d="<?php echo esc_attr( $d ); ?>"/><?php endforeach; ?></svg>
					<span class="ms-about__dot ms-about__dot--main"></span>
					<span class="ms-about__dot"></span>
					<span class="ms-about__dot"></span>
					<p class="ms-about__count"><strong><?php echo esc_html( $s['number'] ); ?></strong><span><?php echo esc_html( $s['label'] ); ?></span></p>
				</div>
			</div>
			<p class="ms-about__years">
				<span class="ms-ico"><?php echo $this->svg( 'flag-line' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span><strong><?php echo esc_html( $s['years'] ); ?></strong><?php echo esc_html( $s['years_label'] ); ?></span>
			</p>
		</div>
		<?php
	}
}
