<?php
/**
 * Danang Landmark – tiến độ 12/2026: hoàn thành đổ bê tông sàn tầng 9 (thông tin và 3 ảnh thực tế anh Hiệp gửi 22/12/2026).
 * Thêm 3 ảnh tiến độ + 1 mốc tiến độ trên trang dự án.
 */
defined( 'ABSPATH' ) || exit;

function hh_landmark_td_2212_lines() {
	$f = static fn( $n, $alt ) => "plugin:img/danang-landmark/danang-landmark-tien-do-12-2026-$n.jpg | $alt (ảnh thực tế 12/2026) | tiến độ";
	return array(
		$f( 'san-tang-9-toan-canh', 'Danang Landmark hoàn thành đổ bê tông sàn tầng 9, nhìn toàn cảnh mặt sàn' ),
		$f( 'san-tang-9-phia-song-han', 'Danang Landmark sàn tầng 9 nhìn về phía sông Hàn' ),
		$f( 'san-tang-9-huong-son-tra', 'Danang Landmark sàn tầng 9 nhìn về cầu Rồng và bán đảo Sơn Trà' ),
	);
}

const HH_LANDMARK_TD_2212_MOC = '12/2026 | Hoàn thành đổ bê tông sàn tầng 9';

function hh_landmark_td_2212_progress( $cur ) {
	$cur = (string) $cur;
	if ( false !== strpos( $cur, 'sàn tầng 9' ) ) {
		return $cur;
	}
	$n = preg_replace( '/^(2027 \|)/m', HH_LANDMARK_TD_2212_MOC . "\n$1", $cur, 1, $cnt );
	return $cnt ? $n : $cur . ( '' === trim( $cur ) ? '' : "\n" ) . HH_LANDMARK_TD_2212_MOC;
}

function hh_landmark_td_2212_merge( $cur ) {
	$cur = (string) $cur;
	foreach ( hh_landmark_td_2212_lines() as $l ) {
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
			if ( 'danang-landmark' === ( $p['slug'] ?? '' ) ) {
				$projects[ $i ]['meta']['hh_p_image_links'] = hh_landmark_td_2212_merge( $p['meta']['hh_p_image_links'] ?? '' );
				$projects[ $i ]['meta']['hh_p_progress']    = hh_landmark_td_2212_progress( $p['meta']['hh_p_progress'] ?? '' );
			}
		}
		return $projects;
	},
	99
);

// Chạy trong lượt nhập dữ liệu (cron), không chạy lúc tải trang.
add_action(
	'hh_su_after',
	static function () {
		if ( get_option( 'hh_landmark_td_2212' ) ) {
			return;
		}
		$p = get_page_by_path( 'danang-landmark', OBJECT, 'du-an' );
		if ( $p ) {
			$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
			$new   = hh_landmark_td_2212_merge( $links );
			if ( $new !== $links ) {
				update_post_meta( $p->ID, 'hh_p_image_links', $new );
				if ( function_exists( 'hh_img_links_queue' ) ) {
					hh_img_links_queue( $p->ID );
				}
			}
			$prog = (string) get_post_meta( $p->ID, 'hh_p_progress', true );
			$np   = hh_landmark_td_2212_progress( $prog );
			if ( $np !== $prog ) {
				update_post_meta( $p->ID, 'hh_p_progress', $np );
			}
			clean_post_cache( $p->ID );
			if ( function_exists( 'hh_cache_purge_ids' ) ) {
				hh_cache_purge_ids( array( $p->ID ) );
			}
		}
		update_option( 'hh_landmark_td_2212', 1, false );
	},
	34
);
