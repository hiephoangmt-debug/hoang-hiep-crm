<?php
/**
 * Symphony 5 (Sun Symphony Residence) – tiến độ xây dựng 12/2026: 4 ảnh công trường anh Hiệp gửi 16/12/2026,
 * anh xác nhận ảnh thực tế 12/2026 và mốc "Thi công phần móng, tầng hầm".
 */

defined( 'ABSPATH' ) || exit;

function hh_sym5_td_1226_slugs() {
	return array( 'symphony-5-sun-symphony-residence' );
}

function hh_sym5_td_1226_lines() {
	$f = static fn( $n, $alt ) => "plugin:img/sun-symphony-5/sun-symphony-5-tien-do-12-2026-$n.jpg | $alt (ảnh thực tế 12/2026) | tiến độ";
	return array(
		$f( 'toan-canh-ben-song-han', 'Tiến độ Symphony 5 tháng 12/2026: công trường cạnh các tòa Sun Symphony đã xây, phía sau sông Hàn và cầu Thuận Phước' ),
		$f( 'cau-thap-mong-tang-ham', 'Công trường Symphony 5 với cẩu tháp, đang làm tường vây và tầng hầm' ),
		$f( 'nhin-tu-tren-cao-huong-bien', 'Symphony 5 nhìn từ trên cao: đang thi công phần móng, phía xa biển Mỹ Khê' ),
		$f( 'coc-dai-mong-can-canh', 'Cận cảnh thi công cọc và đài móng Symphony 5' ),
	);
}

function hh_sym5_td_1226_progress() {
	return '12/2026 | Thi công phần móng, tầng hầm (ảnh thực tế công trường, cập nhật tiến độ 12/2026)';
}

function hh_sym5_td_1226_merge_links( $cur ) {
	$add = array_filter( hh_sym5_td_1226_lines(), static fn( $l ) => false === strpos( (string) $cur, explode( ' | ', $l )[0] ) );
	return $add ? trim( $cur . "\n" . implode( "\n", $add ) ) : $cur;
}

function hh_sym5_td_1226_merge_progress( $cur ) {
	$cur = (string) $cur;
	if ( false !== strpos( $cur, 'cập nhật tiến độ 12/2026' ) ) {
		return $cur;
	}
	$rows = '' === trim( $cur ) ? array() : preg_split( '/\r\n|\n/', trim( $cur ) );
	$out  = array();
	$done = false;
	foreach ( $rows as $r ) {
		if ( ! $done && preg_match( '/^\s*(Quý\s+[IVX]+\/)?(\d{1,2}\/){0,2}(20(2[7-9]|3\d))\b/u', $r ) ) {
			$out[] = hh_sym5_td_1226_progress();
			$done  = true;
		}
		$out[] = $r;
	}
	if ( ! $done ) {
		$out[] = hh_sym5_td_1226_progress();
	}
	return implode( "\n", $out );
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( ! in_array( $p['slug'] ?? '', hh_sym5_td_1226_slugs(), true ) ) {
				continue;
			}
			$projects[ $i ]['meta']['hh_p_image_links'] = hh_sym5_td_1226_merge_links( (string) ( $p['meta']['hh_p_image_links'] ?? '' ) );
			$projects[ $i ]['meta']['hh_p_progress']    = hh_sym5_td_1226_merge_progress( (string) ( $p['meta']['hh_p_progress'] ?? '' ) );
		}
		return $projects;
	},
	99
);

function hh_sym5_td_1226_apply() {
	if ( get_option( 'hh_sym5_td_1226b' ) ) {
		return;
	}
	$ids = array();
	foreach ( hh_sym5_td_1226_slugs() as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'du-an' );
		if ( ! $p ) {
			continue;
		}
		$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
		$new   = hh_sym5_td_1226_merge_links( $links );
		if ( $new !== $links ) {
			update_post_meta( $p->ID, 'hh_p_image_links', $new );
			if ( function_exists( 'hh_img_links_queue' ) ) {
				hh_img_links_queue( $p->ID );
			}
		}
		$prog = (string) get_post_meta( $p->ID, 'hh_p_progress', true );
		$newp = hh_sym5_td_1226_merge_progress( $prog );
		if ( $newp !== $prog ) {
			update_post_meta( $p->ID, 'hh_p_progress', $newp );
		}
		$ids[] = $p->ID;
	}
	update_option( 'hh_sym5_td_1226b', 1, false );
	if ( $ids && function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( $ids, 'tiến độ Symphony 5 12/2026' );
	}
}
add_action( 'init', 'hh_sym5_td_1226_apply', 99 );
