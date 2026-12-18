<?php
/**
 * The Filmore Da Nang – "Penthouse cuối" (tin + ảnh chủ đầu tư anh Hiệp gửi 18/12/2026):
 * 218,8 m² thông tầng 23 – 24, 3 ban công, 4 lớp view, sở hữu lâu dài, sẵn sàng bàn giao;
 * chiết khấu 6% khi thanh toán nhanh, miễn phí quản lý 1 năm. Không dùng ảnh poster.
 */

defined( 'ABSPATH' ) || exit;

function hh_filmore_ph_1812_meta() {
	return array(
		'hh_p_offer_title'     => 'Penthouse cuối cùng 218,8 m² thông tầng 23 – 24: chiết khấu 6% khi thanh toán nhanh, miễn phí quản lý 1 năm',
		'hh_p_penthouse_desc'  => 'Tháng 12/2026 The Filmore còn căn penthouse cuối cùng: 218,8 m² (tim tường), thông tầng 23 – 24, 3 ban công, 4 lớp view sông Hàn – cầu Rồng – thành phố – biển, sở hữu lâu dài, hoàn thiện và sẵn sàng bàn giao. Ưu đãi: chiết khấu 6% khi thanh toán nhanh, miễn phí quản lý 1 năm. Dự án có 4 căn penthouse thông tầng trên các tầng 21 – 24, diện tích tim tường 218,8 – 269,1 m² (thông thủy 206,4 – 254 m²).',
		'hh_p_penthouse_table' => "Penthouse thông tầng 23 – 24 (căn cuối cùng) | 218,8 m² | – | Liên hệ – chiết khấu 6% khi thanh toán nhanh",
	);
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'the-filmore-da-nang' === ( $p['slug'] ?? '' ) ) {
				foreach ( hh_filmore_ph_1812_meta() as $k => $v ) {
					$projects[ $i ]['meta'][ $k ] = $v;
				}
			}
		}
		return $projects;
	},
	120
);

function hh_filmore_ph_1812_apply() {
	if ( get_option( 'hh_filmore_ph_1812' ) ) {
		return;
	}
	$p = get_page_by_path( 'the-filmore-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	foreach ( hh_filmore_ph_1812_meta() as $k => $v ) {
		update_post_meta( $p->ID, $k, $v );
	}
	update_option( 'hh_filmore_ph_1812', 1, false );
	if ( function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( array( $p->ID ), 'penthouse cuối The Filmore 18/12/2026' );
	}
}
add_action( 'init', 'hh_filmore_ph_1812_apply', 130 );
