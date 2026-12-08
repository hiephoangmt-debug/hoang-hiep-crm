<?php
/**
 * 08/12/2026 (anh Hiệp): ghi rõ thời hạn đất trên trang dự án đã nhập sẵn trên web –
 * Nobu Residences: đất thương mại dịch vụ đến 31/12/2060; Wyndham Soleil: 50 năm từ 10/2017, đến khoảng tháng 10/2067.
 * Lượt nhập dữ liệu không đè trường đã có, nên sửa trực tiếp 1 lần: chỉ thay khi trên web vẫn đúng câu cũ do web nhập.
 */

defined( 'ABSPATH' ) || exit;

function hh_thoi_han_1226_data() {
	return array(
		'nobu-da-nang'           => array(
			'meta'    => array(
				'hh_p_legal'     => array( 'Đất thương mại dịch vụ, thời hạn đến năm 2060 (theo một số nguồn phân phối)', 'Đất thương mại dịch vụ, thời hạn đến 31/12/2060' ),
				'hh_p_ownership' => array( 'Các nguồn chưa thống nhất: trang phân phối ghi sở hữu lâu dài cho người Việt Nam và 50 năm cho người nước ngoài, nguồn khác ghi thời hạn đến 2060 theo đất thương mại dịch vụ – cần đối chiếu hợp đồng mua bán', 'Sở hữu có thời hạn đến 31/12/2060 (đất thương mại dịch vụ), không phải sở hữu lâu dài' ),
			),
			'content' => array(
				array( 'Về thời hạn sở hữu, các nguồn chưa thống nhất (sở hữu lâu dài cho người Việt hoặc đến năm 2060 theo đất thương mại dịch vụ), người mua nên đối chiếu hợp đồng.', 'Dự án nằm trên đất thương mại dịch vụ, thời hạn đến 31/12/2060 – căn hộ sở hữu có thời hạn, không phải lâu dài.' ),
			),
		),
		'wyndham-soleil-da-nang' => array(
			'meta'    => array(
				'hh_p_ownership' => array( 'Căn hộ khách sạn thời hạn 50 năm theo thời hạn sử dụng đất của dự án', 'Căn hộ khách sạn thời hạn 50 năm từ 10/2017, đến khoảng tháng 10/2067 (theo thời hạn sử dụng đất của dự án)' ),
			),
			'content' => array(
				array( 'Sản phẩm là căn hộ khách sạn trên đất thương mại dịch vụ, thời hạn 50 năm.', 'Sản phẩm là căn hộ khách sạn trên đất thương mại dịch vụ, thời hạn 50 năm từ 10/2017 – đến khoảng tháng 10/2067.' ),
			),
			'excerpt' => array( 'căn hộ khách sạn 50 năm do Wyndham vận hành', 'căn hộ khách sạn thời hạn đến 2067 do Wyndham vận hành' ),
		),
	);
}

function hh_thoi_han_1226_apply() {
	if ( get_option( 'hh_thoi_han_1226' ) ) {
		return;
	}
	foreach ( hh_thoi_han_1226_data() as $slug => $d ) {
		$p = get_page_by_path( $slug, OBJECT, 'du-an' );
		if ( ! $p ) {
			continue;
		}
		foreach ( $d['meta'] as $key => $pair ) {
			if ( (string) get_post_meta( $p->ID, $key, true ) === $pair[0] ) {
				update_post_meta( $p->ID, $key, $pair[1] );
			}
		}
		$upd = array();
		$c   = (string) $p->post_content;
		foreach ( $d['content'] as $pair ) {
			$c = str_replace( $pair[0], $pair[1], $c );
		}
		if ( $c !== (string) $p->post_content ) {
			$upd['post_content'] = $c;
		}
		if ( ! empty( $d['excerpt'] ) && false !== strpos( (string) $p->post_excerpt, $d['excerpt'][0] ) ) {
			$upd['post_excerpt'] = str_replace( $d['excerpt'][0], $d['excerpt'][1], (string) $p->post_excerpt );
		}
		if ( $upd ) {
			wp_update_post( array( 'ID' => $p->ID ) + $upd );
		}
	}
	update_option( 'hh_thoi_han_1226', 1, false );
	do_action( 'litespeed_purge_all' );
}
add_action( 'init', 'hh_thoi_han_1226_apply', 99 );
