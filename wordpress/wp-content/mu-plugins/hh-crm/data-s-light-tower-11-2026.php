<?php
/**
 * S-Light Tower – tiến độ 11/2026: 6 ảnh flycam công trường anh Hiệp gửi 02/12/2026
 * (đang thi công phần ngầm hai tháp: hố đào có hệ giằng chống thép, 2 cẩu tháp đã dựng).
 * Bổ sung kiểu cộng thêm, một lần: nối 6 dòng ảnh tiến độ nếu chưa có, thêm mốc 11/2026 vào ô tiến độ nếu chưa có.
 */

defined( 'ABSPATH' ) || exit;

function hh_slight_1126_lines() {
	$f = static fn( $n, $alt ) => "plugin:img/s-light-tower/s-light-tower-tien-do-11-2026-flycam-$n.jpg | $alt | tiến độ | Thực tế 11/2026";
	return array(
		$f( 'phan-ham-hai-thap', 'Tiến độ S-Light Tower 11/2026 – flycam phần hầm hai tháp với hệ giằng chống thép và 2 cẩu tháp, Sun NeO City Hòa Xuân' ),
		$f( 'song-han-son-tra', 'Tiến độ S-Light Tower 11/2026 – công trường bên sông, nhìn về bán đảo Sơn Trà' ),
		$f( 'nhin-ve-ngu-hanh-son', 'Tiến độ S-Light Tower 11/2026 – công trường ven sông, nhìn về Ngũ Hành Sơn' ),
		$f( 'nhin-ve-trung-tam-hai-chau', 'Tiến độ S-Light Tower 11/2026 – công trường bên sông, phía xa là cầu Rồng và trung tâm Hải Châu' ),
		$f( 'ven-song-han', 'Tiến độ S-Light Tower 11/2026 – hố đào hai tháp sát bờ sông, khu đô thị Sun NeO City' ),
		$f( 'toan-canh-khu-do-thi', 'Tiến độ S-Light Tower 11/2026 – toàn cảnh công trường giữa khu dân cư Hòa Xuân' ),
	);
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 's-light-tower' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			$cur = (string) ( $p['meta']['hh_p_image_links'] ?? '' );
			$projects[ $i ]['meta']['hh_p_image_links'] = trim( $cur . "\n" . implode( "\n", hh_slight_1126_lines() ) );
			if ( false === strpos( (string) ( $p['meta']['hh_p_progress'] ?? '' ), '11/2026' ) ) {
				$projects[ $i ]['meta']['hh_p_progress'] = trim( (string) ( $p['meta']['hh_p_progress'] ?? '' ) . "\n11/2026 | Đang thi công phần ngầm hai tháp: hố đào có hệ giằng chống thép, 2 cẩu tháp đã dựng (ảnh flycam thực tế)" );
			}
		}
		return $projects;
	},
	99
);

function hh_slight_1126_append() {
	if ( get_option( 'hh_slight_1126' ) ) {
		return;
	}
	$p = get_page_by_path( 's-light-tower', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
	$add   = array_filter( hh_slight_1126_lines(), static fn( $l ) => false === strpos( $links, explode( ' | ', $l )[0] ) );
	if ( $add ) {
		update_post_meta( $p->ID, 'hh_p_image_links', trim( $links . "\n" . implode( "\n", $add ) ) );
		if ( function_exists( 'hh_img_links_requeue_all' ) ) {
			hh_img_links_requeue_all();
		}
	}
	$prog = (string) get_post_meta( $p->ID, 'hh_p_progress', true );
	if ( false === strpos( $prog, '11/2026' ) ) {
		update_post_meta( $p->ID, 'hh_p_progress', trim( $prog . "\n11/2026 | Đang thi công phần ngầm hai tháp: hố đào có hệ giằng chống thép, 2 cẩu tháp đã dựng (ảnh flycam thực tế)" ) );
	}
	update_post_meta( $p->ID, '_hh_data_touched', time() );
	update_option( 'hh_slight_1126', 1, true );
	clean_post_cache( $p->ID );
	do_action( 'litespeed_purge_post', $p->ID );
}
add_action( 'init', 'hh_slight_1126_append', 99 );
