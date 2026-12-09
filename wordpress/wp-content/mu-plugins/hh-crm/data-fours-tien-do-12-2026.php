<?php
/**
 * FourS Tower – tiến độ xây dựng 12/2026: 7 ảnh flycam công trường anh Hiệp gửi 09/12/2026
 * (img/fours-tower/fours-tower-tien-do-12-2026-*.jpg). Ảnh vào "Ảnh tiến độ thực tế" của trang tổng FourS Tower và
 * trang từng tòa F1, F2, F5; bảng "Tiến độ xây dựng" thêm mốc 12/2026. Chỉ mô tả những gì thấy trong ảnh,
 * không ghi tầng / tòa cụ thể khi ảnh không cho biết.
 */

defined( 'ABSPATH' ) || exit;

function hh_fours_td_1226_slugs() {
	return array( 'fours-tower', 'fours-tower-f1-thap-tung', 'fours-tower-f2-thap-mai', 'fours-tower-f5-thap-cuc' );
}

function hh_fours_td_1226_lines() {
	$f = static fn( $n, $alt ) => "plugin:img/fours-tower/fours-tower-tien-do-12-2026-$n.jpg | $alt (ảnh thực tế 12/2026) | tiến độ";
	return array(
		$f( 'truc-duong-trung-tam-4-khu', 'Công trường FourS Tower hai bên trục đường trung tâm: các khu đang dựng khung cột, thi công sàn tầng 1 và móng, nhiều cẩu tháp' ),
		$f( 'nga-tu-toa-dang-dung-khung', 'Một tòa FourS Tower ở góc ngã tư đang dựng khung cột các tầng thấp, có cẩu tháp' ),
		$f( 'truc-duong-huong-ngu-hanh-son', 'Công trường FourS Tower nhìn dọc trục đường về phía Ngũ Hành Sơn' ),
		$f( 'truc-duong-huong-trung-tam', 'Công trường FourS Tower nhìn dọc trục đường về phía trung tâm Đà Nẵng' ),
		$f( 'san-tang-1-va-cau-thap', 'Mặt sàn đang thi công và cẩu tháp tại công trường FourS Tower' ),
		$f( 'san-tang-1-goc-duong', 'Khu FourS Tower ở góc đường đang thi công phần sàn, cột thép chờ' ),
		$f( 'toan-canh-song-co-co', 'Toàn cảnh khu FourS Tower với các cẩu tháp giữa khu dân cư, phía xa là sông và trung tâm Đà Nẵng' ),
	);
}

function hh_fours_td_1226_progress() {
	return '12/2026 | Công trường FourS Tower thi công đồng loạt với nhiều cẩu tháp: một tòa đang dựng khung cột các tầng thấp, các khu khác đang thi công móng, sàn tầng 1 (theo ảnh flycam công trường 12/2026)';
}

/** Thêm ảnh vào danh sách ảnh (giữ nguyên ảnh đã có). */
function hh_fours_td_1226_merge_links( $cur ) {
	$add = array_filter( hh_fours_td_1226_lines(), static fn( $l ) => false === strpos( (string) $cur, explode( ' | ', $l )[0] ) );
	return $add ? trim( $cur . "\n" . implode( "\n", $add ) ) : $cur;
}

/** Thêm mốc 12/2026 vào bảng tiến độ (nếu chưa có), đặt trước các mốc dự kiến về sau. */
function hh_fours_td_1226_merge_progress( $cur ) {
	$cur = (string) $cur;
	if ( false !== strpos( $cur, 'flycam công trường 12/2026' ) ) {
		return $cur;
	}
	$rows = '' === trim( $cur ) ? array() : preg_split( '/\r\n|\n/', trim( $cur ) );
	$out  = array();
	$done = false;
	foreach ( $rows as $r ) {
		// Mốc tương lai (2027 trở đi) đứng sau mốc 12/2026.
		if ( ! $done && preg_match( '/^\s*(\d{1,2}\/)?(\d{1,2}\/)?(20(2[7-9]|3\d))\b/', $r ) ) {
			$out[] = hh_fours_td_1226_progress();
			$done  = true;
		}
		$out[] = $r;
	}
	if ( ! $done ) {
		$out[] = hh_fours_td_1226_progress();
	}
	return implode( "\n", $out );
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( ! in_array( $p['slug'] ?? '', hh_fours_td_1226_slugs(), true ) ) {
				continue;
			}
			$projects[ $i ]['meta']['hh_p_image_links'] = hh_fours_td_1226_merge_links( (string) ( $p['meta']['hh_p_image_links'] ?? '' ) );
			$projects[ $i ]['meta']['hh_p_progress']    = hh_fours_td_1226_merge_progress( (string) ( $p['meta']['hh_p_progress'] ?? '' ) );
		}
		return $projects;
	},
	99
);

/** Trang đã nhập sẵn trên web: thêm ảnh + mốc tiến độ một lần (lượt nhập dữ liệu không đè ô đã có). */
function hh_fours_td_1226_apply() {
	if ( get_option( 'hh_fours_td_1226' ) ) {
		return;
	}
	foreach ( hh_fours_td_1226_slugs() as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'du-an' );
		if ( ! $p ) {
			continue;
		}
		$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
		$new   = hh_fours_td_1226_merge_links( $links );
		if ( $new !== $links ) {
			update_post_meta( $p->ID, 'hh_p_image_links', $new );
		}
		$prog = (string) get_post_meta( $p->ID, 'hh_p_progress', true );
		$newp = hh_fours_td_1226_merge_progress( $prog );
		if ( $newp !== $prog ) {
			update_post_meta( $p->ID, 'hh_p_progress', $newp );
		}
	}
	if ( function_exists( 'hh_img_links_requeue_all' ) ) {
		hh_img_links_requeue_all();
	}
	update_option( 'hh_fours_td_1226', 1, false );
	do_action( 'litespeed_purge_all' );
}
add_action( 'init', 'hh_fours_td_1226_apply', 99 );
