<?php
/**
 * Sun Solar Residence – lễ cất nóc 17/12/2026: 2 ảnh thực tế buổi lễ trên mái anh Hiệp gửi 17/12/2026.
 * Mốc tiến độ theo tin anh gửi (anh trả lời "đăng" 17/12/2026); bàn giao dự kiến giữ theo dữ liệu dự án.
 */

defined( 'ABSPATH' ) || exit;

function hh_solar_td_1226_slugs() {
	return array( 'sun-solar-residence' );
}

function hh_solar_td_1226_lines() {
	$f = static fn( $n, $alt ) => "plugin:img/sun-solar/sun-solar-le-cat-noc-17-12-2026-$n.jpg | $alt (ảnh thực tế 17/12/2026) | tiến độ";
	return array(
		$f( 'san-le-tren-mai', 'Lễ cất nóc Sun Solar Residence trên mái tòa tháp 9 Lê Duẩn, phía sau là khách sạn bên sông Hàn' ),
		$f( 'phat-bieu', 'Phát biểu tại lễ cất nóc Sun Solar Residence ngày 17/12/2026' ),
	);
}

function hh_solar_td_1226_progress() {
	return '17/12/2026 | Lễ cất nóc tòa tháp Sun Solar Residence (ảnh thực tế, cập nhật tiến độ 12/2026)';
}

function hh_solar_td_1226_merge_links( $cur ) {
	$add = array_filter( hh_solar_td_1226_lines(), static fn( $l ) => false === strpos( (string) $cur, explode( ' | ', $l )[0] ) );
	return $add ? trim( $cur . "\n" . implode( "\n", $add ) ) : $cur;
}

function hh_solar_td_1226_merge_progress( $cur ) {
	$cur = (string) $cur;
	if ( false !== strpos( $cur, 'cập nhật tiến độ 12/2026' ) ) {
		return $cur;
	}
	$rows = '' === trim( $cur ) ? array() : preg_split( '/\r\n|\n/', trim( $cur ) );
	$out  = array();
	$done = false;
	foreach ( $rows as $r ) {
		if ( ! $done && preg_match( '/^\s*(Quý\s+[IVX]+\/)?(\d{1,2}\/){0,2}(20(2[7-9]|3\d))\b/u', $r ) ) {
			$out[] = hh_solar_td_1226_progress();
			$done  = true;
		}
		$out[] = $r;
	}
	if ( ! $done ) {
		$out[] = hh_solar_td_1226_progress();
	}
	return implode( "\n", $out );
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( ! in_array( $p['slug'] ?? '', hh_solar_td_1226_slugs(), true ) ) {
				continue;
			}
			$projects[ $i ]['meta']['hh_p_image_links'] = hh_solar_td_1226_merge_links( (string) ( $p['meta']['hh_p_image_links'] ?? '' ) );
			$projects[ $i ]['meta']['hh_p_progress']    = hh_solar_td_1226_merge_progress( (string) ( $p['meta']['hh_p_progress'] ?? '' ) );
		}
		return $projects;
	},
	99
);

function hh_solar_td_1226_apply() {
	if ( get_option( 'hh_solar_td_1226b' ) ) {
		return;
	}
	$ids = array();
	foreach ( hh_solar_td_1226_slugs() as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'du-an' );
		if ( ! $p ) {
			continue;
		}
		$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
		$new   = hh_solar_td_1226_merge_links( $links );
		if ( $new !== $links ) {
			update_post_meta( $p->ID, 'hh_p_image_links', $new );
			if ( function_exists( 'hh_img_links_queue' ) ) {
				hh_img_links_queue( $p->ID );
			}
		}
		$prog = (string) get_post_meta( $p->ID, 'hh_p_progress', true );
		$newp = hh_solar_td_1226_merge_progress( $prog );
		if ( $newp !== $prog ) {
			update_post_meta( $p->ID, 'hh_p_progress', $newp );
		}
		$ids[] = $p->ID;
	}
	update_option( 'hh_solar_td_1226b', 1, false );
	if ( $ids && function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( $ids, 'lễ cất nóc Sun Solar 12/2026' );
	}
}
add_action( 'init', 'hh_solar_td_1226_apply', 99 );
