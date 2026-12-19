<?php
/**
 * Casamia Balanca Hội An – ảnh thực tế cập nhật tiến độ 18/12/2026 (Clubhouse, dãy nhà vườn, nhà mẫu) từ thư mục Drive anh Hiệp gửi 19/12/2026
 * (dùng bộ "ảnh cập nhật không logo"). Chỉ thêm ảnh, không thêm mốc tiến độ mới.
 */
defined( 'ABSPATH' ) || exit;

function hh_casamia_td_1812_lines() {
	$f = static fn( $n, $alt ) => "plugin:img/casamia-balanca/casamia-balanca-tien-do-18-12-2026-$n.jpg | $alt (ảnh thực tế 18/12/2026) | tiến độ";
	return array(
		$f( 'clubhouse-flycam', 'Clubhouse Casamia Balanca nhìn từ flycam: khối nhà gạch đỏ giữa vườn dừa đã hoàn thiện mặt ngoài' ),
		$f( 'clubhouse-flycam-2', 'Clubhouse Casamia Balanca và cảnh quan xung quanh từ trên cao' ),
		$f( 'clubhouse-mat-tien-ho-boi', 'Mặt tiền Clubhouse Casamia Balanca phía hồ bơi' ),
		$f( 'clubhouse-toan-khoi', 'Toàn khối Clubhouse Casamia Balanca' ),
		$f( 'clubhouse-san-thuong-xanh', 'Sân thượng phủ xanh của Clubhouse Casamia Balanca' ),
		$f( 'clubhouse-loi-vao', 'Lối vào kính Clubhouse Casamia Balanca' ),
		$f( 'clubhouse-quay-bar-bep', 'Clubhouse Casamia Balanca: khu quầy bar, bếp đang hoàn thiện nội thất' ),
		$f( 'clubhouse-nha-hang', 'Clubhouse Casamia Balanca: khu nhà hàng đang lắp đặt bàn ghế' ),
		$f( 'clubhouse-khan-dai-cau-thang', 'Clubhouse Casamia Balanca: khán đài bậc và cầu thang đang thi công' ),
		$f( 'clubhouse-lap-dat-quay', 'Clubhouse Casamia Balanca: lắp đặt quầy phục vụ' ),
		$f( 'nha-vuon-mat-tien-cay-xanh', 'Dãy nhà vườn Casamia Balanca hoàn thiện mặt ngoài, ban công phủ cây xanh' ),
		$f( 'nha-vuon-day-pho', 'Dãy nhà vườn Casamia Balanca nhìn từ trên cao' ),
		$f( 'nha-vuon-ban-cong-cay-leo', 'Nhà vườn Casamia Balanca: ban công và cây leo mặt tiền' ),
		$f( 'nha-vuon-lap-dat-cay-leo', 'Lắp đặt cây leo mặt tiền nhà vườn Casamia Balanca' ),
		$f( 'nha-mau-bep-phong-an', 'Nhà mẫu Casamia Balanca: bếp và phòng ăn' ),
		$f( 'nha-mau-phong-khach', 'Nhà mẫu Casamia Balanca: phòng khách và kệ sách' ),
		$f( 'nha-mau-goc-doc-sach', 'Nhà mẫu Casamia Balanca: góc đọc sách' ),
		$f( 'nha-mau-phong-khach-hoan-thien', 'Nhà mẫu Casamia Balanca: phòng khách đang hoàn thiện' ),
	);
}

function hh_casamia_td_1812_merge( $cur ) {
	$cur = (string) $cur;
	foreach ( hh_casamia_td_1812_lines() as $l ) {
		if ( false === strpos( $cur, strtok( $l, ' ' ) ) ) {
			$cur .= ( '' === trim( $cur ) ? '' : "\n" ) . $l;
		}
	}
	return $cur;
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'casamia-balanca-hoi-an' === ( $p['slug'] ?? '' ) ) {
				$projects[ $i ]['meta']['hh_p_image_links'] = hh_casamia_td_1812_merge( $p['meta']['hh_p_image_links'] ?? '' );
			}
		}
		return $projects;
	},
	99
);

function hh_casamia_td_1812_apply() {
	if ( get_option( 'hh_casamia_td_1812' ) ) {
		return;
	}
	$p = get_page_by_path( 'casamia-balanca-hoi-an', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
	$new   = hh_casamia_td_1812_merge( $links );
	if ( $new !== $links ) {
		update_post_meta( $p->ID, 'hh_p_image_links', $new );
		if ( function_exists( 'hh_img_links_queue' ) ) {
			hh_img_links_queue( $p->ID );
		}
	}
	update_option( 'hh_casamia_td_1812', 1, false );
	if ( function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( array( $p->ID ), 'Casamia Balanca: ảnh tiến độ 18/12/2026' );
	}
}
add_action( 'init', 'hh_casamia_td_1812_apply', 120 );
