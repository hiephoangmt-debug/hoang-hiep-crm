<?php
/**
 * FPT Plaza 4 và FPT Plaza 5 – tiến độ 12/2026: 3 ảnh anh Hiệp gửi 16/12/2026 (anh xác nhận dùng, ghi "ảnh thực tế 12/2026"),
 * mốc tiến độ anh duyệt: FP4 thi công phần thân, đã lên khoảng tầng 16; FP5 thi công móng, tầng hầm (tháp CT01, CT02).
 */

defined( 'ABSPATH' ) || exit;

function hh_fpt_td_1226_data() {
	$f = static fn( $d, $n, $alt ) => "plugin:img/$d/$n.jpg | $alt (ảnh thực tế 12/2026) | tiến độ";
	return array(
		'fpt-plaza-4' => array(
			'lines' => array(
				$f( 'fpt-plaza-4', 'fpt-plaza-4-tien-do-12-2026-than-toa-tang-16', 'Tiến độ FPT Plaza 4 tháng 12/2026: các tòa đang thi công phần thân, đã lên khoảng tầng 16' ),
				$f( 'fpt-plaza-4', 'fpt-plaza-4-tien-do-12-2026-cau-thap-cac-toa', 'Công trường FPT Plaza 4 với cẩu tháp giữa các tòa căn hộ đang xây' ),
			),
			'row'   => '12/2026 | Thi công phần thân, các tòa đã lên khoảng tầng 16 (ảnh thực tế công trường, cập nhật tiến độ 12/2026)',
		),
		'fpt-plaza-5' => array(
			'lines' => array(
				$f( 'fpt-plaza-5', 'fpt-plaza-5-tien-do-12-2026-mong-tang-ham-ct01-ct02', 'Tiến độ FPT Plaza 5 tháng 12/2026: thi công móng, tầng hầm tháp CT01, CT02, phía xa núi Ngũ Hành Sơn' ),
			),
			'row'   => '12/2026 | Thi công móng, tầng hầm tháp CT01, CT02 (ảnh thực tế công trường, cập nhật tiến độ 12/2026)',
		),
	);
}

function hh_fpt_td_1226_merge_links( $cur, $lines ) {
	$add = array_filter( $lines, static fn( $l ) => false === strpos( (string) $cur, explode( ' | ', $l )[0] ) );
	return $add ? trim( $cur . "\n" . implode( "\n", $add ) ) : $cur;
}

function hh_fpt_td_1226_merge_progress( $cur, $row ) {
	$cur = (string) $cur;
	if ( false !== strpos( $cur, 'cập nhật tiến độ 12/2026' ) ) {
		return $cur;
	}
	$rows = '' === trim( $cur ) ? array() : preg_split( '/\r\n|\n/', trim( $cur ) );
	$out  = array();
	$done = false;
	foreach ( $rows as $r ) {
		if ( ! $done && preg_match( '/^\s*(Quý\s+[IVX\d]+\/)?(\d{1,2}\/){0,2}(20(2[7-9]|3\d))\b/u', $r ) ) {
			$out[] = $row;
			$done  = true;
		}
		$out[] = $r;
	}
	if ( ! $done ) {
		$out[] = $row;
	}
	return implode( "\n", $out );
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		$d = hh_fpt_td_1226_data();
		foreach ( $projects as $i => $p ) {
			$s = $p['slug'] ?? '';
			if ( ! isset( $d[ $s ] ) ) {
				continue;
			}
			$projects[ $i ]['meta']['hh_p_image_links'] = hh_fpt_td_1226_merge_links( (string) ( $p['meta']['hh_p_image_links'] ?? '' ), $d[ $s ]['lines'] );
			$projects[ $i ]['meta']['hh_p_progress']    = hh_fpt_td_1226_merge_progress( (string) ( $p['meta']['hh_p_progress'] ?? '' ), $d[ $s ]['row'] );
		}
		return $projects;
	},
	99
);

function hh_fpt_td_1226_apply() {
	if ( get_option( 'hh_fpt_td_1226' ) ) {
		return;
	}
	$ids = array();
	foreach ( hh_fpt_td_1226_data() as $slug => $d ) {
		$p = get_page_by_path( $slug, OBJECT, 'du-an' );
		if ( ! $p ) {
			continue;
		}
		$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
		$new   = hh_fpt_td_1226_merge_links( $links, $d['lines'] );
		if ( $new !== $links ) {
			update_post_meta( $p->ID, 'hh_p_image_links', $new );
			if ( function_exists( 'hh_img_links_queue' ) ) {
				hh_img_links_queue( $p->ID );
			}
		}
		$prog = (string) get_post_meta( $p->ID, 'hh_p_progress', true );
		$newp = hh_fpt_td_1226_merge_progress( $prog, $d['row'] );
		if ( $newp !== $prog ) {
			update_post_meta( $p->ID, 'hh_p_progress', $newp );
		}
		$ids[] = $p->ID;
	}
	update_option( 'hh_fpt_td_1226', 1, false );
	if ( $ids && function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( $ids, 'tiến độ FPT Plaza 4, 5 12/2026' );
	}
}
add_action( 'init', 'hh_fpt_td_1226_apply', 99 );
