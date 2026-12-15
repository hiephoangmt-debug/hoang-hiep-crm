<?php
/**
 * Capital Square – tiến độ xây dựng 12/2026: 3 ảnh flycam anh Hiệp gửi 15/12/2026
 * (img/capital-square/capital-square-tien-do-12-2026-*.jpg; ảnh 4 đã làm mờ biển quảng cáo của đơn vị khác,
 * 2 ảnh có chữ chìm không dùng). Theo thông tin cập nhật 12/2026: các tòa tháp trọng điểm đã lên tầng 14.
 */

defined( 'ABSPATH' ) || exit;

function hh_cs_td_1226_slugs() {
	return array( 'capital-square-da-nang' );
}

function hh_cs_td_1226_lines() {
	$f = static fn( $n, $alt ) => "plugin:img/capital-square/capital-square-tien-do-12-2026-$n.jpg | $alt (ảnh thực tế 12/2026) | tiến độ";
	return array(
		$f( 'toan-canh-huong-cau-rong', 'Tiến độ Capital Square tháng 12/2026: các tòa tháp bờ Đông sông Hàn đang lên thân, phía xa là cầu Rồng' ),
		$f( 'ben-song-han', 'Công trường Capital Square nhìn từ sông Hàn, nhiều cẩu tháp, các tòa đang xây phần thân' ),
		$f( 'truc-tran-hung-dao-ngo-quyen', 'Capital Square bên trục Trần Hưng Đạo – Ngô Quyền, phía xa sông Hàn và bán đảo Sơn Trà' ),
		$f( 'canh-cau-thap-ben-song', 'Công trường Capital Square với nhiều cẩu tháp, sông Hàn phía sau' ),
		$f( 'nhin-tu-tren-cao-cac-toa', 'Capital Square nhìn từ trên cao: các tòa đang xây phần thân' ),
	);
}

function hh_cs_td_1226_progress() {
	return '12/2026 | Các tòa tháp trọng điểm đã lên tới tầng 14 (theo thông tin cập nhật tiến độ 12/2026, ảnh flycam công trường)';
}

function hh_cs_td_1226_merge_links( $cur ) {
	$add = array_filter( hh_cs_td_1226_lines(), static fn( $l ) => false === strpos( (string) $cur, explode( ' | ', $l )[0] ) );
	return $add ? trim( $cur . "\n" . implode( "\n", $add ) ) : $cur;
}

function hh_cs_td_1226_merge_progress( $cur ) {
	$cur = (string) $cur;
	if ( false !== strpos( $cur, 'cập nhật tiến độ 12/2026' ) ) {
		return $cur;
	}
	$rows = '' === trim( $cur ) ? array() : preg_split( '/\r\n|\n/', trim( $cur ) );
	$out  = array();
	$done = false;
	foreach ( $rows as $r ) {
		if ( ! $done && preg_match( '/^\s*(Quý\s+[IVX]+\/)?(\d{1,2}\/)?(20(2[7-9]|3\d))\b/u', $r ) ) {
			$out[] = hh_cs_td_1226_progress();
			$done  = true;
		}
		$out[] = $r;
	}
	if ( ! $done ) {
		$out[] = hh_cs_td_1226_progress();
	}
	return implode( "\n", $out );
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( ! in_array( $p['slug'] ?? '', hh_cs_td_1226_slugs(), true ) ) {
				continue;
			}
			$projects[ $i ]['meta']['hh_p_image_links'] = hh_cs_td_1226_merge_links( (string) ( $p['meta']['hh_p_image_links'] ?? '' ) );
			$projects[ $i ]['meta']['hh_p_progress']    = hh_cs_td_1226_merge_progress( (string) ( $p['meta']['hh_p_progress'] ?? '' ) );
		}
		return $projects;
	},
	99
);

function hh_cs_td_1226_apply() {
	if ( get_option( 'hh_cs_td_1226b' ) ) {
		return;
	}
	$ids = array();
	foreach ( hh_cs_td_1226_slugs() as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'du-an' );
		if ( ! $p ) {
			continue;
		}
		$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
		$new   = hh_cs_td_1226_merge_links( $links );
		if ( $new !== $links ) {
			update_post_meta( $p->ID, 'hh_p_image_links', $new );
			if ( function_exists( 'hh_img_links_queue' ) ) {
				hh_img_links_queue( $p->ID );
			}
		}
		$prog = (string) get_post_meta( $p->ID, 'hh_p_progress', true );
		$newp = hh_cs_td_1226_merge_progress( $prog );
		if ( $newp !== $prog ) {
			update_post_meta( $p->ID, 'hh_p_progress', $newp );
		}
		$ids[] = $p->ID;
	}
	update_option( 'hh_cs_td_1226b', 1, false );
	if ( $ids && function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( $ids, 'tiến độ Capital Square 12/2026' );
	}
}
add_action( 'init', 'hh_cs_td_1226_apply', 99 );
