<?php
/**
 * Penthouse Spana Tower – CSƯĐ 05/Spana Tower/SPG/12-2026 (áp dụng từ 28/12/2026, anh Hiệp gửi 28/12/2026):
 * giữ nguyên chiết khấu (quà an cư 3%, không vay 5%, TTS 95% 5% đến 25/01/2027, HTLS 22 tháng, Sun Early Key 70-30);
 * điểm mới: tiền cọc penthouse khi ký HĐTHNV là 300 triệu. Không đăng mã căn, không đăng giá mẫu trong phiếu tính giá.
 * NHÁP: chưa require trong hh-crm.php / packaging cho tới khi anh Hiệp trả lời "đăng".
 */

defined( 'ABSPATH' ) || exit;

function hh_penthouse_spana_csbh05() {
	return array(
		'content' => array(
			'Đặt cọc 100 triệu với Studio, 1PN+, 2PN và 150 triệu với 3PN. Miễn phí quản lý' => 'Theo chính sách CSƯĐ 05 (áp dụng từ 28/12/2026), penthouse đặt cọc 300 triệu khi ký hợp đồng thực hiện nguyện vọng; căn hộ thường cọc 100 triệu (Studio, 1PN+, 2PN) hoặc 150 triệu (3PN). Miễn phí quản lý',
			'CSƯĐ 04/Spana Tower/SPG/07-2026 và phiếu tính giá 12/2026' => 'CSƯĐ 04/Spana Tower/SPG/07-2026, CSƯĐ 05/Spana Tower/SPG/12-2026 (từ 28/12/2026) và phiếu tính giá 12/2026',
		),
		'policy'  => array(
			'Booking 100 triệu/vị trí · đặt cọc 100 triệu (Studio, 1PN+, 2PN) · 150 triệu (3PN)' => 'Booking 100 triệu/vị trí · đặt cọc penthouse 300 triệu (CSƯĐ 05, từ 28/12/2026)',
		),
		'faq_add' => 'Đặt cọc penthouse Spana Tower bao nhiêu? | 300 triệu khi ký hợp đồng thực hiện nguyện vọng, theo chính sách CSƯĐ 05 áp dụng từ 28/12/2026. Chiết khấu giữ nguyên: quà tặng an cư 3%, không vay 5%, thanh toán sớm 95% thêm 5% (chậm nhất 25/01/2027).',
	);
}

function hh_penthouse_spana_csbh05_swap( $text, $pairs ) {
	foreach ( $pairs as $old => $new ) {
		if ( false === strpos( $text, $new ) ) {
			$text = str_replace( $old, $new, $text );
		}
	}
	return $text;
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		$c = hh_penthouse_spana_csbh05();
		foreach ( $projects as $i => $p ) {
			if ( 'penthouse-spana-tower' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			$projects[ $i ]['content']             = hh_penthouse_spana_csbh05_swap( (string) ( $p['content'] ?? '' ), $c['content'] );
			$projects[ $i ]['meta']['hh_p_policy'] = hh_penthouse_spana_csbh05_swap( (string) ( $p['meta']['hh_p_policy'] ?? '' ), $c['policy'] );
			$faq = (string) ( $p['meta']['hh_p_faq'] ?? '' );
			if ( false === strpos( $faq, 'Đặt cọc penthouse Spana Tower bao nhiêu?' ) ) {
				$projects[ $i ]['meta']['hh_p_faq'] = trim( $faq . "\n" . $c['faq_add'] );
			}
		}
		return $projects;
	},
	55
);

// Sửa một lần trên web: bài, khối chính sách, hỏi đáp đang có.
add_action(
	'init',
	static function () {
		if ( get_option( 'hh_penthouse_spana_csbh05' ) ) {
			return;
		}
		$c     = hh_penthouse_spana_csbh05();
		$found = get_posts( array( 'post_type' => 'du-an', 'name' => 'penthouse-spana-tower', 'post_status' => 'any', 'numberposts' => 1 ) );
		if ( $found ) {
			$post    = $found[0];
			$content = hh_penthouse_spana_csbh05_swap( (string) $post->post_content, $c['content'] );
			if ( $content !== $post->post_content ) {
				wp_update_post( array( 'ID' => $post->ID, 'post_content' => $content ) );
			}
			$pol = (string) get_post_meta( $post->ID, 'hh_p_policy', true );
			$new = hh_penthouse_spana_csbh05_swap( $pol, $c['policy'] );
			if ( $new !== $pol ) {
				update_post_meta( $post->ID, 'hh_p_policy', $new );
			}
			$faq = (string) get_post_meta( $post->ID, 'hh_p_faq', true );
			if ( '' !== $faq && false === strpos( $faq, 'Đặt cọc penthouse Spana Tower bao nhiêu?' ) ) {
				update_post_meta( $post->ID, 'hh_p_faq', trim( $faq . "\n" . $c['faq_add'] ) );
			}
			update_post_meta( $post->ID, '_hh_data_touched', time() );
			if ( function_exists( 'hh_cache_purge_ids' ) ) {
				hh_cache_purge_ids( array( $post->ID ), 'CSƯĐ 05 penthouse Spana' );
			}
		}
		update_option( 'hh_penthouse_spana_csbh05', 1, false );
	},
	134
);
