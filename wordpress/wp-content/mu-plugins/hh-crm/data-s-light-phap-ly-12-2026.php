<?php
/**
 * S-Light Tower – pháp lý theo hồ sơ chủ đầu tư (anh Hiệp gửi 14/12/2026) và 4 ảnh từ tờ giới thiệu S-Light của chủ đầu tư.
 * Chỉ đăng tóm tắt số hiệu, ngày văn bản – không đăng bản quét (sổ, giấy phép, hợp đồng).
 * Cập nhật một lần lên web (ghi đè ô pháp lý, quy mô; nối ảnh nếu chưa có).
 *
 * @package HoangHiepCRM
 */

defined( 'ABSPATH' ) || exit;

function hh_slight_pl_1226_meta() {
	return array(
		'hh_p_legal'      => 'Đủ điều kiện bán (Sở Xây dựng 26/9/2026), bảo lãnh VietinBank, sổ đất ở đô thị',
		'hh_p_legal_docs' => implode(
			"\n",
			array(
				'Sở Xây dựng xác nhận 830 căn hộ hình thành trong tương lai đủ điều kiện bán (VB 17777/SXD-QLN, 26/9/2026) – mỗi tòa 415 căn',
				'Ngân hàng VietinBank cam kết phát hành bảo lãnh nghĩa vụ cho người mua (9/2026)',
				'Đất ở tại đô thị, 2 giấy chứng nhận riêng cho lô A2-1 và A2-2 (cấp 25/5/2020); chủ đầu tư giải chấp trước khi ký hợp đồng mua bán theo quy định',
				'Sở Xây dựng thẩm định báo cáo nghiên cứu khả thi (VB 14141/SXD-CPXD, 01/8/2026); khởi công 06/8/2026',
				'Quy hoạch chi tiết 1/500 điều chỉnh (QĐ 365/QĐ-UBND phường Hòa Xuân, 11/3/2026)',
				'Chủ trương đầu tư điều chỉnh (QĐ 206/QĐ-UBND TP Đà Nẵng, 13/01/2026)',
				'Hợp đồng mua bán theo mẫu đã đăng ký với Sở Công Thương (TB 1737/TB-SCT, 4/2026)',
				'Theo thông báo của Sở Xây dựng: chủ đầu tư không bán căn hộ tại dự án cho tổ chức, cá nhân nước ngoài',
			)
		),
		'hh_p_floors'     => '22 tầng nổi + tum, 3 tầng hầm, cao 85,95 m',
		'hh_p_units'      => '830 căn hộ đủ điều kiện bán (mỗi tòa 415 căn)',
		'hh_p_scale'      => 'Đất 5.112 m² (2 lô A2-1, A2-2, mỗi lô 2.556 m²); sàn xây dựng 40.090,3 m²/tòa',
	);
}

function hh_slight_pl_1226_images() {
	$f = static fn( $n, $alt, $title ) => "plugin:img/s-light-tower/s-light-tower-$n.jpg | $alt | thu-vien | $title";
	return array(
		$f( 'phoi-canh-dem-phao-hoa-song-han', 'Phối cảnh S-Light Tower về đêm bên sông Hàn, pháo hoa DIFF phía xa – Sun NeO City Hòa Xuân', 'Phối cảnh đêm pháo hoa' ),
		$f( 'ban-cong-view-song-han-ngay', 'Phối cảnh ban công căn hộ S-Light Tower nhìn ra sông và cầu Hòa Xuân', 'Ban công view sông' ),
		$f( 'ban-cong-view-phao-hoa-dem', 'Phối cảnh ban công căn hộ S-Light Tower ngắm pháo hoa DIFF trên sông Hàn', 'Ban công ngắm pháo hoa' ),
		$f( 'phoi-canh-ven-song-cau-hoa-xuan', 'Phối cảnh S-Light Tower ven sông, cạnh cầu vòm – Sun NeO City Hòa Xuân', 'Phối cảnh ven sông' ),
	);
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 's-light-tower' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			$projects[ $i ]['meta'] = array_merge( (array) ( $p['meta'] ?? array() ), hh_slight_pl_1226_meta() );
			$cur = (string) ( $projects[ $i ]['meta']['hh_p_image_links'] ?? '' );
			$projects[ $i ]['meta']['hh_p_image_links'] = trim( $cur . "\n" . implode( "\n", hh_slight_pl_1226_images() ) );
		}
		return $projects;
	},
	100
);

add_action(
	'init',
	static function () {
		if ( get_option( 'hh_slight_pl_1226' ) ) {
			return;
		}
		$p = get_page_by_path( 's-light-tower', OBJECT, 'du-an' );
		if ( ! $p ) {
			return;
		}
		update_option( 'hh_slight_pl_1226', 1, false );
		foreach ( hh_slight_pl_1226_meta() as $k => $v ) {
			update_post_meta( $p->ID, $k, $v );
		}
		$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
		$add   = array_filter( hh_slight_pl_1226_images(), static fn( $l ) => false === strpos( $links, explode( ' | ', $l )[0] ) );
		if ( $add ) {
			update_post_meta( $p->ID, 'hh_p_image_links', trim( $links . "\n" . implode( "\n", $add ) ) );
			if ( function_exists( 'hh_img_links_queue' ) ) {
				hh_img_links_queue( $p->ID );
			}
		}
		update_post_meta( $p->ID, '_hh_data_touched', time() );
		if ( function_exists( 'hh_cache_purge_ids' ) ) {
			hh_cache_purge_ids( array( $p->ID ), 'pháp lý S-Light' );
		}
	},
	30
);
